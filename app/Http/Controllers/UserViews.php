<?php

namespace App\Http\Controllers;

use App\Models\Quizz;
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

}
