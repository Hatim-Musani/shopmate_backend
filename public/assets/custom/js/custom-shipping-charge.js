$(document).ready(function () {
    let columns = [
        { data: 'state_name' },
        { data: 'pincode' },
        { data: 'charges' },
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

    if ($('select.pincodeSelect').length > 0) {
        $('select.pincodeSelect').select2({
            placeholder: 'Search pincode',
            minimumInputLength: 6, // Minimum characters required before search
            maximumInputLength: 6,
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
        });
    }
});
