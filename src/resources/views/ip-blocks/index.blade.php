@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Blocs IPv4 Backbone</strong>

        <a href="{{ route('ip-blocks.create') }}"
           class="btn btn-primary btn-sm">
            Ajouter un bloc
        </a>
    </div>

    <div class="card-body">
        <p class="text-muted">
            Nombre total de blocs : {{ $blocks->total() }}
        </p>
    </div>

    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Réseau</th>
                    <th>Préfixe</th>
                    <th>Description</th>
                    <th>Sous-réseaux</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            @forelse($blocks as $block)
                <tr>
                    <td>{{ $block->network }}</td>
                    <td>/{{ $block->prefix }}</td>
                    <td>{{ $block->description }}</td>

<td>
    {{ $block->subnets->count() }}
</td>

<td class="d-flex gap-2">

    <a href="{{ route('ip-blocks.show', $block) }}"
       class="btn btn-info btn-sm">
        Voir les sous-réseaux
    </a>

    <form action="{{ route('ip-blocks.destroy', $block) }}"
          method="POST"
          onsubmit="return confirm('Supprimer ce bloc IPv4 ?');">

        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn btn-danger btn-sm">
            Supprimer
        </button>

    </form>

</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">
                        Aucun bloc IPv4.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        {{ $blocks->links() }}
    </div>
</div>

@endsection
