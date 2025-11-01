<?php

namespace App\Http\Controllers;

use App\Models\Quizz;
use App\Models\Ranking;
use App\Models\RegisterUser;
use Auth;
use Illuminate\Http\Request;

class UserViews extends Controller
{
    public function login()
    {
        return view('auth.UserPanelAuth.login');
    }
    public function registration()
    {
        return view('auth.UserPanelAuth.register');
    }
    public function dashboard()
    {
        if (!Auth::guard('customer')->check()) {
            return redirect()->to('/user/Userlogin');
        } else {
            $quizzes = Quizz::withCount('questions')->orderByDesc('created_at')->where('quizzstatus', '=', 'published')->get();
            // dd( $quizzes);
            return view('UserPanel.dashboard', compact('quizzes'));
        }

    }
    public function playQuizz($id)
    {
        if (!Auth::guard('customer')->check()) {
            return redirect()->to('/user/Userlogin');
        } else {
            $quizz = Quizz::with('questions')->findOrFail(decrypt($id));
            // dd( $quizz);
            return view('UserPanel.play', compact('quizz'));
        }

    }
    public function logoutuserpanel()
    {
        Auth::guard('customer')->logout();
        return redirect()->route('user.login');
    }
    public function myrankings($id)
    {
        $decryptedid = decrypt($id);
        $users = RegisterUser::orderByDesc('created_at')->whereIn('id', function ($query) use ($decryptedid) {
            $query->select('user_id')
                ->from('user_answers')
                ->where('quizz_id', $decryptedid);
        })->get();
        $ranks = Ranking::where('quizz_id', $decryptedid)->get();
        return view('UserPanel.myranking',compact('users','ranks'));
    }

}
