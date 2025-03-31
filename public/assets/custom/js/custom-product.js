$(document).ready(async function () {
    let columns = [
        { data: 'code' },
        { data: 'name' },
        { data: 'default_price' },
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

    let categoryTree;
    let categoryData;
    let url;
    if($(".category-tree-container").length>0){
        url = $(".category-tree-container").data('url');
        categoryData = await get_category_data(url);
        categoryTree = initTree(categoryData.record,categoryData.selected);
    }
});

function get_category_data(url,isLoader=true) {
    return new Promise((resolve, reject) => {
        $.ajax({
            method: 'get',
            url: url,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function () {
                if(isLoader){
                    $('.loader-wrapper').show();
                }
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
                if(isLoader){
                    $(".loader-wrapper").fadeOut("slow", function () {
                        $(this).hide();
                    });
                }
            }
        });
    });
}

function initTree(categoryData,selected){
    if(categoryData.length>0){
        return new Tree(".category-tree-container", {
            data: [{ id: "-1", text: "Root", children: categoryData }],
            closeDepth: 4,
            loaded: function () {
                if(selected.length>0){
                    this.values = selected;
                }
            // console.log(this.selectedNodes);
            // console.log(this.values);
            },
            onChange: function () {
                $('input#category_id').val(this.values);
                // console.log(this.values);
            },
        });
    }
    return false;
}
