
function loadPage(url, data = null) {
    $.ajax({
        url: url,
        type: 'GET',
        data: data || getFilteredFormData('form'),
        success: function (response) {
            $('#data-table').html(response.table);
            if (data) {
                $('#totalData').text(response.total);
            }
            $('#pagination').html(response.pagination);
        },
        error: function (xhr) {
            console.error(xhr.responseText);
        }
    });
}