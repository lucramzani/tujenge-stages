<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function download(Document $document): StreamedResponse
    {
        $demandeStage = $document->demandeStage()->with(['user.stagiaire', 'affectation.encadreur.user'])->firstOrFail();

        $this->authorize('view', $demandeStage);

        abort_unless(Storage::disk('public')->exists($document->chemin_fichier), 404);

        return Storage::disk('public')->download($document->chemin_fichier, $document->nom_original);
    }
}
