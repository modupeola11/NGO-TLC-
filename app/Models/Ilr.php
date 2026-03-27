<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ilr extends Model
{
    use HasFactory;
    protected $table = "tlcilr";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'program_id', 'participant_id', 'age', 'contact_address', 'church_affiliation_and_address', 'born_again', 'when_born_again', 'center', 'role', 'number_of_people_to_expect_from_your_center', 'attended_before', 'pioneer', 'pioneer_where', 'pioneer_country', 'expectations', 'attended',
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
