<tr data-index="{{ $itemIndex}}">
    <td>
        <select class="form-control select2 attribute" data-id="{{ $itemCount }}" data-index="{{ $itemIndex}}" id="attribute_id{{ $itemCount }}_{{ $itemIndex}}" name="attribute_id[{{ $itemCount }}][]" data-url={{ route('product.attributeValue',$id) }} data-placeholder="Select attribute">
            <option value="">-- Select --</option>
            @if (!empty($attribute))
                @foreach ($attribute as $key => $value)
                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                @endforeach
            @endif
        </select>
    </td>
    <td>
        <select class="form-control select2 attribute_value" data-index="{{ $itemIndex}}" data-id="{{ $itemCount }}" id="attribute_value_id{{ $itemCount }}_{{ $itemIndex}}" name="attribute_value_id[{{ $itemCount }}][]" data-placeholder="Select attribute value">
            <option value="">-- Select --</option>
        </select>
    </td>
    <td class="text-center">
        <a data-id="{{ $itemCount }}" data-index="{{ $itemIndex}}" data-form=0 class="badge b-ln-height badge-danger p-2 delete-item-row" title="Remove" href="javascript:;"><i class="far fa-trash-alt"></i></a>
    </td>
</tr>
