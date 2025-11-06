<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        return view('home');
    }

    public function about(){
        return view('about');
    }

    public function service(){
        return view('service');
    }
    public function calibration(){
        return view('calibration');
    }

    public function Research(){
        return view('R&D');
    }

    public function contact(){
        return view('contact');
    } 

    public function compliance(){
        return view('compliance');
    } 
    public function document(){
        return view('document');
    } 

   
}
