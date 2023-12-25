document.addEventListener("DOMContentLoaded", function () {
    let videoScreen = document.querySelector('.video-screen');
    if (!videoScreen) {
        console.error('Video Screen element not found ! , You can\'t log player events');
        return;
    }
    let elements = [
        // Video Js
        '.vjs-big-play-button.vjs-big-play-button',
        // Kavimo
        '.kavimo_vis_embed.kavimo_vis_big_playbutton'
    ];
    const enrollmentId = videoScreen.dataset.enrollmentId;
    const productItemId = videoScreen.dataset.productItemId;
    const csrfToken = document.querySelector('input[name="_token"]');
    let prefixDomain = videoScreen.dataset.prefixDomain;
    if (!prefixDomain.includes('/api/')) {
        prefixDomain = prefixDomain + '/api/';
    }

    async function sendRequest() {
        const response = await fetch(prefixDomain + `v1/lms/enrollment/${enrollmentId}/signal/${productItemId}`, {
            method: "put",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": csrfToken.value,
            },
            body: JSON.stringify({
                'signal': 'played'
            }),
        });
        return response.json();
    }

    function addClickEventToPlayerElements() {
        elements.forEach(element => {
            const selectedElement = document.querySelector(element);
            if (selectedElement) {
                selectedElement.addEventListener('click', sendRequest);
            }
        });
    }

    addClickEventToPlayerElements();
});
