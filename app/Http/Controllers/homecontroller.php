<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\home;

class homecontroller extends Controller
{
    public function home(){
        return view('home.home');
    }

    public function home_input(Request $request){
        $request->validate([
            'home_title' => 'required',
            'home_description' => 'required',
            'image' => 'required'
        ]);

      $image = $request->file('image');
      $img = $image->getClientOriginalName();
      $image->move(public_path('home/img/'),$img);
      $imgs = 'home/img/'.$img;
      home::insert([
        'home_title' => $request->home_title,
        'home_description' => $request->home_description,
        'image' => $imgs
      ]);
      return redirect()->back();
    }
}
