<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bim extends Model
{
    use HasFactory;
    protected $table = "bim";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'program_id', 'participant_id', 'become_a_member_of_bim', 'know_more_about_missionary_work', 'visit_mission_fields', 'i_am_a_banker', 'other_inquiries', 'contact_address', 'bank_address', 'postal_address', 'attended',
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
