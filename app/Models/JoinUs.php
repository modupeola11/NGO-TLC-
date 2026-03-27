<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JoinUs extends Model
{
    use HasFactory;
    protected $table = "join_us";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'participant_id', 'name', 'telephone', 'email', 'profession', 'address', 'church_affiliation', 'nationality', 'country_of_residence', 'city_of_location', 'i_will_like_to_join_tkp_as',
    ];

    public function participant()
    {
        return $this->belongsTo('App\Participant');
    }
}
