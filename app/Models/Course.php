<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, HasUlids, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'description',
        'duration_weeks',
        'price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'duration_weeks' => 'integer',
        ];
    }

    public function levels(): HasMany
    {
        return $this->hasMany(Level::class);
    }
}
