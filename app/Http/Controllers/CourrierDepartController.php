<?php
namespace App\Http\Controllers;

use App\Models\CourrierArrive;
use App\Models\CourrierDepart;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourrierDepartController extends Controller
{
    public function index(Request $request)
    {
        $query = CourrierDepart::with('user')
            ->where('user_id', Auth::id())
            ->latest();
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('reference', 'like', '%'.$request->search.'%')
                  ->orWhere('objet', 'like', '%'.$request->search.'%')
                  ->orWhere('destinataire', 'like', '%'.$request->search.'%');
            });
        }
        if ($request->has('statut')) {
            if ($request->filled('statut')) {
                $query->where('statut', $request->statut);
            }
        } else {
            // Par défaut: n'afficher que les brouillons (les "envoyés" disparaissent après envoi)
            $query->where('statut', 'brouillon');
        }
        if ($request->priorite) $query->where('priorite', $request->priorite);
        $courriers = $query->paginate(10);
        return view('courriers.depart.index', compact('courriers'));
    }

    public function create()
    {
        return view('courriers.depart.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'objet'       => 'required|string|max:255',
            'destinataire'=> 'required|string|max:255',
            'date_depart' => 'required|date',
            'priorite'    => 'required|in:normal,urgent,confidentiel',
            'fichier'     => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $count     = CourrierDepart::whereYear('created_at', now()->year)->count() + 1;
        $reference = 'CD-' . now()->year . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        $fichier = null;
        if ($request->hasFile('fichier')) {
            $fichier = $request->file('fichier')->store('courriers/depart', 'public');
        }

        $sender = Auth::user();
        $receiverRole = ($sender?->role === 'directeur') ? 'secretaire' : 'directeur';
        $recipients = User::query()
            ->where('role', $receiverRole)
            ->where('active', true)
            ->get();

        DB::transaction(function () use ($request, $reference, $fichier, $sender, $recipients) {
            $depart = CourrierDepart::create([
                'reference'    => $reference,
                'objet'        => $request->objet,
                'destinataire' => $request->destinataire,
                'date_depart'  => $request->date_depart,
                'priorite'     => $request->priorite,
                'statut'       => 'envoye',
                'fichier'      => $fichier,
                'user_id'      => $sender?->id,
            ]);

            if ($recipients->isEmpty()) {
                return;
            }

            $baseCount = CourrierArrive::whereYear('created_at', now()->year)->count();
            $i = 0;

            foreach ($recipients as $recipient) {
                $i++;
                $referenceArrive = 'CA-' . now()->year . '-' . str_pad($baseCount + $i, 3, '0', STR_PAD_LEFT);

                $fichierArrive = null;
                if ($fichier) {
                    $fichierArrive = 'courriers/arrive/' . Str::uuid()->toString() . '.pdf';
                    Storage::disk('public')->copy($fichier, $fichierArrive);
                }

                CourrierArrive::create([
                    'reference'    => $referenceArrive,
                    'objet'        => $request->objet,
                    'expediteur'   => $sender?->username ?? 'Utilisateur',
                    'date_arrivee' => $request->date_depart,
                    'priorite'     => $request->priorite,
                    'statut'       => 'nouveau',
                    'fichier'      => $fichierArrive,
                    'user_id'      => $recipient->id,
                    'courrier_depart_id' => $depart->id,
                ]);
            }
        });

        return redirect()->route('depart.index')->with('success', 'Courrier envoyé !');
    }

    public function show(CourrierDepart $depart)
    {
        if ($depart->user_id !== Auth::id()) {
            abort(403, 'Accès refusé.');
        }
        return view('courriers.depart.show', compact('depart'));
    }

    public function edit(CourrierDepart $depart)
    {
        if ($depart->user_id !== Auth::id()) {
            abort(403, 'Accès refusé.');
        }
        return view('courriers.depart.edit', compact('depart'));
    }

    public function update(Request $request, CourrierDepart $depart)
    {
        if ($depart->user_id !== Auth::id()) {
            abort(403, 'Accès refusé.');
        }
        $request->validate([
            'objet'        => 'required|string|max:255',
            'destinataire' => 'required|string|max:255',
            'date_depart'  => 'required|date',
            'priorite'     => 'required|in:normal,urgent,confidentiel',
            'statut'       => 'required|in:brouillon,envoye',
            'fichier'      => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $fichier = $depart->fichier;
        if ($request->hasFile('fichier')) {
            if ($fichier) Storage::disk('public')->delete($fichier);
            $fichier = $request->file('fichier')->store('courriers/depart', 'public');
        }

        $depart->update([
            'objet'        => $request->objet,
            'destinataire' => $request->destinataire,
            'date_depart'  => $request->date_depart,
            'priorite'     => $request->priorite,
            'statut'       => $request->statut,
            'fichier'      => $fichier,
        ]);

        return redirect()->route('depart.show', $depart->id)->with('success', 'Courrier modifié !');
    }

    public function destroy(CourrierDepart $depart)
    {
        if ($depart->user_id !== Auth::id()) {
            abort(403, 'Accès refusé.');
        }
        if ($depart->fichier) Storage::disk('public')->delete($depart->fichier);
        $depart->delete();
        return redirect()->route('depart.index')->with('success', 'Courrier supprimé.');
    }
}
