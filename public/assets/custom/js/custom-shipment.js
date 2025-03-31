$(document).ready(function () {
    let columns = [
        { data: 'order_no' },
        { data: 'shipment_date' },
        { data: 'airwaybill_no' },
        { data:'courier' },
        { data:'latest_status' },
        { data:'actions',searchable: false, sortable: false },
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
            order: [[1, 'desc']],
            drawCallback: function(settings) {
                $('[data-bs-toggle="tooltip"]').each(function() {
                    new bootstrap.Tooltip(this);
                });
            }
        });
    }

    $(document).on("click", ".cancel_pickup", function (event) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#43B9B2',
            cancelButtonColor: '#C42A02',
            confirmButtonText: 'Yes, cancel it!'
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
});
