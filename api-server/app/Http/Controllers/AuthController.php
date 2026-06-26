<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only(['username', 'password']);

        $user = User::where('USERNAME', $credentials['username'])->first();

        if (!$user) {
            return response()->json(['message' => 'Username tidak ditemukan'], 401);
        }

        // Cek password langsung tanpa hash
        if ($user->PASSWORD !== $credentials['password']) {
            return response()->json(['message' => 'Password salah'], 401);
        }

        $token = JWTAuth::fromUser($user);

        return response()->json([
            'token' => $token,
            'role' => $user->ROLE,
            'username' => $user->USERNAME,
        ]);
    }

    public function logout()
    {
        JWTAuth::invalidate(JWTAuth::getToken());
        return response()->json(['message' => 'Logout berhasil']);
    }
}
