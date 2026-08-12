<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;


class UsersLogoutTest extends TestCase
{
    use RefreshDatabase, WithFaker;

     
      public function test_authenticated_user_can_logout()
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
            ])->postJson('/api/v1/logout');

            // Проверяем успешный ответ
            $response->assertStatus(200)
                ->assertJson([
                     'success' => true,
                    'message' => 'Logged out successfully'
                ]);
        } 

         public function test_unauthenticated_user_cannot_logout()
        {
            $response = $this->postJson('/api/v1/logout');
            
            $response->assertStatus(401)
                ->assertJson([
                    'message' => 'Unauthenticated.'
                ]);
        }

}