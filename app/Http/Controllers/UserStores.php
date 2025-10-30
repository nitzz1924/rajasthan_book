<?php

namespace App\Http\Controllers;

use App\Models\Quizz;
use App\Models\RegisterUser;
use Auth;
use Exception;
use Hash;
use DB;
use Illuminate\Http\Request;
use Validator;

class UserStores extends Controller
{
    public function RegisterUser(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'username' => 'required|string|max:255',
                'email' => 'required|email|unique:register_users,email',
                'city' => 'required|string|max:100',
                'state' => 'required|string|max:100',
                'password' => 'required|string|min:6',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $user = new RegisterUser();
            $user->username = $request->username;
            $user->email = $request->email;
            $user->city = $request->city;
            $user->state = $request->state;
            $user->password = Hash::make($request->password);
            $user->save();

            return redirect()->back()->with('success', 'User registered successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    public function LoginUser(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            // 2️⃣ Check if user exists
            $user = RegisterUser::where('email', $request->email)->first();
            if (!$user) {
                return redirect()->back()
                    ->with('error', 'No account found with this email.')
                    ->withInput();
            }

            // 3️⃣ Verify password
            if (!Hash::check($request->password, $user->password)) {
                return redirect()->back()
                    ->with('error', 'Incorrect password. Please try again.')
                    ->withInput();
            }

            Auth::guard('customer')->login($user);
            return redirect()->route('user.dashboard')->with('success', 'Login successful! Welcome back, ' . $user->username . '!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
    public function saveAnswer(Request $request)
    {
        try {
            $data = $request->validate([
                'quizz_id' => 'required|integer',
                'answers' => 'required|array',
                'answers.*.question_id' => 'required|integer',
                'answers.*.answer' => 'nullable|string',
                'reset' => 'nullable|boolean',
            ]);

            $userId = Auth::guard('customer')->user()->id;
            $quizzId = $data['quizz_id'];
            $newAnswers = $data['answers'];

            // ✅ If reset is true → delete existing record first
            if (!empty($data['reset']) && $data['reset'] === true) {
                DB::table('user_answers')
                    ->where('user_id', $userId)
                    ->where('quizz_id', $quizzId)
                    ->delete();
            }

            // ✅ Check if user already has a record
            $existing = DB::table('user_answers')
                ->where('user_id', $userId)
                ->where('quizz_id', $quizzId)
                ->first();

            if ($existing) {
                // Decode existing JSON answers
                $oldAnswers = json_decode($existing->answers, true) ?? [];

                // ✅ Merge (replace existing question_id if already answered)
                $merged = collect($oldAnswers)
                    ->keyBy('question_id')
                    ->merge(collect($newAnswers)->keyBy('question_id'))
                    ->values()
                    ->toArray();

                // ✅ Update existing row
                DB::table('user_answers')
                    ->where('user_id', $userId)
                    ->where('quizz_id', $quizzId)
                    ->update([
                        'answers' => json_encode($merged),
                        'updated_at' => now(),
                    ]);
            } else {
                // ✅ Insert new row if none exists
                DB::table('user_answers')->insert([
                    'user_id' => $userId,
                    'quizz_id' => $quizzId,
                    'answers' => json_encode($newAnswers),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return response()->json(['success' => true]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
    public function updateCompletionStatus(Request $request)
    {
        try {
            $quizzId = $request['quizz_id'];
            $completionstatus = $request['completionstatus'];
            $data = Quizz::find($quizzId)->update([
                'completionstatus' => $completionstatus
            ]);
            return response()->json(['success' => true]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }

    }


}
