<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\bank;
use App\Models\transaction;

class bankcontroller extends Controller
{
    public function bank(){
        return view('bank.bank');
    }

    public function bank_add(Request $request){
        $request->validate([
            'name' => 'required',
            'surname' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'balance' => 'required',
            'image' => 'required'
        ]);

        $image = $request->file('image');
        $img = hexdec(uniqid()). ' . '.$image->getClientOriginalExtension();
        $image->move(public_path('img/bank/'), $img);
        $images = 'img/bank/'.$img;
        
        bank::insert([
            'name' => $request->name,
            'surname' => $request->surname,
            'email' => $request->email,
            'phone' => $request->phone,
            'balance' => $request->balance,
            'image' => $images
        ]);
        return redirect()->route('all');
    }

    public function deposit(){
        return view('bank.deposit');
    } 

    public function bank_deposit(Request $request){
        $sender = bank::where('phone', $request->sender)->first();
        $reciever = bank::where('phone',$request->reciever)->first();
        $amount = $request->amount;
        if($sender->balance < $amount){
            return redirect()->route('all');
        }
        bank::where('phone',$request->sender)->update([
            'balance' => $sender->balance - $amount
        ]);

        bank::where('phone',$request->reciever)->update([
            'balance' => $reciever->balance + $amount
        ]);

        transaction::insert([
            'sender' => $request->sender,
            'reciever' => $request->reciever
        ]);

        return redirect()->back();   
        
      
    }
}
