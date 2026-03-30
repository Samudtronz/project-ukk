<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriModel extends Model
{
    use HasFactory;

    protected $table = 'kategori';
    public $incrementing = true;
    protected $primaryKey = 'id_kategori';

    protected $keyType = 'int';

    protected $fillable = [
        'id_kategori',
        'ket_kategori'
    ];

    public $timestamps = false;

    public function inputaspirasi()
    {
        return $this->hasMany(InputModel::class, 'id_kategori');
    }

    public function umpanbalik()
    {
        return $this->hasMany(UmpanModel::class, 'id_kategori','id_kategori');
    }
}
