<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\Bulk;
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

class EmailController extends Controller
{
    //
    public function sendmail(Request $request){

        $name= $request->name;
        $email= $request->email;
        $message= $request->message;
        
        $data= [
            'name'=> $name,
            'email'=> $email,
            'message' => $message
        ];

        $mails= ['solomonaiyede@gmail.com', 'solomonaiyede@gmail.com'];

        foreach($mails as $m){
            Mail::to($m)->send(new Bulk($data));

        }

        return redirect()->back()->with("message", "Email has been sent successfully");
    }

    public function autoload($id){

        $data= Participant::where('telephone', $id)->get();
        return response()->json([
            'name' => $data
        ]);
    }
}
