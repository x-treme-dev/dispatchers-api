<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Filial;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\FilialsTableSeeder;

class TicketsDeleteTest extends TestCase
{
    use RefreshDatabase;

   
    public function test_authenticated_super_admin_can_delete_ticket()
    {
       
       // Запускаем сидер для филиалов
       $this->seed(FilialsTableSeeder::class);
        
       
       $filial = Filial::find(9);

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

        $loginResponse->assertStatus(200);
        $token = $loginResponse->json('access_token');
     
         // Создаем тестовый тикет
        $ticket = Ticket::create([
            'filial_id' => 1,
            'date' => '2026-08-12',
            'time' => '14:30',
            'service' => 'ГППВ',
            'type' => 'поиск потерь воды',
            'description' => 'поиск',
            'city' => 'Симферополь',
            'street' => 'Ленина',
            'status' => 'active'
        ]);

       

       // Отправляем PUT запрос С ТОКЕНОМ В ЗАГОЛОВКЕ
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->deleteJson("/api/v1/tickets/{$ticket->id}");

        // 4. Проверяем ответ
        $response->assertStatus(200)
            ->assertJson([
                 'success' => true,
                 'message' => 'Ticket deleted successfully'
            ]);

        // Проверяем, что тикет удален
        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }


      public function test_authenticated_admin_can_delete_ticket()
    {
       
       // Запускаем сидер для филиалов
       $this->seed(FilialsTableSeeder::class);
        
       
       $filial = Filial::find(9);

        // Создаем пользователя
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Выполняем вход и получаем токен
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200);
        $token = $loginResponse->json('access_token');
     
         // Создаем тестовый тикет
        $ticket = Ticket::create([
            'filial_id' => 1,
            'date' => '2026-08-12',
            'time' => '14:30',
            'service' => 'ГППВ',
            'type' => 'поиск потерь воды',
            'description' => 'поиск',
            'city' => 'Симферополь',
            'street' => 'Ленина',
            'status' => 'active'
        ]);

       

       // Отправляем PUT запрос С ТОКЕНОМ В ЗАГОЛОВКЕ
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->deleteJson("/api/v1/tickets/{$ticket->id}");

        // 4. Проверяем ответ
        $response->assertStatus(200)
            ->assertJson([
                 'success' => true,
                 'message' => 'Ticket deleted successfully'
            ]);

        // Проверяем, что тикет удален
        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }

    public function test_authenticated_dispatcher_cannot_delete_ticket()
    {
       
       // Запускаем сидер для филиалов
       $this->seed(FilialsTableSeeder::class);
        
       
       $filial = Filial::find(9);

        // Создаем пользователя
        $user = User::create([
            'name' => 'Dispatcher',
            'email' => 'dispatcher@example.com',
            'password' => Hash::make('password123'),
            'role' => 'dispatcher',
            'email_verified_at' => now(),
        ]);

        // Выполняем вход и получаем токен
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'dispatcher@example.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200);
        $token = $loginResponse->json('access_token');
     
         // Создаем тестовый тикет
        $ticket = Ticket::create([
            'filial_id' => 1,
            'date' => '2026-08-12',
            'time' => '14:30',
            'service' => 'ГППВ',
            'type' => 'поиск потерь воды',
            'description' => 'поиск',
            'city' => 'Симферополь',
            'street' => 'Ленина',
            'status' => 'active'
        ]);

       

       // Отправляем PUT запрос С ТОКЕНОМ В ЗАГОЛОВКЕ
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->deleteJson("/api/v1/tickets/{$ticket->id}");

        // 4. Проверяем ответ
        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Access denied. Required roles: super_admin, admin'  
            ]);

        // Проверяем, что тикет НЕ был удален
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'service' => 'ГППВ',
            'city' => 'Симферополь'
        ]);
            
    }


    public function test_authenticated_service_cannot_delete_ticket()
    {
       
       // Запускаем сидер для филиалов
       $this->seed(FilialsTableSeeder::class);
        
       
       $filial = Filial::find(9);

        // Создаем пользователя
        $user = User::create([
            'name' => 'Service',
            'email' => 'service@example.com',
            'password' => Hash::make('password123'),
            'role' => 'service',
            'email_verified_at' => now(),
        ]);

        // Выполняем вход и получаем токен
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'service@example.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200);
        $token = $loginResponse->json('access_token');
     
         // Создаем тестовый тикет
        $ticket = Ticket::create([
            'filial_id' => 1,
            'date' => '2026-08-12',
            'time' => '14:30',
            'service' => 'ГППВ',
            'type' => 'поиск потерь воды',
            'description' => 'поиск',
            'city' => 'Симферополь',
            'street' => 'Ленина',
            'status' => 'active'
        ]);

       

       // Отправляем PUT запрос С ТОКЕНОМ В ЗАГОЛОВКЕ
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->deleteJson("/api/v1/tickets/{$ticket->id}");

        // 4. Проверяем ответ
        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Access denied. Required roles: super_admin, admin'  
            ]);

        // Проверяем, что тикет НЕ был удален
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'service' => 'ГППВ',
            'city' => 'Симферополь'
        ]);
            
    }


    
    
     
     
}