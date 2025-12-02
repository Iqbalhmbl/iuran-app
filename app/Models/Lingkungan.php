<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Wilayah;
use App\Models\User;

class Lingkungan extends Model
{
    use HasFactory;

    // Table uses singular name in migrations
    protected $table = 'lingkungan';

    protected $fillable = [
        'wilayah_id',
        'nama',
        'kode',
    ];

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
