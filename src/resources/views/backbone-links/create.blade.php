@extends('layouts.app')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">
        <strong>Nouvelle liaison Backbone</strong>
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

        <form action="{{ route('backbone-links.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label">Routeur A</label>

                <select name="router_a_id" class="form-select" required>

                    <option value="">Sélectionner...</option>

                    @foreach($routers as $router)
                        <option value="{{ $router->id }}">
                            {{ $router->nom_routeur }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Interface A</label>

                <input
                    type="text"
                    name="interface_a"
                    class="form-control"
                    >
            </div>

            <div class="mb-3">
                <label class="form-label">Routeur B</label>

                <select name="router_b_id" class="form-select" required>

                    <option value="">Sélectionner...</option>

                    @foreach($routers as $router)
                        <option value="{{ $router->id }}">
                            {{ $router->nom_routeur }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Interface B</label>

                <input
                    type="text"
                    name="interface_b"
                    class="form-control"
                    >
            </div>
         <div class="mb-3">
    <label class="form-label">Bloc IPv4</label>

    <select
        id="ip_block_filter"
        class="form-select"
    >
        <option value="">
            Sélectionner un bloc IPv4...
        </option>

        @foreach($ipBlocks as $ipBlock)
            <option value="{{ $ipBlock->id }}">
                {{ $ipBlock->network }}/{{ $ipBlock->prefix }}
                @if($ipBlock->description)
                    — {{ $ipBlock->description }}
                @endif
            </option>
        @endforeach

    </select>

    <div class="form-text">
        Sélectionnez d'abord le bloc IPv4 contenant l'adresse recherchée.
    </div>
</div>


<div class="mb-3">
    <label class="form-label">Rechercher une adresse IP</label>

    <input
        type="text"
        id="ip_search"
        class="form-control"
        placeholder="Exemple : 10.20.1"
        disabled
    >

    <div class="form-text">
        Vous pouvez saisir une adresse complète ou une partie de l'adresse IP.
    </div>
</div>


<div class="mb-3">
    <label class="form-label">Sous-réseau /30</label>

    <select
        name="subnet_id"
        id="subnet_id"
        class="form-select"
        required
        disabled
    >

        <option value="">
            Sélectionnez d'abord un bloc IPv4...
        </option>

        @foreach($subnets as $subnet)

            <option
                value="{{ $subnet->id }}"
                data-block-id="{{ $subnet->ip_block_id }}"
                data-search="{{ $subnet->network }} {{ $subnet->first_ip }} {{ $subnet->second_ip }}"
                {{ old('subnet_id') == $subnet->id ? 'selected' : '' }}
            >
                {{ $subnet->network }}/{{ $subnet->prefix }}
                — IP A : {{ $subnet->first_ip }}
                — IP B : {{ $subnet->second_ip }}
            </option>

        @endforeach

    </select>

    <div
        id="subnet_count"
        class="form-text"
    ></div>

    <div
        id="no_subnet_message"
        class="text-danger mt-2 d-none"
    >
        Aucun sous-réseau /30 libre correspondant à la recherche.
    </div>

</div>
    
            <div class="mb-3">
                <label class="form-label">Description</label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Créer la liaison
            </button>

            <a href="{{ route('backbone-links.index') }}"
               class="btn btn-secondary">
                Retour
            </a>

        </form>

    </div>

</div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const blockSelect = document.getElementById('ip_block_filter');
    const ipSearch = document.getElementById('ip_search');
    const subnetSelect = document.getElementById('subnet_id');
    const subnetCount = document.getElementById('subnet_count');
    const noSubnetMessage = document.getElementById('no_subnet_message');

    const subnetOptions = Array.from(
        subnetSelect.querySelectorAll('option[data-block-id]')
    );

    function filterSubnets() {

        const selectedBlock = blockSelect.value;

        const searchValue = ipSearch.value
            .trim()
            .toLowerCase();

        subnetSelect.innerHTML = '';

        const defaultOption = document.createElement('option');

        defaultOption.value = '';
        defaultOption.textContent = 'Sélectionner un sous-réseau libre...';

        subnetSelect.appendChild(defaultOption);

        if (!selectedBlock) {

            ipSearch.disabled = true;
            subnetSelect.disabled = true;

            ipSearch.value = '';

            subnetCount.textContent = '';

            noSubnetMessage.classList.add('d-none');

            return;
        }

        ipSearch.disabled = false;
        subnetSelect.disabled = false;

        let count = 0;

        subnetOptions.forEach(function (option) {

            const blockId = option.dataset.blockId;

            const searchText = option.dataset.search.toLowerCase();

            const matchesBlock = blockId === selectedBlock;

            const matchesSearch =
                searchValue === '' ||
                searchText.includes(searchValue);

            if (matchesBlock && matchesSearch) {

                subnetSelect.appendChild(option.cloneNode(true));

                count++;
            }

        });

        subnetCount.textContent =
            count + ' sous-réseau(x) /30 libre(s) trouvé(s).';

        if (count === 0) {

            noSubnetMessage.classList.remove('d-none');

            subnetSelect.disabled = true;

        } else {

            noSubnetMessage.classList.add('d-none');

        }

    }

    blockSelect.addEventListener('change', filterSubnets);

    ipSearch.addEventListener('input', filterSubnets);

});
</script>
@endsection
