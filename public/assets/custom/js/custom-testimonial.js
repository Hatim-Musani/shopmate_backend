$(document).ready(function () {
    let columns = [
        { data: 'image_url' },
        { data: 'customer_name' },
        { data: 'review_date' },
        { data: 'rating' },
        { data:'is_active' },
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
            order: [[2, 'desc']],
            drawCallback: function(settings) {
                $('[data-bs-toggle="tooltip"]').each(function() {
                    new bootstrap.Tooltip(this);
                });
            }
        });
    }

    if ($('input.review_date').length > 0) {
        var review_date = flatpickr("input.review_date", {
            dateFormat: "d-m-Y",
            maxDate: new Date()
        });
    }
});
