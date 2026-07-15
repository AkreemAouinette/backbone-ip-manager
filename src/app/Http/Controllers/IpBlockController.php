<?php

namespace App\Http\Controllers;

use App\Models\IpBlock;
use App\Models\Subnet;
use Illuminate\Http\Request;

class IpBlockController extends Controller
{
    public function index()
    {
        $blocks = IpBlock::latest()->paginate(20);

        return view('ip-blocks.index', compact('blocks'));
    }

    public function create()
    {
        return view('ip-blocks.create');
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'network' => ['required', 'ip'],
        'prefix' => ['required', 'integer'],
        'description' => ['nullable', 'string'],
    ]);

    // Création du bloc IPv4
    $block = IpBlock::create($validated);

    $networkLong = ip2long($block->network);

    // Nombre total d'adresses du bloc
    $totalIps = pow(2, 32 - $block->prefix);

    // Génération automatique des sous-réseaux /30
    for ($i = 0; $i < $totalIps; $i += 4) {

        $subnetNetwork = long2ip($networkLong + $i);

        Subnet::create([
            'ip_block_id' => $block->id,
            'network' => $subnetNetwork,
            'prefix' => 30,
            'first_ip' => long2ip($networkLong + $i + 1),
            'second_ip' => long2ip($networkLong + $i + 2),
            'broadcast' => long2ip($networkLong + $i + 3),
            'status' => 'Libre',
        ]);

    }

    return redirect()
        ->route('ip-blocks.index')
        ->with('success', 'Bloc IPv4 ajouté avec succès.');
}
    
public function show(IpBlock $ipBlock)
{
    $ipBlock->load('subnets');

    return view('ip-blocks.show', compact('ipBlock'));
}
public function destroy(IpBlock $ipBlock)
{
    // Supprimer d'abord les sous-réseaux associés
    $ipBlock->subnets()->delete();

    // Puis supprimer le bloc
    $ipBlock->delete();

    return redirect()
        ->route('ip-blocks.index')
        ->with('success', 'Bloc IPv4 supprimé avec succès.');
}

}
