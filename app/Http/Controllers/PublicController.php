<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicController extends Controller
{
    public function setLanguage($lang){
        session()->put('locale', $lang);
        return redirect()->back();
    }

    public function dashboard(){
        $articles_user= Auth::user()->articles()->paginate(4);
        return view('user.dashboard', compact('articles_user'));
    }
}
