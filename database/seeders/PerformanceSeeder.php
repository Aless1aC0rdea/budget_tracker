<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Date pentru testul de performanță din spec 3.11: un utilizator cu 1.000 de tranzacții.
 * Username „perf”, parola „Perf1234”.
 *
 * Rulare: php artisan db:seed --class=PerformanceSeeder
 */
class PerformanceSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['username' => 'perf'],
            ['email' => 'perf@budget.test', 'password' => 'Perf1234', 'locale' => 'ro']
        );
        $user->budgets()->delete();
        $user->transactions()->delete();
        $user->categories()->delete();
        Category::createDefaultsFor($user);

        $categories = $user->categories()->get();
        $rows = [];
        for ($i = 0; $i < 1000; $i++) {
            $c = $categories[$i % $categories->count()];
            $rows[] = [
                'user_id' => $user->id,
                'category_id' => $c->id,
                'type' => $c->type,
                'amount' => round(5 + ($i * 37 % 900) + ($i % 100) / 100, 2),
                'date' => now()->subDays($i % 365)->format('Y-m-d'),
                'description' => 'Tranzacție de test '.($i + 1),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        foreach (array_chunk($rows, 200) as $chunk) {
            $user->transactions()->getRelated()->newQuery()->insert($chunk);
        }
    }
}
