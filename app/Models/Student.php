<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'age',
        'parent_name',
        'address',
        'access_code',
    ];

    public function goals(): HasMany
    {
        return $this->hasMany(Goal::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }
}