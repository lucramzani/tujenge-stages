<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriqueDemande extends Model
{
    use HasFactory;

    protected $table = 'historiques_demande';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'demande_stage_id',
        'user_id',
        'statut_avant',
        'statut_apres',
        'motif',
    ];

    public function demandeStage(): BelongsTo
    {
        return $this->belongsTo(DemandeStage::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
