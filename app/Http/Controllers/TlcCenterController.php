<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TlcCenter;

class TlcCenterController extends Controller
{
    //
    public function tlc_center(){
        $center= TlcCenter::all();
        return view('admin/tlccenter', ['center' => $center]);
    }
}
