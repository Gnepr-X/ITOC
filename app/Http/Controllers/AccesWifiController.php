<?php

namespace App\Http\Controllers;

use App\Models\AccesWifi;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AccesWifiController extends Controller
{
    /**
     * Liste des équipements réseau.
     */
    public function index(Request $request)
    {
        $query = AccesWifi::with('site');

        if ($request->filled('site_id')) {
            $query->where('site_id', $request->site_id);
        }

        if ($request->filled('operateur')) {
            $query->where('operateur', $request->operateur);
        }

        if ($request->filled('type_equipement')) {
            $query->where('type_equipement', $request->type_equipement);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $accesWifis = $query
            ->orderBy('site_id')
            ->orderBy('type_equipement')
            ->paginate(200)
            ->withQueryString();

        $sites = Site::orderBy('nom')->get();

        return view('acces-wifis.index', compact(
            'accesWifis',
            'sites'
        ));
    }

    /**
     * Formulaire d'ajout.
     */
    public function create()
    {
        $sites = Site::orderBy('nom')->get();

        return view('acces-wifis.create', compact('sites'));
    }

    /**
     * Vérifier la limite des accès Internet actifs.
     */
    private function verifierLimiteInternet(
        int $siteId,
        string $type,
        string $statut,
        ?int $exclureId = null
    ): void {

        // Les points d'accès internes ne sont pas concernés.
        if ($type === 'POINT_ACCES' || $statut !== 'actif') {
            return;
        }

        $query = AccesWifi::where('site_id', $siteId)
            ->where('statut', 'actif')
            ->whereIn('type_equipement', ['BOX', 'VSAT']);

        if ($exclureId !== null) {
            $query->where('id', '!=', $exclureId);
        }

        if ($query->count() >= 2) {
            throw ValidationException::withMessages([
                'type_equipement' =>
                    'Ce site possède déjà deux équipements Internet actifs. '
                    .'Désactivez ou retirez un équipement avant d’en ajouter un autre.'
            ]);
        }
    }

    /**
     * Enregistrement d'un nouvel équipement.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'site_id' => 'required|exists:sites,id',

            'operateur' => 'required|in:ORANGE,MTN,AUTRE',

            'type_equipement' =>
                'required|in:BOX,VSAT,POINT_ACCES',

            'nom_box' => 'required|string|max:255',

            'ssid' => 'required|string|max:255',

            'mot_de_passe' => 'required|string|max:255',

            'adresse_ip' => 'nullable|ip',

            'adresse_mac' => 'nullable|string|max:255',

            'date_installation' => 'nullable|date',

            'statut' => 'required|in:actif,inactif',

            'notes' => 'nullable|string',

        ]);

        $this->verifierLimiteInternet(
            (int) $validated['site_id'],
            $validated['type_equipement'],
            $validated['statut']
        );

        AccesWifi::create($validated);

        return redirect()
            ->route('acces-wifis.index')
            ->with('success', 'Équipement réseau ajouté avec succès.');
    }

    /**
     * Affichage d'un équipement.
     */
    public function show(AccesWifi $accesWifi)
    {
        $accesWifi->load('site');

        return view('acces-wifis.show', compact('accesWifi'));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(AccesWifi $accesWifi)
    {
        $sites = Site::orderBy('nom')->get();

        return view('acces-wifis.edit', compact(
            'accesWifi',
            'sites'
        ));
    }

    /**
     * Mise à jour d'un équipement.
     */
    public function update(Request $request, AccesWifi $accesWifi)
    {
        $validated = $request->validate([

            'site_id' => 'required|exists:sites,id',

            'operateur' => 'required|in:ORANGE,MTN,AUTRE',

            'type_equipement' =>
                'required|in:BOX,VSAT,POINT_ACCES',

            'nom_box' => 'required|string|max:255',

            'ssid' => 'required|string|max:255',

            'mot_de_passe' => 'nullable|string|max:255',

            'adresse_ip' => 'nullable|ip',

            'adresse_mac' => 'nullable|string|max:255',

            'date_installation' => 'nullable|date',

            'statut' => 'required|in:actif,inactif',

            'notes' => 'nullable|string',

        ]);

        $this->verifierLimiteInternet(
            (int) $validated['site_id'],
            $validated['type_equipement'],
            $validated['statut'],
            $accesWifi->id
        );

        // Conserver l'ancien mot de passe si aucun nouveau n'est fourni.
        if (empty($validated['mot_de_passe'])) {
            unset($validated['mot_de_passe']);
        }

        $accesWifi->update($validated);

        return redirect()
            ->route('acces-wifis.index')
            ->with('success', 'Équipement réseau mis à jour avec succès.');
    }

    /**
     * Suppression d'un équipement.
     */
    public function destroy(AccesWifi $accesWifi)
    {
        if ($accesWifi->statut === 'inactif') {
            return back()->with('error', 'Cet équipement réseau est déjà inactif.');
        }

        $accesWifi->update(['statut' => 'inactif']);

        return redirect()
            ->route('acces-wifis.index')
            ->with('success', 'Équipement réseau désactivé. Son historique est conservé.');
    }
}