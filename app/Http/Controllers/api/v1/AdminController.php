<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    /**
     * Проверка, является ли текущий пользователь super-admin
     */
    private function checkSuperAdmin()
    {
        if (!auth()->user() || !auth()->user()->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Only super-admin can perform this action.'
            ], 403);
        }
        return null;
    }

    // Список всех пользователей
    public function index()
    {
        // Проверяем права
        $check = $this->checkSuperAdmin();
        if ($check) return $check;

        return response()->json([
            'success' => true,
            'data' => User::with('filial')->get()
        ]);
    }

    // Создание пользователя (только super-admin)
    public function store(Request $request)
    {
        // Проверяем права
        $check = $this->checkSuperAdmin();
        if ($check) return $check;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', Rule::in(['admin', 'dispatcher', 'service', 'statist'])],
            'filial_id' => 'nullable|integer|exists:filials,id', // сделали необязательным
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'email_verified_at' => now(),
            'filial_id' => $validated['filial_id'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User created successfully',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'filial_id' => $user->filial_id,
                'created_at' => $user->created_at,
            ]
        ], 201);
    }

    // Обновление пользователя (только super-admin)
    public function update(Request $request, $id)
    {
        // Проверяем права
        $check = $this->checkSuperAdmin();
        if ($check) return $check;

        $user = User::findOrFail($id);
        
        // Не даем изменить супер-админа
        if ($user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot modify super-admin user'
            ], 403);
        }
        
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $id,
            'password' => 'sometimes|string|min:8|confirmed',
            'role' => ['sometimes', Rule::in(['admin', 'dispatcher', 'service', 'statist'])],
            'filial_id' => 'nullable|integer|exists:filials,id',
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully',
            'user' => $user->load('filial')
        ]);
    }

    // Удаление пользователя (только super-admin)
    public function destroy($id)
    {
        // Проверяем права
        $check = $this->checkSuperAdmin();
        if ($check) return $check;

        $user = User::findOrFail($id);
        
        // Не даем удалить самого себя
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot delete yourself'
            ], 403);
        }
        
        // Не даем удалить супер-админа
        if ($user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete super-admin user'
            ], 403);
        }
        
        $user->tokens()->delete();
        $user->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }

    // Получить пользователей по филиалу
    public function getByFilial($filialId)
    {
        $check = $this->checkSuperAdmin();
        if ($check) return $check;

        $users = User::where('filial_id', $filialId)
                     ->with('filial')
                     ->get();
        
        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    // Получить пользователей по роли
    public function getByRole($role)
    {
        $check = $this->checkSuperAdmin();
        if ($check) return $check;

        $users = User::where('role', $role)
                     ->with('filial')
                     ->get();
        
        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }
}