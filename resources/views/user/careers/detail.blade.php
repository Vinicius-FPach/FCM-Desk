@extends('layouts.user')

@section('title', 'Detalhes da Carreira')

@section('content')

<div class="space-y-4">

    {{-- Informações da carreira --}}
    <div class="rounded-xl bg-[#121816] p-5">

        <div class="flex items-center justify-between mb-6">

            <div>
                <p class="text-xs text-lime-400 uppercase">
                    Carreira
                </p>

                <h2 class="text-2xl font-bold mt-1">
                    {{ $career['name'] }}
                </h2>
            </div>

            <span class="rounded-lg bg-[#1A211E] px-3 py-2 text-xs text-gray-400">
                ID: {{ $career['id'] }}
            </span>

        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

            <div>
                <p class="text-xs text-gray-500">Nome do Técnico</p>
                <p class="text-sm mt-1">
                    {{ $career['manager_name'] ?? 'Não informado' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Tipo de Time</p>
                <p class="text-sm mt-1">
                    {{ ($career['team_type'] ?? '') === 'created' ? 'Criado' : 'Existente' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Temporada Inicial</p>
                <p class="text-sm mt-1">
                    {{ $career['season'] ?? 'Não informada' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Liga</p>
                <p class="text-sm mt-1">
                    {{ $career['league'] ?? 'Não informada' }}
                </p>
            </div>

        </div>

    </div>


    {{-- Temporadas --}}
    <div class="rounded-xl bg-[#121816] p-5">

        <h3 class="font-semibold mb-3">
            Temporadas
        </h3>

        <p class="text-sm text-gray-500">
            O histórico de temporadas será exibido aqui.
        </p>

    </div>


    {{-- Ações --}}
    <div class="flex flex-wrap justify-between gap-3">

        <a href="{{ route('user.careers.index') }}"
           class="rounded-lg border border-gray-700 px-4 py-2
                  text-sm text-gray-300 hover:bg-gray-800 transition-colors">

            Voltar

        </a>

        <div class="flex gap-3">

            <a href="{{ route('user.careers.edit', ['id' => $career['id']]) }}"
               class="rounded-lg bg-lime-300 px-4 py-2 text-sm
                      font-semibold text-black hover:bg-lime-400 transition-colors">

                Editar carreira

            </a>

            <form
                action="{{ route('user.careers.destroy', ['id' => $career['id']]) }}"
                method="POST"
                onsubmit="return confirm('Tem certeza que deseja excluir esta carreira?')"
            >

                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="rounded-lg bg-red-500 px-4 py-2 text-sm
                           font-semibold text-white hover:bg-red-600 transition-colors
                           cursor-pointer"
                >
                    Excluir carreira
                </button>

            </form>

        </div>

    </div>

</div>

@endsection