<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratSkakModel extends Model
{
    protected $table = 'surat_skak';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'nama_mahasiswa',
        'nim',
        'fakultas',
        'prodi',
        'keperluan',
        'tanggal_pengajuan',
        'status',
        'created_at',
        'updated_at'
    ];
    protected $useTimestamps = true;
}
