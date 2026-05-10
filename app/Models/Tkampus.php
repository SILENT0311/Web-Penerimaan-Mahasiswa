<?php 
namespace App\Models;

use CodeIgniter\Model;

class Tkampus extends Model
{
    protected $table = 'kampus';
    protected $primaryKey = "id_kampus";
    protected $useAutoIncrement = false;
    protected $allowedFields = ['id_kampus', 'id_mahasiswa', 'fakultas', 'jurusan', 'semester'];
    
    public function getkampus($id_kampus = false)
    {
        if ($id_kampus == false) {
            return $this->findAll();
        }
        return $this->where(['id_kampus' => $id_kampus])->first();
    }
}
?>