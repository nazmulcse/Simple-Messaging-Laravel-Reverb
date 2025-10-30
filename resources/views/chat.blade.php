<!DOCTYPE html>
<html>
<head>
    <title>Reverb Chat</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    @vite(['resources/js/app.js'])
</head>
<body class="p-10">
    <h2>Simple Laravel Reverb Chat</h2>
    <input id="message" type="text" placeholder="Type message..." />
    <button id="send">Send</button>

    <div id="messages" style="margin-top: 20px;"></div>

    <script>
        const input = document.getElementById('message');
        const button = document.getElementById('send');
        const messages = document.getElementById('messages');

        button.addEventListener('click', async () => {
            const msg = input.value;
            if (!msg) return;

            await fetch('/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ message: msg })
            });
            input.value = '';
        });

    </script>
</body>
</html>
