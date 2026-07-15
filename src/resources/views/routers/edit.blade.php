@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-header">
        <strong>Modifier un routeur</strong>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('routers.update', $router) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nom du routeur</label>
                <input type="text" name="nom_routeur" class="form-control"
                       value="{{ $router->nom_routeur }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Type</label>
                <select name="type_routeur" class="form-select" required>
                    @foreach($types as $type)
                        <option value="{{ $type }}"
                            {{ $router->type_routeur == $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Site</label>
                <input type="text" name="site" class="form-control"
                       value="{{ $router->site }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Gouvernorat</label>
                <input type="text" name="gouvernorat" class="form-control"
                       value="{{ $router->gouvernorat }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">IP Management</label>
                <input type="text" name="ip_management" class="form-control"
                       value="{{ $router->ip_management }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Loopback</label>
                <input type="text" name="loopback" class="form-control"
                       value="{{ $router->loopback }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Vendor</label>
                <input type="text" name="vendor" class="form-control"
                       value="{{ $router->vendor }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Modèle</label>
                <input type="text" name="modele" class="form-control"
                       value="{{ $router->modele }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Statut</label>
                <select name="statut" class="form-select">
                    @foreach($statuses as $status)
                        <option value="{{ $status }}"
                            {{ $router->statut == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4">{{ $router->description }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Mettre à jour
            </button>

            <a href="{{ route('routers.index') }}" class="btn btn-secondary">
                Annuler
            </a>
        </form>
    </div>
</div>

@endsection
