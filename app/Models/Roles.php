<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Roles extends Model
{
    // Table has only id and name (no timestamps)
    protected $table = 'roles';
    public $timestamps = false;

    protected $fillable = [
        'name',
    ];
}
