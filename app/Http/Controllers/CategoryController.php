<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Pagina Categorii (spec 3.6): listă, adăugare, redenumire, ștergere.
 */
class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('categories.index', [
            'expense' => Category::listFor($user, Category::EXPENSE),
            'income' => Category::listFor($user, Category::INCOME),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['name' => trim((string) $request->input('name'))]);

        $data = $request->validate([
            'type' => ['required', Rule::in([Category::INCOME, Category::EXPENSE])],
            'name' => $this->nameRules($request, $request->input('type')),
        ]);

        $request->user()->categories()->create($data);

        return redirect()->route('categories.index')->with('success', __('app.category_saved'));
    }

    public function edit(Request $request, int $id): View
    {
        return view('categories.edit', ['category' => $this->find($request, $id)]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $category = $this->find($request, $id);
        $request->merge(['name' => trim((string) $request->input('name'))]);

        // Spec 3.6: redenumirea respectă aceleași reguli ca adăugarea.
        $data = $request->validate([
            'name' => $this->nameRules($request, $category->type, $category->id),
        ]);

        // O categorie predefinită redenumită devine o categorie proprie:
        // de acum se afișează exact cum a scris-o utilizatorul (nu se mai traduce).
        $category->update(['name' => $data['name'], 'system_key' => null]);

        return redirect()->route('categories.index')->with('success', __('app.category_saved'));
    }

    public function confirmDelete(Request $request, int $id): View|RedirectResponse
    {
        $category = $this->find($request, $id);
        if ($category->transactions()->exists()) {
            return $this->cannotDelete();
        }

        return view('categories.delete', ['category' => $category]);
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $category = $this->find($request, $id);

        // Spec 3.6: o categorie care are tranzacții nu se șterge.
        if ($category->transactions()->exists()) {
            return $this->cannotDelete();
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', __('app.category_deleted'));
    }

    /**
     * Nume: obligatoriu, 2–30 caractere, unic pentru același utilizator și același tip (spec 3.6).
     */
    private function nameRules(Request $request, ?string $type, ?int $ignoreId = null): array
    {
        return ['bail', 'required', 'string', 'min:2', 'max:30',
            Rule::unique('categories', 'name')
                ->where('user_id', $request->user()->id)
                ->where('type', $type)
                ->ignore($ignoreId),
        ];
    }

    private function cannotDelete(): RedirectResponse
    {
        return redirect()->route('categories.index')->with('error', __('app.category_has_transactions'));
    }

    /** Doar categoriile utilizatorului autentificat (spec 3.11); altfel 404. */
    private function find(Request $request, int $id): Category
    {
        return $request->user()->categories()->findOrFail($id);
    }
}
