<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ConttactController extends Controller
{
    
    public function index(){
        $data = [
            'email' => 'rafidzakiananta@gmail.com',
            'phone' => '083822255786'
        ];
        return view('contact',compact('data'));
    }

}
