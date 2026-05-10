<?php

namespace App\Controllers;

use App\Models\Tkampus;
use App\Models\Tmahasiswa;

class Penerimaanmahasiswa extends BaseController
{
  protected $Objek, $Kampus;
  public function __construct()
  {
    $this->Objek = new Tmahasiswa();
    $this->Kampus = new Tkampus();
  }
  public function index()
  {
    echo view('Layout/header');
    echo view('penerimaan/index');
    echo view('layout/footer');
  }
  public function mahasiswa()
  {
    $Objek = $this->Objek->findAll();
    $data = [
      'title' => 'Data Objek Wisata',
      'objek' => $Objek
    ];
    echo view('Layout/header', $data);
    echo view('penerimaan/mahasiswa');
    echo view('Layout/footer');
  }
  public function tambahmahasiswa()
  {
    $data = [
      'title' => 'Formulir Tambah Data Mahasiswa',
      'validation' => \Config\Services::validation()
    ];
    echo view('Layout/header', $data);
    echo view('penerimaan/tambahmhs');
    echo view('Layout/footer');
  }
  public function simpanmahasiswa()
  {
    if (!$this->validate([
      'id_mahasiswa' => [
        'rules' => 'required|is_unique[mahasiswa.id_mahasiswa]',
        'errors' => [
          'required' => 'Id Mahasiswa Harus diisi',
          'is_unique' => '{field} Id Mahasiswa Sudah Terdaftar'
        ]
      ],
      'nama' => [
        'rules' => 'required[mahasiswa.nama]',
        'errors' => [
          'required' => 'Nama Mahasiswa Harus diisi',
        ]
      ],
      'jenis_kelamin' => [
        'rules' => 'required[mahasiswa.jenis_kelamin]',
        'errors' => [
          'required' => 'Jenis Kelamin Harus diisi',
        ]
      ],
      'alamat' => [
        'rules' => 'required[mahasiswa.alamat]',
        'errors' => [
          'required' => 'Alamat Harus diisi'
        ],
      ],
      'no_telepon' => [
        'rules' => 'required[mahasiswa.no_telepon]',
        'errors' => [
          'required' => 'No Telepon Harus diisi'
        ],
      ]
    ])) {
      $validation = \Config\Services::validation();
      return redirect()->to('/Penerimaanmahasiswa/tambahmahasiswa')->withInput()->with('validation', $validation);
    }
    $this->Objek->save([
      'id_mahasiswa' => $this->request->getVar('id_mahasiswa'),
      'nama' => $this->request->getVar('nama'),
      'jenis_kelamin' => $this->request->getVar('jenis_kelamin'),
      'alamat' => $this->request->getVar('alamat'),
      'no_telepon' => $this->request->getVar('no_telepon')
    ]);
    session()->setFlashdata('pesan', 'Data Mahasiswa Berhasil Di Tambah');
    return redirect()->to('/Penerimaanmahasiswa/mahasiswa');
  }
  public function detail($id_mahasiswa)
  {
    $Objek = $this->Objek->getobjek($id_mahasiswa);
    $data['title'] = 'Informasi Lanjutan' . $id_mahasiswa;
    $data2['objek'] = $Objek;
    echo view('Layout/header', $data);
    echo view('penerimaan/detailmhs', $data2);
    echo view('Layout/footer');
  }
  public function hapus($id_mahasiswa)
  {
    $this->Objek->delete($id_mahasiswa);
    session()->setFlashdata('hapus', 'Data Telah Di Hapus');
    return redirect()->to('/Penerimaanmahasiswa/mahasiswa');
  }
  public function edit($id_mahasiswa)
  {
    $Objek = $this->Objek->getobjek($id_mahasiswa);
    $data = [
      'title' => 'Edit Data Mahasiswa ' . $Objek['id_mahasiswa'],
      'objek' => $Objek,
    ];
    echo view('Layout/header', $data);
    echo view('penerimaan/editmahasiswa');
    echo view('Layout/footer');
  }
  public function editdata($id_mahasiswa)
  {
    $this->Objek->save([
      'id_mahasiswa' => $this->request->getVar('id_mahasiswa'),
      'nama' => $this->request->getVar('nama'),
      'jenis_kelamin' => $this->request->getVar('jenis_kelamin'),
      'alamat' => $this->request->getVar('alamat'),
      'no_telepon' => $this->request->getVar('no_telepon')
    ]);
    session()->setFlashdata('pesan', 'Data Sudah Di Edit');
    return redirect()->to('/Penerimaanmahasiswa/mahasiswa');
  }
  public function kampus()
  {
    $Objek = $this->Objek->laprelasi()->getResult();
    $data = [
      'title' => 'Tampil Data Penerimaan Mahasiswa',
      'objek' => $Objek,
    ];
    echo view('Layout/header', $data);
    echo view('penerimaan/kampus');
    echo view('Layout/footer');
  }
  public function tambahpenerimaan()
  {
    $data = [
      'title' => 'Formulir Tambah Data Penerimaan Mahasiswa',
      'validation' => \Config\Services::validation()
    ];
    echo view('Layout/header', $data);
    echo view('penerimaan/tambahpenerimaan');
    echo view('Layout/footer');
  }
  public function savetambahpenerimaan()
  {
    if (!$this->validate([
      'id_kampus' => [
        'rules' => 'required|is_unique[kampus.id_kampus]',
        'errors' => [
          'required' => 'NIM Harus diisi',
          'is_unique' => '{field} NIM Sudah Terdaftar'
        ]
      ],
      'id_mahasiswa' => [
        'rules' => 'required[kampus.id_mahasiswa]',
        'errors' => [
          'required' => 'Id Mahasiswa Harus diisi',
        ]
      ],
      'fakultas' => [
        'rules' => 'required[kampus.fakultas]',
        'errors' => [
          'required' => 'Fakultas Harus diisi',
        ]
      ],
      'jurusan' => [
        'rules' => 'required[kampus.jurusan]',
        'errors' => [
          'required' => 'Jurusan Harus diisi',
        ]
      ],
      'semester' => [
        'rules' => 'required[kampus.semester]',
        'errors' => [
          'required' => 'Semester Harus diisi',
        ]
      ],
    ])) {
      $validation = \Config\Services::validation();
      return redirect()->to('/Penerimaanmahasiswa/tambahpenerimaan')->withInput()->with('validation', $validation);
    }
    $this->Kampus->save([
      'id_kampus' => $this->request->getVar('id_kampus'),
      'id_mahasiswa' => $this->request->getVar('id_mahasiswa'),
      'fakultas' => $this->request->getVar('fakultas'),
      'jurusan' => $this->request->getVar('jurusan'),
      'semester' => $this->request->getVar('semester')
    ]);
    session()->setFlashdata('pesan', 'Data Mahasiswa Baru Telah di Tambah');
    return redirect()->to('/Penerimaanmahasiswa/kampus');
  }
  public function detailpenerimaan($id_kampus)
  {
    $Kampus = $this->Kampus->getkampus($id_kampus);
    $data['title'] = 'Detail Penerimaan Mahasiswa ' . $id_kampus;
    $data2['kampus'] = $Kampus;
    echo view('Layout/header', $data);
    echo view('penerimaan/detailpenerimaan', $data2);
    echo view('Layout/footer');
  }
  public function hapuspenerimaan($id_kampus)
  {
    $this->Kampus->delete($id_kampus);
    session()->setFlashdata('hapus', 'Anda Telah Menghapus Data Mahasiswa');
    return redirect()->to('/Penerimaanmahasiswa/kampus');
  }
  public function editpenerimaan($id_kampus)
  {
    $Kampus = $this->Kampus->getkampus($id_kampus);
    $data = [
      'title' => 'Edit Data Mahasiswa Baru ' . $Kampus['id_kampus'],
      'kampus' => $Kampus,
    ];
    echo view('Layout/header', $data);
    echo view('penerimaan/editdatapenerimaan');
    echo view('Layout/footer');
  }
  public function editdatapenerimaan($id_kampus)
  {
    $this->Kampus->save([
      'id_kampus' => $this->request->getVar('id_kampus'),
      'id_mahasiswa' => $this->request->getVar('id_mahasiswa'),
      'fakultas' => $this->request->getVar('fakultas'),
      'jurusan' => $this->request->getVar('jurusan'),
      'semester' => $this->request->getVar('semester')
    ]);
    session()->setFlashdata('pesan', 'Data Mahasiswa Baru Telah Diganti');
    return redirect()->to('/Penerimaanmahasiswa/kampus');
  }
}
