<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code'];
    protected $table='faculties';

    public function departments()
    {
        return $this->hasMany(Department::class);
    }
}