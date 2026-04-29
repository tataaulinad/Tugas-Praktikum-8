<script src="https://cdn.tailwindcss.com"></script>

<body class="bg-gray-100 p-10">

<div class="max-w-md mx-auto bg-white p-5 rounded shadow">

<h2 class="text-xl mb-4">Edit Post</h2>

<form method="post" action="<?= base_url('dashboard/update/'.$post->id) ?>">

<input name="judul" value="<?= $post->judul ?>" 
class="w-full mb-2 p-2 border rounded">

<textarea name="deskripsi"
class="w-full mb-2 p-2 border rounded"><?= $post->deskripsi ?></textarea>

<button class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>

</form>

</div>

</body>