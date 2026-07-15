@extends('layouts.app')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">
        <strong>Ajouter un utilisateur</strong>
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label">Nom</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Rôle</label>

                <select name="role" class="form-select" required>

                    <option value="">Sélectionner un rôle</option>

                    <option value="admin">
                        Administrateur
                    </option>

                    <option value="ingenieur">
                        Ingénieur Backbone
                    </option>

                    <option value="technicien">
                        Technicien
                    </option>

                    <option value="consultation">
                        Consultation
                    </option>

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Mot de passe</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Confirmer le mot de passe
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    required>
            </div>

            <button type="submit" class="btn btn-primary">
                Enregistrer
            </button>

            <a href="{{ route('users.index') }}"
               class="btn btn-secondary">
                Retour
            </a>

        </form>

    </div>

</div>

@endsection
