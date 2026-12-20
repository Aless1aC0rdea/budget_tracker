<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Utilizatorul aplicației. Fiecare utilizator își vede doar propriile date (spec 3.11):
 * toate interogările trec prin relațiile de mai jos.
 */
class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['username', 'email', 'password', 'locale'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            // 'hashed' = parola este transformată automat în hash bcrypt la salvare.
            'password' => 'hashed',
        ];
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }
}
