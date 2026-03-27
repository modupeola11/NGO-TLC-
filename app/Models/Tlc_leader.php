<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tlc_leader extends Model
{
    use HasFactory;
    protected $table = "tlc_leader";

    protected $fillable = [
        'id', 'center', 'coordinator_name', 'phone_no', 'phone_no2', 'country'
    ];
}
