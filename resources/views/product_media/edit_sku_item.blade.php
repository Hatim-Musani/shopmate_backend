<tr>
    <td>
        <select class="form-control select2 sku_select" data-id="{{ $itemCount }}" id="sku_id{{ $itemCount }}" name="sku_id[{{ $itemCount }}][]" data-url={{ route('product.skuDetails',$id) }} data-placeholder="Select sku">
            <option value="">--SELECT--</option>
            @if (!empty($sku))
                @foreach ($sku as $item)
                    <option value="{{ $item->id }}">{{ $item->sku_code }}</option>
                @endforeach
            @endif
        </select>
    </td>
    <td>
        <div data-id="{{ $itemCount }}" class="sku_details dark-list">
        </div>
    </td>
    @if ($media_type == 'image')
        <td class="text-center">
            <div class="custom-switch  icon-state switch-outline">
                <label class="switch mb-0">
                    <input type="checkbox" class="" name="is_default[{{ $itemCount }}][]" id="is_default{{ $itemCount }}" value="1" ><span class="switch-state bg-success"></span>
                </label>
            </div>
        </td>
    @endif
    <td class="text-center">
        <a data-id="{{ $itemCount }}" class="badge b-ln-height delete-sku-row badge-danger p-2" href="javascript:;" title="Remove"><i class="far fa-trash-alt"></i></a>
    </td>
</tr>
