<header class="masthead bg-gradient-primary-to-secondary">
  <br><br>
  <div class="container px-5">
    <div class="row gx-5 align-items-center">
      <div class="text-center">
        <div class="container">
          <div class="row">
            <div class="col">
              <h1 class="mt-3 text-white mb-4">Tambah Mahasiswa</h1>
              <form action="/Penerimaanmahasiswa/simpanmahasiswa" method="POST">
                <?= csrf_field(); ?>
                <div class="row mb-3">
                  <label for="kode" class="col-sm-2 col-form-label text-white mb-4">Id Mahasiswa</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control <?= ($validation->hasError('id_mahasiswa')) ? 'is-invalid' : ''; ?>" name="id_mahasiswa" id="id_mahasiswa">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="nama" class="col-sm-2 col-form-label text-white mb-4">Nama Mahasiswa</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control <?= ($validation->hasError('nama')) ? 'is-invalid' : ''; ?>" name="nama" id="nama">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="hrga" class="col-sm-2 col-form-label text-white mb-4">Jenis Kelamin</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control <?= ($validation->hasError('jenis_kelamin')) ? 'is-invalid' : ''; ?>" name="jenis_kelamin" id="jenis_kelamin">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="hrgd" class="col-sm-2 col-form-label text-white mb-4">Alamat</label>
                  <div class="col-sm-10">
                    <textarea name="alamat" id="alamat" class="form-control <?= ($validation->hasError('alamat')) ? 'is-invalid' : ''; ?>"></textarea>
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="hrgd" class="col-sm-2 col-form-label text-white mb-4">No Telepon</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control <?= ($validation->hasError('no_telepon')) ? 'is-invalid' : ''; ?>" name="no_telepon" id="no_telepon">
                  </div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <br><br><br><br><br><br><br><br><br><br><br>
</header>