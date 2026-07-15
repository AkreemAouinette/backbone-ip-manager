<?php

namespace App\Http\Controllers;

use App\Models\BackboneLink;
use App\Models\RouterDevice;
use App\Models\Subnet;
use Illuminate\Http\Request;
use App\Models\IpBlock;

class BackboneLinkController extends Controller
{
    public function index(Request $request)
{
    $query = BackboneLink::with([
        'routerA',
        'routerB',
        'subnet'
    ]);

    // Filtre Routeur A
    if ($request->filled('router_a')) {
        $query->where('router_a_id', $request->router_a);
    }

    // Filtre Routeur B
    if ($request->filled('router_b')) {
        $query->where('router_b_id', $request->router_b);
    }

    // Filtre Interface
    if ($request->filled('interface')) {

        $interface = $request->interface;

        $query->where(function ($q) use ($interface) {

            $q->where('interface_a', 'like', "%{$interface}%")
              ->orWhere('interface_b', 'like', "%{$interface}%");

        });
    }

    // Filtre IP / Sous-réseau
    if ($request->filled('ip')) {

        $ip = $request->ip;

        $query->whereHas('subnet', function ($q) use ($ip) {

            $q->where('network', 'like', "%{$ip}%")
              ->orWhere('first_ip', 'like', "%{$ip}%")
              ->orWhere('second_ip', 'like', "%{$ip}%")
              ->orWhere('broadcast', 'like', "%{$ip}%");

        });
}
// Filtre Statut
if ($request->filled('status')) {

    $query->whereHas('subnet', function ($q) use ($request) {

        $q->where('status', $request->status);

    });

}

    

    $links = $query->latest()->paginate(20);

    // Liste des routeurs pour les listes déroulantes
    $routers = RouterDevice::orderBy('nom_routeur')->get();

    return view(
        'backbone-links.index',
        compact('links', 'routers')
    );
}

    public function create()
{
    $routers = RouterDevice::orderBy('nom_routeur')->get();

    $ipBlocks = IpBlock::orderBy('network')->get();

    $subnets = Subnet::where('status', 'Libre')
        ->orderBy('network')
        ->get();

    return view(
        'backbone-links.create',
        compact('routers', 'ipBlocks', 'subnets')
    );
}
    public function store(Request $request)
{
    $validated = $request->validate([
        'router_a_id' => ['required', 'exists:router_devices,id'],
        'router_b_id' => [
    'required',
    'exists:router_devices,id',
    'different:router_a_id',
],
        'interface_a' => ['nullable', 'string', 'max:255'],
        'interface_b' => ['nullable', 'string', 'max:255'],
'subnet_id' => ['required', 'exists:subnets,id'],
        'description' => ['nullable', 'string'],
    ]);

if ($validated['router_a_id'] == $validated['router_b_id']) {
    return back()
        ->withInput()
        ->withErrors([
            'router_b_id' => 'Le routeur B doit être différent du routeur A.',
        ]);
}

// Vérifier si l'interface A est déjà utilisée
if (!empty($validated['interface_a'])) {

    $interfaceAExiste = BackboneLink::where(function ($query) use ($validated) {

        $query->where(function ($q) use ($validated) {

            $q->where('router_a_id', $validated['router_a_id'])
              ->where('interface_a', $validated['interface_a']);

        })->orWhere(function ($q) use ($validated) {

            $q->where('router_b_id', $validated['router_a_id'])
              ->where('interface_b', $validated['interface_a']);

        });

    })->exists();

    if ($interfaceAExiste) {

        return back()
            ->withInput()
            ->withErrors([
                'interface_a' => 'Cette interface est déjà utilisée sur ce routeur.',
            ]);
    }
}


// Vérifier si l'interface B est déjà utilisée
if (!empty($validated['interface_b'])) {

    $interfaceBExiste = BackboneLink::where(function ($query) use ($validated) {

        $query->where(function ($q) use ($validated) {

            $q->where('router_a_id', $validated['router_b_id'])
              ->where('interface_a', $validated['interface_b']);

        })->orWhere(function ($q) use ($validated) {

            $q->where('router_b_id', $validated['router_b_id'])
              ->where('interface_b', $validated['interface_b']);

        });

    })->exists();

    if ($interfaceBExiste) {

        return back()
            ->withInput()
            ->withErrors([
                'interface_b' => 'Cette interface est déjà utilisée sur ce routeur.',
            ]);
    }
}

// Vérifier si la liaison existe déjà
$liaisonExiste = BackboneLink::where(function ($query) use ($validated) {

    $query->where('router_a_id', $validated['router_a_id'])
          ->where('router_b_id', $validated['router_b_id']);

})->orWhere(function ($query) use ($validated) {

    $query->where('router_a_id', $validated['router_b_id'])
          ->where('router_b_id', $validated['router_a_id']);

})->exists();

if ($liaisonExiste) {

    return back()
        ->withInput()
        ->withErrors([
            'router_b_id' => 'Une liaison existe déjà entre ces deux routeurs.',
        ]);
}
    // Récupérer le sous-réseau choisi par l'utilisateur
// et vérifier qu'il est toujours libre
$subnet = Subnet::where('id', $validated['subnet_id'])
    ->where('status', 'Libre')
    ->first();

if (!$subnet) {
    return back()
        ->withInput()
        ->withErrors([
            'subnet_id' => 'Le sous-réseau sélectionné n’est plus disponible.',
        ]);
}

    // Création de la liaison Backbone
    BackboneLink::create([
        'router_a_id' => $validated['router_a_id'],
        'router_b_id' => $validated['router_b_id'],
        'interface_a' => $validated['interface_a'],
        'interface_b' => $validated['interface_b'],
        'subnet_id' => $subnet->id,
        'description' => $validated['description'] ?? null,
    ]);

    // Le sous-réseau devient occupé
    $subnet->update([
        'status' => 'Occupé',
    ]);

    return redirect()
        ->route('backbone-links.index')
        ->with('success', 'Liaison Backbone créée avec succès.');
}

    public function show(BackboneLink $backboneLink)
{
    $backboneLink->load([
        'routerA',
        'routerB',
        'subnet',
    ]);

    return view(
        'backbone-links.show',
        compact('backboneLink')
    );
}
    public function destroy(BackboneLink $backboneLink)
{
    // Récupérer le sous-réseau associé
    $subnet = $backboneLink->subnet;

    // Remettre le sous-réseau à l'état Libre
    if ($subnet) {
        $subnet->update([
            'status' => 'Libre',
        ]);
    }

    // Supprimer la liaison
    $backboneLink->delete();

    return redirect()
        ->route('backbone-links.index')
        ->with('success', 'Liaison Backbone supprimée avec succès.');
}
}
