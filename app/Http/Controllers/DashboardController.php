<?php
namespace App\Http\Controllers;

use App\Models\CourrierArrive;
use App\Models\CourrierDepart;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $stats = [
            'total_arrive' => CourrierArrive::where('user_id', $userId)->count(),
            'total_depart' => CourrierDepart::where('user_id', $userId)->count(),
            'en_attente'   => CourrierArrive::where('user_id', $userId)->where('statut','nouveau')->count(),
            'traites'      => CourrierArrive::where('user_id', $userId)->where('statut','traite')->count(),
        ];

        $derniers = CourrierArrive::where('user_id', $userId)->latest()->take(5)->get();

        $envois = CourrierDepart::where('user_id', $userId)
            ->where('statut', 'envoye')
            ->latest()
            ->take(5)
            ->get();

        $receptions = [];
        if ($envois->isNotEmpty()) {
            $receptions = CourrierArrive::whereIn('courrier_depart_id', $envois->pluck('id'))
                ->select(['courrier_depart_id', 'statut'])
                ->get()
                ->groupBy('courrier_depart_id');
        }

        $priority = ['nouveau' => 1, 'lu' => 2, 'traite' => 3];
        $reverse = [1 => 'nouveau', 2 => 'lu', 3 => 'traite'];

        foreach ($envois as $e) {
            $group = $receptions[$e->id] ?? collect();
            $max = 0;

            foreach ($group as $a) {
                $max = max($max, $priority[$a->statut] ?? 0);
            }

            $e->reception_statut = $reverse[$max] ?? null;
        }

        return view('dashboard', compact('stats', 'derniers', 'envois'));
    }
}
