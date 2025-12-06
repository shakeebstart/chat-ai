<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laravel AI Chatbot</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
        }

        #message {
            width: 70%;
            padding: 10px;
            font-size: 16px;
        }

        button {
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
        }

        #response {
            margin-top: 20px;
            padding: 15px;
            background: #f4f4f4;
            border-radius: 5px;
            min-height: 50px;
        }
    </style>
</head>

<body>

    <h2>EduHelperAgent</h2>

    <input type="text" id="message" placeholder="Ask something..."
        onkeypress="if(event.key === 'Enter') sendMessage()">
    <button onclick="sendMessage()">Send</button>

    <div id="response"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function sendMessage() {
            let msg = $("#message").val().trim();

            if (!msg) {
                alert("Please enter a message");
                return;
            }


            $.ajax({
                url: "{{ route('chatbot') }}",
                method: "POST",
                data: {
                    message: msg
                },
                success: function(data) {

                    let chat = "";

                    data.history.forEach(function(msg) {
                        let role = msg.role === 'user' ? 'You' : 'EduHelperAgent';
                        chat += `<p><strong>${role}:</strong> ${msg.content}</p>`;
                    });

                    $("#response").html(chat);
                    $("#message").val('');
                },

                error: function(xhr) {
                    console.log("Error:", xhr.responseText);
                }
            });
        }
    </script>

</body>

</html>
