<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Program Studi - Muhammad Satria Ramadhan (2310010128)</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to right, #74ebd5, #acb6e5);
      min-height: 100vh;
      padding-top: 70px;
    }

    .navbar {
      background-color: #212529 !important;
    }

    .card {
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    table thead th {
      background-color: #212529;
      color: #fff;
      text-transform: uppercase;
      letter-spacing: 0.8px;
    }

    table tbody tr:hover {
      background-color: #f1f1f1;
      transition: 0.2s;
    }

    .btn-add {
      background-color: #0d6efd;
      color: white;
      border-radius: 30px;
      padding: 10px 20px;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .btn-add:hover {
      background-color: #084298;
      transform: scale(1.05);
    }

    footer {
      text-align: center;
      margin-top: 40px;
      color: #444;
      font-size: 14px;
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-dark navbar-expand-lg fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">Data Program Studi</a>
      <span class="text-light small">Oleh Muhammad Satria Ramadhan - 2310010128</span>
    </div>
  </nav>

  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold text-dark">Daftar Prodi</h2>
      <a href="<?php echo site_url('prodi/tambah') ?>" class="btn-add">
        + Tambah Prodi
      </a>
    </div>

    <div class="card">
      <div class="card-body">
        <table class="table table-striped table-bordered align-middle text-center">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Prodi</th>
              <th>Nama Prodi</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            foreach ($prodi as $row): ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= $row->kode_prodi; ?></td>
                <td><?= $row->nama_prodi; ?></td>
                <td>
                  <a href="<?php echo site_url('prodi/edit/' . $row->id_prodi) ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                  <a href="<?php echo site_url('prodi/hapus/' . $row->id_prodi) ?>"class="btn btn-sm btn-danger" onclick="return confirm('Yakin mau hapus data ini?')">Hapus</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <footer>
      &copy; <?= date('Y'); ?> | Dibuat oleh <strong>Muhammad Satria Ramadhan</strong> - 2310010128
    </footer>
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
