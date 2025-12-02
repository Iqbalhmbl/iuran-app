<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Lingkungan;
use App\Models\User;

/**
 * @property int $id
 */

class Wilayah extends Model
{
    use HasFactory;

    // Table uses singular name in migrations
    protected $table = 'wilayah';

    protected $fillable = [
        'nama',
        'kode',
    ];

    public function lingkungan()
    {
        return $this->hasMany(Lingkungan::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
