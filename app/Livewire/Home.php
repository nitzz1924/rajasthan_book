<?php

namespace App\Livewire;

use App\Models\Otp;
use App\Models\Registeruser;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use App\Models\Game;

class Home extends Component
{
    public function home()
    {
        if (!Auth::guard('customer')->check()) {
            return redirect('/register');
        }
        //all games
        $games = Game::where('status', 'Active')->get();
        return view('livewire.home', compact('games'));
    }

    // registration with otp verification
    public function userRegistration()
    {
        //CHECK Auth
        if (Auth::guard('customer')->check()) {
            return redirect('/');
        }
        return view('auth.web-auth.register');
    }
    public function register(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:registerusers,email',
            'password' => 'required|min:6',
            'number' => 'required|digits:10'
        ]);
        $otpCode = rand(100000, 999999);

        $user = Registeruser::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'number' => $request->number,
            'otp' => $otpCode,
        ]);

        // ye aapko naya created user object dikhayega


        // Send OTP email
        Mail::raw("Your OTP is: $otpCode. It is valid for 5 minutes.", function ($message) use ($user) {
            $message->to($user->email)
                ->subject('Your OTP Code');
        });

        return view('auth.web-auth.register', ['user' => $user])->with('message', 'OTP sent to your email!');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:registerusers,email',
            'otp' => 'required|digits:6',
        ]);

        $user = Registeruser::where('email', $request->email)->first();

        if ($user && $user->otp === $request->otp) {
            // OTP is correct, activate the user

            $user->otp = null; // Clear the OTP after successful verification
            $user->save();

            Auth::guard('customer')->login($user);

            event(new Registered($user));

            return redirect('/')->with('message', 'Registration successful!');
        } else {
            return back()->withErrors(['otp' => 'Invalid OTP. Please try again.'])->withInput();
        }
    }

    public function login(Request $request)
    {
        // dd($request->all());

        $user1 = Registeruser::where('email', $request->email)->first();
        if (!$user1) {
            return back()->withErrors(['emaillogin' => 'Email not registered'])->withInput();
        }

        if ($user1 && !Hash::check($request->password, $user1->password)) {
            return back()->withErrors(['password' => 'Incorrect password'])->withInput();
        }

        if ($user1 && Hash::check($request->password, $user1->password)) {
            Auth::guard('customer')->login($user1);
            return redirect('/')->with('message', 'Login successful!');
        }

    }
    public function logout()
    {
        Auth::guard('customer')->logout();
        return redirect('/register')->with('message', 'Logged out successfully!');
    }
}
