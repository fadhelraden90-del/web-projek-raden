<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'institution_id',
        'phone',
        'email',
    ];

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }
}
