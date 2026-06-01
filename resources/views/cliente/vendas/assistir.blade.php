@extends('cliente.layouts.app')

@section('title', 'Assistir Curso — NetCurso')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">

    {{-- VOLTAR --}}
    <div class="mb-6">
        <a href="{{ route('cliente.vendas.meus_cursos') }}"
           class="text-indigo-600 hover:text-indigo-800 font-semibold">
            ← Voltar para meus cursos
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- ÁREA PRINCIPAL --}}
        <div class="lg:col-span-2">

            {{-- PLAYER --}}
            <div class="bg-black rounded-2xl overflow-hidden shadow-lg aspect-video">

                @php
                    $videoUrl = $produto->url_video ?? '';
                    $videoId = null;

                    if (str_contains($videoUrl, 'youtube.com/watch?v=')) {
                        $videoId = explode('v=', $videoUrl)[1];
                        $videoId = explode('&', $videoId)[0];
                    } elseif (str_contains($videoUrl, 'youtu.be/')) {
                        $videoId = explode('youtu.be/', $videoUrl)[1];
                        $videoId = explode('?', $videoId)[0];
                    }
                @endphp

                @if($videoId)

                    <iframe
                        class="w-full h-full"
                        src="https://www.youtube.com/embed/{{ $videoId }}"
                        title="{{ $produto->nome }}"
                        frameborder="0"
                        allowfullscreen>
                    </iframe>

                @else

                    <div class="w-full h-full flex items-center justify-center text-white text-center px-6">
                        Nenhum vídeo cadastrado para este curso.
                    </div>

                @endif

            </div>

            {{-- INFORMAÇÕES DO CURSO --}}
            <div class="bg-white rounded-2xl shadow-md p-6 mt-6">

                <span class="inline-block bg-indigo-100 text-indigo-700 text-xs px-3 py-1 rounded-full font-semibold">
                    {{ $produto->categoria->nome ?? 'Sem categoria' }}
                </span>

                <h1 class="text-3xl font-bold text-gray-800 mt-4">
                    {{ $produto->nome }}
                </h1>

                <p class="text-gray-600 leading-relaxed mt-4">
                    {{ $produto->descricao }}
                </p>

            </div>

        </div>

        {{-- CONTEÚDO DO CURSO --}}
        <div class="bg-white rounded-2xl shadow-md overflow-hidden h-fit">

            <div class="bg-indigo-900 px-5 py-4">
                <h2 class="text-white font-bold">
                    Conteúdo do Curso
                </h2>
            </div>

            <div class="px-5 py-4 bg-indigo-50 border-b border-indigo-100">

                <div class="flex justify-between text-sm text-gray-600 mb-2">
                    <span>Progresso</span>
                    <span id="textoProgresso">0%</span>
                </div>

                <div class="w-full bg-indigo-100 rounded-full h-3">
                    <div id="barraProgresso"
                         class="bg-indigo-600 h-3 rounded-full transition-all duration-300"
                         style="width: 0%">
                    </div>
                </div>

            </div>

            <div class="divide-y">

                @php
                    $aulas = [
                        [
                            'titulo' => 'Aula 1 — Introdução',
                            'descricao' => 'Apresentação do curso e primeiros conceitos.',
                        ],
                        [
                            'titulo' => 'Aula 2 — Conceitos básicos',
                            'descricao' => 'Principais fundamentos para acompanhar o conteúdo.',
                        ],
                        [
                            'titulo' => 'Aula 3 — Projeto prático',
                            'descricao' => 'Aplicação prática do conhecimento adquirido.',
                        ],
                    ];
                @endphp

                @foreach($aulas as $index => $aula)

                    <div class="px-5 py-4 hover:bg-gray-50 transition">

                        <div class="flex justify-between gap-4">

                            <div>
                                <p class="font-semibold text-gray-800">
                                    {{ $aula['titulo'] }}
                                </p>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $aula['descricao'] }}
                                </p>
                            </div>

                            <span class="text-gray-400">
                                ▶
                            </span>

                        </div>

                        <label class="flex items-center gap-2 text-sm cursor-pointer mt-3">

                            <input
                                type="checkbox"
                                class="aula-check rounded text-indigo-600 focus:ring-indigo-500"
                                data-aula="{{ $index }}"
                            >

                            <span class="text-gray-600">
                                Marcar como concluída
                            </span>

                        </label>

                    </div>

                @endforeach

            </div>

            {{-- CERTIFICADO BLOQUEADO --}}
            <div id="certificadoBloqueado"
                 class="m-5 bg-gray-100 border border-gray-300 rounded-xl p-4 text-center">

                <div class="text-4xl mb-2">
                    🔒
                </div>

                <p class="font-semibold text-gray-700">
                    Certificado bloqueado
                </p>

                <p class="text-sm text-gray-500 mt-1">
                    Conclua todas as aulas para liberar seu certificado.
                </p>

            </div>

            {{-- CERTIFICADO LIBERADO --}}
            <div id="certificadoLiberado"
                 class="m-5 bg-green-50 border border-green-300 rounded-xl p-4 text-center hidden">

                <div class="text-4xl mb-2">
                    ✅
                </div>

                <p class="font-semibold text-green-700">
                    Certificado liberado!
                </p>

                <p class="text-sm text-green-600 mt-1">
                    Parabéns, você concluiu todas as aulas deste curso.
                </p>

                <a href="#"
                   class="inline-block mt-4 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                    Baixar Certificado
                </a>

            </div>

        </div>

    </div>

</div>

<script>
    const checks = document.querySelectorAll('.aula-check');
    const certificadoBloqueado = document.getElementById('certificadoBloqueado');
    const certificadoLiberado = document.getElementById('certificadoLiberado');
    const barraProgresso = document.getElementById('barraProgresso');
    const textoProgresso = document.getElementById('textoProgresso');

    function verificarConclusao() {
        const total = checks.length;
        const concluidas = Array.from(checks).filter(check => check.checked).length;
        const progresso = total > 0 ? Math.round((concluidas / total) * 100) : 0;

        barraProgresso.style.width = progresso + '%';
        textoProgresso.textContent = progresso + '%';

        if (concluidas === total) {
            certificadoBloqueado.classList.add('hidden');
            certificadoLiberado.classList.remove('hidden');
        } else {
            certificadoBloqueado.classList.remove('hidden');
            certificadoLiberado.classList.add('hidden');
        }
    }

    checks.forEach(check => {
        check.addEventListener('change', verificarConclusao);
    });
</script>

@endsection