<script src="https://cdn.tailwindcss.com"></script>

<body class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 min-h-screen">

<div class="max-w-6xl mx-auto p-6">

<!-- TITLE -->
<h1 class="text-3xl font-bold text-white mb-6">📊 Dashboard FloodSense</h1>

<!-- CARD FORM -->
<div class="bg-white/20 backdrop-blur-lg rounded-xl p-6 shadow-lg mb-6">

<h2 class="text-xl text-white font-semibold mb-4">Tambah Laporan</h2>

<form method="post" action="<?= base_url('dashboard/store') ?>" enctype="multipart/form-data">

<div class="grid md:grid-cols-2 gap-4">

<input name="judul" placeholder="Judul Laporan"
class="p-3 rounded-lg bg-white text-black outline-none">

<textarea name="deskripsi" placeholder="Deskripsi Laporan"
class="p-3 rounded-lg bg-white text-black outline-none"></textarea>

</div>

<div class="mt-4">
<input type="file" name="gambar" class="text-white">
</div>

<button class="mt-4 bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg shadow">
💾 Simpan
</button>

</form>

</div>

<!-- TABLE -->
<div class="bg-white rounded-xl shadow overflow-hidden">

<div class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white p-4 font-semibold">
All Posts
</div>

<table class="w-full text-center">

<tr class="border-b bg-gray-100">
<th class="p-3">ID</th>
<th>Image</th>
<th>Judul</th>
<th>Deskripsi</th>
<th>Aksi</th>
</tr>

<?php foreach($posts as $p): ?>

<tr class="hover:bg-gray-50 transition">

<td class="p-3"><?= $p->id ?></td>

<td>
<img src="<?= base_url('uploads/'.$p->gambar) ?>" 
class="w-16 h-12 object-cover rounded mx-auto">
</td>

<td class="font-semibold"><?= $p->judul ?></td>

<td><?= $p->deskripsi ?></td>

<td class="space-x-2">

<a href="<?= base_url('dashboard/edit/'.$p->id) ?>"
class="bg-yellow-400 hover:bg-yellow-500 px-3 py-1 rounded text-sm">
✏ Edit
</a>

<a href="<?= base_url('dashboard/delete/'.$p->id) ?>"
class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
🗑 Delete
</a>

</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</div>

</body>