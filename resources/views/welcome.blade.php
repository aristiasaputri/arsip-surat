<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Arsip Surat - Dinas Pendidikan</title>
    <link rel="icon" href="{{ asset('logo.png') }}" type="image/png">

    <!-- Meta -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Style -->
    <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #004aad, #00c6ff);
            font-family: Arial, sans-serif;
            color: white;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .container {
            text-align: center;
            animation: fadeIn 2s ease-in-out;
        }

        .logo {
            width: 120px;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }

        h1 {
            font-size: 28px;
            margin: 10px 0;
        }

        p {
            font-size: 16px;
            opacity: 0.8;
        }

        .loader {
            margin-top: 30px;
            border: 5px solid rgba(255,255,255,0.3);
            border-top: 5px solid #fff;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin-left: auto;
            margin-right: auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>

    <!-- Auto Redirect -->
    <script>
        setTimeout(function(){
            window.location.href = "{{ url('dashboard') }}";
        }, 3000); // 3 detik
    </script>
</head>
<body>

    <div class="container">
        <!-- Logo -->
        <img src="{{ asset('logo.png') }}" class="logo" alt="Logo">

        <!-- Judul -->
        <h1>Sistem Arsip Surat</h1>
        <p>Dinas Pendidikan</p>

        <!-- Loading -->
        <div class="loader"></div>
    </div>

</body>
</html>