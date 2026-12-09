<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Emprunt;
use App\Models\Passage;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StatistiqueController extends Controller
{
    public function index()
    {
        $periode = CarbonPeriod::create(now()->subDays(29), today());

        $passagesParJour = Passage::where('created_at', '>=', now()->subDays(29)->startOfDay())
            ->select(DB::raw("date(created_at) as jour"), DB::raw('count(*) as total'))
            ->groupBy('jour')->pluck('total', 'jour');

        $empruntsParMois = Emprunt::where('emprunte_at', '>=', now()->subMonths(11)->startOfMonth())
            ->select(DB::raw("strftime('%Y-%m', emprunte_at) as mois"), DB::raw('count(*) as total'))
            ->groupBy('mois')->pluck('total', 'mois');

        $jours = [];
        $passages = [];
        foreach ($periode as $date) {
            $jours[] = $date->format('d/m');
            $passages[] = (int) ($passagesParJour[$date->format('Y-m-d')] ?? 0);
        }

        $mois = [];
        $emprunts = [];
        for ($i = 11; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $mois[] = $m->locale('fr')->isoFormat('MMM YY');
            $emprunts[] = (int) ($empruntsParMois[$m->format('Y-m')] ?? 0);
        }

        return view('statistiques.index', [
            'jours' => $jours,
            'passages' => $passages,
            'mois' => $mois,
            'emprunts' => $emprunts,
            'parType' => Emprunt::join('documents', 'emprunts.document_id', '=', 'documents.id')
                ->select('documents.type', DB::raw('count(*) as total'))
                ->groupBy('documents.type')->pluck('total', 'type'),
            'topDocuments' => Document::withCount('emprunts')->orderByDesc('emprunts_count')->limit(10)->get(),
            'totalPassages' => Passage::count(),
            'totalEmprunts' => Emprunt::count(),
            'totalRetards' => Emprunt::whereNull('retourne_at')->where('date_echeance', '<', now())->count(),
        ]);
    }

    public function export(): StreamedResponse
    {
        $lignes = [
            ['Statistiques de la bibliothèque ENSPD — export du '.now()->format('d/m/Y H:i')],
            [],
            ['Passages par jour (30 derniers jours)'],
            ['Date', 'Entrées', 'Sorties'],
        ];

        foreach (CarbonPeriod::create(now()->subDays(29), today()) as $date) {
            $lignes[] = [
                $date->format('Y-m-d'),
                Passage::whereDate('created_at', $date)->where('sens', 'entree')->count(),
                Passage::whereDate('created_at', $date)->where('sens', 'sortie')->count(),
            ];
        }

        $lignes[] = [];
        $lignes[] = ['Emprunts par mois (12 derniers mois)'];
        $lignes[] = ['Mois', 'Emprunts'];

        for ($i = 11; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $lignes[] = [
                $m->format('Y-m'),
                Emprunt::whereBetween('emprunte_at', [$m->copy()->startOfMonth(), $m->copy()->endOfMonth()])->count(),
            ];
        }

        $lignes[] = [];
        $lignes[] = ['Documents les plus empruntés'];
        $lignes[] = ['Cote', 'Titre', 'Type', 'Emprunts'];
        foreach (Document::withCount('emprunts')->orderByDesc('emprunts_count')->limit(20)->get() as $d) {
            $lignes[] = [$d->cote, $d->titre, $d->typeLibelle(), $d->emprunts_count];
        }

        return response()->streamDownload(function () use ($lignes) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            foreach ($lignes as $ligne) {
                fputcsv($out, $ligne, ';');
            }
            fclose($out);
        }, 'statistiques-bibliotheque-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }
}
