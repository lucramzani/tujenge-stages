<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'demande_stage_id',
        'type_document',
        'nom_original',
        'chemin_fichier',
        'extension',
        'taille',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'taille' => 'integer',
        ];
    }

    public function demandeStage(): BelongsTo
    {
        return $this->belongsTo(DemandeStage::class);
    }
}
