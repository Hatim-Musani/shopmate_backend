$(document).ready(function () {
    let columns = [
        { data: 'order_no' },
        { data: 'refund_date' },
        { data: 'razorpay_refund_id' },
        { data:'razorpay_payment_id' },
        { data:'amount' },
        { data:'status' },
        // { data:'actions',searchable: false, sortable: false },
    ];
    if($("#common-datatable").length>0){
        $("#common-datatable").DataTable({
            serverSide:true,
            processing:true,
            dom:"<'row datatable-toolbar'<'col-md-6'l><'col-md-6'f>r><'table-responsive't><'row datatable-info'<'col-md-6' i><'col-md-6' p>>",
            language: {
                processing: '<div class="datatable-loader"><div class="loader"></div></div>'
            },
            ajax:{
                url: $("#common-datatable").data('url'),
                method:"post",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')
                }
            },
            columns: columns,
            order: [[0, 'desc']],
            drawCallback: function(settings) {
                $('[data-bs-toggle="tooltip"]').each(function() {
                    new bootstrap.Tooltip(this);
                });
            }
        });
    }

    if ($('select.orderNoSelect').length > 0) {
        $('select.orderNoSelect').select2({
            placeholder: 'Enter order number',
            minimumInputLength: 4,
            ajax: {
                url: $('select.orderNoSelect').data('list-url'), // Replace with your API endpoint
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
            var selectedOrder = $(this).val();
            $('.product-section').addClass('d-none');
            if (selectedOrder) {
                $.ajax({
                    url: $(this).data('details-url'), // Replace with your API endpoint
                    method: 'GET',
                    data: { id: selectedOrder },
                    dataType: 'json',
                    success: function (response) {
                        if (response.success == 'ok') {
                            $('#product-details').html(response.data);
                            $('.product-section').removeClass('d-none');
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

    $(document).on('click','.view_order',function(e){
        var selectedOrder = $('select.orderNoSelect').val();
        if(selectedOrder){
            var url = $(this).data('url') + '/' + selectedOrder;
            var type = $(this).data('type');
            if(type){
                url = url + '/' + type;
            }
            window.open(url, '_blank');
        }else{
            showError('Please select order first.')
        }
    });

    $(document).on('change', '#is_full_refund, #is_full_cancel', function () {
        const isChecked = $(this).is(':checked');
        $('input[type="radio"]').prop('checked', false).prop('disabled', isChecked);
    });

    $(document).on("submit", "form.cancellation_form", function (event) {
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
                    $('#orderCalculation').modal('hide');
                    $('.attention').addClass('d-none');
                    $('.summary_table').addClass('d-none');
                    if(returnData.data && Object.keys(returnData.data).length > 0){
                        if(returnData.data.old_summary != undefined){
                            updateSummary('.old_summary', returnData.data.old_summary);
                            updateSummary('.new_summary', returnData.data.new_summary);
                            $('.summary_table').removeClass('d-none');
                        }
                        if(returnData.data.attention && Object.keys(returnData.data).length > 0){
                            var ul_html='';
                            console.log(returnData.data.attention);
                            $.each(returnData.data.attention, function (idx, topic) {
                                ul_html += '<li class="text-danger">'+(idx+1)+'.&nbsp;'+topic+'</li>'
                            });
                            $('.attention ul').html(ul_html);
                            $('.attention').removeClass('d-none');
                        }
                        $('#orderCalculation').modal('show');
                    }else{
                        showSuccess(returnData.message);
                        if (returnData.redirectTo != '') {
                            setTimeout(() => {
                                window.location.href = returnData.redirectTo;
                            }, 3000);
                        } else {
                            setTimeout(function () {
                                window.location.href = $('.cancel_button').attr('href')
                            }, 2000);
                        }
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

    $(document).on('change', '#is_tnc', function () {
        const isChecked = $(this).is(':checked');
        if(isChecked){
            $('#is_tnc_accept').val('1');
        }else{
            $('#is_tnc_accept').val('0');
        }
    });
    $(document).on('click', '#accept_tnc', function () {
        var isChecked = $('#is_tnc_accept').val();
        if(isChecked == 1){
            $('form.cancellation_form').submit();
        }else{
            showError('Please check checkbox to continue.')
        }
    });
});
function updateSummary(selector, summary) {
    $.each(summary, function (key, value) {
        $(`${selector} .${key}`).html(value);
    });
}
