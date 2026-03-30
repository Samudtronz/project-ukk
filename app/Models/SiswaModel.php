<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class SiswaModel extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'siswa';

    protected $primaryKey = 'nis';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nis',
        'nama',
        'kelas',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    public $timestamps = false;

}
