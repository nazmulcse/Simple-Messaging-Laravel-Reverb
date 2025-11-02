<!DOCTYPE html>
<html>
<head>
    <title>Reverb Chat</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    @vite(['resources/js/app.js'])

    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f6fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .chat-container {
            width: 400px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .chat-header {
            background: #4a90e2;
            color: white;
            padding: 15px;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
        }

        .chat-messages {
            padding: 15px;
            height: 300px;
            overflow-y: auto;
            border-bottom: 1px solid #ddd;
        }

        .message {
            background: #e9f0ff;
            border-radius: 10px;
            padding: 10px 15px;
            margin-bottom: 10px;
            position: relative;
            max-width: 80%;
        }

        .message .time {
            font-size: 11px;
            color: #888;
            display: block;
            text-align: right;
            margin-top: 5px;
        }

        .chat-input {
            display: flex;
            padding: 10px;
            background: #fafafa;
        }

        .chat-input input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
            font-size: 14px;
        }

        .chat-input button {
            background: #4a90e2;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            margin-left: 8px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .chat-input button:hover {
            background: #3a7bd5;
        }

    </style>
</head>
<body>
    <div class="chat-container">
        <div class="chat-header">💬 Simple Laravel Reverb Chat</div>
        <div class="chat-input">
            <input type="text" id="message" placeholder="Type message..." />
            <button id="send">Send</button>
        </div>

        <div class="chat-messages" id="messages"></div>
    </div>

    <script>
        const input = document.getElementById('message');
        const button = document.getElementById('send');
        const messages = document.getElementById('messages');

        button.addEventListener('click', async () => {
            const msg = input.value;
            if (!msg) return;

            await fetch('/send', {
                method: 'POST'
                , headers: {
                    'Content-Type': 'application/json'
                    , 'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
                , body: JSON.stringify({
                    message: msg
                })
            });
            input.value = '';
        });

        input.addEventListener('keypress', async (e) => {
            if (e.key === 'Enter') {
                const msg = input.value;
                if (!msg) return;

                await fetch('/send', {
                    method: 'POST'
                    , headers: {
                        'Content-Type': 'application/json'
                        , 'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                    , body: JSON.stringify({
                        message: msg
                    })
                });
                input.value = '';
            };
        });

    </script>
</body>
</html>
