<?php

namespace App\Models;

use App\Support\Fmt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Buget lunar pentru o categorie de cheltuieli (spec 3.7).
 */
class Budget extends Model
{
    protected $fillable = ['user_id', 'category_id', 'month', 'amount'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Suma cheltuită în categoria și luna bugetului. */
    public function spent(): float
    {
        [$start, $end] = Fmt::monthRange($this->month);

        return (float) Transaction::where('user_id', $this->user_id)
            ->where('category_id', $this->category_id)
            ->where('type', Category::EXPENSE)
            ->whereBetween('date', [$start, $end])
            ->sum('amount');
    }

    /**
     * Starea bugetului, după tabelul din spec 3.7:
     *  - sub 80%                 -> verde, fără mesaj
     *  - între 80% și 100% incl. -> galben, „Aproape de limita bugetului”
     *  - peste 100%              -> roșu, „Buget depășit cu X lei”
     *
     * @return array{spent: float, remaining: float, percent: float, level: string, message: ?string}
     */
    public function status(): array
    {
        $spent = $this->spent();
        $limit = (float) $this->amount;

        // Comparațiile se fac în bani (numere întregi), ca să nu apară erori de rotunjire:
        // 79,99 lei din 100 lei trebuie să rămână sub 80% (verde), nu să fie rotunjit la 80%.
        $spentCents = (int) round($spent * 100);
        $limitCents = (int) round($limit * 100);
        $percent = $limitCents > 0 ? $spentCents / $limitCents * 100 : 0.0;

        if ($spentCents > $limitCents) {
            $level = 'red';
            $message = __('app.budget_over', ['amount' => Fmt::money(($spentCents - $limitCents) / 100)]);
        } elseif ($spentCents * 100 >= $limitCents * 80) {
            $level = 'yellow';
            $message = __('app.budget_near');
        } else {
            $level = 'green';
            $message = null;
        }

        return [
            'spent' => $spent,
            'remaining' => $limit - $spent,
            'percent' => $percent,
            'level' => $level,
            'message' => $message,
        ];
    }
}
