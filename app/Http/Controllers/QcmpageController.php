<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QcmpageController extends Controller
{
    function index(){
        return view('qcmpage');
    }
}
