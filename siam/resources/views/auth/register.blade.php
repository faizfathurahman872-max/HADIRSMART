<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register SIAM</title>
<!-- Bootstrap 5.3.3 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-5">
<div class="card shadow">
<!-- Header -->
<div class="card-header bg-primary text-white text-center">
<h4>Register SIAM</h4>

<p class="mb-0">Buat Akun Pengguna</p>

</div>
<div class="card-body">
<!-- Pesan Berhasil -->
@if (session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif
<!-- Pesan Validasi -->
@if ($errors->any())
<div class="alert alert-danger">
<ul class="mb-0">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif
<!-- Form Register -->
<form method="POST" action="{{ route('register.process') }}">
@csrf
<!-- Nama Lengkap -->
<div class="mb-3">
<label class="form-label">Nama Lengkap</label>

<input type="text" name="name"
class="form-control"
value="{{ old('name') }}"
required>

</div>
<!-- Username -->
<div class="mb-3">
<label class="form-label">Username</label>
<input type="text" name="username"
class="form-control"
value="{{ old('username') }}"
required>

</div>
<!-- Email -->
<div class="mb-3">
    <label class="form-label">Email</label>
<input type="email" name="email"
class="form-control"
value="{{ old('email') }}"
required>

</div>
<!-- Password -->
<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password"
class="form-control"
required>

</div>
<!-- Konfirmasi Password -->
<div class="mb-3">
<label class="form-label">Konfirmasi Password</label>

<input type="password"

name="password_confirmation"
class="form-control"
required>

</div>
<!-- Tombol Daftar -->
<button type="submit" class="btn btn-primary w-100">
Daftar
</button>
</form>
</div>
</div>
</div>
</div>
</div>
</body>
</html>