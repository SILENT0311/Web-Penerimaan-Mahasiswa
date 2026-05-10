<header class="masthead bg-gradient-primary-to-secondary">
  <br><br>
  <div class="container px-5">
    <div class="row gx-5 align-items-center">
      <div class="text-center">
        <div class="container" >
          <div class="row">
            <div class="col">
              <br><br>
              <?php if (session()->getFlashdata('pesan')) : ?>
                <div class="alert alert-success" role="alert">
                  <?= session()->getFlashdata('pesan'); ?>
                </div>
              <?php endif; ?>
              <?php if (session()->getFlashdata('hapus')) : ?>
                <div class="alert alert-success" role="alert">
                  <?= session()->getFlashdata('hapus'); ?>
                </div>
              <?php endif; ?>
              <h1 class="text-white mb-4">Informasi Penerimaan Mahasiswa</h1>
              <table class="table table-striped table-hover">
                <thead>
                  <tr class="table-dark">
                    <th scope="col">No</th>
                    <th scope="col">Nim</th>
                    <th scope="col">Nama Mahasiswa</th>
                    <th scope="col">Jenis Kelamin</th>
                    <th scope="col">Fakultas</th>
                    <th scope="col">Jurusan</th>
                    <th scope="col">Semester</th>
                    <th scope="col">No Telepon</th>
                    <th scope="col">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 1;
                  $ts = 0;
                  foreach ($objek as $r) : ?>
                    <tr class="table-info">
                      <th scope="row"><?= $no++; ?></th>
                      <td><?= $r->id_kampus; ?></td>
                      <td hidden><?= $r->id_mahasiswa; ?></td>
                      <td><?= $r->nama; ?></td>
                      <td><?= $r->jenis_kelamin; ?></td>
                      <td><?= $r->fakultas; ?></td>
                      <td><?= $r->jurusan; ?></td>
                      <td><?= $r->semester; ?></td>
                      <td><?= $r->no_telepon; ?></td>
                      <th scope="col"><a href="/Penerimaanmahasiswa/detailpenerimaan/<?= $r->id_kampus; ?>" class="btn btn-outline-success">Detail</></button></th>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
              <a href="/Penerimaanmahasiswa/tambahpenerimaan" class="btn btn-outline-light">Tambah Penerimaan Mahasiswa</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <br><br><br><br><br><br><br><br><br><br><br>
</header>