<?php

namespace App\Http\Controllers;

use App\Models\UserToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $user = Auth::user();

        // Delete old tokens (optional cleanup)
        $user->tokens()->delete();

        // Generate new token (store hash for security)
        $plainToken = Str::random(60);

        $token = UserToken::create([
            'user_id'   => $user->id,
            'token'     => hash('sha256', $plainToken),
            'expires_at'=> now()->addHours(2), // expires in 2 hours
        ]);

        return response()->json([
            'user'  => $user,
            'token' => $plainToken,
            'expires_at' => $token->expires_at,
        ]);
    }

    public function logout(Request $request)
    {
        $token = $request->bearerToken();
        if ($token) {
            UserToken::where('token', hash('sha256', $token))->delete();
        }
        return response()->json(['message' => 'Logged out']);
    }

	public function me(Request $request)
	{
		$user = $request->user();
		return response()->json([
			'id' => $user->id,
			'name' => $user->name,
			'email' => $user->email,
		]);
	}
}


