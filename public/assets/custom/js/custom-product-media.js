$(document).ready(async function () {
    $(document).on('click','.add-popup-btn',function(e){
        const tab = $('#media-tab .nav-link.active').attr('id');
        if(tab == 'bottom-video-tab'){
            $('#addVideoPopup').modal('show');
        }else{
            $('#addImagesPopup').modal('show');
        }
    });

    let selectedFiles = [];
    let selectedThumbnail = [];

    $(document).on('change', '#product_images', function (event) {
        $(this).attr('title', '');
        let files = event.target.files;

        for (let i = 0; i < files.length; i++) {
            selectedFiles.push(files[i]);
        }
        $(this).val(null);
        const totalRow = $('#previewImageAccordion .product-sku[data-id='+$(this).data('id')+'] tbody tr').length;
        if(totalRow == 0){
            $('#previewImageAccordion .add-sku-row[data-form='+$(this).data('form')+']').click();
        }
        renderTable(selectedFiles);
    });

    $(document).on('change', '#video_thumbnail', function (event) {
        $(this).attr('title', '');
        let files = event.target.files;

        for (let i = 0; i < files.length; i++) {
            selectedThumbnail.push(files[i]);
        }
        $(this).val(null);
        const totalRow = $('#previewVideoAccordion .product-sku[data-id='+$(this).data('id')+'] tbody tr').length;
        if(totalRow == 0){
            $('#previewVideoAccordion .add-sku-row[data-form='+$(this).data('form')+']').click();
        }
        renderVideoTable(selectedThumbnail);
    });

    $(document).on('click', '.btn_remove_preview', function (event) {
        const type = $(this).data('type');
        if(type == 'image'){
            selectedFiles.splice($(this).data('index'), 1);
            $('#previewImageAccordion .alt-tag-input[data-index="'+$(this).data('index')+'"]').remove();
            $('#previewImageAccordion .is-default-input[data-index="'+$(this).data('index')+'"]').remove();
            // $(this).parent().parent().parent().remove();
            renderTable(selectedFiles);
        }
        else{
            selectedThumbnail.splice($(this).data('index'), 1);
            $('#previewVideoAccordion .alt-tag-input[data-index="'+$(this).data('index')+'"]').remove();
            $('#previewVideoAccordion .video-url-input[data-index="'+$(this).data('index')+'"]').remove();
            // $(this).parent().parent().parent().remove();
            renderVideoTable(selectedThumbnail);
        }
    });

    $(document).on("submit", "form.image_form", function (event) {
        event.preventDefault();
        let formData = new FormData($('.image_form')[$(this).data('form')]);
        const formType = $(this).data('formtype');
        formData.append('formType',formType);
        if(formType == 'image'){
            selectedFiles.forEach((file) => {
                formData.append('images[]', file);
            });
        }else{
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

    $(document).on('click','.add-sku-row',function(e){
        e.preventDefault();
        const that = this;
        const buttonText=$(that).html();
        const url = $(this).data('url');
        const form_no = $(this).data('form');
        const form = $('.image_form')[form_no];
        const form_type = $(form).data('formtype');
        var formData = new FormData($('.image_form')[form_no]);
        formData.append('isEdit',$(that).data('isedit'));
        formData.append('formType',form_type);
        $.ajax({
            method: 'post',
            url: url,
            data: formData,
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $(that).text('Please wait..!').attr('disabled', 'disabled');
            },
            success: function (returnData) {
                if (returnData.success == "ok") {
                    // showSuccess(returnData.message);
                    $('.product-sku[data-id='+form_no+'] tbody').append(returnData.data);
                    $('.product-sku[data-id='+form_no+'] tbody select.select2').select2();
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
                $(that).html(buttonText).removeAttr('disabled');
            }
        });
    });

    $(document).on('click','.delete-sku-row',function(e){
        const form = $(this).closest('form');
        const row = $(this).data('id');
        const totalRow = $('.product-sku[data-id='+$(form).data('form')+'] tbody tr').length;
        if(totalRow>1){
            $(this).parent().parent().remove();
        }else{
            showError('You can not remove all sku.');
        }
    });

    $(document).on('change','.sku_select',function(e){
        e.preventDefault();
        const url = $(this).data('url');
        var formData = new FormData();
        const requestedRow = $(this).data('id');
        formData.append('requestedSku',$(this).val());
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
            success: function (returnData) {
                if (returnData.success == "ok") {
                    $(`.sku_details[data-id="${requestedRow}"]`).html(returnData.data);
                    // $(`#attribute_id${requestedRow}_${requestedIndex}`).html(returnData.data.main);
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

    $(document).on('click','.btn_edit_media',function(e){
        const that = this;
        const url = $(this).data('url');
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
                    var model = '#editMediaPopup';
                    if(returnData.data.media_type == 'video'){
                        model = '#editVideoPopup';
                    }

                    $(model+' .image-box img').attr('src',returnData.data.image);
                    $(model+' #alt_tag').val(returnData.data.alt_tag);
                    if(returnData.data.media_type == 'video'){
                        $(model+' #video_url').val(returnData.data.video_url);
                    }
                    $(model+' .product-sku tbody').html(returnData.data.table);
                    $(model+' .product-sku tbody select.select2').select2();
                    $(model).modal('show');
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

function renderTable(selectedFiles) {
    let previewBlock = $('#previewBlock');
    let oldInputValue = [];
    let oldSwitchValue = [];
    $('#previewImageAccordion .alt-tag-input').each(function() {
        oldInputValue.push($(this).val());
    });
    $('#previewImageAccordion .is-default-input').each(function() {
        oldSwitchValue.push($(this).is(":checked"));
    });
    previewBlock.empty();

    selectedFiles.forEach((file, index) => {
        let value = oldInputValue!= undefined && oldInputValue[index] != undefined?oldInputValue[index]:'';
        let isChecked = oldSwitchValue!= undefined && oldSwitchValue[index] != undefined?(oldSwitchValue[index]?'checked':''):'';
        let row = `
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-3 image-div">
                <div class="image-box">
                    <a href="${URL.createObjectURL(file)}" data-fancybox="preview-upload">
                        <img src="${URL.createObjectURL(file)}" />
                    </a>
                    <div class="image-action text-center">
                        <input type="text" placeholder="Enter alt tag" class="form-control mb-2 alt-tag-input" value="${value}" name="alt_tag[]" data-index="${index}" />
                        <div class="is-default-box">
                            <label class="form-label mb-0">Is Default</label>
                            <div class="custom-switch  icon-state switch-outline">
                                <label class="switch mb-0">
                                    <input type="checkbox" class="is-default-input" name="is_default[${index}][]" id="is_default${index}" data-index="${index}" value="1" ${isChecked} ><span class="switch-state bg-success"></span>
                                </label>
                            </div>
                        </div>
                        <button type="button" class="btn btn-xs btn-danger btn_remove_preview" data-index="${index}" data-type="image">Remove</button>
                    </div>
                </div>
            </div>
        `;
        previewBlock.append(row);
    });
    $('#previewImageAccordion').removeClass('d-none');
    if(selectedFiles == 0){
        $('#previewImageAccordion .product-sku table tbody').empty();
        $('#previewImageAccordion').addClass('d-none');
    }
}

function renderVideoTable(selectedFiles) {
    let previewVideoBlock = $('#previewVideoBlock');
    let oldAltInput = [];
    let oldVideoInput = [];
    $('#previewVideoBlock .alt-tag-input').each(function() {
        oldAltInput.push($(this).val());
    });
    $('#previewVideoBlock .video-url-input').each(function() {
        oldVideoInput.push($(this).val());
    });
    previewVideoBlock.empty();

    selectedFiles.forEach((file, index) => {
        let altValue = oldAltInput!= undefined && oldAltInput[index] != undefined?oldAltInput[index]:'';
        let urlValue = oldVideoInput!= undefined && oldVideoInput[index] != undefined?oldVideoInput[index]:'';
        let row = `
            <div class="col-md-12 mb-3">
                <div class="row">
                    <div class="col-xl-2 col-lg-3 col-md-12 image-div">
                        <div class="image-box mb-1">
                            <a href="${URL.createObjectURL(file)}" data-fancybox="video-upload">
                                <img src="${URL.createObjectURL(file)}" />
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-10 col-lg-9 col-md-12 image-div">
                        <label class="form-label mb-1" for="video_url">Video URL <span class="text-danger">*</span></label>
                        <input type="text" placeholder="Enter video url" class="form-control mb-2 video-url-input" value="${urlValue}" name="video_url[]" data-index="${index}" />
                        <label class="form-label mb-1" for="video_url">Alt tag</label>
                        <input type="text" placeholder="Enter alt tag" class="form-control mb-2 alt-tag-input" value="${altValue}" name="alt_tag[]" data-index="${index}" />
                        <button type="button" class="btn btn-xs btn-danger btn_remove_preview" data-index="${index}" data-type="video">Remove</button>
                    </div>
                </div>
            </div>
        `;
        previewVideoBlock.append(row);
    });
    $('#previewVideoAccordion').removeClass('d-none');
    if(selectedFiles == 0){
        $('$previewVideoAccordion .product-sku table tbody').empty();
        $('#previewVideoAccordion').addClass('d-none');
    }
}
