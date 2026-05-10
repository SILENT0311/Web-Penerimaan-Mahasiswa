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
                    <h1 class="sh1">Informasi Mahasiswa Baru</h1>
                  </div>
                  <div class="card-body">
                    <h5 class="card-title">NIM : <?= $kampus['id_kampus']; ?></h5>
                    <p class="card-text">Id mahasiswa : <?= $kampus['id_mahasiswa']; ?></p>
                    <p class="card-text">Fakultas : <?= $kampus['fakultas']; ?></p>
                    <p class="card-text">Jurusan : <?= $kampus['jurusan']; ?></p>
                    <p class="card-text">Semester : <?= $kampus['semester']; ?></p>
                    <br>
                    <a href="/Penerimaanmahasiswa/editpenerimaan/<?= $kampus['id_kampus']; ?>" class="btn btn-outline-dark">Edit Data</a><br>
                    <br>
                    <a href="/Penerimaanmahasiswa/hapuspenerimaan/<?= $kampus['id_kampus']; ?>" class="btn btn-outline-danger" onclick="return confirm('Apakah Yakin Data di Hapus?');">Hapus Data</a><br>
                    <br>
                    <a href="/Penerimaanmahasiswa/kampus" class="btn btn-outline-success">Kembali ke Daftar</a>
                  </div>
                </div>
              </center>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <br><br><br><br><br><br><br><br><br><br><br>
</header>