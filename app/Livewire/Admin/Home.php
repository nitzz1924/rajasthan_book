<?php

namespace App\Livewire\Admin;

use App\Models\Game;
use App\Models\Registeruser;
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

    public function users()
    {
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }
        $users = Registeruser::all();
        return view('livewire.admin.alluser', ['users' => $users]);
    }   

    public function changeUserStatus($status, $id)
    {
       
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }
        $user = Registeruser::find($id);
        if ($user) {
            $user->status = $status ;
            $user->save();
            return redirect()->route('admin.users')->with('message', 'User status updated successfully.');
        }
        return redirect()->route('admin.users')->with('error', 'User not found.');
    }

    public function addGames()
    {
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }
        return view('livewire.admin.addgames');
    }

    public function storeGame(Request $request)
    {
        // dd($request->all());
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }
        // Validate the request data
        $request->validate([
            'game_name' => 'required|string|max:255',
            'icon' => 'required|string',
            'fileElem' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Adjust max size as needed
             
        ]);

        // Handle file upload
        if ($request->hasFile('fileElem')) {
            $image = $request->file('fileElem');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('assets/uploads/games'), $imageName);
        } else {
            return back()->withErrors(['fileElem' => 'Image upload failed'])->withInput();
        }

        // Store game details in the database
        // Assuming you have a Game model and a corresponding games table
       Game::create([
            'name' => $request->game_name,
            'image' => $imageName,
            'icon' => $request->icon,
        ]);

        return redirect('/admin/games')->with('success', 'Game added successfully.');
    }

    public function games()
    {
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }
        $games = Game::all();
        return view('livewire.admin.gamelist', ['games' => $games]);
    }
    public function changeGameStatus($status, $id)
    {
       
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }
        $game = Game::find($id);
        if ($game) {
            $game->status = $status ;
            $game->save();
            return redirect()->route('admin.gamelist')->with('message', 'Game status updated successfully.');
        }
        return redirect()->route('admin.gamelist')->with('error', 'Game not found.');
    }
    public function deleteGame($id)
    {
       
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }
        $game = Game::find($id);
        if ($game) {
            $game->delete();
            return redirect()->route('admin.gamelist')->with('message', 'Game deleted successfully.');
        }
        return redirect()->route('admin.gamelist')->with('error', 'Game not found.');
    }

    public function editGame($id)
    {
       
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }
        $game = Game::find($id);
        if ($game) {
            return view('livewire.admin.editgame', ['game' => $game]);
        }
        return redirect()->route('admin.gamelist')->with('error', 'Game not found.');
    }

    public function updateGame(Request $request, $id)
    {
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }

        // Find the game by ID
        $game = Game::find($id);
        if (!$game) {
            return redirect()->route('admin.gamelist')->with('error', 'Game not found.');
        }

        // Validate the request data
        $request->validate([
            'game_name' => 'required|string|max:255',
            'icon' => 'required|string',
            'fileElem' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Adjust max size as needed
         
        ]);

        // Handle file upload if a new file is provided
        if ($request->hasFile('fileElem')) {
            $image = $request->file('fileElem');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('assets/uploads/games'), $imageName);
            $game->image = $imageName; // Update image only if a new one is uploaded
        }

        // Update game details
        $game->name = $request->game_name;
        $game->icon = $request->icon;
        $game->save();

        return redirect()->route('admin.gamelist')->with('success', 'Game updated successfully.');
    }
}
