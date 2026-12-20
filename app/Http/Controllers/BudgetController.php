<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Support\Fmt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Pagina Bugete (spec 3.7).
 * Luna se alege cu două liste (lună + an), pentru că <input type="month"> nu există
 * în Firefox, iar spec 3.11 cere funcționare identică în Chrome, Firefox și Edge.
 */
class BudgetController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $month = Fmt::monthOrCurrent($request->query('year'), $request->query('month'));

        $budgets = $user->budgets()->with('category')->where('month', $month)->get()
            ->map(fn ($b) => ['budget' => $b, 'status' => $b->status()])
            ->sortBy(fn ($row) => mb_strtolower($row['budget']->category->displayName()))
            ->values();

        return view('budgets.index', [
            'month' => $month,
            'budgets' => $budgets,
            'categories' => Category::listFor($user, Category::EXPENSE),
            'years' => range((int) now()->year - 2, (int) now()->year + 1),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (is_string($request->amount)) {
            $request->merge(['amount' => str_replace(',', '.', trim($request->amount))]);
        }

        $data = $request->validate([
            // Doar categorii de cheltuieli ale utilizatorului.
            'category_id' => ['bail', 'required', 'integer', Rule::exists('categories', 'id')
                ->where('user_id', $user->id)->where('type', Category::EXPENSE)],
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2000,2100'],
            // Suma este obligatorie, între 1,00 și 999.999,99 (maximum 2 zecimale).
            'amount' => ['bail', 'required', 'regex:/^\d{1,6}(\.\d{1,2})?$/', 'numeric', 'between:1,999999.99'],
        ], [
            // Mesajele proprii bugetului (intervalul diferă de cel al tranzacțiilor).
            'amount.required' => __('validation.custom.budget_amount.required'),
            'amount.regex' => __('validation.custom.budget_amount.range'),
            'amount.numeric' => __('validation.custom.budget_amount.range'),
            'amount.between' => __('validation.custom.budget_amount.range'),
            'category_id.exists' => __('validation.custom.category_id.integer'),
        ]);

        $month = sprintf('%04d-%02d', $data['year'], $data['month']);

        // Spec 3.7: pentru aceeași categorie și aceeași lună există un singur buget;
        // o a doua salvare îl înlocuiește pe primul.
        $user->budgets()->updateOrCreate(
            ['category_id' => $data['category_id'], 'month' => $month],
            ['amount' => $data['amount']],
        );

        return redirect()->route('budgets.index', ['month' => (int) $data['month'], 'year' => (int) $data['year']])
            ->with('success', __('app.budget_saved'));
    }
}
