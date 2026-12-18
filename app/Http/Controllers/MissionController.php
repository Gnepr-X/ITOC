<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Mission;
use App\Models\MissionHistorique;
use App\Models\Site;
use App\Models\Employee;

class MissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Mission::with([
            'site',
            'demandeur',
            'techniciens',
        ]);

        // Recherche par référence ou objet
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('reference', 'like', '%' . $request->search . '%')
                ->orWhere('objet', 'like', '%' . $request->search . '%');
            });
        }

        // Filtre par site
        if ($request->filled('site_id')) {
            $query->where('site_id', $request->site_id);
        }

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtre par technicien
        if ($request->filled('employee_id')) {
            $query->whereHas('techniciens', function ($q) use ($request) {
                $q->where('employees.id', $request->employee_id);
            });
        }

        // Filtre par mois
        if ($request->filled('mois')) {
            $query->whereMonth('date_depart', $request->mois);
        }

        // Filtre par année
        if ($request->filled('annee')) {
            $query->whereYear('date_depart', $request->annee);
        }

        $missions = $query->orderByDesc('date_depart')
            ->paginate(20)
            ->withQueryString();

        $sites = Site::orderBy('nom')->get();

        $techniciens = Employee::where('statut', 'actif')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('missions.index', compact(
            'missions',
            'sites',
            'techniciens'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Sites actifs
        $sites = Site::where('actif', true)
            ->orderBy('nom')
            ->get();

        // Employés actifs pouvant demander une mission
        $demandeurs = Employee::where('statut', 'actif')
            ->with('site')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        // Techniciens actifs pouvant être affectés
        $techniciens = Employee::where('statut', 'actif')
            ->with('site')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('missions.create', compact(
            'sites',
            'demandeurs',
            'techniciens'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'objet' => 'required|string|max:255',
            'description' => 'nullable|string',

            'site_id' => [
                'required',
                'integer',
                Rule::exists('sites', 'id')->where('actif', true),
            ],

            'demandeur_id' => [
                'required',
                'integer',
                Rule::exists('employees', 'id')->where(function ($query) {
                    $query->where('statut', 'actif')
                        ->whereNull('deleted_at');
                }),
            ],

            'date_depart' => 'required|date',
            'date_retour_prevue' => 'required|date|after_or_equal:date_depart',
            'moyen_transport' => 'nullable|string|max:255',

            'technicien_ids' => 'required|array|min:1',
            'technicien_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('employees', 'id')->where(function ($query) {
                    $query->where('statut', 'actif')
                        ->whereNull('deleted_at');
                }),
            ],
        ]);

        DB::transaction(function () use ($validated) {

            // Année de référence basée sur la date de départ
            $annee = (int) date('Y', strtotime($validated['date_depart']));

            // Initialisation du compteur annuel
            DB::table('mission_counters')->insertOrIgnore([
                'annee' => $annee,
                'dernier_numero' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Verrouillage du compteur
            $compteur = DB::table('mission_counters')
                ->where('annee', $annee)
                ->lockForUpdate()
                ->first();

            $numero = $compteur->dernier_numero + 1;

            DB::table('mission_counters')
                ->where('annee', $annee)
                ->update([
                    'dernier_numero' => $numero,
                    'updated_at' => now(),
                ]);

            $reference = 'MIS-' . $annee . '-' . str_pad(
                $numero,
                4,
                '0',
                STR_PAD_LEFT
            );

            // Création de la mission
            $mission = Mission::create([
                'reference' => $reference,
                'objet' => $validated['objet'],
                'description' => $validated['description'] ?? null,
                'site_id' => $validated['site_id'],
                'demandeur_id' => $validated['demandeur_id'],
                'date_depart' => $validated['date_depart'],
                'date_retour_prevue' => $validated['date_retour_prevue'],
                'moyen_transport' => $validated['moyen_transport'] ?? null,
                'statut' => 'en_attente',
                'created_by' => Auth::id(),
            ]);

            // Affectation des techniciens
            $mission->techniciens()->sync($validated['technicien_ids']);

            // Historique initial
            MissionHistorique::create([
                'mission_id' => $mission->id,
                'ancien_statut' => null,
                'nouveau_statut' => 'en_attente',
                'commentaire' => 'Création de la mission.',
                'user_id' => Auth::id(),
            ]);
        });

        return redirect()
            ->route('missions.index')
            ->with('success', 'Mission créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $mission = Mission::with([
            'site',
            'demandeur',
            'techniciens',
            'depenses.technicien',
            'historiques.utilisateur',
            'validateur',
            'createur',
        ])->findOrFail($id);

        return view('missions.show', compact('mission'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mission = Mission::with('techniciens')->findOrFail($id);

        // Une mission terminée ou annulée ne peut plus être modifiée.
        if (in_array($mission->statut, ['terminee', 'annulee'])) {
            return redirect()
                ->route('missions.index')
                ->with('error', 'Cette mission ne peut plus être modifiée.');
        }

        $sites = Site::where('actif', true)
            ->orderBy('nom')
            ->get();

        $demandeurs = Employee::where('statut', 'actif')
            ->with('site')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $techniciens = Employee::where('statut', 'actif')
            ->with('site')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('missions.edit', compact(
            'mission',
            'sites',
            'demandeurs',
            'techniciens'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mission = Mission::findOrFail($id);

        if (in_array($mission->statut, ['terminee', 'annulee'])) {
            return redirect()
                ->route('missions.index')
                ->with('error', 'Cette mission ne peut plus être modifiée.');
        }

        $validated = $request->validate([
            'objet' => 'required|string|max:255',
            'description' => 'nullable|string',

            'site_id' => [
                'required',
                'integer',
                Rule::exists('sites', 'id')->where('actif', true),
            ],

            'demandeur_id' => [
                'required',
                'integer',
                Rule::exists('employees', 'id')->where(function ($query) {
                    $query->where('statut', 'actif')
                        ->whereNull('deleted_at');
                }),
            ],

            'date_depart' => 'required|date',
            'date_retour_prevue' => 'required|date|after_or_equal:date_depart',
            'moyen_transport' => 'nullable|string|max:255',

            'technicien_ids' => 'required|array|min:1',
            'technicien_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('employees', 'id')->where(function ($query) {
                    $query->where('statut', 'actif')
                        ->whereNull('deleted_at');
                }),
            ],
        ]);

        DB::transaction(function () use ($mission, $validated) {

            $mission->update([
                'objet' => $validated['objet'],
                'description' => $validated['description'] ?? null,
                'site_id' => $validated['site_id'],
                'demandeur_id' => $validated['demandeur_id'],
                'date_depart' => $validated['date_depart'],
                'date_retour_prevue' => $validated['date_retour_prevue'],
                'moyen_transport' => $validated['moyen_transport'] ?? null,
            ]);

            $mission->techniciens()->sync($validated['technicien_ids']);
        });

        return redirect()
            ->route('missions.index')
            ->with('success', 'Mission mise à jour avec succès.');
    }


        /**
     * Démarrer une mission validée.
     */
    public function demarrer(string $id)
    {
        $mission = Mission::findOrFail($id);

        if ($mission->statut !== 'validee') {
            return redirect()
                ->route('missions.show', $mission->id)
                ->with('error', 'Seules les missions validées peuvent être démarrées.');
        }

        DB::transaction(function () use ($mission) {

            $mission->update([
                'statut' => 'en_cours',
            ]);

            MissionHistorique::create([
                'mission_id' => $mission->id,
                'ancien_statut' => 'validee',
                'nouveau_statut' => 'en_cours',
                'commentaire' => 'Démarrage de la mission.',
                'user_id' => Auth::id(),
            ]);
        });

        return redirect()
            ->route('missions.show', $mission->id)
            ->with('success', 'La mission a été démarrée avec succès.');
    }

    /**
 * Terminer une mission en cours.
 */
    public function terminer(Request $request, string $id)
    {
        $mission = Mission::findOrFail($id);

        if ($mission->statut !== 'en_cours') {
            return redirect()
                ->route('missions.show', $mission->id)
                ->with('error', 'Seules les missions en cours peuvent être terminées.');
        }

        $validated = $request->validate([
            'date_retour_effective' => 'required|date|after_or_equal:date_depart',
            'rapport' => 'required|string',
        ]);

        DB::transaction(function () use ($mission, $validated) {

            $mission->update([
                'statut' => 'terminee',
                'date_retour_effective' => $validated['date_retour_effective'],
                'rapport' => $validated['rapport'],
            ]);

            MissionHistorique::create([
                'mission_id' => $mission->id,
                'ancien_statut' => 'en_cours',
                'nouveau_statut' => 'terminee',
                'commentaire' => 'Mission terminée. Rapport : ' . $validated['rapport'],
                'user_id' => Auth::id(),
            ]);
        });

        return redirect()
            ->route('missions.show', $mission->id)
            ->with('success', 'La mission a été clôturée avec succès.');
    }

        /**
     * Annuler une mission.
     */
    public function annuler(Request $request, string $id)
    {
        $mission = Mission::findOrFail($id);

        if (in_array($mission->statut, ['terminee', 'annulee'])) {
            return redirect()
                ->route('missions.show', $mission->id)
                ->with('error', 'Cette mission ne peut plus être annulée.');
        }

        $validated = $request->validate([
            'commentaire' => 'required|string|min:5|max:1000',
        ]);

        DB::transaction(function () use ($mission, $validated) {

            $ancienStatut = $mission->statut;

            $mission->update([
                'statut' => 'annulee',
            ]);

            MissionHistorique::create([
                'mission_id' => $mission->id,
                'ancien_statut' => $ancienStatut,
                'nouveau_statut' => 'annulee',
                'commentaire' => $validated['commentaire'],
                'user_id' => Auth::id(),
            ]);
        });

        return redirect()
            ->route('missions.show', $mission->id)
            ->with('success', 'La mission a été annulée avec succès.');
    }

    public function valider(string $id)
    {
        $mission = Mission::findOrFail($id);

        if ($mission->statut !== 'en_attente') {
            return redirect()
                ->route('missions.index')
                ->with('error', 'Seules les missions en attente peuvent être validées.');
        }

        DB::transaction(function () use ($mission) {

            $mission->update([
                'statut' => 'validee',
                'valide_par' => Auth::id(),
                'date_validation' => now(),
            ]);

            MissionHistorique::create([
                'mission_id' => $mission->id,
                'ancien_statut' => 'en_attente',
                'nouveau_statut' => 'validee',
                'commentaire' => 'Mission validée.',
                'user_id' => Auth::id(),
            ]);
        });

        return redirect()
            ->route('missions.index')
            ->with('success', 'Mission validée avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mission = Mission::findOrFail($id);

        return redirect()
            ->route('missions.index')
            ->with(
                'error',
                'La suppression des missions est désactivée afin de préserver leur historique, leurs dépenses et leurs justificatifs.'
            );
    }
}
