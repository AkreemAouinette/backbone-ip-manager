@extends('layouts.app')

@section('content')

<form method="GET" action="{{ route('routers.index') }}" class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="row">

            <div class="col-md-4 mb-2">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Nom, IP, Vendor, Modèle..."
                    value="{{ $filters['q'] ?? '' }}"
                >
            </div>

            <div class="col-md-2 mb-2">
                <select name="type" class="form-select">
                    <option value="">Tous les types</option>

                    @foreach($types as $type)
                        <option
                            value="{{ $type }}"
                            @selected(($filters['type'] ?? '') === $type)
                        >
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 mb-2">
                <select name="gouvernorat" class="form-select">
                    <option value="">Tous les gouvernorats</option>

                    @foreach($gouvernorats as $gouv)
                        <option
                            value="{{ $gouv }}"
                            @selected(($filters['gouvernorat'] ?? '') === $gouv)
                        >
                            {{ $gouv }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 mb-2">
                <select name="statut" class="form-select">
                    <option value="">Tous les statuts</option>

                    @foreach($statuses as $status)
                        <option
                            value="{{ $status }}"
                            @selected(($filters['statut'] ?? '') === $status)
                        >
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 mb-2">
                <button class="btn btn-primary w-100">
                    Rechercher
                </button>
            </div>

        </div>
    </div>
</form>

<div class="card shadow-sm mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Liste des routeurs</strong>

        <div>
    <a href="{{ route('routers.create') }}" class="btn btn-primary btn-sm">
        Ajouter un routeur
    </a>

    <a href="{{ route('routers.import.form') }}" class="btn btn-success btn-sm">
        Importer Excel
    </a>
</div>
    </div>

    <div class="card-body">
        <p class="text-muted">
            Nombre total de routeurs : {{ $stats['total'] ?? 0 }}
        </p>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Nom</th>
                    <th>Type</th>
                    <th>Site</th>
                    <th>Gouvernorat</th>
                    <th>IP</th>
                    <th>Vendor</th>
                    <th>Modèle</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            @forelse ($routers as $router)
                <tr>
                    <td>{{ $router->nom_routeur }}</td>
                    <td>{{ $router->type_routeur }}</td>
                    <td>{{ $router->site }}</td>
                    <td>{{ $router->gouvernorat }}</td>
                    <td>{{ $router->ip_management }}</td>
                    <td>{{ $router->vendor }}</td>
                    <td>{{ $router->modele }}</td>
                    <td>{{ $router->statut }}</td>
                    <td>
    <a href="{{ route('routers.edit', $router) }}"
       class="btn btn-warning btn-sm">
        Modifier
    </a>

    <form action="{{ route('routers.destroy', $router) }}"
          method="POST"
          style="display:inline;">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Supprimer ce routeur ?')">
            Supprimer
        </button>
    </form>
</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">
                        Aucun routeur trouvé.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        {{ $routers->links() }}
    </div>
</div>

@endsection
