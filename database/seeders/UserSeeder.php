<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name'     => 'Vitin',
            'age'      => 24,
            'email'    => 'teste@teste.com',
            'password' => 'password123',
            'balance'  => 0,
        ]);

        $transactions = [
            ['description' => 'Salário',     'type' => 'credit', 'value' => 3500.00],
            ['description' => 'Aluguel',      'type' => 'debit',  'value' => 1200.00],
            ['description' => 'Supermercado', 'type' => 'debit',  'value' => 450.00],
            ['description' => 'Freelance',    'type' => 'credit', 'value' => 800.00],
            ['description' => 'Conta de luz', 'type' => 'debit',  'value' => 180.00],
            ['description' => 'Netflix',      'type' => 'debit',  'value' => 55.90],
        ];

        foreach ($transactions as $data) {
            $user->transactions()->create($data);
        }

        $credits = $user->transactions()->where('type', 'credit')->sum('value');
        $debits  = $user->transactions()->where('type', 'debit')->sum('value');
        $user->update(['balance' => $credits - $debits]);
    }
}