<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register FloodSense</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
body{
background: linear-gradient(135deg,#667eea,#764ba2);
}
.card{
backdrop-filter: blur(15px);
background: rgba(255,255,255,0.2);
}
</style>
</head>

<body class="min-h-screen flex items-center justify-center">

<div class="card p-8 rounded-2xl shadow-xl w-[350px] text-white">

<h2 class="text-2xl font-bold mb-4 text-center">Registrasi</h2>

<form method="post" action="<?= base_url('auth/store_register') ?>">

<input name="nama" placeholder="Nama"
class="w-full mb-3 p-2 rounded bg-white/20">

<input name="email" placeholder="Email"
class="w-full mb-3 p-2 rounded bg-white/20">

<input type="password" name="password" placeholder="Password"
class="w-full mb-4 p-2 rounded bg-white/20">

<button class="w-full bg-white text-pink-600 py-2 rounded font-bold">
Daftar
</button>

</form>

<p class="text-center">
Sudah punya akun?
<a href="<?= base_url('auth/register') ?>">Login</a>
</p>

</div>

</body>
</html>