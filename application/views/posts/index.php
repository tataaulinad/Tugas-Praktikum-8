<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard FloodSense</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
.bg-main{
background: linear-gradient(135deg,#667eea,#764ba2);
}
.card{
background:white;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
}
</style>

</head>

<body class="bg-main min-h-screen text-white">

<!-- NAVBAR -->
<nav class="flex justify-between items-center p-4 bg-white/20 backdrop-blur">
<h2 class="font-bold text-xl">FloodSense</h2>

<a href="<?= base_url('auth/logout') ?>"
class="bg-red-500 px-3 py-1 rounded">Logout</a>
</nav>

<!-- CONTENT -->
<div class="max-w-6xl mx-auto mt-8">

<h2 class="text-3xl font-bold mb-4">Dashboard</h2>

<div class="grid md:grid-cols-3 gap-6">

<?php foreach($posts as $p): ?>

<div class="card text-black">

<img src="<?= base_url('uploads/'.$p->gambar) ?>"
class="rounded-t-xl h-40 w-full object-cover">

<div class="p-4">
<h3 class="font-bold"><?= $p->judul ?></h3>
<p class="text-sm"><?= $p->deskripsi ?></p>
</div>

</div>

<?php endforeach; ?>

</div>

</div>

</body>
</html>