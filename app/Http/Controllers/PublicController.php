<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tlc;
use App\Models\Participant;
use App\Mail\Signup;
use Illuminate\Support\Facades\Mail;
use App\Models\Country;
use App\Models\Cities;
use App\Models\Tlc_leader;


class PublicController extends Controller
{
    //
    public function register_save_tlc(Request $request){
 

        $tlc= new Tlc();
        $participant= new Participant();
        $part1=Participant::where('email', $request->email)->get();
        $check=Participant::where('email', $request->email)->count();

        $center_loc1= Tlc_leader::where('center', $request->center)->get();

        foreach($center_loc1 as $center_loc){
            $data= [
                'title'=> $request->title,
                'name'=> $request->name,
                'package' => $request->tlc_package,
                'center' => $request->center,
                'city' => $request->city,
                'coordinator_name'=> $center_loc->coordinator_name,
                'phone_no'=> $center_loc->phone_no
                
            ];
        }


        if($check>0){

            foreach($part1 as $p){
                $tlc->participant_id = $p->id;
                $tlc->program_id= $request->program_id;
                $tlc->age= $request->age;
                $tlc->born_again= $request->born_again;
                $tlc->when_born_again= $request->when_born_again;

                $tlc->go_with_tkp_for_tlc= $request->go_with_tkp_for_tlc;
                $tlc->vehicle_will_be_available= $request->vehicle_will_be_available;
                $tlc->like_to_be_a_counselor_during_tlc= $request->like_to_be_a_counselor_during_tlc;
                $tlc->involved_in_follow_up= $request->involved_in_follow_up;
                $tlc->know_more_about_missionary_work= $request->know_more_about_missionary_work;
                $tlc->financial_support= $request->financial_support;
                $tlc->additional_information= $request->additional_information;

                $tlc->contact_address= $request->contact_address;
                $tlc->church_affiliation_and_address= $request->church_affiliation_and_address;

                $tlc->tlc_package= $request->tlc_package;
                $tlc->city_participate= $request->city_participate;
                $tlc->city_location= $request->city_location;
                $tlc->country_location= $request->country_location;
                $tlc->city= $request->city;
                $tlc->city_specify= $request->city_specify;
                $tlc->center= $request->center;
                $tlc->attended=0;

                $tlc->save();
                Mail::to($request->email)->send(new Signup($data));


        
        };
        }
        else{

            $participant->passport ="Testing";
            $participant->title =$request->title;
            $participant->name =$request->name;
            $participant->telephone=$request->telephone;
            $participant->email= $request->email;
            $participant->gender= $request->gender;
            $participant->country= $request->country_location;

            $participant->save();
            
            $part2=Participant::where('email', $request->email)->get();

            foreach($part2 as $p2){
                $tlc->participant_id= $p2->id;
                $tlc->program_id= $request->program_id;
                $tlc->age= $request->age;
                $tlc->born_again= $request->born_again;
                $tlc->when_born_again= $request->when_born_again;
        
                $tlc->go_with_tkp_for_tlc= $request->go_with_tkp_for_tlc;
                $tlc->vehicle_will_be_available= $request->vehicle_will_be_available;
                $tlc->like_to_be_a_counselor_during_tlc= $request->like_to_be_a_counselor_during_tlc;
                $tlc->involved_in_follow_up= $request->involved_in_follow_up;
                $tlc->know_more_about_missionary_work= $request->know_more_about_missionary_work;
                $tlc->financial_support= $request->financial_support;
                $tlc->additional_information= $request->additional_information;
        
                $tlc->contact_address= $request->contact_address;
                $tlc->church_affiliation_and_address= $request->church_affiliation_and_address;
        
                $tlc->tlc_package= $request->tlc_package;
                $tlc->city_participate= $request->city_participate;
                $tlc->city_location= $request->city_location;
                $tlc->country_location= $request->country_location;
                $tlc->city= $request->city;
                $tlc->city_specify= $request->city_specify;
                $tlc->center= $request->center;
                $tlc->attended=0;
        
                $tlc->save();
                Mail::to($request->email)->send(new Signup($data));

            }
           
        }


        

        return redirect()->back()->with('message', 'You have successfully registered');

        
    }

    public function form_tlc(){
        $country= Country::all();
        $city= Cities::orderBy("id", "ASC")->get();
        return view('forms/form_tlc', ['country'=> $country, 'city' => $city]);
    }

}
