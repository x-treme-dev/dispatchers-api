<?php
namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller; 
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Регистрация для super-админа (только первый пользователь может зарегистрироваться)
    public function register(Request $request)
    {
        // Проверяем, есть ли пользователи в БД
        $isFirstUser = User::count() === 0;
        
        // Если пользователи уже есть - запрещаем регистрацию
        if (!$isFirstUser) {
            return response()->json([
                'success' => false,
                'message' => 'Registration is closed. Only the super-user can register.',
                'error' => 'REGISTRATION_CLOSED'
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);
         

        $role = 'super-admin';
 
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'email_verified_at' => now(),
            'password' => Hash::make($validated['password']),
            'role' => $role,
        ]);
        
        // Удаляем старые токены
        //$user->tokens()->delete();
        //$token = $user->createToken('auth_token_' . $user->role)->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Super-admin created successfully',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
               // 'access_token' => $token,
                //'token_type' => 'Bearer',
                'is_first_user' => true,
            ]
        ], 201);
    }

    // Логин (доступен всем)
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Проверьте логин и пароль или обратитесь к администратору'],
            ]);
        }

        // Удаляем старые токены
        $user->tokens()->delete();
        $token = $user->createToken('auth_token_' . $user->role)->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'User logged in successfully',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]
        ]);
    }

    // Выход
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    }

    // Получение текущего пользователя
    public function user(Request $request)
    {
        return response()->json([
            'success' => true,
            'user' => $request->user(),
        ]);
    }
}