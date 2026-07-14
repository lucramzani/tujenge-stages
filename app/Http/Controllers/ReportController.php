<?php

namespace App\Http\Controllers;

use App\Http\Requests\Report\ReportFilterRequest;
use App\Services\Reporting\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use OpenSpout\Writer\Common\Creator\WriterEntityFactory;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService
    ) {
    }

    public function index(ReportFilterRequest $request): View
    {
        $report = $this->reportService->build($request->validated());
        $routePrefix = $request->routeIs('admin.*') ? 'admin' : 'drh';

        return view('reports.index', compact('report', 'routePrefix'));
    }

    public function exportPdf(ReportFilterRequest $request)
    {
        $report = $this->reportService->build($request->validated());
        $filename = 'rapport-statistiques-'.now()->format('Y-m-d_His').'.pdf';

        return Pdf::loadView('exports.reports-pdf', [
            'report' => $report,
        ])->download($filename);
    }

    public function exportExcel(ReportFilterRequest $request)
    {
        $report = $this->reportService->build($request->validated());
        $filename = 'rapport-statistiques-'.now()->format('Y-m-d_His').'.xlsx';
        $directory = storage_path('app/exports');
        File::ensureDirectoryExists($directory);
        $path = $directory.'/'.$filename;

        $writer = WriterEntityFactory::createXLSXWriter();
        $writer->openToFile($path);

        $writer->addRow(WriterEntityFactory::createRowFromArray(['Tujenge Stages', 'Rapport statistique']));
        $writer->addRow(WriterEntityFactory::createRowFromArray(['Annee', $report['filters']['year']]));
        $writer->addRow(WriterEntityFactory::createRowFromArray(['Mois', $report['filters']['month'] ?? 'Tous']));
        $writer->addRow(WriterEntityFactory::createRowFromArray(['Service', collect($report['services'])->firstWhere('id', $report['filters']['service_id'])?->nom ?? 'Tous']));
        $writer->addRow(WriterEntityFactory::createRowFromArray(['Universite', $report['filters']['universite'] ?? 'Toutes']));
        $writer->addRow(WriterEntityFactory::createRowFromArray(['']));

        $writer->addRow(WriterEntityFactory::createRowFromArray(['KPI', 'Valeur']));
        foreach ([
            'Total demandes' => $report['kpis']['total_demandes'],
            'Acceptées' => $report['kpis']['acceptes'],
            'Refusées' => $report['kpis']['refusees'],
            'En attente DRH' => $report['kpis']['en_attente_drh'],
            'Annulées DRH' => $report['kpis']['annulees_drh'],
            'Stages en cours' => $report['kpis']['stages_en_cours'],
            'Stages terminés' => $report['kpis']['stages_termines'],
            'Stagiaires' => $report['kpis']['stagiaires'],
            'Encadreurs' => $report['kpis']['encadreurs'],
            'Durée moyenne (jours)' => $report['kpis']['duree_moyenne'],
        ] as $label => $value) {
            $writer->addRow(WriterEntityFactory::createRowFromArray([$label, $value]));
        }

        $writer->addRow(WriterEntityFactory::createRowFromArray(['']));
        $writer->addRow(WriterEntityFactory::createRowFromArray(['Demandes par universite', 'Total']));
        foreach ($report['by_university'] as $item) {
            $writer->addRow(WriterEntityFactory::createRowFromArray([$item['label'], $item['total']]));
        }

        $writer->addRow(WriterEntityFactory::createRowFromArray(['']));
        $writer->addRow(WriterEntityFactory::createRowFromArray(['Demandes par filiere', 'Total']));
        foreach ($report['by_filiere'] as $item) {
            $writer->addRow(WriterEntityFactory::createRowFromArray([$item['label'], $item['total']]));
        }

        $writer->addRow(WriterEntityFactory::createRowFromArray(['']));
        $writer->addRow(WriterEntityFactory::createRowFromArray(['Stages par service', 'Total']));
        foreach ($report['by_service'] as $item) {
            $writer->addRow(WriterEntityFactory::createRowFromArray([$item['label'], $item['total']]));
        }

        $writer->addRow(WriterEntityFactory::createRowFromArray(['']));
        $writer->addRow(WriterEntityFactory::createRowFromArray(['Statut', 'Total']));
        foreach ($report['by_status'] as $item) {
            $writer->addRow(WriterEntityFactory::createRowFromArray([$item['label'], $item['total']]));
        }

        $writer->close();

        return response()->download($path, $filename)->deleteFileAfterSend(true);
    }
}
