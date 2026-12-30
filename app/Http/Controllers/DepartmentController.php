<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Department::query()
            ->withCount([
                'employees as employes_actifs_count' => function ($query) {
                    $query->whereNull('deleted_at')
                        ->where('statut', 'actif');
                }
            ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('actif') && in_array($request->actif, ['0', '1'], true)) {
            $query->where('actif', $request->actif);
        }

        $departments = $query
            ->orderBy('nom')
            ->paginate(20)
            ->withQueryString();

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'alpha_dash', 'unique:departments,code'],
            'description' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            Department::create([
                'nom' => $validated['nom'],
                'code' => strtoupper($validated['code']),
                'description' => $validated['description'] ?? null,
                'actif' => true,
            ]);
        });

        return redirect()
            ->route('departments.index')
            ->with('success', 'Département créé avec succès.');
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:20',
                'alpha_dash',
                Rule::unique('departments', 'code')->ignore($department->id),
            ],
            'description' => ['nullable', 'string'],
        ]);

        //dd($validated);

        DB::transaction(function () use ($validated, $department) {
            $department->update([
                'nom' => $validated['nom'],
                'code' => strtoupper($validated['code']),
                'description' => $validated['description'] ?? null,
            ]);
        });

        return redirect()
            ->route('departments.index')
            ->with('success', 'Département modifié avec succès.');
    }

    public function toggleActive(Department $department)
    {
        if ($department->actif) {
            $employesActifs = $department->employees()
                ->whereNull('deleted_at')
                ->where('statut', 'actif')
                ->count();

            if ($employesActifs > 0) {
                return redirect()
                    ->route('departments.index')
                    ->with('error', "Impossible de désactiver ce département : {$employesActifs} employé(s) actif(s) y sont encore rattaché(s). Réaffectez-les d'abord.");
            }
        }

        $department->update([
            'actif' => !$department->actif,
        ]);

        return redirect()
            ->route('departments.index')
            ->with('success', $department->actif
                ? 'Département activé avec succès.'
                : 'Département désactivé avec succès.');
    }
}