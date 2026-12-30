@extends('layouts.app')

@section('title', $evento->titulo . ' — FalaQ')

@section('content')
<a class="text-light" href="{{ route('eventos.index') }}">← Eventos</a>
<h1 class="my-4">{{ $evento->titulo }}</h1>
<div class="row">
    <!-- Formulário de envio de Pergunta -->
    <div class="col-md-5 mb-4">
        <div class="card shadow-sm p-3">
            <h4 class="fw-bold mb-3">Faça sua pergunta</h4>
            @auth
            <form action="{{ route('eventos.perguntas.store', $evento->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="texto" class="form-label text-secondary">Texto da Pergunta</label>

                    <textarea name="texto" id="texto" rows="4" required minlength="10" maxlength="255" 
                              class="form-control bg-dark text-white border-secondary @error('texto') is-invalid @enderror"
                              placeholder="Digite sua dúvida ou comentário para o palestrante...">{{ old('texto') }}</textarea>

                    @error('texto')
                        <div class="invalid-feedback fw-bold">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold">Enviar Pergunta</button>
            </form>
            @else
                <a class="btn btn-primary" href="{{ route('login') }}">Entrar para perguntar</a>
            @endauth
        </div>
    </div>

    <!-- Lista de Perguntas (TICKET #002) -->
    <div class="col-md-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold m-0">Perguntas</h4>
            <span class="text-secondary small">{{ $perguntas->total() }} no total</span>
        </div>

    <form method="GET" role="search" class="d-flex gap-2 mb-4 flex-wrap">
        <input class="form-control flex-grow-1 bg-dark text-light" style="flex-basis:12rem" type="search" name="q" value="{{ $busca }}" aria-label="Buscar pergunta nesta sala" placeholder="Buscar pergunta nesta sala">
        <button class="btn btn-primary">Buscar</button>
        @if($busca !== '')<a class="btn btn-outline-light" href="{{ url()->current() }}">Limpar</a>@endif
    </form>
        @forelse($perguntas as $pergunta)
            <div class="card mb-3 shadow-sm question">
                <div class="card-body">
                    <p class="fs-5 mb-2 text-white">{{ $pergunta->texto }}</p>
                    <div class="d-flex justify-content-between align-items-center text-secondary small">
                        <span>Status: <span class="badge text-bg-secondary">{{ $pergunta->status }}</span></span>
                        <span>{{ $pergunta->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                    {{-- TICKET 4 (Sprint 05): só quem pode excluir (autor ou dono do evento) vê o botão --}}
                    @can('delete', $pergunta)
                        <form action="{{ route('perguntas.destroy', $pergunta->id) }}" method="POST" class="mt-3"
                              onsubmit="return confirm('Excluir esta pergunta?')">
                            @csrf
                            @method('DELETE')
                            <x-danger-button>Excluir Pergunta</x-danger-button>
                        </form>
                    @endcan
                </div>
            </div>
        @empty
            <div class="alert alert-dark text-center p-4">
                {{ $busca !== '' ? 'Nenhuma pergunta encontrada para essa busca.' : 'Nenhuma pergunta enviada ainda. Seja o primeiro!' }}
            </div>
        @endforelse

        <div class="mt-4">
            {{ $perguntas->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
