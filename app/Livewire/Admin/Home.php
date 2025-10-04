<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Home extends Component
{
    public function adminDashboard()
    {
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }
        return view('livewire.admin.home');
    }
    public function adminRegister(Request $request)
    {
        // Handle admin registration logic here
        // dd($request->all());
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);
        return back()->with('success', 'Admin registered successfully.');
    }

    public function adminLogin(Request $request)
    { 

         
        // Handle admin login logic here
        $user = User::where('email', $request->email)->first();
       
        if (!$user) {
            return back()->withErrors(['emaillogin' => 'Email not registered'])->withInput();
        }

        if ($user && !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Incorrect password'])->withInput();
        }

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::guard('web')->login($user);
            return redirect('admin/')->with('message', 'Login successful!');
        }
    }
    public function logout()
    {
        Auth::guard('web')->logout();
        return redirect('/admin/login')->with('message', 'Logged out successfully.');
    }
}
