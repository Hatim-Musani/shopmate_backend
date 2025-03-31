<input type="hidden" name="ID" id="ID" value="{{ $sub_id ?? '' }}">
@foreach ($details->media_attribute as $item)
<tr>
    <td>
        <select class="form-control select2 sku_select" data-id="{{ $loop->index }}" id="sku_id{{ $loop->index }}" name="sku_id[{{ $loop->index }}][]" data-url={{ route('product.skuDetails',$id) }} data-placeholder="Select sku">
            {{-- <option value="">--SELECT--</option> --}}
            <option value="{{ $item['attribute_data']['id'] }}" selected>{{ $item['attribute_data']['sku_code'] }}</option>
        </select>
    </td>
    <td>
        <div data-id="{{ $loop->index }}" class="sku_details dark-list">
            @foreach ($item['attribute_data']['attributes'] as $single)
                <div class="d-flex align-items-center">
                <i class="fas fa-angle-double-right text-primary me-1"></i>
                <h6>{{ $single['attribute_name'] }}&nbsp;-&nbsp;</h6>{{ $single['attribute_value'] }}</div>
            @endforeach
        </div>
    </td>
    @if ($details->media_type == 'image')
        <td class="text-center">
            <div class="custom-switch  icon-state switch-outline">
                <label class="switch mb-0">
                    <input type="checkbox" class="" name="is_default[{{ $loop->index }}][]" id="is_default{{ $loop->index }}" value="1" {{ $item['is_default']?'checked':'' }} ><span class="switch-state bg-success"></span>
                </label>
            </div>
        </td>
    @endif
    <td class="text-center">
        <a data-id="{{ $loop->index }}" class="badge b-ln-height delete-sku-row badge-danger p-2" href="javascript:;" title="Remove"><i class="far fa-trash-alt"></i></a>
    </td>
</tr>
@endforeach
