<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Payment;

class Due extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'amount',
        'description',
        'active',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'active' => 'boolean',
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class, 'dues_id');
    }
}
