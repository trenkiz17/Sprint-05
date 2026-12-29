@extends('layouts.app')
@section('title', 'Eventos — FalaQ')
@section('navbar_item')
    <a class="btn btn-primary" href="{{ route('eventos.create') }}">+ Criar evento</a>
@endsection
@section('content')
<p class="eyebrow">Perguntas da comunidade</p>
<h1>Eventos</h1>
<p class="text-secondary mb-4">Escolha uma sala para ler as perguntas ou enviar a sua.</p>
<div class="row g-4">
    @forelse($eventos as $evento)
        <div class="col-md-6">
            <article class="card event-card h-100">
                <div class="card-body d-flex flex-column">
                    <p class="eyebrow">{{ $evento->perguntas_count }} {{ $evento->perguntas_count == 1 ? 'pergunta' : 'perguntas' }}</p>
                    <h2>{{ $evento->titulo }}</h2>
                    <p class="text-secondary">{{ $evento->descricao }}</p>
                    <div class="mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <small>{{ $evento->data_evento ? \Illuminate\Support\Carbon::parse($evento->data_evento)->format('d/m/Y') : 'Data a definir' }}</small>
                        <a class="btn btn-primary stretched-link" href="{{ route('eventos.show', $evento->id) }}">Abrir sala →</a>
                    </div>
                </div>
            </article>
        </div>
    @empty
        <p role="status">Ainda não há eventos cadastrados.</p>
    @endforelse
</div>
@endsection
