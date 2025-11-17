import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY ?? process.env.MIX_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER ?? process.env.MIX_PUSHER_APP_CLUSTER,
    forceTLS: true,
    withCredentials: true,
    authorizer: (channel, options) => ({
        authorize: (socketId, callback) => {
            axios.post('/broadcasting/auth', {
                socket_id: socketId,
                channel_name: channel.name
            })
                .then(response => callback(false, response.data))
                .catch(error => callback(true, error));
        }
    })
});

