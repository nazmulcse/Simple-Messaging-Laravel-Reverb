import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;
console.log("✅ app.js is loaded, setting up Echo...");

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY || '0383awcqupslb7zllfka',
    wsHost: '103.69.149.45',
    wsPort: 9800,
    wssPort: 9800,
    forceTLS: false,
    enabledTransports: ['ws', 'wss'],
});

console.log("✅ Echo instance:", window.Echo);

window.Echo.channel('chat-room')
    .listen('.message.sent', (e) => {
        /* const div = document.createElement('div');
        div.textContent = e.message;
        messages.appendChild(div); */
        addMessage(e.message);
    });

function addMessage(text) {
    const msgDiv = document.createElement('div');
    msgDiv.classList.add('message');

    const now = new Date();
    const timeString = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

    msgDiv.innerHTML = `
        ${text}
        <span class="time">${timeString}</span>
      `;
    messages.appendChild(msgDiv);
    messages.scrollTop = messages.scrollHeight;
}
