<header class="masthead bg-gradient-primary-to-secondary">
  <br><br>
  <div class="container px-5">
    <div class="row gx-5 align-items-center">
    <div class="text-center">
        <div class="container">
          <div class="row">
            <div class="col">
              <h1 class="mt-3 text-white mb-4">Tambah Penerimaan Mahasiswa</h1>
              <form action="/Penerimaanmahasiswa/savetambahpenerimaan" method="POST">
                <?= csrf_field(); ?>
                <div class="row mb-3">
                  <label for="id_kampus" class="col-sm-2 col-form-label text-white mb-4">NIM Mahasiswa</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control <?=($validation->hasError('id_kampus')) ? 'is-invalid' : ''; ?>" name="id_kampus" id="id_kampus" autofocus>
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="id_mahasiswa" class="col-sm-2 col-form-label text-white mb-4">Id Mahasiswa</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control <?=($validation->hasError('id_mahasiswa')) ? 'is-invalid' : ''; ?>" name="id_mahasiswa" id="id_mahasiswa">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="fakultas" class="col-sm-2 col-form-label text-white mb-4">Fakultas</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control <?=($validation->hasError('fakultas')) ? 'is-invalid' : ''; ?>" name="fakultas" id="fakultas">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="jurusan" class="col-sm-2 col-form-label text-white mb-4">Jurusan</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control <?=($validation->hasError('jurusan')) ? 'is-invalid' : ''; ?>" name="jurusan" id="jurusan">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="semester" class="col-sm-2 col-form-label text-white mb-4">Semester</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control <?=($validation->hasError('semester')) ? 'is-invalid' : ''; ?>" name="semester" id="semester">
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