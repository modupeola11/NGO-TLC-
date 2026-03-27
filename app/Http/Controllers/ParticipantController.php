<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tim;
use App\Models\Bim;
use App\Models\Student;
use App\Models\Campus;
use App\Models\Ilr;
use App\Models\Joinus;
use App\Models\Mee;
use App\Models\Retired;
use App\Models\Tentmaker;
use App\Models\Tlc;
use App\Models\Program;
use App\Models\Participant;
use App\Models\Tlc_leader;

use App\Mail\Signup;
use Illuminate\Support\Facades\Mail;

class ParticipantController extends Controller
{
        // List of all programs
        public function total_participants(){
            $paticipant= Program::get()->count();
            $people= Participant::all();
    
            return view('dashboard', ['participant' => $participant, 'people' => $people]);
        }

        public function tim(){
            $teacher = Tim::all();
            return view('admin/tim', ['teacher' => $teacher]);
        }

        public function bim(){
            $banker = Bim::all();
            return view('admin/bim', ['banker' => $banker]);
        }

        public function student(){
            $student = Student::all();
            return view('admin/student', ['student' => $student]);
        }

        public function campus(){
            $campus = Campus::all();
            return view('admin/campus', ['campus' => $campus]);
        }

        public function ilr(){
            $ilr = Ilr::all();
            return view('admin/ilr', ['ilr' => $ilr]);
        }

        public function joinus(){
            $joinus = Joinus::all();
            return view('admin/joinus', ['joinus' => $joinus]);
        }

        public function mee(){
            $mee = Mee::all();
            return view('admin/mee', ['mee' => $mee]);
        }

        public function retired(){
            $retired = Retired::all();
            return view('admin/retired', ['retired' => $retired]);
        }

        public function tentmaker(){
            $tentmaker = Tentmaker::all();
            return view('admin/tentmaker', ['tentmaker' => $tentmaker]);
        }

        public function tlc(){
            $tlc = Tlc::with('participant')->with('program')->orderBy('created_at', 'DESC')->get();
            return view('admin/tlc', ['tlc' => $tlc]);
        }

        public function tlc_leader(){
            $leader= Tlc_leader::orderBy('id', 'ASC')->get();
            return view('admin/tlc_leader', ['leader' => $leader]);
        }

        public function add_leader(Request $request){
            $leader= new Tlc_leader();
            $leader->center=$request->center;
            $leader->coordinator_name= $request->coordinator_name;
            $leader->phone_no = $request->phone_no;
            $leader->phone_no2= $request->phone_no2;
            $leader->country = $request->country;
            $leader->save();
            return redirect()->back()->with('message', 'Record added successfully');
        }

        public function edit_leader($id){
            $leader= Tlc_leader::where('id', $id)->get();
            return view('admin/edit_leader', ['leader' => $leader]);
        }

        public function update(Request $request, $id){
            Tlc_leader::findOrFail($id)->update($request->all());

            return redirect()->back()->with('message', 'Record updated successfully');
        }

        public function delete($id){
            $tlc_delete = Tlc_leader::where('id', $id)->delete();
            return redirect()->back()->with('message101', 'Record deleted successfully');
        }

        public function program(){
            $program = Program::all();
            return view('admin/program', ['program' => $program]);
        }

        public function participant(){
            $participant = Participant::all();
            return view('admin/participant', ['participant' => $participant]);
        }


        public function testing(){

           
            dd("Email has been sent");
        }
    
}
