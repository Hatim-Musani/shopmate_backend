<?php

namespace App\Jobs;

use App\Models\OrderHeader;
use App\Models\OrderInvoice;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf;

class GenerateInvoiceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $data;

    /**
     * Create a new job instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Invoice generatation start, Order ID:- '.$this->data);

        $is_invoice = OrderInvoice::where('order_header_id',$this->data)->first();

        $order = OrderHeader::select('*',DB::raw('DATE_FORMAT(created_at,"%d %M, %Y") as order_date'))->with([
            'transaction'=>function($q){
                $q->select('id','reference_number','payment_status',DB::raw('DATE_FORMAT(FROM_UNIXTIME(payment_datetime), "%d %b, %Y %h:%i%p") as payment_datetime'),'payment_id','payment_method');
            },
            'invoice'=>function($q){
                $q->select('id','order_header_id','invoice_no',DB::raw('DATE_FORMAT(created_at,"%d %M, %Y") as order_date'),'payment_mode','status','invoice_url');
            },
            'billing'=>function($q){
                $q->select('id','first_name','last_name','address_line1','address_line2','landmark','pincode_id','postal_code','country','mobile_no')
                ->with(['pincode:id,state_id,city_id,postofficename','pincode.state:id,name,code','pincode.city:id,name']);
            },
            'order_shipment'=> function($q){
                $q->select('id','order_header_id','airwaybill_no','courier',DB::raw('DATE_FORMAT(created_at,"%d-%m-%Y %h:%i%p") as shipment_date'),'latest_status','exp_delivery');
            },
            'order_details'=>function($q) use($is_invoice){
                if(empty($is_invoice) || (!empty($is_invoice) && $is_invoice->status!='cancelled')){
                    $q->whereNotIn('status',['refunded','cancelled']);
                }
            },
            'order_details.sku'=>function($q){
                $q->select('id','product_id','product_brand_model_id','sku_code','attributes');
            },
            'order_details.sku.model'=>function($q){
                $q->select('id','product_id','brand_id','model_id')->with(['brands:id,name','model:id,name']);
            },
            'order_details.sku.product'=>function($q){
                $q->select('id','code','name','gst_per');
            }
        ])
        ->whereHas('order_details',function($q) use($is_invoice){
            if(empty($is_invoice) || (!empty($is_invoice) && $is_invoice->status!='cancelled')){
                $q->whereNotIn('status',['refunded','cancelled']);
            }
        })
        ->find($this->data);

        if(!empty($order)){
            $order->order_details->each(function ($product) {
                if(empty($product->sku->product->gst_per)){
                    $gst_per = floatval($product->igst_per) + floatval($product->cgst_per) + floatval($product->sgst_per);
                    $product->sku->product->gst_per = $gst_per;
                }
                $newAttribute = $product->sku->getAttributesDetailsOnlyAttribute();
                unset($product->sku->attributes);
                $product->sku->attributeJson = collect($newAttribute);
            });

            // Log::info('Order Data:- '.json_encode($order));

            $post_data = [
                'order_header_id' => $order->id,
                'invoice_no' => generateNo('invoice'),
                'invoice_date' => date('Y-m-d'),
                'invoice_url' => '',
                'payment_mode' => 'online',
                'transaction_id' => $order->transaction_id,
                'status' => 'paid',
            ];
            if(!empty($order->invoice)){
                $invoice = OrderInvoice::find($order->invoice->id);
                $post_data = [
                    'invoice_no' => $invoice->invoice_no,
                    'invoice_date' => date('Y-m-d'),
                    'status' => $invoice->status
                ];
            }else{
                $invoice = OrderInvoice::create($post_data);
                $post_data['invoice_no'] = generateNo('invoice',$invoice->id);
            }
            $order->setRelation('invoice',collect($post_data));
            // return $order;
            $logoPath = file_get_contents(public_path('assets/images/logo/logo-encoded.txt'));

            $data = [
                'logoPath' => $logoPath,
                'order' => $order,
            ];

            $invoice_dir = getConst('INVOICE_DIR');

            createDirectory($invoice_dir);

            $html = view('order.invoice-html', $data)->render();
            $mpdf = new Mpdf([
                'margin_top' => 0,
                'margin_right' => 0,
                'margin_bottom' => 0,
                'margin_left' => 0,
            ]);
            if(!empty($order->invoice) && $order->invoice['status'] == 'cancelled'){
                $mpdf->SetWatermarkText('CANCELLED', 0.1);
                $mpdf->showWatermarkText = true;
                $mpdf->watermarkTextAlpha = 0.1;
            }
            $mpdf->WriteHTML($html);
            $fileName = $order->order_no . '.pdf';
            $filePath = $invoice_dir . $fileName;
            Storage::disk('public')->put($filePath, $mpdf->Output('', 'S'));

            $invoice->invoice_no = $post_data['invoice_no'];
            $invoice->invoice_url = $fileName;
            $invoice->save();

            Log::info('Invoice generated successfully, Invoice No.:- '.$post_data['invoice_no']);
            // if(empty($order->order_shipment) && $order->status != 'OCL'){
            //     $shipping = initiate_shipping($this->data);
            //     Log::info('Shipping status, data:- '.json_encode($shipping));
            // }else{
            //     Log::info('Shipment already created, data:- '.json_encode($order->order_shipment));
            // }
        }
        else{
            Log::error('Order not found.');
        }
    }
}
