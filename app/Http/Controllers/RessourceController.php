<?php
namespace App\Http\Controllers;

use App\Models\{Ressource, Site, Department, Employee};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RessourceController extends Controller
{
    public function index(Request $request)
    {
        $query = Ressource::with('site');

        if ($request->site_id)    $query->where('site_id', $request->site_id);
        if ($request->departement) $query->where('departement', $request->departement);
        if ($request->search)      $query->where(function($q) use ($request) {
            $q->where('nom', 'like', '%'.$request->search.'%')
              ->orWhere('prenom', 'like', '%'.$request->search.'%')
              ->orWhere('matricule', 'like', '%'.$request->search.'%');
        });

        $ressources    = $query->orderBy('nom')->paginate(200)->withQueryString();
        $sites         = Site::orderBy('nom')->get();
        $departements  = Ressource::distinct()->pluck('departement')->filter();

        return view('ressources.index', compact('ressources', 'sites', 'departements'));
    }

        public function create()
        {
        $sites = Site::where('actif', true)
            ->orderBy('nom')
            ->get();

        $departements = Department::where('actif', true)
            ->orderBy('nom')
            ->get();

        return view('ressources.create', compact('sites', 'departements'));
        }
    

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'annee_fonction' => 'required|digits:4|integer|min:1900|max:' . date('Y'),
            'poste' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id,actif,1',
            'site_id' => 'required|exists:sites,id,actif,1',
            'email' => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:20',
            'date_embauche' => 'nullable|date',
        ]);

        $matricule = DB::transaction(function () use ($validated) {

            $counter = DB::table('matricule_counters')
                ->where('name', 'global')
                ->lockForUpdate()
                ->first();

            if (!$counter) {
                throw new \RuntimeException(
                    'Le compteur global des matricules est introuvable.'
                );
            }

            $departement = Department::findOrFail(
                $validated['department_id']
            );

            $numero = $counter->last_number;

            do {
                $numero++;

                $nouveauMatricule = 'LD-'
                    . str_pad($numero, 3, '0', STR_PAD_LEFT)
                    . $validated['annee_fonction'];

            } while (
                DB::table('employees')->where('matricule', $nouveauMatricule)->exists()
                || DB::table('ressources')->where('matricule', $nouveauMatricule)->exists()
            );

            DB::table('matricule_counters')
                ->where('name', 'global')
                ->update([
                    'last_number' => $numero,
                    'updated_at' => now(),
                ]);

            Employee::create([
                'matricule' => $nouveauMatricule,
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'poste' => $validated['poste'],
                'department_id' => $validated['department_id'],
                'site_id' => $validated['site_id'],
                'email' => $validated['email'] ?? null,
                'telephone' => $validated['telephone'] ?? null,
                'date_embauche' => $validated['date_embauche'] ?? null,
                'statut' => 'actif',
            ]);

            Ressource::create([
                'matricule' => $nouveauMatricule,
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'poste' => $validated['poste'],
                'departement' => $departement->nom,
                'site_id' => $validated['site_id'],
                'email' => $validated['email'] ?? null,
                'telephone' => $validated['telephone'] ?? null,
                'actif' => true,
            ]);

            return $nouveauMatricule;
        });

        return redirect()
            ->route('ressources.index')
            ->with(
                'success',
                "Employé et ressource créés avec succès. Matricule : {$matricule}"
            );
    }

    public function show(Ressource $ressource)
    {
        $ressource->load([
            'site',
            'attributions' => fn($q) => $q->with('equipement')->latest(),
            'interventions' => fn($q) => $q->with('site')->latest()->take(10),
        ]);

        $equipements_actifs = $ressource->attributions
            ->where('statut', 'actif')
            ->map(fn($a) => $a->equipement);

        return view('ressources.show', compact('ressource', 'equipements_actifs'));
    }

    public function edit(Ressource $ressource)
    {
        $ressource->load('employee');

        $sites = Site::where('actif', true)
            ->orWhere('id', $ressource->site_id)
            ->orderBy('nom')
            ->get();

        $departements = Department::where('actif', true)
            ->orWhere('id', $ressource->employee?->department_id)
            ->orderBy('nom')
            ->get();

        return view('ressources.edit', compact(
            'ressource',
            'sites',
            'departements'
        ));
    }

    public function update(Request $request, Ressource $ressource)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'poste' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id,actif,1',
            'site_id' => 'required|exists:sites,id,actif,1',
            'email' => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:20',
        ]);

        DB::transaction(function () use ($validated, $ressource) {

            $employee = $ressource->employee;

            if (!$employee) {
                throw new \RuntimeException(
                    'Aucun employé RH associé à cette ressource. Modification annulée.'
                );
            }

            $departement = Department::findOrFail(
                $validated['department_id']
            );

            // Mise à jour du référentiel RH
            $employee->update([
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'poste' => $validated['poste'],
                'department_id' => $validated['department_id'],
                'site_id' => $validated['site_id'],
                'email' => $validated['email'] ?? null,
                'telephone' => $validated['telephone'] ?? null,
            ]);

            // Synchronisation de la ressource ITSM
            $ressource->update([
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'poste' => $validated['poste'],
                'departement' => $departement->nom,
                'site_id' => $validated['site_id'],
                'email' => $validated['email'] ?? null,
                'telephone' => $validated['telephone'] ?? null,
            ]);
        });

        return redirect()
            ->route('ressources.index')
            ->with('success', 'Employé RH et ressource ITSM mis à jour avec succès.');
    }

    public function destroy(Ressource $ressource)
    {
        // Empêcher la désactivation si des équipements sont encore attribués
        if ($ressource->attributions()->where('statut', 'actif')->exists()) {
            return back()->with(
                'error',
                'Cette ressource possède des équipements attribués actifs. Restituez-les avant de la désactiver.'
            );
        }

        // Désactivation sans supprimer les données ni l'historique
        $ressource->update(['actif' => false]);

        return redirect()->route('ressources.index')
            ->with('success', 'Ressource désactivée. Son historique est conservé.');
    }

    public function activate(Ressource $ressource)
    {
        $ressource->load('employee');

        if (!$ressource->employee || $ressource->employee->statut !== 'actif') {
            return redirect()->route('ressources.index')
                ->with('error', 'Impossible de réactiver cette ressource : l’employé est sorti, inactif ou absent du référentiel RH.');
        }

        $ressource->update(['actif' => true]);

        return redirect()->route('ressources.index')
            ->with('success', 'Ressource réactivée.');
    }
}