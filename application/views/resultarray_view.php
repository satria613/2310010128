<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Mahasiswa oleh Muhammad Satria Ramadhan - 2310010128</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      padding: 30px;
    }
    h1 {
      text-align: center;
      margin-bottom: 30px;
      color: #333;
    }
    table {
      background-color: white;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>Selamat Datang di Web Muhammad Satria Ramadhan</h1>

    <div class="card shadow-sm">
      <div class="card-body">
        <table class="table table-striped table-bordered table-hover align-middle text-center">
          <thead class="table-dark">
            <tr>
              <th>No</th>
              <th>NIM</th>
              <th>Nama</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            foreach ($resultarray as $row) {
            ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $row['NIM'] ?></td>
                <td><?php echo $row['nama_mhs'] ?></td>
              </tr>
            <?php
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
