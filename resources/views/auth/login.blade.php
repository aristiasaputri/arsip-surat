<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login - Arsip Surat</title>
<link rel="icon" href="{{ asset('logo.png') }}" type="image/png">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    height: 100vh;
    background: linear-gradient(rgba(13,71,161,0.8), rgba(25,118,210,0.8)),
                url('https://images.unsplash.com/photo-1521791136064-7986c2920216');
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: center;
}

.container {
    width: 400px;
    background: rgba(255,255,255,0.95);
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.3);
    text-align: center;
}

.logo img {
    width: 70px;
    margin-bottom: 10px;
}

.subtitle {
    font-size: 13px;
    color: #555;
    margin-bottom: 20px;
}

h2 {
    margin-bottom: 20px;
}

.input-group {
    position: relative;
}

input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
}

.toggle {
    position: absolute;
    right: 10px;
    top: 12px;
    cursor: pointer;
    font-size: 12px;
    color: #1976d2;
}

button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: #1976d2;
    color: white;
    cursor: pointer;
}

button:hover {
    background: #0d47a1;
}

.error {
    background: #ffebee;
    color: #c62828;
    padding: 8px;
    border-radius: 6px;
    margin-bottom: 10px;
    font-size: 13px;
}

.footer {
    margin-top: 15px;
    font-size: 12px;
}
</style>
</head>

<body>

<div class="container">

    <!-- LOGO -->
    <div class="logo">
        <!-- GANTI DENGAN LOGO DINAS -->
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
    </div>

    <div class="subtitle">
        Dinas Pendidikan & Kebudayaan Kab. Lahat
    </div>

    <h2>Login</h2>

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ url('/login') }}">
        @csrf

        <input type="email" name="email" placeholder="Email" required>

        <div class="input-group">
            <input type="password" name="password" id="password" placeholder="Password" required>
            <span class="toggle" onclick="togglePassword()">👁️</span>
        </div>

        <button type="submit">Masuk</button>
    </form>

    <div class="footer">
        Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
    </div>

</div>

<script>
function togglePassword() {
    var x = document.getElementById("password");
    if (x.type === "password") {
        x.type = "text";
    } else {
        x.type = "password";
    }
}
</script>

</body>
</html>