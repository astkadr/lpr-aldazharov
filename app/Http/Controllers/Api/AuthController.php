<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ApiFormat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Введите email.',
            'email.email' => 'Введите корректный email.',
            'password.required' => 'Введите пароль.',
            'password.string' => 'Пароль должен быть строкой.',
        ]);

        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return ApiFormat::error('Неверный email или пароль', 401);
        }

        return ApiFormat::success([
            'token' => $user->createToken('postman', ['*'], now()->addDay())->plainTextToken,
            'token_type' => 'Bearer',
        ]);
    }
}
