<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Mahasiswa - Muhammad Satria Ramadhan 2310010128</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #74ebd5, #acb6e5);
      min-height: 100vh;
      padding-top: 70px;
    }

    .card {
      border-radius: 20px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .form-label {
      font-weight: 600;
    }

    .btn-warning {
      border-radius: 25px;
      padding: 10px 25px;
      color: white;
      font-weight: 500;
    }

    .btn-warning:hover {
      background-color: #e0a800;
      transform: scale(1.05);
      transition: 0.2s;
    }

    .btn-secondary {
      border-radius: 25px;
      padding: 10px 25px;
    }

    h1 {
      text-align: center;
      font-weight: 700;
      color: #212529;
      margin-bottom: 25px;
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
  <div class="container col-md-6">
    <h1>Edit Mahasiswa</h1>

    <div class="card">
      <div class="card-body">
        <form action="<?= site_url('mahasiswa/perbaharui/' . $mahasiswa->id_mahasiswa) ?>" method="post">
          <div class="mb-3">
            <label for="nim" class="form-label">NIM</label>
            <input type="text" class="form-control" name="nim" id="nim" value="<?= $mahasiswa->NIM ?>" required>
          </div>

          <div class="mb-3">
            <label for="nama_mhs" class="form-label">Nama Mahasiswa</label>
            <input type="text" class="form-control" name="nama_mhs" id="nama_mhs" value="<?= $mahasiswa->nama_mhs ?>" required>
          </div>

          <div class="mb-3">
            <label for="id_prodi" class="form-label">Program Studi</label>
            <select name="id_prodi" id="id_prodi" class="form-control" required>
              <option value="">-- Pilih Program Studi --</option>
              <?php foreach ($prodi as $p): ?>
                <option value="<?= $p->id_prodi ?>" <?= $p->id_prodi == $mahasiswa->id_prodi ? 'selected' : '' ?>>
                  <?= $p->nama_prodi ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="d-flex justify-content-between">
            <a href="<?= site_url('mahasiswa') ?>" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-warning">Perbaharui</button>
          </div>
        </form>
      </div>
    </div>

    <footer>
      &copy; <?= date('Y'); ?> | Dibuat oleh <strong>Muhammad Satria Ramadhan</strong> - 2310010128
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
