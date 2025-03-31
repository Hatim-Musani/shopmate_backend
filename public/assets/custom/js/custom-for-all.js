function get_updated_datatable() {
    $(".dataTable").DataTable().ajax.reload();
}

function showSuccess($message) {
    $.notify(
        '<div class="message-notify"><div class="message-icon"><i class="fa-regular fa-bell fa-fw"></i></div>' + $message + '</div>',
        {
            type: "success",
            allow_dismiss: true,
            delay: 3000,
            showProgressbar: true,
            timer: 300,
            animate: {
                enter: "animated fadeInDown",
                exit: "animated fadeOutUp",
            },
        }
    );
}

function showError($message) {
    $.notify(
        '<div class="message-notify"><div class="message-icon"><i class="fa-solid fa-triangle-exclamation fa-fw"></i></div>' + $message + '</div>',
        {
            type: "danger",
            newest_on_top: false,
            mouse_over: false,
            allow_dismiss: true,
            delay: 3000,
            showProgressbar: true,
            timer: 300,
            animate: {
                enter: "animated fadeInDown",
                exit: "animated fadeOutUp",
            },
        }
    );
}

$(document).ready(function () {
    if ($('[data-bs-toggle="tooltip"]').length > 0) {
        $('[data-bs-toggle="tooltip"]').each(function () {
            new bootstrap.Tooltip(this);
        });
    }
    if ($('select.select2').length > 0) {
        $("select.select2").select2();
    }

    if ($('input.datePicker').length > 0) {
        flatpickr("input.datePicker", {
            dateFormat: "d-m-Y",
            maxDate: new Date(),
        });
    }

    if ($('.editor').length > 0) {
        tinymce.init({
            selector: 'textarea.editor',
            height: 350,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | ' +
                'bold italic backcolor | alignleft aligncenter ' +
                'alignright alignjustify | bullist numlist outdent indent | ' +
                'code removeformat',
            content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }'
        });
    }

    if ($('select.pincodeSelect').length > 0) {
        $('select.pincodeSelect').select2({
            placeholder: 'Search pincode',
            minimumInputLength: 4, // Minimum characters required before search
            ajax: {
                url: $('select.pincodeSelect').data('list-url'), // Replace with your API endpoint
                dataType: 'json',
                allowClear: true,
                delay: 250, // Delay in milliseconds to throttle requests
                data: function (params) {
                    return {
                        search: params.term // Search term from the input
                    };
                },
                processResults: function (data) {
                    // Map the data into the format expected by Select2
                    return {
                        results: data.data.map(item => ({
                            id: item.id,
                            text: item.text
                        }))
                    };
                },
                cache: true
            }
        }).change(function (e) {
            e.preventDefault();
            var selectedPincode = $(this).val(); // Get selected pincode
            if (selectedPincode) {
                $.ajax({
                    url: $(this).data('details-url'), // Replace with your API endpoint
                    method: 'GET',
                    data: { id: selectedPincode },
                    dataType: 'json',
                    success: function (response) {
                        if (response.success == 'ok') {
                            $('select.stateSelect').html(`<option value="${response.data.state_id}">${response.data.state_name}</option>`);
                            $('select.citySelect').html(`<option value="${response.data.city_id}">${response.data.city_name}</option>`);
                        } else {
                            showError(response.message);
                        }
                    },
                    error: function (xhr, textStatus, errorThrown) {
                        showError(xhr.responseJSON.message);
                    }
                });
            }
        });
    }

    $('.show-hide span').on('click', function () {
        const parent  = $(this).parent().parent();
        const input = $(parent).children('input');
        if ($(this).hasClass('show')) {
            $(input).attr('type', 'text');
            $(this).removeClass('show');
        } else {
            $(input).attr('type', 'password');
            $(this).addClass('show');
        }
    });

    $(document).on("submit", "form.default_form", function (event) {
        var formData = new FormData($(this)[0]);
        $.ajax({
            method: 'post',
            url: $(this).attr('action'),
            data: formData,
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $('.loader-wrapper').show();
                $('button[type="submit"]').text('Please wait..!').attr('disabled', 'disabled');
            },
            success: function (returnData) {
                if (returnData.success == "ok") {
                    removeValiationMessage();
                    showSuccess(returnData.message);
                    if (returnData.redirectTo != '') {
                        if(returnData.redirectTo == 'refreshTable'){
                            $(returnData.data).modal('hide');
                            get_updated_datatable();
                        }else{
                            setTimeout(() => {
                                window.location.href = returnData.redirectTo;
                            }, 3000);
                        }
                    } else {
                        setTimeout(function () {
                            window.location.href = $('.cancel_button').attr('href')
                        }, 2000);
                    }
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

    $(document).on("click", ".btn_delete", function (event) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#43B9B2',
            cancelButtonColor: '#C42A02',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: $(this).data('url'),
                    async:false,
                    cache: false,
                    contentType: false,
                    processData: false,
                    beforeSend: function () {
                    },
                    success: function (returnData) {
                        if (returnData.success == "ok") {
                            showSuccess(returnData.message);
                            if (typeof returnData.redirectTo != "undefined" && returnData.redirectTo != '') {
                                setTimeout(() => {
                                    window.location.href = returnData.redirectTo;
                                }, 3000);
                            } else {
                                get_updated_datatable();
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
            }
        })
    });

    $(document).on("change", ".status_switch", function (event) {
        var isChecked = $(this).is(':checked');
        var nextStatus = isChecked?'active':'deactive';
        const isSuspend = $(this).data('suspend');
        if(isSuspend == 1){
            nextStatus = isChecked?'suspend':'unsuspend';
        }
        const isVisibility = $(this).data('visibility');
        if(isVisibility == 1){
            nextStatus = isChecked?'show':'hide ';
        }
        $(this).prop('checked',!isChecked);
        const that = this;
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#43B9B2',
            cancelButtonColor: '#C42A02',
            confirmButtonText: 'Yes, '+nextStatus+' it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: $(this).data('url'),
                    async:false,
                    cache: false,
                    contentType: false,
                    processData: false,
                    beforeSend: function () {
                    },
                    success: function (returnData) {
                        if (returnData.success == "ok") {
                            $(that).prop('checked',isChecked);
                            showSuccess(returnData.message);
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
});


function removeValiationMessage() {
    $('form input, form textarea, form select').removeClass('is-invalid');
    $('form select').parents(".choices").removeClass('is-invalid');
}

function showValiationMessage($error) {
    removeValiationMessage();
    $.each($error, function (idx, topic) {
        $('#' + idx).addClass('is-invalid');
        $('#' + idx).parents(".choices").addClass('is-invalid');
        $('#' + idx).closest('.form-group').find('.invalid-feedback').text(topic);
    });
}
