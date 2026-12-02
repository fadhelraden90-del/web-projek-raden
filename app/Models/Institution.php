<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Institution extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
    ];

    public function guests()
    {
        return $this->hasMany(Guest::class);
    }

    public function visits()
    {
        return $this->hasManyThrough(Visit::class, Guest::class);
    }
}
