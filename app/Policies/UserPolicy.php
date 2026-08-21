<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Только super_admin и admin могут видеть список пользователей
        return in_array($user->role, ['super_admin', 'admin']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        // Super admin видит всех
        if ($user->role === 'super_admin') {
            return true;
        }

        // Admin видит всех, кроме super_admin
        if ($user->role === 'admin') {
            return $model->role !== 'super_admin';
        }

        // Обычный пользователь видит только себя
        return $user->id === $model->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Только super_admin и admin могут создавать пользователей
        return in_array($user->role, ['super_admin', 'admin']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        if ($user->role === 'super_admin') {
            return true;
        }

        // Admin может обновлять все роли, кроме super_admin и admin
        if ($user->role === 'admin') {
            // Нельзя обновить super_admin
            if ($model->role === 'super_admin') {
                return false;
            }
            
            // Нельзя обновить admin
            if ($model->role === 'admin') {
                return false;
            }
            
            // Admin может обновить dispatcher, service, statist, user
            return in_array($model->role, ['dispatcher', 'service', 'statist', 'user']);
        }
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        // Super admin может удалять любого пользователя
        if ($user->role === 'super_admin') {
            return true;
        }

        // Admin может удалять только user (не admin и не super_admin)
        if ($user->role === 'admin') {
            // Нельзя удалить super_admin и admin
            // Можно удалять все остальные роли: dispatcher, service, statist, user
            return !in_array($model->role, ['super_admin', 'admin']);
        }

        // Обычный пользователь не может удалять никого
        return false;
    }

    /**
     * Determine whether the user can view users by filial.
     */
    public function viewByFilial(User $user, int $filialId): bool
    {
        // Super admin может просматривать пользователей любого филиала
        if ($user->role === 'super_admin') {
            return true;
        }

        // Admin может просматривать только свой филиал
        if ($user->role === 'admin') {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can view users by role.
     */
    public function viewByRole(User $user, string $role): bool
    {
        // Super admin может просматривать пользователей с любой ролью
        if ($user->role === 'super_admin') {
            return true;
        }

        // Admin может просматривать только user и admin (не super_admin)
        if ($user->role === 'admin') {
            return in_array($role, ['user', 'admin']);
        }

        return false;
    }

    /**
     * Determine whether the user can create a user with specific role.
     */
    public function createWithRole(User $user, string $role): bool
    {
        // Super admin может создавать пользователей с любой ролью
        if ($user->role === 'super_admin') {
            return true;
        }

        // Admin может создавать только user и admin (не super_admin)
        if ($user->role === 'admin') {
            return in_array($role, ['user', 'admin']);
        }

        return false;
    }

    /**
     * Determine whether the user can update user's role.
     */
    public function updateRole(User $user, User $model, string $newRole): bool
    {
        // Super admin может менять роль любого пользователя
        if ($user->role === 'super_admin') {
            return true;
        }

        // Admin не может менять роль super_admin
        if ($model->role === 'super_admin') {
            return false;
        }

        // Admin не может менять роль admin
        if ($model->role === 'admin') {
            return false;
        }

        // Admin может менять роль только на dispatcher, service, statist
        if ($user->role === 'admin') {
            return in_array($newRole, ['dispatcher', 'service', 'statist']);
        }

        // Обычный пользователь не может менять роли
        return false;
    }

    
}