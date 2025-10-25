<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\first;

class firstcontroller extends Controller
{
    public function first(){
        return view('first.myfirst');
    }

    public function first_add(Request $request){
        $request->validate([
            'my_title' => 'required',
            'my_description' => 'required',
            'image' => 'required'
        ]);
        $image = $request->file('image');
        $img = $image->getClientOriginalName();
        $image->move(public_path('image/first'),$img);
        $imgs = 'image/first/'.$img;
        first::insert([
            'my_title' => $request->my_title,
            'my_description' => $request->my_description,
            'image' => $imgs
        ]);
        return redirect()->route('first.all');
    }

    public function first_all(){
        $first = first::all();
        return view('first.firstall', compact('first'));
    }

    public function first_edit($id){
        $edit = first::findOrFail($id);
        return view('first.edit', compact('edit'));
    }
}
