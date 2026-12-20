<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validarea formularului de tranzacție (tabelul din spec 3.5).
 * Aceleași reguli se aplică la adăugare și la editare.
 */
class TransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ruta este deja protejată de middleware-ul "auth"
    }

    /**
     * Înainte de validare: acceptăm și virgula ca separator zecimal („12,50”),
     * pentru că în română suma se scrie cu virgulă.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->amount)) {
            $this->merge(['amount' => str_replace(',', '.', trim($this->amount))]);
        }
        if (is_string($this->description)) {
            $this->merge(['description' => trim($this->description)]);
        }
    }

    public function rules(): array
    {
        return [
            // Tip: obligatoriu; Venit sau Cheltuială
            'type' => ['required', Rule::in([Category::INCOME, Category::EXPENSE])],
            // Sumă: obligatoriu; între 0,01 și 999.999,99; maximum 2 zecimale
            'amount' => ['bail', 'required', 'regex:/^\d{1,6}(\.\d{1,2})?$/', 'numeric', 'between:0.01,999999.99'],
            // Dată: obligatoriu; data din viitor nu se acceptă
            'date' => ['bail', 'required', 'date_format:Y-m-d', 'before_or_equal:today'],
            // Categorie: obligatoriu; doar categoriile utilizatorului, de tipul ales
            'category_id' => ['bail', 'required', 'integer', Rule::exists('categories', 'id')
                ->where('user_id', $this->user()->id)
                ->where('type', $this->input('type'))],
            // Descriere: opțional; maximum 100 caractere
            'description' => ['nullable', 'string', 'max:100'],
        ];
    }
}
