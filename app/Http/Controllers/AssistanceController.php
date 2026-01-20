<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AssistanceController extends Controller
{
    public function contacts()
    {
        return view('pages.contacts');
    }

    public function sendMail(Request $request)
    {
        $request->validate([
            'name'=>'required|min:3',
            'email'=>'required|email',
            'messageText'=>'required',
        ]);
        Mail::to('admin-example@gmail.com')->send(new ContactMail(
        $request->name,
        $request->email,
        $request->messageText));
        return redirect()->route('welcome')->with('success', 'Messaggio inviato correttamente!');
    }
}
