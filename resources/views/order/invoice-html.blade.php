<!DOCTYPE html>
<html>

<head>
    <title>{{ $order->order_no }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; }
        table { width: 100%; border-collapse: collapse; border: none; }
        td { padding: 5px; vertical-align: middle; padding:0px; }
        .customer_amount table{ border: 1px solid #000; }
		.customer_amount th {border: 1px solid #000;border-left: none; background-color: #eee; padding: 8px; font-size: 12px;}
		.customer_amount td {border-bottom: 1px solid #000; background-color: #fff; padding: 8px; font-size: 12px;}
        .order_summary table{ border: 1px solid #000; }
		.order_summary th {border: 1px solid #000;border-left: none; background-color: #eee; padding: 8px; font-size: 12px;}
		.order_summary td {border-bottom: 1px solid #000; background-color: #fff; padding: 8px; font-size: 12px;}
    </style>
</head>

<body>
    <div class="main-pdf" style="padding: 40px 50px;">
        <table style="width: 100%;border: 1px solid #000;">
            <thead>
                <tr>
                    <td style="text-align: left;padding:10px">
                        <div class="header">
                            <img src="{{ $logoPath }}" width="200" alt="Company Logo">
                        </div>
                    </td>
                    <td style="text-align: right;padding:10px">
                        <h2>TAX INVOICE</h2>
                    </td>
                </tr>
            </thead>
        </table>
        <table style="width: 100%; border: 1px solid #000;margin-top:7px">
            <thead>
                <tr>
                    <td style="width: 60%; padding: 8px;">
                        <p style="font-size: 12px; "><b>Bill From:</b></p>
                        <p style="line-height: 5px; font-size: 5px;">&nbsp;</p>
                        <p style="font-size: 12px; ">ShopMate</p>
                        <p style="font-size: 12px; ">20, Dr Yagnik Rd, New Jagnath</p>
                        <p style="font-size: 12px; ">Rajkot - 360001</p>
                        <p style="font-size: 12px; ">Gujarat - India</p>
                        <p style="line-height: 5px; font-size: 5px;">&nbsp;</p>
                        <p style="font-size: 12px; "><b>GSTIN:</b> 27ABICS9283R1Z2</p>
                        <p style="font-size: 12px; "><b>Contact Number:</b> 8291522522</p>
                    </td>
                    <td style="width: 40%; padding: 8px; border-left: 1px solid #000;">
                        <p style="font-size: 12px; ">Invoice Number: <b>{{ $order->invoice['invoice_no'] }}</b></p>
                        <p style="line-height: 5px; font-size: 5px;">&nbsp;</p>
                        <p style="font-size: 12px; ">Invoice Date: <b>{{ date("d F, Y", strtotime($order->invoice['invoice_date'])) }}</b></p>
                        <p style="line-height: 5px; font-size: 5px;">&nbsp;</p>
                        <p style="font-size: 12px; ">Order Number: <b>{{ $order->order_no }}</b></p>
                        <p style="line-height: 5px; font-size: 5px;">&nbsp;</p>
                        <p style="font-size: 12px; ">Order Date: <b>{{ $order->order_date }}</b></p>
                    </td>
                </tr>
            </thead>
        </table>
        <table style="width: 100%; border: 1px solid #000;margin-top:7px">
            <thead>
                <tr>
                    <td style="width: 60%; padding: 8px;">
                        <p style="font-size: 12px; "><b>Bill To / Ship To:</b></p>
                        <p style="line-height: 5px; font-size: 5px;">&nbsp;</p>
                        <p style="font-size: 12px; ">{{ $order->billing->first_name.' '.$order->billing->last_name }}</p>
                        <p style="font-size: 12px; ">{{ $order->billing->address_line1 }}</p>
                        <p style="font-size: 12px; ">{{ !empty($order->billing->address_line2)?$order->billing->address_line2:(($order->billing->landmark)?$order->billing->landmark:'') }}</p>
                        @php
                            $city_name = $order->billing->pincode->city->name;
                            if($order->billing->pincode->postofficename != $order->billing->pincode->city->name){
                                $city_name = $order->billing->pincode->postofficename.' - '.$order->billing->pincode->city->name;
                            }
                        @endphp
                        <p style="font-size: 12px; ">{{ $city_name }} - {{ $order->billing->postal_code }}</p>
                        <p style="font-size: 12px; ">{{ $order->billing->pincode->state->name }} ({{ $order->billing->pincode->state->code }}) - {{ $order->billing->country }}</p>
                        <p style="line-height: 5px; font-size: 5px;">&nbsp;</p>
                        <p style="font-size: 12px; "><b>Contact Number:</b> {{ str_repeat('X', 6) . substr($order->billing->mobile_no, 6); }}</p>
                    </td>
                    <td style="width: 40%; padding: 8px; border-left: 1px solid #000;">
                        <p style="font-size: 12px; "><b>Transaction Information</b></p>
                        <p style="line-height: 5px; font-size: 5px;">&nbsp;</p>
                        <p style="font-size: 12px; ">Payment Method: <b>Online ({{ strtoupper($order->transaction->payment_method) }})</b></p>
                        <p style="line-height: 5px; font-size: 5px;">&nbsp;</p>
                        <p style="font-size: 12px; ">Payment ID: <b>{{ $order->transaction->payment_id }}</b></p>
                        <p style="line-height: 5px; font-size: 5px;">&nbsp;</p>
                        <p style="font-size: 12px; ">Transaction Ref.: <b>{{ $order->transaction->reference_number }}</b></p>
                        <p style="line-height: 5px; font-size: 5px;">&nbsp;</p>
                        <p style="font-size: 12px; ">Transaction Date: <b>{{ $order->transaction->payment_datetime }}</b></p>
                    </td>
                </tr>
            </thead>
        </table>
        @if (!empty($order->order_details))
            <div class="customer_amount" style="margin-top: 7px;">
                <table cellpadding="0" cellspacing="0">
                    <tr>
                        <th width="10%" style=" font-size: 12px; color: #000; text-align: center;">Qty</th>
                        <th width="15%" style=" font-size: 12px; color: #000;">Gross Amount</th>
                        <th width="15%" style=" font-size: 12px; color: #000;">Discount</th>
                        <th width="15%" style=" font-size: 12px; color: #000;">Taxable Amount</th>
                        <th width="10%" style=" font-size: 12px; color: #000; text-align: center;">CGST</th>
                        <th width="10%" style=" font-size: 12px; color: #000; text-align: center;">SGST</th>
                        <th width="10%" style=" font-size: 12px; color: #000; text-align: center;">IGST</th>
                        <th width="15%" style=" font-size: 12px; color: #000; text-align: center;">Total Amount</th>
                    </tr>
                    @php
                        $gross_total = $discount_total = $taxable_total = $cgst_total = $sgst_total = $igst_total = $grand_total = 0;
                        $gross_total = 0;
                    @endphp

                    @foreach ($order->order_details as $item)
                        <tr>
                            @php
                                $model = $item->sku->model->brands->name.' '.$item->sku->model->model->name;
                                $attribute = ['<b>Model :</b> '.$model];
                                foreach ($item->sku->attributeJson as $key => $value) {
                                    $attribute[] = '<b>'.$value['attribute_name'].' :</b> '.$value['attribute_value'];
                                }
                                $attribute = implode(', ',$attribute);

                                $gross_total += $item->price * $item->quantity;
                                $discount_total += $item->total_discount;
                                $taxable_total += $item->sub_total;
                                $cgst_total += $item->cgst_amount;
                                $sgst_total += $item->sgst_amount;
                                $igst_total += $item->igst_amount;
                                $grand_total += $item->grand_total;
                            @endphp
                            <td style="border-bottom:none;color: #000;  font-size: 12px; text-align: left;" colspan="8">
                                <p>{{ $item->sku->product->name }} </p>
                                <p style="line-height: 3px; font-size: 3px;">&nbsp;</p>
                                <p style="color: #808283"><b>SKU :</b> {{ $item->sku->sku_code }} | <b>Unit Price :</b> &#8377;{{ format_blade_value($item->price) }} | <b>GST :</b> {{ format_blade_value($item->sku->product->gst_per) }}% | {!! $attribute !!}</p>
                            </td>
                        </tr>
                        <tr>
                            <td style="color: #000;font-size: 12px; text-align: center;">{{ $item->quantity }} PCS</td>
                            <td style="color: #000;font-size: 12px; text-align: center;">&#8377;{{ format_blade_value($item->price * $item->quantity) }}</td>
                            <td style="color: #000;font-size: 12px; text-align: center;">&#8377;{{ format_blade_value($item->total_discount) }}</td>
                            <td style="color: #000;font-size: 12px; text-align: center;">&#8377;{{ format_blade_value($item->sub_total) }}</td>
                            <td style="color: #000;font-size: 12px; text-align: center;">{!! !empty($item->cgst_amount) ? '&#8377;' .format_blade_value($item->cgst_amount):'' !!}</td>
                            <td style="color: #000;font-size: 12px; text-align: center;">{!! !empty($item->sgst_amount) ? '&#8377;' .format_blade_value($item->sgst_amount):'' !!}</td>
                            <td style="color: #000;font-size: 12px; text-align: center;">{!! !empty($item->igst_amount) ? '&#8377;' .format_blade_value($item->igst_amount):'' !!}</td>
                            <td style="color: #000;font-size: 12px; text-align: center;">&#8377;{{ format_blade_value($item->grand_total) }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td style="border-bottom:none;color: #000;  font-size: 0px;line-height:0px; text-align: left;padding:5px 0px" colspan="8">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="color: #000;font-size: 12px; text-align: center;"><b>Total</b></td>
                        <td style="color: #000;font-size: 12px; text-align: center;">&#8377;{{ format_blade_value($gross_total) }}</td>
                        <td style="color: #000;font-size: 12px; text-align: center;">&#8377;{{ format_blade_value($discount_total) }}</td>
                        <td style="color: #000;font-size: 12px; text-align: center;">&#8377;{{ format_blade_value($taxable_total) }}</td>
                        <td style="color: #000;font-size: 12px; text-align: center;">{!! !empty($cgst_total) ? '&#8377;' .format_blade_value($cgst_total):'' !!}</td>
                        <td style="color: #000;font-size: 12px; text-align: center;">{!! !empty($sgst_total) ? '&#8377;' .format_blade_value($sgst_total):'' !!}</td>
                        <td style="color: #000;font-size: 12px; text-align: center;">{!! !empty($igst_total) ? '&#8377;' .format_blade_value($igst_total):'' !!}</td>
                        <td style="color: #000;font-size: 12px; text-align: center;">&#8377;{{ format_blade_value($grand_total) }}</td>
                    </tr>
                </table>
            </div>
        @endif

        <div class="order_summary" style="margin-top: 7px;">
            <table cellpadding="0" cellspacing="0">
                <tr>
                    <th style=" font-size: 12px; color: #000; text-align: center;" colspan="2">Order Summary</th>
                </tr>
                <tr>
                    <td style="color: #000;font-size: 12px; text-align: left;padding-top:5px;padding-bottom:5px;"><b>Gross Total</b></td>
                    <td style="color: #000;border-left:1px solid #000;font-size: 12px; text-align: left;padding-top:5px;padding-bottom:5px;">&#8377;{{ format_blade_value($gross_total) }}</td>
                </tr>
                <tr>
                    <td style="color: #000;font-size: 12px; text-align: left;padding-top:5px;padding-bottom:5px;"><b>Discount</b></td>
                    <td style="color: #000;border-left:1px solid #000;font-size: 12px; text-align: left;padding-top:5px;padding-bottom:5px;">{!! !empty($order->discount_amount) ? '&#8377;' .format_blade_value($order->discount_amount):'' !!}</td>
                </tr>
                <tr>
                    <td style="color: #000;font-size: 12px; text-align: left;padding-top:5px;padding-bottom:5px;"><b>Taxable Total</b></td>
                    <td style="color: #000;border-left:1px solid #000;font-size: 12px; text-align: left;padding-top:5px;padding-bottom:5px;">&#8377;{{ format_blade_value($taxable_total) }}</td>
                </tr>
                <tr>
                    <td style="color: #000;font-size: 12px; text-align: left;padding-top:5px;padding-bottom:5px;"><b>Tax Amount</b></td>
                    <td style="color: #000;border-left:1px solid #000;font-size: 12px; text-align: left;padding-top:5px;padding-bottom:5px;">&#8377;{{ format_blade_value($order->tax_amount) }}</td>
                </tr>
                <tr>
                    <td style="color: #000;font-size: 12px; text-align: left;padding-top:5px;padding-bottom:5px;"><b>Delivery Charges</b></td>
                    <td style="color: #000;border-left:1px solid #000;font-size: 12px; text-align: left;padding-top:5px;padding-bottom:5px;">&#8377;{{ format_blade_value($order->delivery_charge) }}</td>
                </tr>
                <tr>
                    <td style="color: #000;font-size: 12px; text-align: left;padding-top:5px;padding-bottom:5px;"><b>Grand Total</b></td>
                    <td style="color: #000;border-left:1px solid #000;font-size: 12px; text-align: left;padding-top:5px;padding-bottom:5px;">&#8377;{{ format_blade_value($order->grand_total) }}</td>
                </tr>
                <tr>
                    <td style="color: #000;font-size: 12px; text-align: left;padding-top:5px;padding-bottom:5px;text-transform:capitalize;" colspan="2"><b>Amount In Word: </b> {{ convertAmountToWord($order->grand_total) }}</b></td>
                </tr>
            </table>
        </div>
        <div class="Signatory" style="padding-top: 10px;">
            <p style="text-align: right; font-size: 12px; color: #000;"><b>(Electronically generated, does not require signature)</b></p>
            <div class="Authorized" style="padding-top: 10px;">
                <p style="text-align: right; font-size: 10px; color: #000;"><b>Authorized Signatory</b></p>
            </div>
        </div>
    </div>
</body>

</html>
