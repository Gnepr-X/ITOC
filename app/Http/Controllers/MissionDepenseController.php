<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Mission;
use App\Models\MissionDepense;
use App\Models\Site;
use App\Models\Employee;
use Illuminate\Http\Request;

class MissionDepenseController extends Controller
{
    /**
     * Historique général des dépenses avec filtres.
     */
    public function index(Request $request)
    {
        abort_unless(
            auth()->user()->can('mission-depenses.view'),
            403
        );

        $query = MissionDepense::with([
            'mission.site',
            'technicien',
            'createur',
        ]);

        // Filtre par mission
        if ($request->filled('mission_id')) {
            $query->where('mission_id', $request->mission_id);
        }

        // Filtre par site via la mission
        if ($request->filled('site_id')) {
            $query->whereHas('mission', function ($q) use ($request) {
                $q->where('site_id', $request->site_id);
            });
        }

        // Filtre par catégorie
        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }

        // Filtre par technicien
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filtre par mois
        if ($request->filled('mois')) {
            $query->whereMonth('date_depense', $request->mois);
        }

        // Filtre par année
        if ($request->filled('annee')) {
            $query->whereYear('date_depense', $request->annee);
        }

        $depenses = $query
            ->orderByDesc('date_depense')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $sites = Site::where('actif', true)
            ->orderBy('nom')
            ->get();

        $techniciens = Employee::where('statut', 'actif')
            ->orderBy('nom')
            ->get();

        $missions = Mission::orderByDesc('date_depart')->get();

        return view('mission-depenses.index', compact(
            'depenses',
            'sites',
            'techniciens',
            'missions'
        ));
    }

        /**
     * Formulaire de création d'une dépense.
     */
    public function create(Request $request)
    {
        abort_unless(
            auth()->user()->can('mission-depenses.create'),
            403
        );

        $missions = Mission::with(['site', 'techniciens'])
            ->whereIn('statut', ['validee', 'en_cours', 'terminee'])
            ->orderByDesc('date_depart')
            ->get();

        $missionSelectionnee = null;

        if ($request->filled('mission_id')) {
            $missionSelectionnee = $missions->firstWhere(
                'id',
                $request->mission_id
            );

            if (!$missionSelectionnee) {
                abort(404, 'Mission introuvable ou non disponible.');
            }
        }

        $categories = [
            'transport' => 'Transport',
            'hebergement' => 'Hébergement',
            'restauration' => 'Restauration',
            'achat_materiel' => 'Achat de matériel',
            'autres_frais' => 'Autres frais',
        ];

        return view('mission-depenses.create', compact(
            'missions',
            'missionSelectionnee',
            'categories'
        ));
    }

    /**
 * Enregistrer une nouvelle dépense.
 */
    public function store(Request $request)
    {
        abort_unless(
            auth()->user()->can('mission-depenses.create'),
            403
        );

        $categories = [
            'transport',
            'hebergement',
            'restauration',
            'achat_materiel',
            'autres_frais',
        ];

        $validated = $request->validate([
            'mission_id' => [
                'required',
                'exists:missions,id',
            ],
            'employee_id' => [
                'nullable',
                'exists:employees,id',
            ],
            'categorie' => [
                'required',
                Rule::in($categories),
            ],
            'designation' => [
                'required',
                'string',
                'max:255',
            ],
            'montant' => [
                'required',
                'numeric',
                'gt:0',
            ],
            'date_depense' => [
                'required',
                'date',
            ],
            'fournisseur' => [
                'nullable',
                'string',
                'max:255',
            ],
            'numero_justificatif' => [
                'nullable',
                'string',
                'max:100',
            ],
            'justificatif' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $mission = Mission::with('techniciens')
            ->findOrFail($validated['mission_id']);

        if (!in_array($mission->statut, ['validee', 'en_cours', 'terminee'])) {
            return back()
                ->withInput()
                ->withErrors([
                    'mission_id' => 'Cette mission ne peut pas recevoir de nouvelles dépenses.',
                ]);
        }

        if (!empty($validated['employee_id'])) {
            $technicienAffecte = $mission->techniciens->contains(
                'id',
                $validated['employee_id']
            );

            if (!$technicienAffecte) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'employee_id' => 'Ce technicien ne fait pas partie de cette mission.',
                    ]);
            }
        }

        $annee = now()->year;
        $cheminJustificatif = null;

        if ($request->hasFile('justificatif')) {
            $cheminJustificatif = $request->file('justificatif')
                ->store('mission-depenses/justificatifs', 'local');
        }

        try {
            $depense = DB::transaction(function () use (
                $validated,
                $annee,
                $cheminJustificatif
            ) {
                DB::table('mission_depense_counters')->insertOrIgnore([
                    'annee' => $annee,
                    'dernier_numero' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $compteur = DB::table('mission_depense_counters')
                    ->where('annee', $annee)
                    ->lockForUpdate()
                    ->first();

                $numero = $compteur->dernier_numero + 1;

                DB::table('mission_depense_counters')
                    ->where('annee', $annee)
                    ->update([
                        'dernier_numero' => $numero,
                        'updated_at' => now(),
                    ]);

                $reference = sprintf('DEP-%d-%04d', $annee, $numero);

                return MissionDepense::create([
                    'reference' => $reference,
                    'mission_id' => $validated['mission_id'],
                    'employee_id' => $validated['employee_id'] ?? null,
                    'categorie' => $validated['categorie'],
                    'designation' => $validated['designation'],
                    'montant' => $validated['montant'],
                    'date_depense' => $validated['date_depense'],
                    'fournisseur' => $validated['fournisseur'] ?? null,
                    'numero_justificatif' => $validated['numero_justificatif'] ?? null,
                    'justificatif' => $cheminJustificatif,
                    'notes' => $validated['notes'] ?? null,
                    'created_by' => Auth::id(),
                ]);
            });
        } catch (\Throwable $e) {
            if ($cheminJustificatif) {
                Storage::disk('local')->delete($cheminJustificatif);
            }

            throw $e;
        }

        return redirect()
            ->route('mission-depenses.show', $depense)
            ->with('success', 'La dépense a été enregistrée avec succès.');
    }

    /**
 * Afficher le détail d'une dépense.
 */
    public function show($id)
    {
        abort_unless(
            auth()->user()->can('mission-depenses.view'),
            403
        );

        $depense = MissionDepense::with([
            'mission.site',
            'mission.demandeur',
            'mission.techniciens',
            'technicien',
            'createur',
        ])->findOrFail($id);

        return view('mission-depenses.show', compact('depense'));
    }

    /**
 * Consulter ou télécharger un justificatif privé.
 */
    public function justificatif($id)
    {
        abort_unless(
            auth()->user()->can('mission-depenses.view'),
            403
        );

        $depense = MissionDepense::findOrFail($id);

        abort_unless(
            $depense->justificatif,
            404,
            'Aucun justificatif disponible.'
        );

        $chemin = $depense->justificatif;

        abort_unless(
            Storage::disk('local')->exists($chemin),
            404,
            'Le fichier justificatif est introuvable.'
        );

        return Storage::disk('local')->download(
            $chemin,
            $depense->reference . '.' . pathinfo($chemin, PATHINFO_EXTENSION)
        );
    }
}