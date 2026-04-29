<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login FloodSense</title>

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

<h2 class="text-2xl font-bold mb-4 text-center">Login FloodSense</h2>
<?php if($this->session->flashdata('success')): ?>
<p class="text-green-300 text-center mb-2">
<?= $this->session->flashdata('success') ?>
</p>
<?php endif; ?>

<?php if($this->session->flashdata('error')): ?>
<p class="text-red-300 text-center mb-2">
<?= $this->session->flashdata('error') ?>
</p>
<?php endif; ?>

<form method="post" action="<?= base_url('auth/login') ?>">

<input name="email" placeholder="Email"
class="w-full mb-3 p-2 rounded bg-white/20">

<input type="password" name="password" placeholder="Password"
class="w-full mb-4 p-2 rounded bg-white/20">

<button class="w-full bg-white text-purple-700 py-2 rounded font-bold">
Masuk
</button>

</form>

<p class="text-center">
Belum punya akun?
<a href="<?= base_url('auth/register') ?>">Daftar</a>
</p>

</div>

</body>
</html>