<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
	public function ping(Request $request)
	{
		$user = $request->user();
		return response()->json([
			'message' => 'pong',
			'user' => $user ? [
				'id' => $user->id,
				'email' => $user->email,
				'name' => $user->name,
			] : null,
		]);
	}
}


