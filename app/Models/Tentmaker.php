<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tentmaker extends Model
{
    use HasFactory;
    protected $table = "ti";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'program_id', 'participant_id', 'date_of_birth', 'marital_status', 'spouse_nationality', 'profession', 'occupation', 'academic_attainment', 'contact_address', 'postal_address', 'born_again', 'when_born_again', 'salvation_experience', 'definite_call_into_missions', 'definite_call_into_missions_how', 'what_aspect_of_missions', 'field_of_service', 'involved_in_evangelism_before', 'ever_led_someone_to_christ', 'expectations', 'how_long_do_you_intend_to_serve', 'steps_after_the_training', 'local_church_and_denomination', 'pastors_name', 'role_in_church', 'are_you_in_good_health', 'languages_you_speak', 'what_you_do_for_relaxation','if_admitted_can_you_forsee_any_hinderance', 'additional_information', 'signature', 'date', 'edition', 'attended',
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
