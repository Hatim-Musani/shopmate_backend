$(document).ready(async function () {

    let selectedFiles = [];
    let selectedThumbnail = [];
    let productCode = [];
    let productInstances = {};
    let skuInstances = {};
    let totalImage=0;
    let timer;
    var editImageProductSelect, editImageSkuSelect;
    var editVideoProductSelect, editVideoSkuSelect;

    editImageProductSelect = new Choices("select#edit_image_product_id", {
        allowHTML: true,
        removeItemButton: true,
        shouldSort: false,
        position: "bottom"
    });
    editImageSkuSelect = new Choices("select#edit_image_sku_id", {
        allowHTML: true,
        removeItemButton: true,
        shouldSort: false,
        position: "bottom"
    });

    editVideoProductSelect = new Choices("select#edit_video_product_id", {
        allowHTML: true,
        removeItemButton: true,
        shouldSort: false,
        position: "bottom"
    });
    editVideoSkuSelect = new Choices("select#edit_video_sku_id", {
        allowHTML: true,
        removeItemButton: true,
        shouldSort: false,
        position: "bottom"
    });

    $(document).on('click','.add-popup-btn',async function(e){
        const url = $(this).data('url');
        const tab = $('#media-tab .nav-link.active').attr('id');
        productCode = await get_product_code(url);
        productInstances = {};
        skuInstances = {};
        totalImage=0;
        if(tab == 'bottom-video-tab'){
            selectedThumbnail = [];
            $('#video_thumbnail').attr('title', '').val('');
            $('#previewVideoAccordion #previewVideoBlock').empty();
            $('#previewVideoAccordion').addClass('d-none');
            var addVideoPopup = new bootstrap.Modal($('#addVideoPopup')[0], {
                backdrop: 'static',
                keyboard: false
            });
            addVideoPopup.show();
        }else{
            selectedFiles = [];
            $('#product_images').attr('title', '').val('');
            $('#previewImageAccordion #previewBlock').empty();
            $('#previewImageAccordion').addClass('d-none');
            var addImagesPopup = new bootstrap.Modal($('#addImagesPopup')[0], {
                backdrop: 'static',
                keyboard: false
            });
            addImagesPopup.show();
        }
    });

    $(document).on('change','select.product_id',function(e){
        e.preventDefault();
        clearTimeout(timer);
        const that = this;
        timer = setTimeout(async function() {
            const index = $(that).data('index');
            const url = $('input[name="get_sku_url"]').val();
            var formData = new FormData();
            formData.append('product_id',$(that).val());
            formData.append('sku_id',$('select#sku_id'+index).val());
            if (skuInstances[index]) {
                skuInstances[index].clearStore();
                skuInstances[index].removeActiveItems();
            }
            $.ajax({
                method: 'post',
                url: url,
                data: formData,
                dataType: 'json',
                cache: false,
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')
                },
                beforeSend: function () {
                },
                success: function (returnData) {
                    if (returnData.success == "ok") {
                        if (skuInstances[index]) {
                            skuInstances[index].setChoices(returnData.data, "value", "label", true);
                        }
                    } else {
                        if (typeof returnData.message != "undefined") {
                            showError(returnData.message);
                        }else{
                            showError('There was an unknown error that occurred.');
                        }
                    }
                },
                error: function (xhr, textStatus, errorThrown) {
                    if (typeof xhr.responseJSON.message != "undefined") {
                        showError(xhr.responseJSON.message);
                    }else{
                        showError('There was an unknown error that occurred.');
                    }
                },
                complete: function () {
                }
            });
        }, 1000);
    });

    $(document).on('change','select.sku_id',function(e){
        e.preventDefault();
        const formType = $('.modal.show form').data('formtype');
        console.log(formType);
        if(formType == 'image'){
            const index = $(this).data('index');
            let skuTable = $("#table1[data-id='"+index+"'] tbody");
            let $html='';
            $("select.sku_id[data-index='"+index+"'] option:selected").each(function () {
                var val = $(this).val();
                var is_checked = $(`#table1[data-id='${index}'] tbody input#is_default${index}_${val}`).is(":checked")?'checked':'';

                $html += '<tr><td>'+$(this).text()+'</td>';
                $html += `<td><div class="is-default-box justify-content-center">
                        <div class="custom-switch  icon-state switch-outline">
                            <label class="switch mb-0">
                                <input type="checkbox" class="is-default-input" name="is_default[${index}][${val}]" id="is_default${index}_${val}" data-index="${index}" data-val="${val}" value="1" ${is_checked}><span class="switch-state bg-success"></span>
                            </label>
                        </div>
                    </div></td>`;
                $html += '</tr>';
            });
            skuTable.empty();
            skuTable.append($html);
        }
    });

    $(document).on('change','select.edit_product_id',function(e){
        e.preventDefault();
        clearTimeout(timer);
        const that = this;
        const formType = $('.modal.show form').data('formtype');
        timer = setTimeout(async function() {
            const index = $(that).data('index');
            const url = $('input[name="get_sku_url"]').val();
            var formData = new FormData();
            formData.append('product_id',$(that).val());
            formData.append('sku_id',$('select#edit_'+formType+'_sku_id').val());
            if(formType == 'image'){
                editImageSkuSelect.clearStore();
                editImageSkuSelect.removeActiveItems();
            }else{
                editVideoSkuSelect.clearStore();
                editVideoSkuSelect.removeActiveItems();
            }
            $.ajax({
                method: 'post',
                url: url,
                data: formData,
                dataType: 'json',
                cache: false,
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')
                },
                beforeSend: function () {
                },
                success: function (returnData) {
                    if (returnData.success == "ok") {
                        if(formType == 'image'){
                            editImageSkuSelect.setChoices(returnData.data, "value", "label", true);
                        }else{
                            editVideoSkuSelect.setChoices(returnData.data, "value", "label", true);
                        }
                    } else {
                        if (typeof returnData.message != "undefined") {
                            showError(returnData.message);
                        }else{
                            showError('There was an unknown error that occurred.');
                        }
                    }
                },
                error: function (xhr, textStatus, errorThrown) {
                    if (typeof xhr.responseJSON.message != "undefined") {
                        showError(xhr.responseJSON.message);
                    }else{
                        showError('There was an unknown error that occurred.');
                    }
                },
                complete: function () {
                }
            });
        }, 1000);
    });

    $(document).on('change','select.edit_sku_id',function(e){
        e.preventDefault();
        const formType = $('.modal.show form').data('formtype');
        if(formType == 'image'){
            const index = 0;
            let skuTable = $("#table2[data-id='"+index+"'] tbody");
            let $html='';

            $("select#edit_image_sku_id option:selected").each(function () {
                var val = $(this).val();
                var is_checked = $(`#table2 tbody input#edit_is_default${val}`).is(":checked")?'checked':'';

                $html += '<tr><td>'+$(this).text()+'</td>';
                $html += `<td><div class="is-default-box justify-content-center">
                        <div class="custom-switch  icon-state switch-outline">
                            <label class="switch mb-0">
                                <input type="checkbox" class="is-default-input" name="is_default[${val}]" id="edit_is_default${val}" data-val="${val}" value="1" ${is_checked}><span class="switch-state bg-success"></span>
                            </label>
                        </div>
                    </div></td>`;
                $html += '</tr>';
            });
            skuTable.empty();
            skuTable.append($html);
        }
    });


    $(document).on('change', '#product_images', async function (event) {
        $(this).attr('title', '');
        let files = event.target.files;
        if(files.length>0){
            for (const item of files) {
                selectedFiles.push(item);
                let imageNo = totalImage;
                await addNewImageRow(imageNo,item,productCode);
                productInstances[imageNo] = new Choices("select#image_product_id"+imageNo, {
                    allowHTML: true,
                    removeItemButton: true,
                    shouldSort: false,
                    position: "bottom"
                });
                skuInstances[imageNo] = new Choices("select#image_sku_id"+imageNo, {
                    allowHTML: true,
                    removeItemButton: true,
                    shouldSort: false,
                    position: "bottom"
                });
                totalImage++;
            }
            $('#previewImageAccordion').removeClass('d-none');
            if(selectedFiles.length == 0){
                $('#previewImageAccordion .product-sku table tbody').empty();
                $('#previewImageAccordion').addClass('d-none');
            }
        }
        $(this).val('');
    });

    $(document).on('change', '#video_thumbnail', async function (event) {
        $(this).attr('title', '');
        let files = event.target.files;

        if(files.length>0){
            for (const item of files) {
                selectedThumbnail.push(item);
                let imageNo = totalImage;
                await addNewVideoRow(imageNo,item,productCode);
                productInstances[imageNo] = new Choices("select#video_product_id"+imageNo, {
                    allowHTML: true,
                    removeItemButton: true,
                    shouldSort: false,
                    position: "bottom"
                });
                skuInstances[imageNo] = new Choices("select#video_sku_id"+imageNo, {
                    allowHTML: true,
                    removeItemButton: true,
                    shouldSort: false,
                    position: "bottom"
                });
                totalImage++;
            }
            $('#previewVideoAccordion').removeClass('d-none');
            if(selectedThumbnail.length == 0){
                $('#previewVideoAccordion .product-sku table tbody').empty();
                $('#previewVideoAccordion').addClass('d-none');
            }
        }
        $(this).val('');
    });

    $(document).on('click', '.btn_remove_preview', function (event) {
        const type = $(this).data('type');
        if(type == 'image'){
            // selectedFiles.splice($(this).data('index'), 1);
            selectedFiles[$(this).data('index')] = null;
            $('#previewImageAccordion .alt-tag-input[data-index="'+$(this).data('index')+'"]').remove();
            $('#previewImageAccordion .is-default-input[data-index="'+$(this).data('index')+'"]').remove();
            $(this).parent().parent().parent().parent().remove();
            let remainImage = selectedFiles.filter(element => element !== null);
            if(remainImage.length == 0){
                $('#previewImageAccordion .product-sku table tbody').empty();
                $('#previewImageAccordion').addClass('d-none');
            }
        }
        else{
            selectedThumbnail[$(this).data('index')] = null;
            $('#previewVideoAccordion .alt-tag-input[data-index="'+$(this).data('index')+'"]').remove();
            $('#previewVideoAccordion .video-url-input[data-index="'+$(this).data('index')+'"]').remove();
            $(this).parent().parent().parent().parent().remove();
            let remainImage = selectedThumbnail.filter(element => element !== null);
            if(remainImage.length == 0){
                $('#previewVideoAccordion .product-sku table tbody').empty();
                $('#previewVideoAccordion').addClass('d-none');
            }
        }
    });

    $(document).on("submit", "form.image_form", function (event) {
        event.preventDefault();
        let formData = new FormData($('.image_form')[$(this).data('form')]);
        const formType = $(this).data('formtype');
        const formNo = $(this).data('form');
        formData.append('formType',formType);
        if(formType == 'image' && formNo == 0){
            let ImageCount = selectedFiles.filter(element => element !== null);
            if(ImageCount.length == 0){
                showError('Please select image');
                return false;
            }
            selectedFiles.forEach((file) => {
                formData.append('images[]', file);
            });
        }else if(formType == 'video' && formNo == 2){
            let ImageCount = selectedThumbnail.filter(element => element !== null);
            if(ImageCount.length == 0){
                showError('Please select thumbnail');
                return false;
            }
            selectedThumbnail.forEach((file) => {
                formData.append('images[]', file);
            });
        }
        $.ajax({
            method: 'post',
            url: $(this).attr('action'),
            data: formData,
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')
            },
            beforeSend: function () {
                $('.loader-wrapper').show();
                $('button[type="submit"]').text('Please wait..!').attr('disabled', 'disabled');
            },
            success: function (returnData) {
                if (returnData.success == "ok") {
                    removeValiationMessage();
                    showSuccess(returnData.message);
                    setTimeout(() => {
                        window.location.href = returnData.redirectTo;
                    }, 3000)
                } else {
                    if (typeof returnData.error != "undefined") {
                        showValiationMessage(returnData.error);
                    }
                    else {
                        if (typeof returnData.message != "undefined") {
                            showError(returnData.message);
                        }else{
                            showError('There was an unknown error that occurred.');
                        }
                    }
                }
            },
            error: function (xhr, textStatus, errorThrown) {
                const returnData = xhr.responseJSON;
                if (typeof returnData.errors != "undefined") {
                    showError(returnData.message);
                    showValiationMessage(returnData.errors);
                }
                else if (typeof returnData.message != "undefined") {
                    showError(returnData.message);
                } else {
                    showError('There was an unknown error that occurred');
                }
            },
            complete: function () {
                $(".loader-wrapper").fadeOut("slow", function () {
                    $(this).hide();
                });
                $('button[type="submit"]').text('Submit').removeAttr('disabled');
                setTimeout(() => {
                    removeValiationMessage();
                }, 5000);
            }
        });
        return false;
    });

    $(document).on('click','.btn_edit_media',function(e){
        const that = this;
        const url = $(this).data('url');
        editImageProductSelect.clearStore();
        editImageSkuSelect.removeActiveItems();
        editVideoProductSelect.clearStore();
        editVideoSkuSelect.removeActiveItems();
        $.ajax({
            url: url,
            async:false,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function () {
            },
            success: function (returnData) {
                if (returnData.success == "ok") {
                    var modal = '#editMediaPopup';
                    if(returnData.data.media_type == 'video'){
                        modal = '#editVideoPopup';
                    }

                    $('input[name="ID"]').val(returnData.data.id);

                    $(modal+' .image-box img').attr('src',returnData.data.image);
                    $(modal+' #alt_tag').val(returnData.data.alt_tag);
                    if(returnData.data.media_type == 'video'){
                        editVideoProductSelect.setChoices(returnData.data.productOption, "value", "label", true);
                        editVideoSkuSelect.setChoices(returnData.data.skuOption, "value", "label", true);
                        $(modal+' #video_url').val(returnData.data.video_url);
                    }else{
                        editImageProductSelect.setChoices(returnData.data.productOption, "value", "label", true);
                        editImageSkuSelect.setChoices(returnData.data.skuOption, "value", "label", true);
                        $("#table2[data-id='0'] tbody").html(returnData.data.table);
                    }
                    $(modal).modal('show');
                } else {
                    if (typeof returnData.message != "undefined") {
                        showError(returnData.message);
                    }else{
                        showError('There was an unknown error that occurred.');
                    }
                }
            },
            error: function (xhr, textStatus, errorThrown) {
                if (typeof xhr.responseJSON.message != "undefined") {
                    showError(xhr.responseJSON.message);
                }else{
                    showError('There was an unknown error that occurred.');
                }
            },
            complete: function () {
            }
        });
    });
});

function addNewImageRow(index,file,productCode=[]) {
    return new Promise((resolve, reject) => {
        let previewBlock = $('#previewBlock');

        let optionHTML = '<option value="">Choose Product</option>';
        productCode.forEach(element => {
            optionHTML +='<option value="'+element.value+'">'+element.label+'</option>';
        });
        let row = `
            <div class="row">
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-3 image-div gallery">
                    <div class="image-box">
                        <a href="${URL.createObjectURL(file)}" data-fancybox="preview-upload">
                            <img src="${URL.createObjectURL(file)}" />
                        </a>
                        <div class="image-action text-center">
                            <input type="text" placeholder="Enter alt tag" class="form-control mb-2 alt-tag-input" value="" name="alt_tag[]" data-index="${index}" />
                            <button type="button" class="btn btn-xs btn-danger btn_remove_preview" data-index="${index}" data-type="image">Remove</button>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-8 col-md-12 col-sm-12 mb-3">
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label class="form-label" for="image_product_id${index}">Product</label>
                            <select class="form-control product_id" id="image_product_id${index}" name="product_id[${index}][]" data-index="${index}" multiple="">
                                ${optionHTML}
                                </select>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label class="form-label" for="image_sku_id${index}">SKUs</label>
                            <select class="form-control sku_id" id="image_sku_id${index}" name="sku_id[${index}][]" data-index="${index}" multiple="">
                                <option value="">Choose SKUs</option>
                                </select>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="table-responsive product-sku" id="table1" data-id="${index}">
                            <table class="table table-bordered checkbox-td-width">
                                <thead>
                                    <tr>
                                        <th width="75%">SKU</th>
                                        <th class="text-center" width="20%">Is Default</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <hr />
        `;
        previewBlock.append(row);
        resolve(true);
    });
}

function addNewVideoRow(index,file,productCode=[]) {
    return new Promise((resolve, reject) => {
        let previewVideoBlock = $('#previewVideoBlock');

        let optionHTML = '<option value="">Choose Product</option>';
        productCode.forEach(element => {
            optionHTML +='<option value="'+element.value+'">'+element.label+'</option>';
        });
        let row = `
            <div class="row">
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-3 image-div gallery">
                    <div class="image-box">
                        <a href="${URL.createObjectURL(file)}" data-fancybox="preview-upload">
                            <img src="${URL.createObjectURL(file)}" />
                        </a>
                        <div class="image-action text-center">
                            <input type="text" placeholder="Enter alt tag" class="form-control mb-2 alt-tag-input" value="" name="alt_tag[]" data-index="${index}" />
                            <button type="button" class="btn btn-xs btn-danger btn_remove_preview" data-index="${index}" data-type="image">Remove</button>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-8 col-md-12 col-sm-12 mb-3">
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label class="form-label" for="video_url${index}">Video URL <span class="text-danger">*</span></label>
                            <input type="text" placeholder="Enter video url" class="form-control mb-2 video-url-input" value="" id="video_url${index}" name="video_url[]" data-index="${index}" />
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label class="form-label" for="video_product_id${index}">Product</label>
                            <select class="form-control product_id" id="video_product_id${index}" name="product_id[${index}][]" data-index="${index}" multiple="">
                                ${optionHTML}
                                </select>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label class="form-label" for="video_sku_id${index}">SKUs</label>
                            <select class="form-control sku_id" id="video_sku_id${index}" name="sku_id[${index}][]" data-index="${index}" multiple="">
                                <option value="">Choose SKUs</option>
                                </select>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </div>
            </div>
            <hr />
        `;
        previewVideoBlock.append(row);
        resolve(true);
    });
}

function get_product_code(url) {
    return new Promise((resolve, reject) => {
        $.ajax({
            url: url,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function () {
            },
            success: function (returnData) {
                if (returnData.success == "ok") {
                    resolve(returnData.data);
                } else {
                    if (typeof returnData.message != "undefined") {
                        showError(returnData.message);
                    }else{
                        showError('There was an unknown error that occurred.');
                    }
                }
            },
            error: function (xhr, textStatus, errorThrown) {
                if (typeof xhr.responseJSON.message != "undefined") {
                    showError(xhr.responseJSON.message);
                }else{
                    showError('There was an unknown error that occurred.');
                }
            },
            complete: function () {
            }
        });
    });
}
