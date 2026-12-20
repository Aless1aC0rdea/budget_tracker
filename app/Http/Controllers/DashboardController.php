<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Support\Fmt;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Pagina Panou (spec 3.4). Afișează, de sus în jos:
 *  1. soldul curent;
 *  2. veniturile și cheltuielile din luna calendaristică curentă;
 *  3. avertizările de buget depășit (spec 3.7);
 *  4. ultimele 5 tranzacții;
 *  5. butonul „Adaugă tranzacție”.
 */
class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // 1. Sold = suma tuturor veniturilor - suma tuturor cheltuielilor.
        $totalIncome = (float) $user->transactions()->where('type', Category::INCOME)->sum('amount');
        $totalExpense = (float) $user->transactions()->where('type', Category::EXPENSE)->sum('amount');
        $balance = $totalIncome - $totalExpense;

        // 2. Totalurile lunii curente.
        $month = now()->format('Y-m');
        [$start, $end] = Fmt::monthRange($month);
        $monthIncome = (float) $user->transactions()->where('type', Category::INCOME)
            ->whereBetween('date', [$start, $end])->sum('amount');
        $monthExpense = (float) $user->transactions()->where('type', Category::EXPENSE)
            ->whereBetween('date', [$start, $end])->sum('amount');

        // 3. Doar bugetele depășite (peste 100%) ale lunii curente.
        $overBudgets = $user->budgets()->with('category')->where('month', $month)->get()
            ->map(fn ($b) => ['budget' => $b, 'status' => $b->status()])
            ->filter(fn ($row) => $row['status']['level'] === 'red')
            ->values();

        // 4. Ultimele 5 tranzacții, cea mai recentă prima.
        $latest = $user->transactions()->with('category')
            ->orderByDesc('date')->orderByDesc('id')->limit(5)->get();

        return view('dashboard', compact(
            'balance', 'month', 'monthIncome', 'monthExpense', 'overBudgets', 'latest'
        ));
    }
}
