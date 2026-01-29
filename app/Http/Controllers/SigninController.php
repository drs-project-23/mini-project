<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SigninController extends Controller
{
    public function index()
    {
        return view('components.signin');
    }

    public function validate(Request $request)
    {

        $email = $request->email;
        $password = $request->password;

        $user = User::where("email", $email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return response()->json([
                "message" => "Invalid Credentials"
            ], 401);
        }

        session(['user_id' => $user->id]);

        return response()->json([
            "message" => "Login successful",
            "user" => $user
        ]);
    }
}
