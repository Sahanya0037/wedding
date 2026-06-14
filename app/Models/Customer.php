<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    // Form එකෙන් එන දත්ත එකපාර පිළිගන්න අවසර දීම
    protected $fillable = ['name', 'email', 'phone', 'password'];
}