<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        #toastBox {
            position: fixed;
            top: 20px;
            right: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            z-index: 99999;
        }

        .toast {
            min-width: 250px;
            padding: 15px 20px;
            border-radius: 6px;
            color: #fff;
            font-weight: 500;
            animation: slideIn 0.3s ease forwards;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            position: relative;
        }

        .toast.success {
            background: #28a745;
        }

        .toast.error {
            background: #dc3545;
        }

        /* Slide In */
        @keyframes slideIn {
            from {
                transform: translateX(120%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Fade Out */
        @keyframes fadeOut {
            to {
                transform: translateX(120%);
                opacity: 0;
            }
        }
    </style>
</head>

<body>
    <div id="toastBox"></div>


    <h2>Verify your email address</h2>

    @if (session('status') == 'verification-link-sent')
        <p>A new verification link has been sent to your email address.</p>
    @endif

    <p>
        Please check your email and click on the verification link before continuing.
    </p>

    <form method="POST" action="">
        @csrf
        <button type="submit">Resend verification email</button>
    </form>

    <script>
        function showToast(message, type = "success") {
            let toastBox = document.getElementById("toastBox");

            let toast = document.createElement("div");
            toast.classList.add("toast", type);
            toast.innerHTML = message;

            toastBox.appendChild(toast);

            setTimeout(() => {
                toast.style.animation = "fadeOut 0.5s forwards";
                setTimeout(() => toast.remove(), 500);
            }, 5000);
        }
    </script>

    <script>
        @if (session('success'))
            showToast("{{ session('success') }}", "success");
        @endif

        @if (session('error'))
            showToast("{{ session('error') }}", "error");
        @endif
    </script>
</body>

</html>
