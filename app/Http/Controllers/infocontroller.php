<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\info;

class infocontroller extends Controller
{
    public function register(){
        return view('enter.register');
    }

    public function put(Request $request){
       $request->validate([
        'name' => 'required',
        'surname' => 'required',
        'about_you' => 'required',
        'email' => 'required'
       ]);
        
       info::insert([
        'name' => $request->name,
        'surname' => $request->surname,
        'about_you' => $request->about_you,
        'email' => $request->email
       ]);
       return redirect()->back();

    }
    public function all(){
        $all = info::latest()->get();
        return view('enter.all', compact('all'));
    }

    public function edit($id){
        $edit = info::findOrFail($id);
        return view('enter.edit', compact('edit'));
    }

    public function update(Request $request, $id){
        info::findOrFail($id)->update([
            'name' => $request->name,
            'surname' => $request->surname,
            'about_you' => $request->about_you,
            'email' => $request->email 
        ]);
        return redirect()->route('all');
    }

    public function delete($id){
        info::findOrFail($id)->delete();
        return redirect()->back();
    }
   
}
