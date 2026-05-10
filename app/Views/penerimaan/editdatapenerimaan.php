<header class="masthead bg-gradient-primary-to-secondary">
  <br><br>
  <div class="container px-5">
    <div class="row gx-5 align-items-center">
      <div class="text-center">
        <div class="container">
          <div class="row">
            <div class="col">
              <h1 class="mt-3 text-white mb-4">Perbaiki Informasi Mahasiswa Baru</h1>
              <form action="/Penerimaanmahasiswa/editdatapenerimaan/<?= $kampus['id_kampus']; ?>" method="POST">
                <?= csrf_field(); ?>
                <div class="row mb-3">
                  <label for="id_kampus" class="col-sm-2 col-form-label text-white">NIM Mahasiswa</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="id_kampus" id="id_kampus" autofocus value="<?= $kampus['id_kampus']; ?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="id_mahasiswa" class="col-sm-2 col-form-label text-white">Id Mahasiswa</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="id_mahasiswa" id="id_mahasiswa" autofocus value="<?= $kampus['id_mahasiswa']; ?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="fakultas" class="col-sm-2 col-form-label text-white">Fakultas</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name=" fakultas" id="fakultas" value="<?= $kampus['fakultas']; ?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="jurusan" class="col-sm-2 col-form-label text-white">Jurusan</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="jurusan" id="jurusan" value="<?= $kampus['jurusan']; ?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="semester" class="col-sm-2 col-form-label text-white">Semester</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="semester" id="semester" value="<?= $kampus['semester']; ?>">
                  </div>
                </div>
                <button type="submit" class="btn btn-outline-warning">Ubah Data</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <br><br><br><br><br><br><br><br><br><br><br>
</header>