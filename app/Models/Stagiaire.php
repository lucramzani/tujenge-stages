<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Stagiaire extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'telephone',
        'adresse',
        'universite',
        'faculte',
        'filiere',
        'promotion',
        'date_naissance',
        'sexe',
        'photo',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isComplete(): bool
    {
        return filled($this->telephone)
            && filled($this->adresse)
            && filled($this->universite)
            && filled($this->faculte)
            && filled($this->filiere)
            && filled($this->promotion)
            && filled($this->date_naissance)
            && filled($this->sexe)
            && filled($this->photo);
    }

    public function photoUrl(): ?string
    {
        return $this->photo ? asset('storage/'.$this->photo) : null;
    }

    public function getInitialsAttribute(): string
    {
        return Str::of($this->user?->name ?? 'ST')
            ->explode(' ')
            ->take(2)
            ->map(fn (string $part) => Str::upper(Str::substr($part, 0, 1)))
            ->implode('');
    }
}
