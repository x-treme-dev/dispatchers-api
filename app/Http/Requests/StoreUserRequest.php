<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Измените на свою логику авторизации
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'dispatcher', 'service', 'statist'])],
            'filial_id' => ['required', 'integer', 'exists:filials,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'filial_id.required' => 'Необходимо указать ID филиала',
            'filial_id.exists' => 'Филиал с таким ID не существует',
            'role.in' => 'Недопустимая роль. Доступны: admin, dispatcher, service, statist',
            'email.unique' => 'Пользователь с таким email уже существует',
            'password.min' => 'Пароль должен содержать минимум 8 символов',
            'password.confirmed' => 'Пароли не совпадают',
        ];
    }
}