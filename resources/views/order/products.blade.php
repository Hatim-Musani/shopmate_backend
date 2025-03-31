@foreach ($data as $item)
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="d-flex p-20 pb-0">
                    <label class="d-block" for="product{{ $item->id }}">
                        @if ($item->status != 'cancelled')
                            <input class="radio radio-border-primary radio-primary" id="product{{ $item->id }}" type="radio" name="product" value="{{ $item->id }}">
                        @endif
                        <b>{{ $item->sku->product->name }}</b>
                    </label>
                    <div class="flex-grow-1">
                        <span class="badge badge-primary pull-right digits">{{ strtoupper($item->status) }}</span>
                    </div>
                </div>
                <div class="content p-20 pt-0">
                    @php
                        $model = $item->sku->model->brands->name.' '.$item->sku->model->model->name;
                        $attribute = ['<b>Model :</b> '.$model];
                        foreach ($item->sku->attributeJson as $key => $value) {
                            $attribute[] = '<b>'.$value['attribute_name'].' :</b> '.$value['attribute_value'];
                        }
                        $attribute = implode(', ',$attribute);

                        $tax_amount = format_value(floatval($item->cgst_amount) + floatval($item->sgst_amount) + floatval($item->igst_amount))
                    @endphp
                    <span class="pt-0" style="font-size:12px;color: #808283;"><b>SKU :</b> {{ $item->sku->sku_code }} | <b>GST :</b> {{ format_blade_value($item->sku->product->gst_per) }}% | {!! $attribute !!}</span>
                    <table class="table table-bordered checkbox-td-width mt-1">
                        <tr>
                            <th>Unit Price</th>
                            <th>Quantity</th>
                            <th>Discount</th>
                            <th>Tax</th>
                            <th>Total Amount</th>
                        </tr>
                        <tr>
                            <td>{!! INR() !!}{{ format_blade_value($item->price) }}</td>
                            <td>{{ $item->quantity }} PCS</td>
                            <td>{!! INR() !!}{{ format_blade_value($item->total_discount) }}</td>
                            <td>{!! INR() !!}{{ format_blade_value($tax_amount) }}</td>
                            <td>{!! INR() !!}{{ format_blade_value($item->grand_total) }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endforeach
