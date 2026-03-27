<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;
    protected $table = "participants";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'passport', 'title', 'name', 'telephone', 'email', 'gender', 'country',
    ];

    public function tims()
    {
        return $this->hasMany('App\Tim');
    }

    public function bims()
    {
        return $this->hasMany('App\Bim');
    }

    public function rbnts()
    {
        return $this->hasMany('App\Rbnt');
    }

    public function sims()
    {
        return $this->hasMany('App\Sim');
    }

    public function tis()
    {
        return $this->hasMany('App\Ti');
    }

    public function fms()
    {
        return $this->hasMany('App\Fm');
    }

    public function mees()
    {
        return $this->hasMany('App\Mee');
    }

    public function cemsss()
    {
        return $this->hasMany('App\Cemss');
    }

    public function tlcs()
    {
        return $this->hasMany('App\Tlc');
    }

    public function tlcilrs()
    {
        return $this->hasMany('App\Tlcilr');
    }

    public function all_programs()
    {
        return $this->tims()->get()->concat($this->bims()->get())->concat($this->rbnts()->get())->concat($this->sims()->get())->concat($this->tis()->get())->concat($this->fms()->get())->concat($this->mees()->get())->concat($this->cemsss()->get())->concat($this->tlcs()->get())->concat($this->tlcilrs()->get());
    }

}
