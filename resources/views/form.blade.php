<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Form Pendaftaran</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <style>
    :root {
      --main-color: #FF8000;
    }

    body {
      background-color: #fff7f0;
    }

    .card {
      border-radius: 15px;
    }

    .card-header {
      background-color: var(--main-color) !important;
      color: white;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
    }

    .btn-main {
      background-color: var(--main-color);
      border: none;
      color: white;
      transition: 0.3s;
    }

    .btn-main:hover {
      background-color: #e66f00; 
    }

    .form-control:focus {
      border-color: var(--main-color);
      box-shadow: 0 0 0 0.2rem rgba(255, 128, 0, 0.25);
    }
  </style>
</head>
<body>

  <div class="container mt-5 mb-5">
    <div class="card shadow-lg border-0">
      <div class="card-header text-center">
        <h4>Form Pendaftaran</h4>
      </div>
      <div class="card-body">
        <form>
          <!-- Nama Lengkap -->
          <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama" placeholder="Masukkan nama lengkap">
          </div>

          <!-- Email -->
          <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input type="email" class="form-control" id="email" placeholder="contoh@email.com">
          </div>

          <!-- Nomor Telepon -->
          <div class="mb-3">
            <label for="telepon" class="form-label">Nomor Telepon</label>
            <input type="tel" class="form-control" id="telepon" placeholder="08xxxxxxxxxx">
          </div>

          <!-- Jenis Kelamin -->
          <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>
            <div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender" id="laki" value="Laki-laki">
                <label class="form-check-label" for="laki">Laki-laki</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender" id="perempuan" value="Perempuan">
                <label class="form-check-label" for="perempuan">Perempuan</label>
              </div>
            </div>
          </div>

          <!-- Alamat -->
          <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control" id="alamat" rows="3" placeholder="Masukkan alamat lengkap"></textarea>
          </div>

          <!-- Tombol -->
          <div class="text-center">
            <button type="submit" class="btn btn-main px-4">Kirim</button>
            <button type="button" class="btn btn-outline-secondary px-4" onclick="history.back()">Kembali</button>
          </div>
        </form>
      </div>
    </div>

    <!-- TABEL DATA STATIS -->
    <div class="card mt-4 shadow-sm border-0">
      <div class="card-header text-center" style="background-color: var(--main-color); color: white;">
        <h5>Data Pendaftar</h5>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped text-center align-middle">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Nama Lengkap</th>
              <th>Email</th>
              <th>Telepon</th>
              <th>Jenis Kelamin</th>
              <th>Alamat</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>Aditya Pratama</td>
              <td>aditya@mail.com</td>
              <td>081234567890</td>
              <td>Laki-laki</td>
              <td>Jakarta</td>
            </tr>
            <tr>
              <td>2</td>
              <td>Sinta Rahmawati</td>
              <td>sinta@mail.com</td>
              <td>082198765432</td>
              <td>Perempuan</td>
              <td>Bandung</td>
            </tr>
            <tr>
              <td>3</td>
              <td>Rizky Saputra</td>
              <td>rizky@mail.com</td>
              <td>085678901234</td>
              <td>Laki-laki</td>
              <td>Surabaya</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
