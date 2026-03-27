<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tlc extends Model
{
    use HasFactory;
    protected $table = "tlc";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'program_id', 'participant_id', 'go_with_tkp_for_tlc', 'financial_support', 'vehicle_will_be_available', 'like_to_be_a_counselor_during_tlc', 'involved_in_follow_up', 'know_more_about_missionary_work', 'age', 'contact_address', 'church_affiliation_and_address', 'born_again', 'when_born_again', 'additional_information', 'tlc_package', 'city_participate', 'city_location', 'country_location', 'city', 'city_specify', 'center', 'attended',
    ];

    protected $casts = [
        'attended', 'boolean',
    ];

    public function program()
    {
        return $this->belongsTo('App\Models\Program');
    }

    public function participant()
    {
        return $this->belongsTo('App\Models\Participant');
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
