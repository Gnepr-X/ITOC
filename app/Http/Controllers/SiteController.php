<?php
namespace App\Http\Controllers;

use App\Models\Site;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index()
    {
        $sites = Site::withCount([
            'equipements', 'ressources', 'cameras',
            'alarmes', 'accesWifis',
            'interventions' => fn($q) => $q->whereIn('statut', ['ouvert', 'en_cours'])
        ])->paginate(20);

        return view('sites.index', compact('sites'));
    }

    public function create()
    {
        return view('sites.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'          => 'required|string|max:255|unique:sites',
            'ville'        => 'required|string|max:255',
            'adresse'      => 'nullable|string|max:500',
            'responsable'  => 'nullable|string|max:255',
            'telephone'    => 'nullable|string|max:20',
        ]);

        Site::create($validated);
        return redirect()->route('sites.index')->with('success', 'Site créé avec succès.');
    }

    // public function show(Site $site)
    // {
    //     $site->load([
    //         'equipements', 'ressources', 'cameras',
    //         'alarmes', 'accesWifis',
    //         'interventions' => fn($q) => $q->latest()->take(10)
    //     ]);

    //     $stats = [
    //         'equipements_disponibles' => $site->equipements->where('statut', 'disponible')->count(),
    //         'equipements_attribues'   => $site->equipements->where('statut', 'attribue')->count(),
    //         'equipements_en_panne'    => $site->equipements->whereIn('statut', ['en_reparation','hors_service'])->count(),
    //         'interventions_ouvertes'  => $site->interventions->whereIn('statut', ['ouvert','en_cours'])->count(),
    //     ];

    //     return view('sites.show', compact('site', 'stats'));
    // }

    public function show(Site $site)
    {
        // Charger les statistiques réelles
        $site->loadCount([
            'equipements',
            'ressources',
            'cameras',
            'alarmes',
            'accesWifis',
            'employees',
            'stocks',

            'interventions' => fn($q) =>
                $q->whereIn('statut', ['ouvert', 'en_cours']),

            'equipements as equipements_disponibles_count' =>
                fn($q) => $q->where('statut', 'disponible'),

            'equipements as equipements_attribues_count' =>
                fn($q) => $q->where('statut', 'attribue'),

            'equipements as equipements_en_panne_count' =>
                fn($q) => $q->whereIn('statut', [
                    'en_reparation',
                    'hors_service'
                ]),

            'cameras as cameras_actives_count' =>
                fn($q) => $q->where('statut', 'actif'),

            'cameras as cameras_en_panne_count' =>
                fn($q) => $q->where('statut', 'en_panne'),

            'alarmes as alarmes_actives_count' =>
                fn($q) => $q->where('statut', 'actif'),
        ]);

        // Charger les données détaillées
        $site->load([
            'equipements',
            'ressources',
            'cameras',
            'alarmes',
            'accesWifis',
            'employees',
            'stocks.equipement',

            'interventions' => fn($q) =>
                $q->latest()->take(10)
        ]);

        // Regrouper les statistiques
        $stats = [
            'equipements_total' => $site->equipements_count,
            'equipements_disponibles' => $site->equipements_disponibles_count,
            'equipements_attribues' => $site->equipements_attribues_count,
            'equipements_en_panne' => $site->equipements_en_panne_count,

            'ressources' => $site->ressources_count,
            'cameras' => $site->cameras_count,
            'cameras_actives' => $site->cameras_actives_count,
            'cameras_en_panne' => $site->cameras_en_panne_count,

            'alarmes' => $site->alarmes_count,
            'alarmes_actives' => $site->alarmes_actives_count,

            'wifi' => $site->acces_wifis_count,
            'employees' => $site->employees_count,
            'stocks' => $site->stocks_count,

            'interventions_ouvertes' =>
                $site->interventions_count,
        ];

        return view('sites.show', compact('site', 'stats'));
    }

    public function edit(Site $site)
    {
        return view('sites.edit', compact('site'));
    }

    public function update(Request $request, Site $site)
    {
        $validated = $request->validate([
            'nom'         => 'required|string|max:255|unique:sites,nom,' . $site->id,
            'ville'       => 'required|string|max:255',
            'adresse'     => 'nullable|string|max:500',
            'responsable' => 'nullable|string|max:255',
            'telephone'   => 'nullable|string|max:20',
        ]);

        $site->update($validated);
        return redirect()->route('sites.index')->with('success', 'Site mis à jour.');
    }

    public function destroy(Site $site)
    {
        if (!$site->actif) {
            return back()->with('error', 'Ce site est déjà désactivé.');
        }

        $site->update(['actif' => false]);

        return redirect()->route('sites.index')
            ->with('success', 'Site désactivé avec succès. Son historique a été conservé.');
    }

    public function activate(Site $site)
    {
        if ($site->actif) {
            return back()->with('error', 'Ce site est déjà actif.');
        }

        $site->update(['actif' => true]);

        return redirect()->route('sites.index')
            ->with('success', 'Site réactivé avec succès.');
    }
}