<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;
    protected $table = "programs";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'program_type_id', 'begins', 'ends',
    ];

    public function program_type()
    {
        return $this->belongsTo('App\Models\ProgramType');
    }

    public function tims()
    {
        return $this->hasMany('App\Models\Tim');
    }

    public function bims()
    {
        return $this->hasMany('App\Models\Bim');
    }

    public function rbnts()
    {
        return $this->hasMany('App\Models\Rbnt');
    }

    public function sims()
    {
        return $this->hasMany('App\Models\Sim');
    }

    public function tis()
    {
        return $this->hasMany('App\Models\Ti');
    }

    public function fms()
    {
        return $this->hasMany('App\Models\Fm');
    }

    public function mees()
    {
        return $this->hasMany('App\Models\Mee');
    }

    public function cemsss()
    {
        return $this->hasMany('App\Models\Cemss');
    }

    public function tlcs()
    {
        return $this->hasMany('App\Models\Tlc');
    }

    public function tlcilrs()
    {
        return $this->hasMany('App\Models\Tlcilr');
    }
    public function count($program_id=null,$center_name=null)
    {
        $db = DB::table($this->program_type()->first()->table)
                ->when($program_id, function ($query, $program_id) { 
                    return $query->where('program_id',$program_id);
                })->when($center_name, function ($query, $center_name) {
                    return $query->where('center',$center_name);
                })->count();
        return $db;
    }
    public function total_participants($skip = 0, $take=50,$program_id=null,$center_name=null)
    {
        if($this->program_type()->first()->table == 'tim' ) {
            return $this->tims()
                ->when($program_id, function ($query, $program_id) {
                    return $query->where('program_id',$program_id);
                })->skip($skip)->take($take)->latest()->get();
        }
        if( $this->program_type()->first()->table == 'bim' ) {
            return $this->bims()->when($program_id, function ($query, $program_id) {
                    return $query->where('program_id',$program_id);
                })->skip($skip)->take($take)->latest()->get();
        }
        if( $this->program_type()->first()->table == 'rbnt' ) {
            return $this->rbnts()->when($program_id, function ($query, $program_id) {
                    return $query->where('program_id',$program_id);
                })->skip($skip)->take($take)->latest()->get();
        }
        if( $this->program_type()->first()->table == 'sim' ) {
            return $this->sims()->when($program_id, function ($query, $program_id) {
                    return $query->where('program_id',$program_id);
                })->skip($skip)->take($take)->latest()->get();
        }
        if( $this->program_type()->first()->table == 'ti' ) {
            return $this->tis()->when($program_id, function ($query, $program_id) {
                    return $query->where('program_id',$program_id);
                })->skip($skip)->take($take)->latest()->get();
        }
        if( $this->program_type()->first()->table == 'fm' ) {
            return $this->fms()->when($program_id, function ($query, $program_id) {
                    return $query->where('program_id',$program_id);
                })->skip($skip)->take($take)->latest()->get();
        }
        if( $this->program_type()->first()->table == 'mee' ) {
            return $this->mees()->when($program_id, function ($query, $program_id) {
                    return $query->where('program_id',$program_id);
                })->skip($skip)->take($take)->latest()->get();
        }
        if( $this->program_type()->first()->table == 'cemss' ) {
            return $this->cemsss()->when($program_id, function ($query, $program_id) {
                    return $query->where('program_id',$program_id);
                })->skip($skip)->take($take)->latest()->get();
        }
        if( $this->program_type()->first()->table == 'tlc' ) {
            return $this->tlcs()->when($program_id, function ($query, $program_id) {
                    return $query->where('program_id',$program_id);
                })->when($center_name, function ($query, $center_name) {
                    return $query->where('center',$center_name);
                })->skip($skip)->take($take)->latest()->get();
        }
        if( $this->program_type()->first()->table == 'tlcilr' ) {
            return $this->tlcilrs()->when($program_id, function ($query, $program_id) {
                    return $query->where('program_id',$program_id);
                })->when($center_name, function ($query, $center_name) {
                    return $query->where('center',$center_name);
                })->skip($skip)->take($take)->latest()->get();
        }
    }

    public function emails()
    {
        return $this->hasMany('App\Email');
    }

    public function smses()
    {
        return $this->hasMany('App\Sms');
    }
}
