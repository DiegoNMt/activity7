<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RoboticsKit extends Model
{
    protected $fillable = ['name', 'description'];

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}