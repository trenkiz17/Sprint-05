<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventoFormRequest;
use App\Models\Evento;
use App\Models\Pergunta;
use App\Http\Requests\StorePerguntaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventoController extends Controller
{
    public function index(Request $request)
    {
        $busca = trim((string) $request->string('q'));
        $eventos = Evento::withCount('perguntas')
            ->when($busca !== '', fn ($query) => $query->where('titulo', 'like', '%'.$busca.'%'))
            ->latest('id')->paginate(12)->withQueryString();
        return view('eventos.index', compact('eventos', 'busca'));
    }

    public function show(Request $request, $id)
    {
        $evento = Evento::findOrFail($id);
        $busca = trim((string) $request->string('q'));
        $perguntas = Pergunta::where('evento_id', $evento->id)
            ->when($busca !== '', fn ($query) => $query->where('texto', 'like', '%'.$busca.'%'))
            ->with('evento')
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)->withQueryString();

        return view('eventos.show', compact('evento', 'perguntas', 'busca'));
    }

    /**
     * TICKET #001 (BUG LEGADO DE SEGURANÇA):
     * Salva a pergunta usando a requisição sem validações rigorosas.
     */
    public function storePergunta(StorePerguntaRequest $request, $id)
    {
        $evento = Evento::findOrFail($id);

        Pergunta::create([
            'evento_id' => $evento->id,
            'user_id' => Auth::user()->id,
            'texto'     => $request->input('texto'),
            'status'    => 'pendente',
        ]);

        return redirect()->route('eventos.show', $evento->id)
            ->with('sucesso', 'Sua pergunta foi enviada com sucesso!');
    }


    /**
     * TICKET 3 (Sprint 05): exclusão protegida pela PerguntaPolicy.
     * Retorna 403 se o usuário não for o autor da pergunta nem o dono do evento.
     */
    public function destroyPergunta(Pergunta $pergunta)
    {
        $this->authorize('delete', $pergunta);

        $eventoId = $pergunta->evento_id;
        $pergunta->delete();

        return redirect()->route('eventos.show', $eventoId)
            ->with('sucesso', 'Pergunta excluída com sucesso!');
    }

    public function create(){
        return view('eventos.create');
    }

    public function store(EventoFormRequest $req){
        $evento = $req->user()->eventos()->create($req->validated());
        return redirect()->route('eventos.show', $evento->id);
    }
}
