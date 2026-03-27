<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Retired extends Model
{
    use HasFactory;
    protected $table = "rbnt";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'program_id', 'participant_id', 'financial_support', 'material_support', 'pray_for_tkp', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'age', 'contact_address', 'church_affiliation_and_address', 'educational_qualification', 'job_retired_from', 'attended',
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
