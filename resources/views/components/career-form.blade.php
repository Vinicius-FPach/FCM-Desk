@props([
    'action',
    'career' => null,
    'method' => 'POST',
])

@php
    $inputClass = 'w-full rounded-lg border border-gray-700 bg-[#0B0F0D] px-3 py-2 text-sm text-white outline-none focus:border-lime-400 focus:ring-1 focus:ring-lime-400';

    $cardClass = 'rounded-xl bg-[#121816] p-4';

    $season = old('season', data_get($career, 'season', '2026/27'));
    $teamType = old('team_type', data_get($career, 'team_type', 'existing'));

    $selectedCompetitions = old(
        'competitions',
        data_get($career, 'competitions', [])
    );

    $selectedCompetitions = (array) $selectedCompetitions;
@endphp

<form action="{{ $action }}" method="POST" class="space-y-4">

    @csrf

    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <section class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <div class="{{ $cardClass }}">

            <label for="name" class="block text-sm font-semibold mb-3">
                Nome do Time
            </label>

            <input
                type="text"
                name="name"
                id="name"
                class="{{ $inputClass }}"
                placeholder="Ex.: Arsenal FC"
                value="{{ old('name', data_get($career, 'name', '')) }}"
            >

            @error('name')
                <p class="text-xs text-red-400 mt-2">
                    {{ $message }}
                </p>
            @enderror

            <div>
                <label for="manager_name" class="block text-sm font-semibold mb-3 mt-2">
                    Nome do Técnico
                </label>
    
                <input
                    type="text"
                    name="manager_name"
                    id="manager_name"
                    class="{{ $inputClass }}"
                    placeholder="Ex.: Vinicius Ferreira"
                    value="{{ old('manager_name', data_get($career, 'manager_name', '')) }}"
                >
    
                @error('manager_name')
                    <p class="text-xs text-red-400 mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>
        </div>


        <div class="{{ $cardClass }} space-y-4">

            <div>
                <label for="season" class="block text-xs text-gray-400 mb-1">
                    Temporada
                </label>

                <input
                    type="text"
                    name="season"
                    id="season"
                    class="{{ $inputClass }}"
                    placeholder="2026/27"
                    value="{{ $season }}"
                >

                @error('season')
                    <p class="text-xs text-red-400 mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label for="league" class="block text-xs text-gray-400 mb-1">
                    Liga
                </label>

                <input
                    type="text"
                    name="league"
                    id="league"
                    class="{{ $inputClass }}"
                    placeholder="Ex.: Premier League"
                    value="{{ old('league', data_get($career, 'league', '')) }}"
                >

                @error('league')
                    <p class="text-xs text-red-400 mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <fieldset>
                <legend class="text-xs text-gray-400 mb-2">
                    O time está no jogo?
                </legend>

                <div class="flex gap-3">

                    <label class="flex items-center gap-2 text-sm cursor-pointer">
                        <input
                            type="radio"
                            name="team_type"
                            value="existing"
                            class="accent-lime-400"
                            @checked($teamType === 'existing')
                        >
                        Existe
                    </label>

                    <label class="flex items-center gap-2 text-sm cursor-pointer">
                        <input
                            type="radio"
                            name="team_type"
                            value="created"
                            class="accent-lime-400"
                            @checked($teamType === 'created')
                        >
                        Criado
                    </label>

                </div>

                @error('team_type')
                    <p class="text-xs text-red-400 mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </fieldset>

        </div>

    </section>


    <section class="grid grid-cols-2 xl:grid-cols-4 gap-3">

        @foreach (['Vitórias', 'Empates', 'Derrotas', 'Títulos'] as $stat)

            <div class="{{ $cardClass }}">

                <p class="text-xs uppercase text-gray-500">
                    {{ $stat }}
                </p>

                <p class="text-3xl font-bold mt-2">
                    0
                </p>

            </div>

        @endforeach

    </section>


    <section class="grid grid-cols-1 xl:grid-cols-2 gap-4">

        <div class="{{ $cardClass }}">

            <h2 class="text-sm font-semibold mb-4">
                Competições
            </h2>

            <div class="space-y-3">

                @foreach ([
                    'Premier League',
                    'Champions League',
                    'FA Cup',
                    'Carabao Cup'
                ] as $competition)

                    <label class="flex items-center gap-3 rounded-lg
                                  border border-gray-700 p-3
                                  hover:border-lime-400 transition-colors
                                  cursor-pointer">

                        <input
                            type="checkbox"
                            name="competitions[]"
                            value="{{ $competition }}"
                            class="accent-lime-400"
                            @checked(in_array($competition, $selectedCompetitions))
                        >

                        <span class="text-sm">
                            {{ $competition }}
                        </span>

                    </label>

                @endforeach

            </div>

            @error('competitions')
                <p class="text-xs text-red-400 mt-2">
                    {{ $message }}
                </p>
            @enderror

            @error('competitions.*')
                <p class="text-xs text-red-400 mt-2">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <div class="{{ $cardClass }}">

            <h2 class="text-sm font-semibold">
                Próximo jogo
            </h2>

            <p class="text-xs text-gray-500 mt-1">
                Nenhuma partida cadastrada
            </p>

            <div class="flex flex-col items-center justify-center
                        min-h-48 text-center">

                <span class="text-3xl text-gray-600 mb-3">
                    VS
                </span>

                <p class="text-sm text-gray-400">
                    O próximo jogo aparecerá aqui.
                </p>

            </div>

        </div>

    </section>


    <section class="grid grid-cols-1 xl:grid-cols-2 gap-4">

        <div class="{{ $cardClass }}">

            <h2 class="text-sm font-semibold mb-4">
                Histórico de partidas
            </h2>

            <div class="border border-dashed border-gray-700
                        rounded-lg p-8 text-center">

                <p class="text-sm text-gray-500">
                    Nenhuma partida registrada.
                </p>

            </div>

        </div>

        <div class="{{ $cardClass }}">

            <h2 class="text-sm font-semibold mb-4">
                Destaques do elenco
            </h2>

            <div class="space-y-3">

                @foreach (['Artilheiro', 'Maior Assistente'] as $highlight)

                    <div class="border border-gray-700
                                rounded-lg p-4">

                        <p class="text-xs font-semibold text-lime-400">
                            {{ $highlight }}
                        </p>

                        <p class="text-xs text-gray-500 mt-1">
                            Nenhum jogador selecionado
                        </p>

                    </div>

                @endforeach

            </div>

        </div>

    </section>


    <div class="flex justify-end gap-3 pt-4">

        <a href="{{ route('user.careers.index') }}" class="rounded-lg border border-gray-700 px-5 py-2 text-sm text-gray-300 hover:bg-gray-800 transition-colors">
            Cancelar
        </a>

        <button
            type="submit" class="rounded-lg bg-lime-300 px-5 py-2 text-sm font-semibold text-black hover:bg-lime-400 transition-colors cursor-pointer">
            {{ $career ? 'Salvar alterações' : 'Criar carreira' }}
        </button>

    </div>

</form>