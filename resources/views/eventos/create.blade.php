@extends('layouts.app')
@section('title', 'Criar evento — FalaQ')
@section('content')
<section class="form-shell">
    <a class="text-light" href="{{ route('eventos.index') }}">← Eventos</a>
    <h1 class="my-4">Criar evento</h1>
    <form class="card card-body" action="{{ route('eventos.store') }}" method="POST">
        @csrf
        <label class="form-label" for="titulo">Título</label>
        <input type="text" id="titulo" name="titulo" required class="form-control" value="{{ old('titulo') }}" maxlength="255">
        @error('titulo') <p class="text-danger-emphasis">{{ $message }}</p> @enderror
        <div class="mb-3"></div>
        <label class="form-label" for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao" class="form-control" rows="4" required>{{ old('descricao') }}</textarea>
        @error('descricao') <p class="text-danger-emphasis">{{ $message }}</p> @enderror
        <div class="mb-3"></div>
        <label class="form-label" for="data_evento">Data</label>
        <input type="date" id="data_evento" name="data_evento" required class="form-control" value="{{ old('data_evento') }}">
        @error('data_evento') <p class="text-danger-emphasis">{{ $message }}</p> @enderror
        <div class="mb-3"></div>
        <button class="btn btn-primary">Criar evento</button>
    </form>
</section>
@endsection
