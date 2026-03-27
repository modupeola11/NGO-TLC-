<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campus extends Model
{
    use HasFactory;
    protected $table = "cemss";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'program_id', 'participant_id', 'contact_address', 'school', 'department', 'level', 'fellowship', 'position_held_in_fellowship', 'date_commissioned', 'date_your_tenure_ends', 'expectations', 'attended',
    ];

    protected $casts = [
        'attended', 'boolean',
    ];

    public function program()
    {
        return $this->belongsTo('App\Program');
    }

    public function participant()
    {
        return $this->belongsTo('App\Participant');
    }

    public static function booleanLabel($value) {
        if($value)
            return "<label class='label label-success'>YES</label>";
        else
            return "<label class='label label-danger'>NO</label>";
    }

    public static function booleanTitle($value) {
        if($value)
            return "YES";
        else
            return "NO";
    }
}
