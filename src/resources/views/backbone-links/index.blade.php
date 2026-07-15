@extends('layouts.app')

@section('content')

<div class="card shadow-sm">

    <div class="card-header d-flex justify-content-between align-items-center">

        <strong>Liaisons Backbone</strong>

        <a href="{{ route('backbone-links.create') }}"
           class="btn btn-primary btn-sm">
            Nouvelle liaison
        </a>

    </div>

    <div class="card-body">

    <form action="{{ route('backbone-links.index') }}" method="GET">

    <div class="row g-2">

        <div class="col-md-3">

            <select
                name="router_a"
                class="form-select">

                <option value="">
                    Tous les routeurs A
                </option>

                @foreach($routers as $router)

                    <option
                        value="{{ $router->id }}"
                        {{ request('router_a') == $router->id ? 'selected' : '' }}>

                        {{ $router->nom_routeur }}

                    </option>

                @endforeach

            </select>

        </div>


        <div class="col-md-3">

            <select
                name="router_b"
                class="form-select">

                <option value="">
                    Tous les routeurs B
                </option>

                @foreach($routers as $router)

                    <option
                        value="{{ $router->id }}"
                        {{ request('router_b') == $router->id ? 'selected' : '' }}>

                        {{ $router->nom_routeur }}

                    </option>

                @endforeach

            </select>

        </div>


        <div class="col-md-2">

            <input
                type="text"
                name="interface"
                class="form-control"
                placeholder="Interface"
                value="{{ request('interface') }}">

        </div>


        <div class="col-md-2">

            <input
                type="text"
                name="ip"
                class="form-control"
                placeholder="IP / Sous-réseau"
                value="{{ request('ip') }}">

        </div>


        <div class="col-md-2">

    <select
        name="status"
        class="form-select">

        <option value="">
            Tous les statuts
        </option>

        <option
            value="Libre"
            {{ request('status') == 'Libre' ? 'selected' : '' }}>
            Libre
        </option>

        <option
            value="Occupé"
            {{ request('status') == 'Occupé' ? 'selected' : '' }}>
            Occupé
        </option>

    </select>

</div>


<div class="col-md-2">

    <button
        class="btn btn-primary w-100">

        Rechercher

    </button>

</div>

    </div>

</form>
             

    <hr>

    <p class="text-muted">
        Nombre de liaisons : {{ $links->total() }}
    </p>

</div>

    <div class="table-responsive">

        <table class="table table-striped mb-0">

            <thead class="table-dark">

                <tr>
                    <th>Routeur A</th>
                    <th>Interface A</th>
                    <th>Routeur B</th>
                    <th>Interface B</th>
                    <th>Sous-réseau</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

            @forelse($links as $link)

                <tr>

                    <td>{{ $link->routerA->nom_routeur }}</td>

                    <td>{{ $link->interface_a }}</td>

                    <td>{{ $link->routerB->nom_routeur }}</td>

                    <td>{{ $link->interface_b }}</td>

                    <td>
                        {{ $link->subnet->network }}/{{ $link->subnet->prefix }}
                    </td>

                    <td>{{ $link->subnet->status }}</td>

                    <td class="d-flex gap-2">

    <a href="{{ route('backbone-links.show', $link) }}"
       class="btn btn-info btn-sm">
        Voir
    </a>

    <form action="{{ route('backbone-links.destroy', $link) }}"
          method="POST"
          onsubmit="return confirm('Supprimer cette liaison Backbone ?');">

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

                    <td colspan="7" class="text-center">
                        Aucune liaison Backbone.
                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="card-footer">

        {{ $links->links() }}

    </div>

</div>

@endsection
