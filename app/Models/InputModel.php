<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InputModel extends Model
{
    protected $table = 'input_aspirasi';
    protected $primaryKey = 'id_pelaporan';

    protected $fillable = [
        'id_pelaporan',
        'nis',
        'id_kategori',
        'judul',
        'lokasi',
        'ket'
    ];

    public function siswa()
    {
        return $this->belongsTo(
            SiswaModel::class,
            'nis',   
            'nis'    
        );
    }
    public function kategori()
    {
        return $this->belongsTo(KategoriModel::class, 'id_kategori','id_kategori');
    }

    public function umpanbalik()
    {
        return $this->hasOne(
            UmpanModel::class,
            'id_pelaporan',
            'id_pelaporan'
        );
    }
}

