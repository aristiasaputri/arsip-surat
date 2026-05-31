<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register - Arsip Surat</title>
<link rel="icon" href="{{ asset('logo.png') }}" type="image/png">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
/* SAMA DENGAN LOGIN */
* { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins', sans-serif; }

body {
    height:100vh;
    background: linear-gradient(rgba(13,71,161,0.8), rgba(25,118,210,0.8)),
                url('https://images.unsplash.com/photo-1521791136064-7986c2920216');
    background-size: cover;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container {
    width:400px;
    background: rgba(255,255,255,0.95);
    padding:30px;
    border-radius:15px;
    box-shadow:0 15px 30px rgba(0,0,0,0.3);
    text-align:center;
}

.logo img { width:70px; margin-bottom:10px; }
.subtitle { font-size:13px; color:#555; margin-bottom:20px; }

input {
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #ccc;
}

button {
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#1976d2;
    color:white;
}

.footer { margin-top:15px; font-size:12px; }
</style>
</head>

<body>

<div class="container">

    <div class="logo">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
    </div>

    <div class="subtitle">
        Dinas Pendidikan & Kebudayaan Kab. Lahat
    </div>

    <h2>Register</h2>

    <form method="POST" action="{{ url('/register') }}">
        @csrf

        <input type="text" name="name" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email" required>

        <div style="position:relative;">
            <input type="password" name="password" id="pass" placeholder="Password" required>
            <span onclick="togglePass()" style="position:absolute;right:10px;top:12px;cursor:pointer;">👁️</span>
        </div>

        <button type="submit">Daftar</button>
    </form>

    <div class="footer">
        Sudah punya akun? <a href="{{ route('login') }}">Login</a>
    </div>

</div>

<script>
function togglePass(){
    var x = document.getElementById("pass");
    x.type = x.type === "password" ? "text" : "password";
}
</script>

</body>
</html>