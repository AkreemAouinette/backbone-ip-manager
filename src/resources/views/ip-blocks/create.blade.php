@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Ajouter un bloc IPv4 Backbone</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ip-blocks.store') }}" method="POST">
        @csrf

    <div class="mb-3">
    <label class="form-label">Adresse réseau</label>

    <input
        type="text"
        name="network"
        class="form-control"
        placeholder="10.0.0.0"
        value="{{ old('network') }}"
        required>

    <small class="text-muted">
        Exemple : 10.0.0.0
    </small>
</div>

        <div class="mb-3">
    <label class="form-label">Préfixe du bloc</label>

    <select
        name="prefix"
        class="form-select"
        required>

        <option value="">-- Sélectionner un préfixe --</option>

        <option value="24">/24 (256 adresses → 64 sous-réseaux /30)</option>

        <option value="23">/23 (512 adresses → 128 sous-réseaux /30)</option>

        <option value="22">/22 (1024 adresses → 256 sous-réseaux /30)</option>

        <option value="21">/21 (2048 adresses → 512 sous-réseaux /30)</option>

    </select>

    <small class="text-muted">
        Le système générera automatiquement tous les sous-réseaux /30.
    </small>
</div>

        

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea
                name="description"
                class="form-control"
                rows="3">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Enregistrer
        </button>

        <a href="{{ route('ip-blocks.index') }}" class="btn btn-secondary">
            Retour
        </a>
    </form>
</div>
@endsection
