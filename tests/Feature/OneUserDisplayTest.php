<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;


class OneUserDisplayTest extends TestCase
{
    use RefreshDatabase, WithFaker;

        public function test_authenticated_user_can_get_profile_data()
        {
            // Создаем пользователя
            $user = User::create([
                'name' => 'Super Admin',
                'email' => 'super@admin.com',
                'password' => Hash::make('password123'),
                'role' => 'super_admin',
                'email_verified_at' => now(),
            ]);

            // Выполняем вход и получаем токен
            $loginResponse = $this->postJson('/api/login', [
                'email' => 'super@admin.com',
                'password' => 'password123',
            ]);

            $token = $loginResponse->json('access_token');

            // Запрос к защищенному маршруту с токеном
            $response = $this->withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->getJson('/api/v1/user');

            // Проверяем успешный ответ
            $response->assertStatus(200)
                ->assertJson([
                    'id' => $user->id,
                    'name' => 'Super Admin',
                    'email' => 'super@admin.com',
                    'role' => 'super_admin',
                ])
                ->assertJsonStructure([
                    'id',
                    'name',
                    'email',
                    'role',
                    'email_verified_at',
                    'created_at',
                    'updated_at',
                ]);
        }


}



