<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'category_id'])]
class Book extends Model
{
    use HasFactory;

    protected $primaryKey = 'book_id';
    public $incrementing = true;
    protected $keyType = 'int';

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'book_id', 'book_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'loans', 'book_id', 'member_id')
            ->withPivot(['loan_id', 'borrowed_at'])
            ->withTimestamps();
    }
}
