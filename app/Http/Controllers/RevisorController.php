<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Article;
use App\Mail\BecomeRevisor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Artisan;
use Symfony\Contracts\Service\Attribute\Required;

class RevisorController extends Controller
{
    public function index(){
        $article_to_check =Article::where('is_accepted', null)->orderBy('created_at','asc')->get();
        $article_accepted =Article::orderBy('created_at','asc')->get();
        return view('revisor.index', compact('article_to_check', 'article_accepted'));
    }

    public function accept (Request $request, Article $article) {

        $article->setAccepted(true);
        // dd($request->tag);
        if($request->tag){
            $article->tags()->attach($request->tag);
            $article->save();

        };
        return redirect()->route('revisor.index')->with('success',"Hai accettato l'articolo $article->title");

    }
    public function reject (Article $article) {

        $article->setAccepted(false);
        return redirect()->route('revisor.index')->with('alert',"Hai rifiutato l'articolo $article->title");

    }

    public function becomeRevisor () {

        // $request->validate(['name'=>'required','email'=>'required']);

        Mail::to('admin@tg2t.it')->send(new BecomeRevisor(
            Auth::user()
        ));

        return redirect()->back()->with('bomba', 'Bomba! Hai richiesto di diventare Revisore... Le faremo sapere! ');
    }


    /* Rendere un Utente Revisore */
    public function makeRevisor(User $user) {
        Artisan::call('app:make-user-revisor', ['email' => $user->email]);
        return redirect()->back();
    }

}
