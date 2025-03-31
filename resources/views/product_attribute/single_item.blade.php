<div class="accordion-item" data-id="{{ $itemCount }}">
    <h2 class="accordion-header" id="heading{{ $itemCount }}">
        <button class="accordion-button accordion-light-primary {{ $itemCount==1 ? 'active':'collapsed' }}"
            type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $itemCount }}"
            aria-expanded="false" aria-controls="collapse{{ $itemCount }}">
            SKU:- <span class="sku_code">N/A</span>
        </button>
    </h2>
    <div class="accordion-collapse collapse {{ $itemCount==1 ? 'show':'' }}" id="collapse{{ $itemCount }}" aria-labelledby="heading{{ $itemCount }}" data-bs-parent="#productAttributeAccordion">
        <div class="accordion-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3 form-group">
                        <label class="form-label" for="sku_code">SKU Code
                            <span class="font-danger">*</span></label>
                        <input class="form-control sku_code_input" data-id="{{ $itemCount }}" id="sku_code{{ $itemCount }}"
                            type="text" name="sku_code[{{ $itemCount }}]" value="" placeholder="Enter here">
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3 form-group">
                        <label class="form-label" for="quantity">Quantity
                            <span class="font-danger">*</span></label>
                        <input class="form-control" id="quantity{{ $itemCount }}"
                            type="number" name="quantity[{{ $itemCount }}]"
                            placeholder="Enter here">
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3 form-group">
                        <label class="form-label" for="price">Price
                            <span class="font-danger">*</span></label>
                        <input class="form-control" id="price{{ $itemCount }}"
                            type="number" value="{{ $default_price }}" name="price[{{ $itemCount }}]"
                            placeholder="Enter here">
                        <div class="invalid-feedback"></div>
                    </div>
                </div>

                <div class="col-md-12 mb-3">
                    <div class="table-responsive product-attribute" id="table{{ $itemCount }}" data-id="{{ $itemCount }}">
                        <table class="table table-bordered checkbox-td-width">
                            <thead>
                                <tr>
                                    <th width="35%">Attribute</th>
                                    <th width="55%">Attribute Value</th>
                                    <th class="text-center" width="10%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-index="0">
                                        <select class="form-control select2 attribute" data-id="{{ $itemCount }}" data-index="0" id="attribute_id{{ $itemCount }}_0" name="attribute_id[{{ $itemCount }}][]" data-url={{ route('product.attributeValue',$id) }} data-placeholder="Select attribute">
                                            <option value="">-- Select --</option>
                                            @if (!empty($attribute))
                                                @foreach ($attribute as $key => $value)
                                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control select2 attribute_value" data-index="0" data-id="{{ $itemCount }}" id="attribute_value_id{{ $itemCount }}_0" name="attribute_value_id[{{ $itemCount }}][]" data-placeholder="Select attribute value">
                                            <option value="">-- Select --</option>
                                        </select>
                                    </td>
                                    <td class="text-center">
                                        <a data-id="{{ $itemCount }}" data-index="0" class="badge b-ln-height delete-item-row badge-danger p-2" href="javascript:;" title="Remove"><i class="far fa-trash-alt"></i></a>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-center">
                                        <button data-id="{{ $itemCount }}" data-url={{ route('product.addItemRow',$id) }} class="btn btn-primary add-item-row" type="button" data-form=0><i class="fas fa-plus"></i></button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <span class="badge badge-danger delete-line tag-pills-sm-mb" data-id="{{ $itemCount }}">Remove</span>
</div>
