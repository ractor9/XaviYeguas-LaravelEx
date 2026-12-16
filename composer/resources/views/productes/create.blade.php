@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Nou element</h1>

    <form method="POST" action="{{ route('productes.store') }}" class="card card-body">
        @csrf
        {{-- Si edites amb PUT: @method('PUT') --}}

        {{-- Camp de text --}}
        <div class="mb-3">
            <label class="form-label">Sku</label>
            <input name="sku" type="string" maxlength="12">
        </div>

        {{-- Camp numèric --}}
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input name="nom" type="string" maxlength="100">
        </div>

        {{-- Desplegable a partir d'un enum: el controlador passa $opcions = NomEnum::cases() --}}
        <div class="mb-3">
            <label class="form-label">Plataforma</label>
            <select name="tipus" class="form-select">
                @foreach ($plataformes as $opcio)
                    <option value="{{ $opcio->value }}" @selected(old('plataforma') == $opcio->value)>
                        {{ $opcio->value }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Categoria</label>
            <select name="tipus" class="form-select">
                @foreach ($categories as $opcio)
                    <option value="{{ $opcio->value }}" @selected(old('categoria_id') == $opcio->value)>
                        {{ $opcio->value }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Desplegable a partir d'un altre model: el controlador passa $categories = Categoria::all() --}}
        {{--
        <div class="mb-3">
            <label class="form-label">Categoria</label>
            <select name="categoria_id" class="form-select">
                @foreach ($categories as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id') == $categoria->id)>
                        {{ $categoria->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        --}}

        <div>
            <button type="submit" class="btn btn-success">Desar</button>
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Cancel·lar</a>
        </div>
    </form>
@endsection
