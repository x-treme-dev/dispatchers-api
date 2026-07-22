<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FilialsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Отключаем проверку внешних ключей
        \DB::statement('SET FOREIGN_KEY_CHECKS=0');

         // 1. Сначала очищаем дочернюю таблицу (tickets)
        \DB::table('tickets')->truncate();
        
        // 2. Потом очищаем родительскую (filials)
        \DB::table('filials')->truncate();

        // Жестко программируем данные
        \DB::table('filials')->insert([
            [
                'filial' => 'Алушта',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'filial' => 'Бахчисарай',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'filial' => 'Белогорск',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'filial' => 'Джанкой',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'filial' => 'Евпатория',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'filial' => 'Керчь',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'filial' => 'Красноперекопск',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'filial' => 'Саки',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'filial' => 'Симферополь',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'filial' => 'Судак',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'filial' => 'Феодосия',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'filial' => 'Ленино',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
