$(document).ready(function () {
    let columns = [
        { data:'display_order' },
        { data: 'image_url' },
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
            order: [[0, 'asc']],
            drawCallback: function(settings) {
                $('[data-bs-toggle="tooltip"]').each(function() {
                    new bootstrap.Tooltip(this);
                });
            }
        });
    }

    if ($('input.scheduled_date').length > 0) {
        flatpickr("input.scheduled_date", {
            enableTime: true,
            dateFormat: "d-m-Y h:i K",
            minDate: new Date(),
            onChange: function (selectedDates) {
            },
        });
    }

    $(document).on('change','#is_scheduled',function(){
        if($(this).is(':checked')){
            $('.scheduled-date').removeClass('d-none');
        }else{
            $('.scheduled-date').addClass('d-none');
        }
    });
});
