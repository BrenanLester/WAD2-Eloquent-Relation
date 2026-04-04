<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['name', 'email'])]
class Member extends Model
{
    use HasFactory;

    protected $primaryKey = 'member_id';
    public $incrementing = true;
    protected $keyType = 'int';

    public function card(): HasOne
    {
        return $this->hasOne(Card::class, 'member_id', 'member_id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'member_id', 'member_id');
    }

    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class, 'loans', 'member_id', 'book_id')
            ->withPivot(['loan_id', 'borrowed_at'])
            ->withTimestamps();
    }
}
