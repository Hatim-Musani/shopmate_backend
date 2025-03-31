$(document).ready(async function () {
    var brandSelect, modelSelect;
    if($("select#brand_id").length>0){
        brandSelect = new Choices("select#brand_id", {
            allowHTML: true,
            removeItemButton: true,
            shouldSort: false,
            position: "bottom"
        });
    }

    if($("select#model_id").length>0){
        modelSelect = new Choices("select#model_id", {
            allowHTML: true,
            removeItemButton: true,
            shouldSort: false,
            position: "bottom"
        });
    }

    $(document).on('change','select#brand_id',function(e){
        e.preventDefault();
        const url = $(this).data('url');
        var formData = new FormData();
        formData.append('pid',$('input#ID').val());
        formData.append('brand_id',$(this).val());
        formData.append('model_id',$('select#model_id').val());
        modelSelect.clearStore();
        modelSelect.removeActiveItems();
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
                $('.loader-wrapper').show();
            },
            success: function (returnData) {
                if (returnData.success == "ok") {
                    modelSelect.setChoices(returnData.data, "value", "label", true);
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
                $(".loader-wrapper").fadeOut("slow", function () {
                    $(this).hide();
                });
            }
        });
    });

    $(document).on('click','.btn-set-default',function(e){
        const that = this;
        const type = $(this).data('type');
        Swal.fire({
            title: 'Are you sure?',
            text: "Note:- You can set maximum one "+type+" as default.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#43B9B2',
            cancelButtonColor: '#C42A02',
            confirmButtonText: 'Yes, set it as default!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: $(that).data('url'),
                    async:false,
                    cache: false,
                    contentType: false,
                    processData: false,
                    beforeSend: function () {
                    },
                    success: function (returnData) {
                        if (returnData.success == "ok") {
                            showSuccess(returnData.message);
                            setTimeout(() => {
                                window.location.href = returnData.redirectTo;
                            }, 3000);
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
            }
        })
    });

    $(document).on('click','.add-new-line',function(e){
        e.preventDefault();
        const that = this;
        const buttonText=$(that).html();
        const url = $(this).data('url');
        var formData = new FormData($('.default_form')[0]);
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
                    showSuccess(returnData.message);
                    $('#itemCount').val(returnData.data.itemCount);
                    $('#productAttributeAccordion').append(returnData.data.html);
                    $("select.select2").select2();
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

    $(document).on('click','.add-item-row',function(e){
        e.preventDefault();
        const that = this;
        const buttonText=$(that).html();
        const url = $(this).data('url');
        var formData = new FormData($('.default_form')[$(this).data('form')]);
        formData.append('requestedRow',$(this).data('id'));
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
                    $('.product-attribute[data-id="'+returnData.data.rowCount+'"] tbody').append(returnData.data.html);
                    $('.product-attribute[data-id="'+returnData.data.rowCount+'"] tbody select.select2').select2();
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

    $(document).on('click','.delete-item-row',function(e){
        const row = $(this).data('id');
        const index = $(this).data('index');
        const totalRow = $('.product-attribute[data-id="'+row+'"] tbody tr').length;
        if(totalRow>1){
            $(this).parent().parent().remove();
        }else{
            showError('You can not remove all attribute.');
        }
    });

    $(document).on('click','.delete-line',function(e){
        const that = this;
        Swal.fire({
            title: 'Are you sure?',
            text: "You can not recover this after delete.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#43B9B2',
            cancelButtonColor: '#C42A02',
            confirmButtonText: 'Yes, remove it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $(that).parent().remove();
            }
        })
    });

    $(document).on('change','.attribute',function(e){
        e.preventDefault();
        const url = $(this).data('url');
        var formData = new FormData();
        const requestedRow = $(this).data('id');
        const requestedIndex = $(this).data('index');
        formData.append('requestedAttr',$(this).val());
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
                    $(`#attribute_value_id${requestedRow}_${requestedIndex}`).html(returnData.data.values);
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

    $(document).on('keyup','.sku_code_input',function(e){
        e.preventDefault();
        var val = $(this).val();
        if(val == ''){
            val = 'N/A';
        }
        const row = $(this).data('id');
        $(`.accordion-item[data-id="${row}"] .accordion-button .sku_code`).text(val);
    });

    $(document).on('click','.btn-single-attribute',function(e){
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
                    $('.editAttributePopup .product-attribute tbody').html(returnData.data);
                    $('.editAttributePopup .product-attribute tbody select.select2').select2();
                    $('.editAttributePopup').modal('show');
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
