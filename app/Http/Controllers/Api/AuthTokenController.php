<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * POST /api/login - izdaje Sanctum token za pozive API-ja koji menjaju podatke.
 */
class AuthTokenController extends Controller
{
    /**
     * Proverava email i lozinku i vraca token (200) ili gresku (401).
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Pogrešan email ili lozinka.'], 401);
        }

        return response()->json([
            'token' => $user->createToken('api')->plainTextToken,
            'role' => $user->role,
        ]);
    }
}
