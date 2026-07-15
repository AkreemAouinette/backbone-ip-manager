@extends('layouts.app')

@section('content')

<div class="card shadow-sm">

    <div class="card-header d-flex justify-content-between align-items-center">

        <strong>Gestion des utilisateurs</strong>

        <a href="{{ route('users.create') }}"
           class="btn btn-primary btn-sm">

            Ajouter un utilisateur

        </a>

    </div>

    <div class="card-body">

        @if(session('success'))
           @if(session('error'))

    <div class="alert alert-danger">

        {{ session('error') }}

    </div>

@endif

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>ID</th>

                        <th>Nom</th>

                        <th>Email</th>

                        <th>Rôle</th>

                        <th>Date de création</th>

                        <th width="180">Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($users as $user)

                        <tr>

                            <td>{{ $user->id }}</td>

                            <td>{{ $user->name }}</td>

                            <td>{{ $user->email }}</td>

                            <td>

                                <span class="badge bg-primary">

                                    {{ ucfirst($user->role) }}

                                </span>

                            </td>

                            <td>

                                {{ $user->created_at->format('d/m/Y') }}

                            </td>

                            <td>

                                <a href="{{ route('users.edit',$user) }}"
                                   class="btn btn-warning btn-sm">

                                    Modifier

                                </a>

                                <form
                                    action="{{ route('users.destroy',$user) }}"
                                    method="POST"
                                    class="d-inline">

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Supprimer cet utilisateur ?')"
                                        class="btn btn-danger btn-sm">

                                        Supprimer

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="text-center">

                                Aucun utilisateur trouvé.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $users->links() }}

    </div>

</div>

@endsection
