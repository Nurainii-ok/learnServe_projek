<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Provider</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
  <div class="container mt-5">
    <div class="bg-white border rounded shadow-sm p-4">
      <h1 class="mb-3">Halo, {{ Auth::user()->name }}!</h1>
      <p>Selamat datang di Dashboard Provider</p>

      <a href="/logout" class="btn btn-danger btn-sm mb-4">Logout</a>

      <div class="card">
        <div class="card-header">Menu Provider</div>
        <ul class="list-group list-group-flush">
          <li class="list-group-item">Kelola Layanan</li>
          <li class="list-group-item">Kelola Peserta</li>
        </ul>
      </div>
    </div>
  </div>
</body>
</html>
