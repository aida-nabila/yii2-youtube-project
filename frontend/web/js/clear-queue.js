$(document).on('click', '.clear-queue', function (e){
    e.preventDefault();

    const url = $(this).attr('href');

    $.ajax({
        url: url,
        type: 'POST',
        dataType: 'json',
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },

        success: function (response) {
            if (response.success) {
                $('.clear-queue').closest('.card').remove();
            }
        },

        error: function (xhr) {
            console.error(xhr.responseText);
            alert('Failed to clear the queue. Please try again.');
        }
    });
})