<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mee extends Model
{
    use HasFactory;
    protected $table = "mee";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'program_id', 'participant_id', 'age', 'marital_status', 'profession', 'occupation', 'languages_you_speak', 'national_id_card', 'drivers_license', 'international_passport', 'contact_address', 'postal_address', 'next_of_kin', 'next_of_kin_address', 'born_again', 'when_born_again', 'salvation_experience', 'involved_in_evangelism_before', 'ever_led_someone_to_christ', 'expectations', 'tattoo', 'local_church_and_denomination', 'campus_fellowship', 'pastors_name', 'pastors_address', 'role_in_church', 'in_support_of_your_interest_in_missions', 'are_you_in_good_health', 'physically_challenged', 'do_you_drive', 'involved_in_tkp_programs_or_outreaches', 'which_one', 'when_you_participated', 'participated_in_mee_before', 'when_you_participated_in_mee', 'where_do_you_intend_to_participate', 'understanding_of_local_and_global_missions', 'explain_mathew_24_vs_14', 'signature', 'attended',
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
