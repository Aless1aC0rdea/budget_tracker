<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Contul demo: username „demo”, parola „Demo1234”.
 * Date de EXEMPLU (nu sunt date reale) pentru ultimele 6 luni, relative la data de azi,
 * plus 3 bugete pe luna curentă: unul verde, unul galben și unul depășit (spec 3.7).
 *
 * Rulare: php artisan db:seed
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['username' => 'demo'],
            ['email' => 'demo@budget.test', 'password' => 'Demo1234', 'locale' => 'ro']
        );

        // Pornim de la zero de fiecare dată când se rulează seeder-ul.
        $user->budgets()->delete();
        $user->transactions()->delete();
        $user->categories()->delete();
        Category::createDefaultsFor($user);

        $cat = $user->categories()->get()->keyBy('system_key');
        $add = function (string $key, float $amount, $date, string $desc) use ($user, $cat) {
            $c = $cat[$key];
            $user->transactions()->create([
                'category_id' => $c->id, 'type' => $c->type, 'amount' => $amount,
                'date' => $date->format('Y-m-d'), 'description' => $desc,
            ]);
        };

        // Lunile anterioare (5 luni): venituri și cheltuieli obișnuite.
        for ($i = 5; $i >= 1; $i--) {
            $m = now()->startOfMonth()->subMonths($i);
            $add('salary', 4200, $m->copy()->day(5), 'Salariu');
            $add('scholarship', 850, $m->copy()->day(12), 'Bursă de merit');
            $add('rent', 1300, $m->copy()->day(2), 'Chirie apartament');
            $add('utilities', 180 + $i * 15, $m->copy()->day(15), 'Curent și internet');
            $add('food', 900 + $i * 40, $m->copy()->day(9), 'Cumpărături Kaufland');
            $add('food', 210.5, $m->copy()->day(21), 'Piață');
            $add('transport', 120, $m->copy()->day(3), 'Abonament CTP');
            $add('entertainment', 95 + $i * 10, $m->copy()->day(18), 'Cinema și ieșire');
        }

        // Luna curentă (doar zile care au trecut deja, ca să nu existe date din viitor).
        $now = now();
        $d = fn (int $day) => $now->copy()->day(min($day, $now->day));
        $add('salary', 4200, $d(5), 'Salariu');
        $add('rent', 1300, $d(2), 'Chirie apartament');
        $add('food', 780.4, $d(6), 'Cumpărături Kaufland');
        $add('food', 402.9, $d(14), 'Cumpărături Lidl');
        $add('transport', 120, $d(3), 'Abonament CTP');
        $add('transport', 141.5, $d(11), 'Taxi');
        $add('entertainment', 85, $d(13), 'Concert');
        $add('health', 64.2, $d(10), 'Farmacie');

        $month = $now->format('Y-m');
        $budget = fn (string $key, float $amount) => $user->budgets()->create([
            'category_id' => $cat[$key]->id, 'month' => $month, 'amount' => $amount,
        ]);
        $budget('food', 1000);         // 1.183,30 din 1.000 -> roșu (depășit cu 183,30 lei)
        $budget('transport', 300);     // 261,50 din 300 = 87,2% -> galben
        $budget('entertainment', 400); // 85 din 400 = 21,3% -> verde
    }
}
