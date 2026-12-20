<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * Categorie de venituri sau de cheltuieli (spec 3.6).
 */
class Category extends Model
{
    public const INCOME = 'income';
    public const EXPENSE = 'expense';

    /**
     * Categoriile predefinite primite la crearea contului (spec 3.6), în ordinea din specificație.
     * Cheia este folosită pentru traducere (lang/ro/categories.php, lang/en/categories.php);
     * valoarea este numele salvat în baza de date (în română).
     */
    public const DEFAULTS = [
        self::EXPENSE => [
            'food' => 'Mâncare',
            'rent' => 'Chirie',
            'utilities' => 'Utilități',
            'transport' => 'Transport',
            'health' => 'Sănătate',
            'entertainment' => 'Distracție',
            'other_expense' => 'Altele',
        ],
        self::INCOME => [
            'salary' => 'Salariu',
            'scholarship' => 'Bursă',
            'other_income' => 'Alte venituri',
        ],
    ];

    protected $fillable = ['user_id', 'name', 'type', 'system_key'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Numele afișat: categoriile predefinite se traduc, cele proprii ale utilizatorului
     * se afișează exact cum au fost scrise (spec 3.10).
     */
    public function displayName(): string
    {
        return $this->system_key ? __('categories.'.$this->system_key) : $this->name;
    }

    /** Creează categoriile predefinite pentru un cont nou (spec 3.2 și 3.6). */
    public static function createDefaultsFor(User $user): void
    {
        foreach (self::DEFAULTS as $type => $categories) {
            foreach ($categories as $key => $name) {
                $user->categories()->create(['name' => $name, 'type' => $type, 'system_key' => $key]);
            }
        }
    }

    /**
     * Categoriile unui utilizator, de un anumit tip (sau toate), sortate alfabetic
     * după numele afișat în limba curentă.
     */
    public static function listFor(User $user, ?string $type = null): Collection
    {
        $query = $user->categories();
        if ($type) {
            $query->where('type', $type);
        }

        return $query->get()->sortBy(fn (Category $c) => mb_strtolower($c->displayName()))->values();
    }
}
