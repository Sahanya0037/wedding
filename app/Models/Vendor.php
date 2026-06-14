<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    // Mass Assignment වලින් බේරෙන්න user_id එකත් මේ ලිස්ට් එකටම ඇතුලත් කලා
    protected $fillable = [
        'user_id', 
        'business_name', 
        'category', 
        'phone', 
        'about'
    ];
}