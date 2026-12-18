
$(document).on('click', '.ajax-option', function (e) {
    e.preventDefault();

    const link = $(this);
    const url = link.attr('href');
    const type = link.data('type');
    const videoId = link.data('video-id');

    $.ajax({
        url: url,
        type: 'POST',
        dataType: 'json',

        success: function (response) {
            if (!response.success) {
                return;
            }
            
            // Determine the new action and label
            let action;
            let icon;
            let label;

            if (type === 'queue') {
                action = response.isQueued ? 'remove-queue' : 'queue';
                icon = response.isQueued ? 'fa-solid' : 'fa-regular';
                label = response.isQueued ? 'Remove from queue' : 'Add to queue';
                icon += ' fa-square-plus';
            } else {
                action = response.isBookmarked ? 'remove-bookmark' : 'bookmark';
                icon = response.isBookmarked ? 'fa-solid' : 'fa-regular';
                label = response.isBookmarked
                    ? 'Remove from Watch Later'
                    : 'Add to Watch Later';
                icon += ' fa-bookmark';
            }

            // Update the link URL
            const nextUrl = new URL(url, window.location.href);
            const pathSegments = nextUrl.pathname.split('/');
            pathSegments[pathSegments.length - 1] = action;
            nextUrl.pathname = pathSegments.join('/');
            link.attr('href', nextUrl.pathname + nextUrl.search + nextUrl.hash);
            link.html('<i class="' + icon + '"></i> ' + label);

            // Remove the video from the Watch Later list
            if (type === 'bookmark' && !response.isBookmarked) {
                const bookmarkItem = $('.bookmark-item[data-video-id="' + videoId + '"]');

                if (bookmarkItem.length) {
                    bookmarkItem.fadeOut(200, function () {
                        $(this).remove();
                    });
                }
            }

            console.log(response.message);
        },

        error: function (xhr) {
            console.error(xhr.responseText);
            alert('Something went wrong. Please try again.');
        }
    });
});
