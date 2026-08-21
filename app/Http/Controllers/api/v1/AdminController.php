<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Gate;

class AdminController extends Controller
{
    /**
     * Проверка, является ли текущий пользователь super_admin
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
        /*
        // Проверяем права
        $check = $this->checkSuperAdmin();
        if ($check) return $check;

        return response()->json([
            'success' => true,
            'data' => User::with('filial')->get()
        ]); */
        try {
            // Проверяем, может ли пользователь просматривать список
            if (Gate::denies('viewAny', User::class)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not authorized to view users list.'
                ], 403);
            }

            // Получаем всех пользователей
            $users = User::with('filial')->get();

            // Если текущий пользователь - admin, фильтруем super_admin
            if (auth()->user()->role === 'admin') {
                $users = $users->filter(function ($user) {
                     return in_array($user->role, ['dispatcher', 'service', 'statist']);
                });
            }

            return response()->json([
                'success' => true,
                'data' => $users->values() // Переиндексируем коллекцию
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching users',
                'error' => $e->getMessage()
            ], 500);
        }

    }

   // для super_admin or admin
    public function store(Request $request)
    {
         try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
                'role' => ['required', Rule::in(['admin', 'dispatcher', 'service', 'statist', 'super_admin'])], // <-- ДОБАВИЛИ super_admin
                'filial_id' => 'nullable|integer|exists:filials,id',
            ]);

            // ПРОВЕРКА: Если текущий пользователь - admin и пытается создать admin
            if (auth()->user()->role === 'admin' && $validated['role'] === 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Administrators cannot create other administrators. Only super_admin can do this.'
                ], 403);
            }

            // ПРОВЕРКА: Если текущий пользователь - admin и пытается создать super_admin
            if (auth()->user()->role === 'admin' && $validated['role'] === 'super_admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Administrators cannot create super_admin users.'
                ], 403);
            }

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

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
    }

   /**
 * Обновление пользователя
 * super_admin: может обновить любого
 * admin: может обновить все роли, кроме super_admin и admin
 * user: может обновить только себя
 */

    public function update(Request $request, $id)
    {
            try {
            $user = User::findOrFail($id);

            // Проверяем право на обновление
            if (Gate::denies('update', $user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not authorized to update this user.'
                ], 403);
            }

            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'email' => 'sometimes|string|email|max:255|unique:users,email,' . $id,
                'password' => 'sometimes|string|min:8|confirmed',
                'role' => ['sometimes', Rule::in(['admin', 'dispatcher', 'service', 'statist', 'user'])],
                'filial_id' => 'nullable|integer|exists:filials,id',
            ]);

            // Если обновляется роль, проверяем возможность
            if ($request->has('role')) {
                if (Gate::denies('updateRole', [$user, $request->role])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You are not authorized to change user role.'
                    ], 403);
                }
            }

            // === ПРОВЕРКА FILIAL_ID В ЗАВИСИМОСТИ ОТ РОЛИ ===
            $newRole = $request->input('role', $user->role);
            
            // Роли, для которых НУЖЕН filial_id
            $rolesRequireFilial = ['dispatcher', 'service', 'statist', 'user'];
            
            // Роли, для которых НЕ НУЖЕН filial_id
            $rolesNotRequireFilial = ['admin', 'super_admin'];

            if (in_array($newRole, $rolesRequireFilial)) {
                // Для dispatcher, service, statist, user - filial_id ОБЯЗАТЕЛЕН
                if (!$request->has('filial_id') && !$user->filial_id) {
                    return response()->json([
                        'success' => false,
                        'message' => "Filial ID is required for role '{$newRole}'."
                    ], 422);
                }
            } elseif (in_array($newRole, $rolesNotRequireFilial)) {
                // Для admin и super_admin - filial_id НЕ НУЖЕН
                if ($request->has('filial_id')) {
                    // Если все же передали, то проверяем что он существует
                    if (!Filial::find($request->filial_id)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Selected filial does not exist.'
                        ], 422);
                    }
                }
            }

            // Admin не может менять филиал
            $currentUser = auth()->user();
            if ($currentUser->role === 'admin' && $request->has('filial_id')) {
                if ($user->filial_id !== $request->filial_id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Admin cannot change user\'s filial.'
                    ], 403);
                }
            }

            // Хэшируем пароль если он есть
            if (isset($validated['password'])) {
                $validated['password'] = Hash::make($validated['password']);
            }

            $user->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'User updated successfully',
                'user' => $user->load('filial')
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        $authUser = auth()->user(); // Тот, кто выполняет запрос
        $targetUser = User::findOrFail($id); // Тот, кого хотят удалить
        
        // Не даем удалить самого себя
        if ($targetUser->id === $authUser->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot delete yourself'
            ], 403);
        }
        
        // Не даем удалить супер-админа (никто не может)
        if ($targetUser->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete super_admin'
            ], 403);
        }
        
        // Проверка прав для admin
        if ($authUser->role === 'admin') {
            // Admin НЕ может удалять других admin
            if ($targetUser->role === 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin cannot delete another admin'
                ], 403);
            }
            // Admin может удалять только пользователей с ролями: service, dispatcher, statist, user и т.д.
        }
        
        // Super-admin может удалять всех, кроме себя
    
        
        // Удаляем токены и пользователя
        $targetUser->tokens()->delete();
        $targetUser->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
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