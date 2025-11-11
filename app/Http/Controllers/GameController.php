<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Word;
use App\Models\Game;
use App\Models\User;
use App\Models\Guess;

class GameController extends Controller
{
    
    public function home()
    {
        
        $user = Auth::user();
        if ($user) {
            $game = $user->games()->latest()->first();
        } else {
            $game = null;
        }

        return view('game.home', compact('game'));
    }
    

    public function guestGuess(Request $r)
    {
        $r->validate(['guess' => 'required|string|size:5']);

        $guess = strtolower($r->guess);
        $word = session('wordle_word', 'apple'); // fallback

        if (!session()->has('wordle_word')) {
            session(['wordle_word' => $word]);
        }

        $exists = Word::where('word', $guess)->exists();
        if (!$exists) {
            return back()->withErrors(['guess' => 'Onbekend woord']);
        }

        $result = $this->evaluateGuess($guess, $word);
        $guesses = session('wordle_guesses', []);
        $guesses[] = $result;
        session(['wordle_guesses' => $guesses]);

        return back();
    }

    public function history()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
    
        $games = auth()->user()->games()->latest()->paginate(10);
        return view('game.history', compact('games'));
    }



    protected function evaluateGuess(string $guess, string $target): array
    {
        $guess = str_split($guess);
        $target = str_split($target);
        $result = [];

        for ($i = 0; $i < 5; $i++) {
            $status = $guess[$i] === $target[$i] ? 'correct' :
                      (in_array($guess[$i], $target) ? 'present' : 'absent');
            $result[] = ['letter' => $guess[$i], 'status' => $status];
        }

        return $result;
    }
}
