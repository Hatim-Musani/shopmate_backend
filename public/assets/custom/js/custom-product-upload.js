$(document).ready(async function () {
    $(document).on("submit", "form.upload_form", function (event) {
        $('#errorBlock table tbody').html('');
        $('#errorBlock').addClass('d-none');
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
                    if(returnData.redirectTo != ''){
                        setTimeout(() => {
                            window.location.href = returnData.redirectTo;
                        }, 3000);
                    }else{
                        setTimeout(function () {
                            window.location.href = $('.cancel_button').attr('href')
                        }, 3000);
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
                    if(returnData.redirectTo != ''){
                        showErrorTable(returnData.errors);
                        downloadFile(returnData.redirectTo.link,returnData.redirectTo.name);
                    }else{
                        showValiationMessage(returnData.errors);
                    }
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
});
function showErrorTable(data){
    $html = '';
    $.each(data, function (sheetIdx, sheet) {
        if((Array.isArray(sheet) && sheet.length > 0) || (typeof sheet === "object" && Object.keys(sheet).length > 0)){
            var sheetName = '';
            if(sheetIdx == 'sheet0'){
                sheetName = 'Main Product';
            }else if(sheetIdx == 'sheet1'){
                sheetName = 'Varient';
            }else if(sheetIdx == 'sheet2'){
                sheetName = 'Media';
            }
            $html += '<tr><th class="bg-info text-white" colspan=2>Sheet Name :- '+(sheetName)+'</th></tr>';
            $.each(sheet, function (rowIdx, row) {
                $html += '<tr><th class="bg-danger text-white" colspan=2>Row '+(rowIdx)+'</th></tr>';
                $.each(row, function (cellIdx, cell) {
                    var alpha = (parseInt(cellIdx) + 9).toString(36).toUpperCase();
                    var cellName = 'Cell '+alpha;
                    $html += '<tr><th>'+cellName+'</th><td>'+cell+'</td><tr>';
                });
            });
        }
    });

    $('#errorBlock table tbody').html($html);
    $('#errorBlock').removeClass('d-none');
}

function downloadFile(uri, name,delete_link)
{
    return new Promise((resolve, reject) => {
        var link = document.createElement("a");
        link.setAttribute('download', name);
        link.href = uri;
        document.body.appendChild(link);
        link.click();
        link.remove();
    });
}
