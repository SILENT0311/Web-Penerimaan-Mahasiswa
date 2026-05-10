<?php

namespace App\Models;

use CodeIgniter\Model;

class Tmahasiswa extends Model
{
  protected $table = 'mahasiswa';
  protected $primaryKey = "id_mahasiswa";

  protected $useAutoIncrement = false;
  protected $allowedFields = ['id_mahasiswa', 'nama', 'jenis_kelamin', 'alamat', 'no_telepon'];

  public function getObjek($id_mahasiswa = false)
  {
    if ($id_mahasiswa == false) {
      return $this->findAll();
    }
    return $this->where(['id_mahasiswa' => $id_mahasiswa])->first();
  }
  public function laprelasi()
  {
    $query = $this->db->table('mahasiswa')
      ->join('kampus', 'mahasiswa.id_mahasiswa=kampus.id_mahasiswa')
      ->get();

    return $query;
  }
}
