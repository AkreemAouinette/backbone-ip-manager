@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <strong>Importer un fichier Excel</strong>
    </div>

    <div class="card-body">
        <form action="{{ route('routers.import') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="file" class="form-label">
                    Fichier .xlsx, .xls ou .csv
                </label>

                <input
                    type="file"
                    name="file"
                    id="file"
                    class="form-control @error('file') is-invalid @enderror"
                    required
                >

                @error('file')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button class="btn btn-primary">
                Importer
            </button>

            <a href="{{ route('routers.index') }}" class="btn btn-outline-secondary">
                Retour
            </a>
        </form>
    </div>
</div>
@endsection
