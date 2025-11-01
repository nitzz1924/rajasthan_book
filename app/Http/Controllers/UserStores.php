<?php

namespace App\Http\Controllers;

use App\Models\Quizz;
use App\Models\RegisterUser;
use App\Models\UserAnswer;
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
            dd($e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong !');
        }
    }
    public function saveAnswer(Request $request)
    {
        try {
            $userId = Auth::guard('customer')->id();
            $quizzId = $request['quizz_id'];
            $reset = $data['reset'] ?? false;

            // ✅ Deduplicate new answers within the same request
            $newAnswers = collect($request['answers'])
                ->keyBy('question_id')
                ->values(); // remove duplicates inside request

            // ✅ Fetch or create existing record
            $userAnswer = UserAnswer::firstOrNew([
                'user_id' => $userId,
                'quizz_id' => $quizzId,
            ]);

            if ($reset) {
                $userAnswer->answers = [];
            }

            $existingAnswers = collect($userAnswer->answers ?? []);

            // ✅ Merge old + new (replace if question_id already exists)
            $merged = $existingAnswers
                ->keyBy('question_id')
                ->merge($newAnswers->keyBy('question_id'))
                ->values()
                ->toArray();

            $userAnswer->answers = $merged;
            $userAnswer->save();

            // ✅ Calculate correct answers (where "answer" == "1")
            $answersData = collect($userAnswer->answers);
            $correctAnswers = $answersData->where('answer', '1')->count();
            $totalQuestions = $answersData->count();

            return response()->json([
                'success' => true,
                'correctAnswers' => $correctAnswers,
                'totalQuestions' => $totalQuestions,
            ]);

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
