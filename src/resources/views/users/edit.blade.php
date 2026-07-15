@extends('layouts.app')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">
        <strong>Modifier un utilisateur</strong>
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

        <form action="{{ route('users.update', $user) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nom</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $user->name) }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email', $user->email) }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Rôle</label>

                <select name="role" class="form-select" required">

                    <option value="admin"
                        {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                        Administrateur
                    </option>

                    <option value="ingenieur"
                        {{ old('role', $user->role) == 'ingenieur' ? 'selected' : '' }}>
                        Ingénieur Backbone
                    </option>

                    <option value="technicien"
                        {{ old('role', $user->role) == 'technicien' ? 'selected' : '' }}>
                        Technicien
                    </option>

                    <option value="consultation"
                        {{ old('role', $user->role) == 'consultation' ? 'selected' : '' }}>
                        Consultation
                    </option>

                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Enregistrer les modifications
            </button>

            <a href="{{ route('users.index') }}"
               class="btn btn-secondary">
                Retour
            </a>

        </form>

    </div>

</div>

@endsection
