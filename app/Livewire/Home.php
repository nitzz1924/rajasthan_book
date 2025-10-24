<?php

namespace App\Livewire;

use App\Models\Number;
use App\Models\Otp;
use App\Models\Registeruser;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Component;
use App\Models\Game;

use App\Models\predictresult;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class Home extends Component
{
    public function home()
    {
        if (!Auth::guard('customer')->check()) {
            return redirect('/register');
        }
        //all games

        $games = Game::where('status', 'Active')->get();
        $predictdata = predictresult::get();
        foreach ($predictdata as $predict) {
            $predict->gameid =  Game::where('id', $predict->gameid)->value('name');
            $predict->icon =  Game::where('id', $predict->gameid)->value('icon');
        }

        return view('livewire.home', compact('games', 'predictdata'));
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


    public function apidata(Request $request)
    {
        $today = Carbon::today();
        $panna = $request->input('panna');    // "550"
        $pair = $request->input('pair');     // 10
        $single = $request->input('single');  // 0
        $gameid = $request->input('gameid');  // 4
        $records = predictresult::where('gameid', $request->input('gameid'))->whereDate('created_at', $today)->first();

        if ($records) {
            $records->panna = $panna;
            $records->pair =   $pair;
            $records->single = $single;
            $records->save();
            return response()->json([
                'message' => 'Prediction Update Successfully ',
                'data' => $records,
            ]);
        }
        $result = predictresult::create([

            'gameid' => $panna,
            'panna' => $pair,
            'pair' => $single,
            'single' => $gameid,
        ]);

        // ✅ Log the inserted data

        return response()->json([
            'success' => true,
            'message' => 'Predict Result inserted successfully',
            'data' => $result
        ], 201);
    }

    public function getnumber($usernumber)
    {
        $single_data = Number::where('number', $usernumber)->value('one_digit');
        $single_data_arr = explode(',', $single_data);
        $three_digit_arr = [];

        $single_number = $single_data_arr[rand(0, 3)];
        $double_digit_arr =  explode(',', Number::where('number', $single_number)->value('two_digit'));
        $double_number = $double_digit_arr[rand(0, 10)];
        $record = Number::where('number', $double_number%10)
            ->select('three_digit_count', 'three_digit_total')
            ->first(); // use first() instead of get() to get single record
        $record2 = Number::where('number', intval($double_number/10))
            ->select('three_digit_count', 'three_digit_total')
            ->first(); // use first() instead of get() to get single record

        if ($record && $record2) {
            // store as an array
            $three_digit_arr[] = [
                'three_digit_count' => $record->three_digit_count,
                'three_digit_total' => $record->three_digit_total
            ];
            $three_digit_arr[] = [
                'three_digit_count' => $record2->three_digit_count,
                'three_digit_total' => $record2->three_digit_total
            ];
            // $three_digit_arr[] = $record->three_digit_count;
            // $three_digit_arr[] = $record->three_digit_total;
        }
     

        return response()->json([
            'single_data_arr' => $single_data_arr,
            'double_digit_arr' => $double_digit_arr,
            'three_digit_arr' => $three_digit_arr,
            'double_number' => $double_number,
            'single_number' => $single_number
        ]);
    }
}
