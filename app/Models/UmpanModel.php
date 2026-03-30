<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UmpanModel extends Model
{
    protected $table = 'umpan_balik';
    protected $primaryKey = 'id_umpanbalik'; 

    protected $fillable = [
        'id_pelaporan',
        'id_kategori',
        'status',
        'feedback',
        'umpan_balik',
    ];

    public function inputaspirasi()
    {
        return $this->belongsTo(
            InputModel::class,
            'id_pelaporan',
            'id_pelaporan'
        );
    }

    public function kategori()
    {
        return $this->belongsTo(
            KategoriModel::class,
            'id_kategori',
            'id_kategori'
        );
    }
}
