<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Board de Estudos | Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-purple-950 min-h-screen flex items-center justify-center p-6">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-8">
        <h1 class="text-2xl font-bold text-purple-900 mb-6 text-center">Progresso de Estudos 🚀</h1>

        <form action="{{ route('atividades.store') }}" method="POST" class="mb-8">
            @csrf
            <div class="flex flex-col gap-3">
                <input type="text" name="titulo" placeholder="O que estudou hoje?"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none"
                    required>

                <input type="text" name="descricao" placeholder="Detalhes (opcional)"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">

                <button type="submit"
                    class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 rounded-lg transition duration-300">
                    Adicionar à Lista
                </button>
            </div>
        </form>

        <div class="space-y-4">
            @foreach($atividades as $atividade)
                <div class="flex items-center justify-between bg-gray-50 p-4 rounded-xl border border-gray-200">
                    <div class="flex items-center gap-3">
                        <form action="{{ route('atividades.check', $atividade->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="w-6 h-6 border-2 rounded-full flex items-center justify-center transition {{ $atividade->concluida ? 'bg-green-500 border-green-500' : 'border-gray-300' }}">
                                @if($atividade->concluida)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd" />
                                    </svg>
                                @endif
                            </button>
                        </form>

                        <div class="flex flex-col">
                            <span
                                class="font-medium {{ $atividade->concluida ? 'line-through text-gray-400' : 'text-gray-800' }}">
                                {{ $atividade->titulo }}
                            </span>
                            @if($atividade->descricao)
                                <span class="text-sm {{ $atividade->concluida ? 'text-gray-300' : 'text-gray-500' }}">
                                    {{ $atividade->descricao }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <form action="{{ route('atividades.destroy', $atividade->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Tem certeza que deseja excluir esta atividade?')"
                            class="text-red-400 hover:text-red-600 transition p-2 rounded-lg hover:bg-red-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

        <p class="mt-6 text-center text-xs text-gray-400">Ana Paula | Foco: Programação & Inglês</p>
    </div>

</body>

</html>