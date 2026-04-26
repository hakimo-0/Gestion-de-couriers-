<?php
namespace App\Http\Controllers;

use App\Models\CourrierArrive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CourrierArriveController extends Controller
{
    // Liste
    public function index(Request $request)
    {
        $query = CourrierArrive::with('user')
            ->where('user_id', Auth::id())
            ->latest();

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('reference', 'like', '%'.$request->search.'%')
                  ->orWhere('objet', 'like', '%'.$request->search.'%')
                  ->orWhere('expediteur', 'like', '%'.$request->search.'%');
            });
        }
        if ($request->statut) $query->where('statut', $request->statut);
        if ($request->priorite) $query->where('priorite', $request->priorite);

        $courriers = $query->paginate(10);
        return view('courriers.arrive.index', compact('courriers'));
    }

    // Form création
    public function create()
    {
        return view('courriers.arrive.create');
    }

    // Enregistrer
    public function store(Request $request)
    {
        $request->validate([
            'objet'        => 'required|string|max:255',
            'expediteur'   => 'required|string|max:255',
            'date_arrivee' => 'required|date',
            'priorite'     => 'required|in:normal,urgent,confidentiel',
            'fichier'      => 'nullable|file|mimes:pdf|max:5120',
        ]);

        // Générer référence automatique
        $count     = CourrierArrive::whereYear('created_at', now()->year)->count() + 1;
        $reference = 'CA-' . now()->year . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        $fichier = null;
        if ($request->hasFile('fichier')) {
            $fichier = $request->file('fichier')->store('courriers/arrive', 'public');
        }

        CourrierArrive::create([
            'reference'    => $reference,
            'objet'        => $request->objet,
            'expediteur'   => $request->expediteur,
            'date_arrivee' => $request->date_arrivee,
            'priorite'     => $request->priorite,
            'statut'       => 'nouveau',
            'fichier'      => $fichier,
            'user_id'      => Auth::id(),
        ]);

        return redirect()->route('arrive.index')
                         ->with('success', 'Courrier enregistré avec succès !');
    }

    // Détails
    public function show(CourrierArrive $arrive)
    {
        if ($arrive->user_id !== Auth::id()) {
            abort(403, 'Accès refusé.');
        }

        // Marquer automatiquement comme "lu" quand l'utilisateur ouvre le courrier
        if ($arrive->statut === 'nouveau') {
            $arrive->update(['statut' => 'lu']);
        }
        return view('courriers.arrive.show', compact('arrive'));
    }

    // Form modification
    public function edit(CourrierArrive $arrive)
    {
        if ($arrive->user_id !== Auth::id()) {
            abort(403, 'Accès refusé.');
        }
        return view('courriers.arrive.edit', compact('arrive'));
    }

    // Modifier
    public function update(Request $request, CourrierArrive $arrive)
    {
        if ($arrive->user_id !== Auth::id()) {
            abort(403, 'Accès refusé.');
        }
        $request->validate([
            'objet'        => 'required|string|max:255',
            'expediteur'   => 'required|string|max:255',
            'date_arrivee' => 'required|date',
            'priorite'     => 'required|in:normal,urgent,confidentiel',
            'statut'       => 'required|in:nouveau,lu,traite',
            'fichier'      => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $fichier = $arrive->fichier;
        if ($request->hasFile('fichier')) {
            if ($fichier) Storage::disk('public')->delete($fichier);
            $fichier = $request->file('fichier')->store('courriers/arrive', 'public');
        }

        $arrive->update([
            'objet'        => $request->objet,
            'expediteur'   => $request->expediteur,
            'date_arrivee' => $request->date_arrivee,
            'priorite'     => $request->priorite,
            'statut'       => $request->statut,
            'fichier'      => $fichier,
        ]);

        return redirect()->route('arrive.show', $arrive->id)
                         ->with('success', 'Courrier modifié avec succès !');
    }

    // Supprimer
    public function destroy(CourrierArrive $arrive)
    {
        if ($arrive->user_id !== Auth::id()) {
            abort(403, 'Accès refusé.');
        }
        if ($arrive->fichier) Storage::disk('public')->delete($arrive->fichier);
        $arrive->delete();
        return redirect()->route('arrive.index')
                         ->with('success', 'Courrier supprimé.');
    }
}
