<?php
namespace Tests\Feature;

use App\Models\User;
use App\Models\Ticket; 
use App\Models\Filial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use Database\Seeders\FilialsTableSeeder;


class TicketsDisplayTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
        public function test_authenticated_user_can_view_tickets()
        {

            
            $this->seed(FilialsTableSeeder::class);  // ← Запускаем сидер
            
            // 1. Создаем пользователя
            $user = User::create([
                'name' => 'Super Admin',
                'email' => 'super@admin.com',
                'password' => Hash::make('password123'),
                'role' => 'super_admin',
                'email_verified_at' => now(),
            ]);
            
          

            // 3. Создаем 3 тикета
            Ticket::factory()->count(3)->create();

            // 4. Вход и получение токена
            $loginResponse = $this->postJson('/api/login', [
                'email' => 'super@admin.com',
                'password' => 'password123',
            ]);

            $token = $loginResponse->json('access_token');

            // 5. Запрос к тикетам
            $response = $this->withToken($token)->getJson('/api/v1/tickets');

            // 6. Проверяем ответ
            $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'filial',
                            'date',
                            'time',
                            'type',
                            'description',
                            'radio',
                            'phone',
                            'district',
                            'city',
                            'street',
                            'building',
                            'addressmap',
                            'notes',
                            'cityarea',
                            'image',
                            'createdAt',
                            'updatedAt',
                        ]
                    ]
                ])
                ->assertJsonCount(3, 'data');
        }
}