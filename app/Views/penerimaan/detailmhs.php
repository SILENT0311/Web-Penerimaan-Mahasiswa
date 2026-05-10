<header class="masthead bg-gradient-primary-to-secondary">
  <br><br>
  <div class="container px-5">
    <div class="row gx-5 align-items-center">
      <div class="text-center">
        <div class="container">
          <div class="row mt-4">
            <div class="col">
              <center>
                <div class="card text-bg-info mb-6" style="max-width: 30rem;" align="center">
                  <div class="card-header">
                    <h1 class="sh1">Informasi Mahasiswa</h1>
                  </div>
                  <div class="card-body">
                    <h5 class="card-title">Id Mahasiswa : <?= $objek['id_mahasiswa']; ?></h5>
                    <p class="card-text">Nama Mahasiswa : <?= $objek['nama']; ?></p>
                    <p class="card-text">Jenis Kelamin : <?= $objek['jenis_kelamin']; ?></p>
                    <p class="card-text">Alamat : <?= $objek['alamat']; ?></p>
                    <p class="card-text">No Telepon : <?= $objek['no_telepon']; ?></p>
                    <br>
                    <a href="/Penerimaanmahasiswa/edit/<?= $objek['id_mahasiswa']; ?>" class="btn btn-outline-dark">Edit Data</a><br>
                    <br>
                    <a href="/Penerimaanmahasiswa/hapus/<?= $objek['id_mahasiswa']; ?>" class="btn btn-outline-danger" onclick="return confirm('Apakah Yakin Data di Hapus?');">Hapus Data</a><br>
                    <br>
                    <a href="/Penerimaanmahasiswa/mahasiswa" class="btn btn-outline-success">Kembali </a>
                  </div>
              </center>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <br><br>
</header>