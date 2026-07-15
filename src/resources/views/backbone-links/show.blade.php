@extends('layouts.app')

@section('content')

<div class="card shadow-sm">

    <div class="card-header d-flex justify-content-between align-items-center">

        <strong>Détails de la liaison Backbone</strong>

        <a href="{{ route('backbone-links.index') }}"
           class="btn btn-secondary btn-sm">
            Retour
        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <tr>
                <th width="30%">Routeur A</th>
                <td>{{ $backboneLink->routerA->nom_routeur }}</td>
            </tr>

            <tr>
                <th>Interface A</th>
                <td>{{ $backboneLink->interface_a }}</td>
            </tr>

            <tr>
                <th>Routeur B</th>
                <td>{{ $backboneLink->routerB->nom_routeur }}</td>
            </tr>

            <tr>
                <th>Interface B</th>
                <td>{{ $backboneLink->interface_b }}</td>
            </tr>

            <tr>
                <th>Sous-réseau</th>
                <td>
                    {{ $backboneLink->subnet->network }}/{{ $backboneLink->subnet->prefix }}
                </td>
            </tr>

            <tr>
                <th>Première IP</th>
                <td>{{ $backboneLink->subnet->first_ip }}</td>
            </tr>

            <tr>
                <th>Deuxième IP</th>
                <td>{{ $backboneLink->subnet->second_ip }}</td>
            </tr>

            <tr>
                <th>Broadcast</th>
                <td>{{ $backboneLink->subnet->broadcast }}</td>
            </tr>

            <tr>
                <th>Statut</th>
                <td>
                    @if($backboneLink->subnet->status === 'Libre')
                        <span class="badge bg-success">
                            Libre
                        </span>
                    @else
                        <span class="badge bg-danger">
                            Occupé
                        </span>
                    @endif
                </td>
            </tr>

            <tr>
                <th>Description</th>
                <td>{{ $backboneLink->description }}</td>
            </tr>

        </table>

    </div>

</div>

@endsection
