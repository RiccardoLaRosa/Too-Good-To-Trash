<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Mail\BecomeRevisor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Symfony\Contracts\Service\Attribute\Required;

class RevisorController extends Controller
{
    public function index(){
        $article_to_check =Article::where('is_accepted', null)->orderBy('created_at','asc')->get();
        return view('revisor.index', compact('article_to_check'));
    }

    public function accept (Article $article) {

        $article->setAccepted(true);
        return redirect()->back()->with('success',"Hai accettato l'articolo $article->title");

    }
    public function reject (Article $article) {

        $article->setAccepted(false);
        return redirect()->back()->with('alert',"Hai rifiutato l'articolo $article->title");

    }

    public function becomeRevisor (Request $request ) {

        $request->validate(['name'=>'required','email'=>'required']);

        Mail::to('admin@tg2t.it')->send(new BecomeRevisor(
            $request->name,
            $request->email
        ));

        return redirect()->back()->with('bomba', 'Bomba! Hai richiesto di diventare Revisore... Le faremo sapere! ');
    }


}
