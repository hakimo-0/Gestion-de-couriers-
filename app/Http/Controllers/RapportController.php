<?php
namespace App\Http\Controllers;

use App\Models\CourrierArrive;
use App\Models\CourrierDepart;

class RapportController extends Controller
{
    public function index()
    {
        // Stats par mois (6 derniers mois)
        $mois = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $mois[] = [
                'label'  => $date->translatedFormat('M Y'),
                'arrive' => CourrierArrive::whereYear('created_at', $date->year)
                                ->whereMonth('created_at', $date->month)->count(),
                'depart' => CourrierDepart::whereYear('created_at', $date->year)
                                ->whereMonth('created_at', $date->month)->count(),
            ];
        }

        // Top expéditeurs
        $topExpediteurs = CourrierArrive::selectRaw('expediteur, COUNT(*) as total')
                            ->groupBy('expediteur')
                            ->orderByDesc('total')
                            ->take(5)->get();

        // Stats générales
        $stats = [
            'total_arrive'  => CourrierArrive::count(),
            'total_depart'  => CourrierDepart::count(),
            'traites'       => CourrierArrive::where('statut', 'traite')->count(),
            'en_attente'    => CourrierArrive::where('statut', 'nouveau')->count(),
            'urgent'        => CourrierArrive::where('priorite', 'urgent')->count(),
        ];

        return view('rapports.index', compact('mois', 'topExpediteurs', 'stats'));
    }
}