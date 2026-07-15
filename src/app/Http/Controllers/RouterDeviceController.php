<?php

namespace App\Http\Controllers;

use App\Imports\RouterDevicesImport;
use App\Models\RouterDevice;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class RouterDeviceController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['q', 'type', 'gouvernorat', 'statut']);

        $routers = RouterDevice::query()
            ->filter($filters)
            ->orderBy('gouvernorat')
            ->orderBy('site')
            ->orderBy('type_routeur')
            ->paginate(20)
            ->withQueryString();

        $gouvernorats = RouterDevice::query()
            ->select('gouvernorat')
            ->distinct()
            ->orderBy('gouvernorat')
            ->pluck('gouvernorat');

        $stats = [
            'total' => RouterDevice::count(),
            'by_type' => RouterDevice::query()
                ->selectRaw('type_routeur, COUNT(*) as total')
                ->groupBy('type_routeur')
                ->orderBy('type_routeur')
                ->pluck('total', 'type_routeur'),
            'by_status' => RouterDevice::query()
                ->selectRaw('statut, COUNT(*) as total')
                ->groupBy('statut')
                ->pluck('total', 'statut'),
        ];

        return view('routers.index', [
            'routers' => $routers,
            'types' => RouterDevice::TYPES,
            'statuses' => RouterDevice::STATUSES,
            'gouvernorats' => $gouvernorats,
            'stats' => $stats,
            'filters' => $filters,
        ]);
    }

    public function importForm()
    {
        return view('routers.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ]);

        try {
            Excel::import(new RouterDevicesImport(), $request->file('file'));
        } catch (ValidationException $exception) {
            return back()
                ->with('error', 'Import refuse: corrige les lignes indiquees.')
                ->with('failures', $exception->failures());
        }

        return redirect()
            ->route('routers.index')
            ->with('success', 'Inventaire importe avec succes.');
    }
public function create()
{
    return view('routers.create', [
        'types' => RouterDevice::TYPES,
        'statuses' => RouterDevice::STATUSES,
    ]);
}

public function store(Request $request)
{
    $validated = $request->validate([
        'nom_routeur' => ['required', 'string', 'max:255'],
        'type_routeur' => ['required', 'string'],
        'site' => ['required', 'string'],
        'gouvernorat' => ['required', 'string'],
        'ip_management' => ['nullable', 'ip'],
        'loopback' => ['nullable', 'ip'],
        'vendor' => ['nullable', 'string'],
        'modele' => ['nullable', 'string'],
        'statut' => ['required', 'string'],
        'description' => ['nullable', 'string'],
    ]);

    RouterDevice::create($validated);

    return redirect()
        ->route('routers.index')
        ->with('success', 'Routeur ajouté avec succès.');
}

public function edit(RouterDevice $router)
{
    return view('routers.edit', [
        'router' => $router,
        'types' => RouterDevice::TYPES,
        'statuses' => RouterDevice::STATUSES,
    ]);
}

public function update(Request $request, RouterDevice $router)
{
    $validated = $request->validate([
        'nom_routeur' => ['required', 'string', 'max:255'],
        'type_routeur' => ['required', 'string'],
        'site' => ['required', 'string'],
        'gouvernorat' => ['required', 'string'],
        'ip_management' => ['nullable', 'ip'],
        'loopback' => ['nullable', 'ip'],
        'vendor' => ['nullable', 'string'],
        'modele' => ['nullable', 'string'],
        'statut' => ['required', 'string'],
        'description' => ['nullable', 'string'],
    ]);

    $router->update($validated);

    return redirect()
        ->route('routers.index')
        ->with('success', 'Routeur modifié avec succès.');
}

public function destroy(RouterDevice $router)
{
    $router->delete();

    return redirect()
        ->route('routers.index')
        ->with('success', 'Routeur supprimé avec succès.');
}
}
