<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\Category;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Pagina Tranzacții (spec 3.5): listă cu filtre, adăugare, editare, ștergere cu confirmare.
 */
class TransactionController extends Controller
{
    /** Numărul de rânduri pe pagină (spec 3.5). */
    private const PER_PAGE = 20;

    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = [
            'from' => $this->validDate($request->query('from')),
            'to' => $this->validDate($request->query('to')),
            'category_id' => $request->query('category_id'),
            'type' => in_array($request->query('type'), [Category::INCOME, Category::EXPENSE], true)
                ? $request->query('type') : null,
            'q' => trim((string) $request->query('q', '')),
        ];

        // Spec 3.5: dacă data „de la” este după data „până la”, filtrul nu se aplică
        // și apare mesajul „Perioadă invalidă”.
        $invalidPeriod = $filters['from'] && $filters['to'] && $filters['from'] > $filters['to'];

        $query = $user->transactions()->with('category');

        if (! $invalidPeriod) {
            // Filtrele se combină între ele (toate condițiile trebuie îndeplinite).
            if ($filters['from']) {
                $query->where('date', '>=', $filters['from']);
            }
            if ($filters['to']) {
                $query->where('date', '<=', $filters['to']);
            }
            if ($filters['category_id']) {
                $query->where('category_id', (int) $filters['category_id']);
            }
            if ($filters['type']) {
                $query->where('type', $filters['type']);
            }
            if ($filters['q'] !== '') {
                $query->where('description', 'like', '%'.$filters['q'].'%');
            }
        }

        // Spec 3.5: ordonată descrescător după dată, 20 de rânduri pe pagină.
        $transactions = $query->orderByDesc('date')->orderByDesc('id')
            ->paginate(self::PER_PAGE)->withQueryString();

        $hasFilters = $filters['from'] || $filters['to'] || $filters['category_id'] || $filters['type'] || $filters['q'] !== '';

        return view('transactions.index', [
            'transactions' => $transactions,
            'filters' => $filters,
            'invalidPeriod' => $invalidPeriod,
            'hasFilters' => $hasFilters,
            'categories' => Category::listFor($user),
        ]);
    }

    public function create(Request $request): View
    {
        return view('transactions.form', [
            'transaction' => null,
            'categories' => Category::listFor($request->user()),
        ]);
    }

    public function store(TransactionRequest $request): RedirectResponse
    {
        $request->user()->transactions()->create($request->validated());

        // Spec 3.5: după salvare, tranzacția apare în listă și soldul se recalculează
        // (soldul se calculează la fiecare afișare, deci este mereu actualizat).
        return redirect()->route('transactions.index')->with('success', __('app.transaction_saved'));
    }

    public function edit(Request $request, int $id): View
    {
        return view('transactions.form', [
            'transaction' => $this->find($request, $id),
            'categories' => Category::listFor($request->user()),
        ]);
    }

    public function update(TransactionRequest $request, int $id): RedirectResponse
    {
        $this->find($request, $id)->update($request->validated());

        return redirect()->route('transactions.index')->with('success', __('app.transaction_saved'));
    }

    /** Pagina de confirmare „Sigur ștergeți tranzacția?” cu butoanele Da / Nu. */
    public function confirmDelete(Request $request, int $id): View
    {
        return view('transactions.delete', ['transaction' => $this->find($request, $id)]);
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $this->find($request, $id)->delete();

        return redirect()->route('transactions.index')->with('success', __('app.transaction_deleted'));
    }

    /**
     * Caută tranzacția DOAR printre tranzacțiile utilizatorului autentificat.
     * Spec 3.11: un utilizator nu poate vedea sau modifica datele altuia, nici modificând
     * adresa din browser -> pentru id-ul altui utilizator se răspunde cu 404.
     */
    private function find(Request $request, int $id): Transaction
    {
        return $request->user()->transactions()->with('category')->findOrFail($id);
    }

    /** Întoarce data în format AAAA-LL-ZZ dacă este validă, altfel null (filtrul este ignorat). */
    private function validDate(?string $value): ?string
    {
        if (! $value) {
            return null;
        }
        try {
            $date = Carbon::createFromFormat('!Y-m-d', $value);

            return $date && $date->format('Y-m-d') === $value ? $value : null;
        } catch (\Throwable) {
            return null;
        }
    }
}
