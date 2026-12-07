<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'partner_one_name', 'partner_two_name', 'phone', 'secondary_phone', 'email', 'notes',
    'financial_responsible_name', 'financial_responsible_cpf', 'congregation', 'congregation_leader',
])]
#[Hidden(['financial_responsible_cpf'])]
class Couple extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return ['financial_responsible_cpf' => 'encrypted'];
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function hasCompleteBillingDetails(): bool
    {
        return filled($this->partner_one_name)
            && filled($this->partner_two_name)
            && filled($this->phone)
            && filled($this->email)
            && filled($this->financial_responsible_name)
            && filled($this->financial_responsible_cpf);
    }
}
