import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
import Cookie from 'js-cookie';

let token = Cookie.get('token');

window.Pusher = Pusher;

let echoInstance = null;

if (!window.Echo) {
    window.Pusher = Pusher;

    echoInstance = new Echo({
        broadcaster: 'pusher',
        key: import.meta.env.VITE_PUSHER_APP_KEY,
        cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'mt1',
        wsHost: import.meta.env.VITE_PUSHER_HOST || `ws-${import.meta.env.VITE_PUSHER_APP_CLUSTER}.pusher.com`,
        wsPort: import.meta.env.VITE_PUSHER_PORT ?? 80,
        wssPort: import.meta.env.VITE_PUSHER_PORT ?? 443,
        forceTLS: (import.meta.env.VITE_PUSHER_SCHEME ?? 'https') === 'https',
        enabledTransports: ['ws', 'wss'],
        authEndpoint: import.meta.env.VITE_AUTH_ENDPOINT,
        namespace: null,
        bearerToken: token,
        auth: {
            headers: {
                Authorization: `Bearer ${token}`,
                Accept: 'application/json',
            },
        },
    });

    window.Echo = echoInstance;
} else {
    echoInstance = window.Echo;
}

export default echoInstance;
