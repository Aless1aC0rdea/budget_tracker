<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Support\Fmt;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Pagina Rapoarte (spec 3.8).
 */
class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        // Implicit este luna curentă.
        $month = Fmt::monthOrCurrent($request->query('year'), $request->query('month'));
        [$start, $end] = Fmt::monthRange($month);

        $monthTx = $user->transactions()->with('category')->whereBetween('date', [$start, $end])->get();

        $income = (float) $monthTx->where('type', Category::INCOME)->sum('amount');
        $expense = (float) $monthTx->where('type', Category::EXPENSE)->sum('amount');

        // Totalul cheltuielilor pe fiecare categorie și procentul din totalul lunii.
        $byCategory = $monthTx->where('type', Category::EXPENSE)
            ->groupBy('category_id')
            ->map(fn ($rows) => [
                'name' => $rows->first()->category->displayName(),
                'total' => (float) $rows->sum('amount'),
            ])
            ->map(fn ($row) => $row + ['percent' => $expense > 0 ? $row['total'] / $expense * 100 : 0])
            ->sortByDesc('total')
            ->values();

        // Venituri și cheltuieli pe ultimele 6 luni, încheiate cu luna aleasă.
        $first = Carbon::createFromFormat('Y-m-d', $month.'-01')->subMonths(5);
        $sixMonths = [];
        for ($i = 0; $i < 6; $i++) {
            $ym = $first->copy()->addMonths($i)->format('Y-m');
            [$s, $e] = Fmt::monthRange($ym);
            $sixMonths[] = [
                'label' => Fmt::monthLabel($ym),
                'income' => (float) $user->transactions()->where('type', Category::INCOME)->whereBetween('date', [$s, $e])->sum('amount'),
                'expense' => (float) $user->transactions()->where('type', Category::EXPENSE)->whereBetween('date', [$s, $e])->sum('amount'),
            ];
        }

        return view('reports.index', [
            'month' => $month,
            'years' => range((int) now()->year - 4, (int) now()->year),
            'hasTransactions' => $monthTx->isNotEmpty(),
            'income' => $income,
            'expense' => $expense,
            'byCategory' => $byCategory,
            'sixMonths' => $sixMonths,
        ]);
    }
}
