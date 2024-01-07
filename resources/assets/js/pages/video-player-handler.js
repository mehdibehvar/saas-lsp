document.addEventListener("DOMContentLoaded", function () {
    window.initializePlayerHandler = function (videoScreenSelector) {
        let videoScreen = document.querySelector(videoScreenSelector);
        if (!videoScreen) {
            console.error('Video Screen element not found! You can\'t log player events');
            return;
        }
        const enrollmentId = videoScreen.dataset.enrollmentId;
        const productItemId = videoScreen.dataset.productItemId;
        const csrfToken = document.querySelector('input[name="_token"]');
        let prefixDomain = videoScreen.dataset.prefixDomain;
        if (!prefixDomain.includes('/api/')) {
            prefixDomain = prefixDomain + '/api/';
        }

        const elements = [
            // Video Js
            '.vjs-big-play-button.vjs-big-play-button',
            // Kavimo
            '.kavimo_vis_embed.kavimo_vis_big_playbutton',
            // Arvan
            '.arvancloud.vjs-big-play-button'
        ];

        const isElementLoaded = async selector => {
            while (document.querySelector(selector) === null) {
                await new Promise(resolve => requestAnimationFrame(resolve))
            }
            return document.querySelector(selector);
        };

        elements.forEach(element => {
            isElementLoaded(element).then((selector) => {
                selector.addEventListener('click', sendRequest);
            });
        });

        async function sendRequest()
        {
            let headers = {
                "Content-Type": "application/json",
            };
            if (csrfToken) {
                headers["X-CSRF-TOKEN"] = csrfToken.value;
            }
            const response = await fetch(prefixDomain + `v1/lms/enrollment/${enrollmentId}/signal/${productItemId}`, {
                method: "put",
                headers: headers,
                body: JSON.stringify({
                    'signal': 'played'
                }),
            });
            return response.json();
        }
    }
});
