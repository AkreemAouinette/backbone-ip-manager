@extends('layouts.app')

@section('content')

<div class="card shadow-sm">

    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>
            Sous-réseaux du bloc {{ $ipBlock->network }}/{{ $ipBlock->prefix }}
        </strong>

        <a href="{{ route('ip-blocks.index') }}"
           class="btn btn-secondary btn-sm">
            Retour
        </a>
    </div>

    <div class="card-body">

        <p>
            <strong>Description :</strong>
            {{ $ipBlock->description }}
        </p>

        <p>
            <strong>Nombre de sous-réseaux :</strong>
            {{ $ipBlock->subnets->count() }}
        </p>

    </div>

    <div class="table-responsive">

        <table class="table table-striped mb-0">

            <thead class="table-dark">
                <tr>
                    <th>Réseau</th>
                    <th>Préfixe</th>
                    <th>Première IP</th>
                    <th>Deuxième IP</th>
                    <th>Broadcast</th>
                    <th>Statut</th>
                </tr>
            </thead>

            <tbody>

            @forelse($ipBlock->subnets as $subnet)

                <tr>
                    <td>{{ $subnet->network }}</td>
                    <td>/{{ $subnet->prefix }}</td>
                    <td>{{ $subnet->first_ip }}</td>
                    <td>{{ $subnet->second_ip }}</td>
                    <td>{{ $subnet->broadcast }}</td>
                    <td>
                        @if($subnet->status === 'Libre')
                            <span class="badge bg-success">
                                {{ $subnet->status }}
                            </span>
                        @else
                            <span class="badge bg-danger">
                                {{ $subnet->status }}
                            </span>
                        @endif
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6" class="text-center">
                        Aucun sous-réseau trouvé.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
