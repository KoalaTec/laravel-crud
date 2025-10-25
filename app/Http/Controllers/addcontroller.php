<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\add;

class addcontroller extends Controller
{
    public function add(){
        return view('add.add');
    }

    public function add_post(Request $request){
        $request->validate([
            'name' => 'required',
            'surname' => 'required',
            'email' => 'required',
            'image' => 'required',
        ]);
        $image = $request->file('image');
        $image1 = hexdec(uniqid()).$image->getClientOriginalName();
        $image->move(public_path('/image/add/'), $image1);
        $img = '/image/add/' . $image1;

        add::insert([
            'name' => $request->name,
            'surname' => $request->surname,
            'email' => $request->email,
            'image' => $img
        ]);
        return redirect()->back();
    }

    public function add_get(){
        $gets = add::all();
        return view('add.gets', compact('gets'));
    }
}
