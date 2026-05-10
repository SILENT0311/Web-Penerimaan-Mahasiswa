<header class="masthead bg-gradient-primary-to-secondary">
  <br><br>
  <div class="container px-5">
    <div class="row gx-5 align-items-center">
      <div class="text-center">
        <div class="container">
          <div class="row">
            <div class="col">
              <h1 class="mt-3 text-white mb-4">Formulir Edit Data Mahasiswa</h1>
              <form action="/Penerimaanmahasiswa/editdata/<?= $objek['id_mahasiswa']; ?>" method="POST">
                <?= csrf_field(); ?>
                <div class="row mb-3">
                  <label for="id_mahasiswa" class="col-sm-2 col-form-label text-white">Id Mahasiswa</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="id_mahasiswa" id="id_mahasiswa" autofocus value="<?= $objek['id_mahasiswa']; ?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="nama" class="col-sm-2 col-form-label text-white">Nama Mahasiswa</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="nama" id="nama" value="<?= $objek['nama']; ?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="jenis_kelamin" class="col-sm-2 col-form-label text-white">Jenis Kelamin</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="jenis_kelamin" id="jenis_kelamin" value="<?= $objek['jenis_kelamin']; ?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="alamat" class="col-sm-2 col-form-label text-white">Alamat</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="alamat" id="alamat" value="<?= $objek['alamat']; ?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="no_telepon" class="col-sm-2 col-form-label text-white">No Telepon</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="no_telepon" id="no_telepon" value="<?= $objek['no_telepon']; ?>">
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