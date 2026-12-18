<?php
namespace App\Http\Controllers;

use App\Models\{Alarme, Site};
use Illuminate\Http\Request;

class AlarmeController extends Controller
{
    public function index(Request $request)
    {
        $query = Alarme::with('site');

        if ($request->site_id) $query->where('site_id', $request->site_id);
        if ($request->statut)  $query->where('statut', $request->statut);

        $alarmes = $query->orderBy('site_id')->paginate(20)->withQueryString();
        $sites   = Site::orderBy('nom')->get();

        return view('alarmes.index', compact('alarmes', 'sites'));
    }

    public function create()
    {
        $sites = Site::orderBy('nom')->get();
        return view('alarmes.create', compact('sites'));
    }

 

    public function show(Alarme $alarme)
    {
        $alarme->load('site');
        $showCode = auth()->user()->can('alarmes.code.view');

        return view('alarmes.show', compact('alarme', 'showCode'));
    }

    public function edit(Alarme $alarme)
    {
        $sites = Site::orderBy('nom')->get();
        return view('alarmes.edit', compact('alarme', 'sites'));
    }

    public function update(Request $request, Alarme $alarme)
    {
        $validated = $request->validate([
            'site_id'           => 'required|exists:sites,id',
            'type_systeme'      => 'required|string|max:255',
            'marque'            => 'nullable|string|max:100',
            'zone_couverte'     => 'required|string|max:255',
            'date_installation' => 'nullable|date',
            'statut'            => 'required|in:actif,inactif,en_panne',
        ]);

        // Seuls les utilisateurs autorisés peuvent modifier le code.
        if (auth()->user()->can('alarmes.code.view')) {
            $code = $request->validate([
                'code_acces' => 'nullable|string|max:50',
            ]);

            // Un champ vide conserve le code existant.
            if (!empty($code['code_acces'])) {
                $validated['code_acces'] = $code['code_acces'];
            }
        }

        $alarme->update($validated);

        return redirect()->route('alarmes.index')
            ->with('success', 'Alarme mise à jour.');
    }

    public function destroy(Alarme $alarme)
    {
        if ($alarme->statut === 'inactif') {
            return back()->with('error', 'Cette alarme est déjà inactive.');
        }

        $alarme->update(['statut' => 'inactif']);

        return redirect()->route('alarmes.index')
            ->with('success', 'Alarme désactivée. Son historique est conservé.');
    }
}