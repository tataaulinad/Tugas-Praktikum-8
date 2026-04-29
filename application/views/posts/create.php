<!DOCTYPE html>
<html>
<head>
<title>Tambah Laporan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2>Tambah Laporan</h2>

<form method="post" action="<?= base_url('posts/store') ?>" enctype="multipart/form-data">

<input name="judul" class="form-control mb-2" placeholder="Judul">
<input name="lokasi" class="form-control mb-2" placeholder="Lokasi">
<textarea name="deskripsi" class="form-control mb-2" placeholder="Deskripsi"></textarea>
<input type="file" name="gambar" class="form-control mb-2">

<button class="btn btn-primary">Simpan</button>

</form>

</div>

</body>
</html>