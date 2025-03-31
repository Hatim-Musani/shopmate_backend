<input type="hidden" name="ID" id="ID" value="{{ $sub_id ?? '' }}">
@foreach ($details as $item)
    <tr data-index="{{ $loop->index }}">
        <td>
            <select class="form-control select2 attribute" data-id="0" data-index="{{ $loop->index }}" id="attribute_id0_{{ $loop->index }}" name="attribute_id[0][]" data-url={{ route('product.attributeValue',$id) }} data-placeholder="Select attribute">
                <option value="">-- Select --</option>
                @if (!empty($item))
                    <option value="{{ $item['attribute_id'] }}" selected>{{ $item['attribute_name'] }}</option>
                @endif
            </select>
        </td>
        <td>
            <select class="form-control select2 attribute_value" data-index="{{ $loop->index }}" data-id="0" id="attribute_value_id0_{{ $loop->index }}" name="attribute_value_id[0][]" data-placeholder="Select attribute value">
                @if (!empty($item['other_value']))
                    @foreach ($item['other_value'] as $val)
                        <option value="{{ $val->id }}" {{ $val->selected?'selected':'' }}>{{ $val->title }}</option>
                    @endforeach
                @endif
            </select>
        </td>
        <td class="text-center">
            <a data-id="0" data-index="{{ $loop->index }}" class="badge b-ln-height badge-danger p-2 delete-item-row" title="Remove" href="javascript:;"><i class="far fa-trash-alt"></i></a>
        </td>
    </tr>
@endforeach
