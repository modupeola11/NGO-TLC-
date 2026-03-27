<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Program;
use App\Models\Participant;
use App\Models\JoinUs;
use App\Models\TlcCenter;

class ProgramController extends Controller
{
    // List of all programs
    public function total_programs(){
        $program= Program::get()->count();
        $participant= Participant::count();
        $join_us = JoinUs::get()->count();
        $tlc_center= TlcCenter::get()->count();
        $people= Participant::limit(30)->get();

        return view('dashboard', ['program' => $program,
                                 'participant' => $participant,
                                 'join_us' => $join_us, 
                                 'tlc_center' => $tlc_center,
                                 'people' => $people
                                ]);
    }


   
}
