$(document).ready(function () {
    let columns = [
        { data: 'title' },
        { data: 'time_duration' },
        { data: 'code' },
        { data: 'discount' },
        { data:'is_public' },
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

    var startDatePicker,endDatePicker;

    if ($('input.startDate').length > 0) {
        startDatePicker = flatpickr("input.startDate", {
            dateFormat: "d-m-Y",
            minDate: new Date(),
            onChange: function (selectedDates) {
                if (selectedDates.length > 0) {
                    const selectedDate = selectedDates[0];
                    if (endDatePicker && endDatePicker.selectedDates.length > 0) {
                        const endDate = endDatePicker.selectedDates[0];
                        if (selectedDate >= endDate) {
                            startDatePicker.clear();
                            showError("Start date must be before the end date.");
                            return;
                        }
                    }
                    endDatePicker.set('minDate', selectedDate);
                }
            },
        });
    }

    if ($('input.endDate').length > 0) {
        endDatePicker = flatpickr("input.endDate", {
            dateFormat: "d-m-Y",
            minDate: new Date(),
            onChange: function (selectedDates) {
                if (selectedDates.length > 0) {
                    const selectedDate = selectedDates[0];
                    if (startDatePicker && startDatePicker.selectedDates.length > 0) {
                        const startDate = startDatePicker.selectedDates[0];
                        if (selectedDate <= startDate) {
                            endDatePicker.clear();
                            showError("End date must be after the start date.");
                            return;
                        }
                    }
                    startDatePicker.set('maxDate', selectedDate);
                }
            },
        });
    }

    $(document).on('change','#is_limited_time',function(){
        if($(this).is(':checked')){
            $('.offer_date').removeClass('d-none');
        }else{
            $('.offer_date').addClass('d-none');
        }
    });
});
