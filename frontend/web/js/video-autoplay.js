const videoPlayer = document.getElementById('videoPlayer');

if (videoPlayer) {
    videoPlayer.addEventListener('ended', function() {
        const nextUrl = videoPlayer.dataset.nextUrl;

        if (!nextUrl) {
            return;
        }

        fetch(nextUrl, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Unable to find the next queued video.');
            }

            return response.json();
        })
        .then(data => {
            if (data.url) {
                window.location.href = data.url;
            }
        })
    });
}