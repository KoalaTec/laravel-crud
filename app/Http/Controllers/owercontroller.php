<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\owner;

class owercontroller extends Controller
{
    public function owner_view(){
       return view('owner.owner');
    }

    public function owner_add(Request $request){
        $request->validate([
            "name" => "required",
            "surname" => "required",
            "email" => "required",
            "phone" => "required",
            "description" => "required"
        ]);

        owner::insert([
            'name' => $request->name,
            "surname" => $request->surname,
            "email" => $request->email,
            "phone" => $request->phone,
            'description' => $request->description
        ]);
        return redirect()->route('ower.get');
        
    }

    public function owner_get(){
        $alls = owner::all();
        return view('owner.all', compact('alls'));
    }

    public function ower_edit($id){
       $edit = owner::find($id);
       return view('owner.edit', compact('edit'));
    }

    public function ower_update(Request $request,$id){
        owner::findOrFail($id)->update([
            'name' => $request->name,
            'surname' => $request->surname,
            'email' => $request->email,
            'phone' => $request->phone,
            'description' => $request->description
        ]);
        return redirect()->route('ower.get');
    }

    public function ower_delete($id){
        owner::findOrFail($id)->delete();
        return redirect()->back();
    }
}
