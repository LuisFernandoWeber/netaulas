{{-- resources/views/admin/produtos/editar.blade.php --}}

@extends('admin.layouts.app')

@section('title', 'NetCurso — Editar Produto')

@section('content')

<div class="max-w-4xl mx-auto px-6 py-8">

    {{-- Cabeçalho --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.produtos.listar') }}"
           class="text-gray-400 hover:text-indigo-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Editar Produto</h1>
            <p class="text-sm text-gray-500 mt-0.5">Atualize as informações do curso cadastrado na plataforma.</p>
        </div>
    </div>

    {{-- Alertas --}}
    @if(session('sucesso'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 mb-6 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            {{ session('sucesso') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 mb-6">
            <div class="flex items-center gap-2 mb-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-semibold text-sm">Corrija os erros abaixo:</span>
            </div>
            <ul class="list-disc list-inside text-sm space-y-0.5 pl-1">
                @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.produtos.update', $produto->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Dados do produto --}}
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="bg-indigo-900 px-6 py-4">
                <h2 class="text-white font-semibold text-base flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                    Editando — {{ $produto->nome }}
                </h2>
            </div>
            <div class="p-6 space-y-5">

                {{-- Nome --}}
                <div>
                    <label for="nome" class="block text-sm font-semibold text-gray-700 mb-1">
                        Nome <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nome" name="nome" value="{{ old('nome', $produto->nome) }}"
                           class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('nome') border-red-400 @enderror">
                    @error('nome') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Descrição --}}
                <div>
                    <label for="descricao" class="block text-sm font-semibold text-gray-700 mb-1">
                        Descrição <span class="text-red-500">*</span>
                    </label>
                    <textarea id="descricao" name="descricao" rows="4"
                              class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('descricao') border-red-400 @enderror">{{ old('descricao', $produto->descricao) }}</textarea>
                    @error('descricao') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- URL do Vídeo --}}
                <div>
                    <label for="url_video" class="block text-sm font-semibold text-gray-700 mb-1">
                        URL do Vídeo (YouTube)
                    </label>
                    <input type="url" id="url_video" name="url_video" value="{{ old('url_video', $produto->url_video) }}"
                        placeholder="Ex: https://www.youtube.com/watch?v=..."
                        class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('url_video') border-red-400 @enderror">
                    @error('url_video') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>


                {{-- Valor / Qtd / Categoria --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label for="valor" class="block text-sm font-semibold text-gray-700 mb-1">
                            Valor (R$) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="valor" name="valor" step="0.01" min="0"
                               value="{{ old('valor', $produto->valor) }}"
                               class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('valor') border-red-400 @enderror">
                        @error('valor') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="quantidade" class="block text-sm font-semibold text-gray-700 mb-1">
                            Qtd. em Estoque <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="quantidade" name="quantidade" min="0"
                               value="{{ old('quantidade', $produto->quantidade) }}"
                               class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('quantidade') border-red-400 @enderror">
                        @error('quantidade') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="id_categoria" class="block text-sm font-semibold text-gray-700 mb-1">
                            Categoria <span class="text-red-500">*</span>
                        </label>
                        <select id="id_categoria" name="id_categoria"
                                class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('id_categoria') border-red-400 @enderror">
                            <option value="">Selecione...</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id }}" {{ old('id_categoria', $produto->id_categoria) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->categoriaPai ? $cat->categoriaPai->nome . ' › ' : '' }}{{ $cat->nome }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_categoria') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

            </div>
        </div>

        {{-- Fotos --}}
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="bg-indigo-900 px-6 py-4 flex justify-between items-center">
                <h2 class="text-white font-semibold text-base flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Fotos do Produto
                </h2>
                <span id="contador" class="text-indigo-300 text-sm font-medium">{{ $produto->fotos->count() }}/5 fotos</span>
            </div>
            <div class="p-6">

                <input type="hidden" name="foto_capa" id="fotoCapa"
                       value="{{ 'existente_' . ($produto->fotos->firstWhere('capa', true)->id ?? $produto->fotos->first()?->id) }}">

                {{-- Fotos existentes --}}
                @if($produto->fotos->count() > 0)
                    <p class="text-sm font-semibold text-gray-500 mb-3">
                        Fotos cadastradas — clique para definir a capa, × para excluir:
                    </p>
                    <div id="fotosExistentes" class="flex flex-wrap gap-3 mb-6">
                        @foreach($produto->fotos as $foto)
                            <div class="foto-existente {{ $foto->capa ? 'selecionada' : '' }}"
                                 data-id="{{ $foto->id }}"
                                 onclick="selecionarExistente({{ $foto->id }})">
                                <img src="{{ asset('storage/' . $foto->caminho) }}" alt="{{ $foto->nome }}">
                                <div class="overlay"></div>
                                <span class="badge-capa">Capa</span>
                                <form action="{{ route('admin.produtos.fotos.destroy', [$produto->id, $foto->id]) }}"
                                      method="POST"
                                      onsubmit="return confirm('Remover esta foto?')"
                                      onclick="event.stopPropagation()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-excluir" title="Excluir foto">×</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Adicionar novas fotos --}}
                @php $vagasRestantes = 5 - $produto->fotos->count(); @endphp
                @if($vagasRestantes > 0)
                    <p class="text-sm font-semibold text-gray-500 mb-3">
                        Adicionar novas fotos ({{ $vagasRestantes }} vaga{{ $vagasRestantes > 1 ? 's' : '' }} disponível{{ $vagasRestantes > 1 ? 'is' : '' }}):
                    </p>
                    <div id="dropArea"
                         onclick="document.getElementById('inputFotos').click()"
                         class="border-2 border-dashed border-indigo-300 rounded-xl p-6 text-center bg-indigo-50 hover:bg-indigo-100 cursor-pointer transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 mx-auto text-indigo-400 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <p class="text-sm text-gray-500">Clique para selecionar ou arraste aqui</p>
                    </div>
                    <input type="file" id="inputFotos" name="fotos[]" multiple accept="image/*" class="hidden">
                    <div id="previewNovas" class="flex flex-wrap gap-3 mt-4"></div>
                @else
                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-xl px-4 py-3 text-sm">
                        Limite de 5 fotos atingido. Exclua uma foto para adicionar outra.
                    </div>
                @endif

                @error('fotos') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror

            </div>
        </div>

        {{-- Botões --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.produtos.listar') }}"
               class="px-5 py-2.5 rounded-xl text-sm font-semibold border border-gray-300 text-gray-600 hover:bg-gray-50 transition-colors">
                Cancelar
            </a>
            <button type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition-colors shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Salvar Alterações
            </button>
        </div>

    </form>
</div>

@push('scripts')
<style>
    .foto-existente, .foto-nova {
        position: relative; width: 112px; height: 112px;
        border-radius: 12px; overflow: hidden;
        border: 3px solid #e5e7eb; cursor: pointer;
        transition: border-color 0.2s;
    }
    .foto-existente img, .foto-nova img { width: 100%; height: 100%; object-fit: cover; }
    .foto-existente.selecionada, .foto-nova.selecionada { border-color: #4338ca; }
    .foto-existente .badge-capa, .foto-nova .badge-capa {
        position: absolute; top: 4px; left: 4px;
        background: #4338ca; color: white;
        font-size: 0.6rem; font-weight: 700; letter-spacing: 0.05em;
        padding: 2px 6px; border-radius: 4px; display: none;
        text-transform: uppercase;
    }
    .foto-existente.selecionada .badge-capa,
    .foto-nova.selecionada .badge-capa { display: block; }
    .foto-existente .overlay, .foto-nova .overlay {
        position: absolute; inset: 0;
        background: rgba(67,56,202,0.12); display: none;
    }
    .foto-existente.selecionada .overlay,
    .foto-nova.selecionada .overlay { display: block; }
    .btn-excluir {
        position: absolute; top: 4px; right: 4px;
        background: rgba(185,28,28,0.85); color: white;
        border: none; border-radius: 50%;
        width: 22px; height: 22px; font-size: 0.9rem; font-weight: 700;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: background 0.2s; line-height: 1;
    }
    .btn-excluir:hover { background: #991b1b; }
    .foto-nova { border-style: dashed; }
    .foto-nova.selecionada { border-style: solid; }
</style>
<script>
    const fotoCapa       = document.getElementById('fotoCapa');
    const contador       = document.getElementById('contador');
    const dropArea       = document.getElementById('dropArea');
    const inputFotos     = document.getElementById('inputFotos');
    const previewNovas   = document.getElementById('previewNovas');
    const MAX            = 5;
    let totalExistentes  = {{ $produto->fotos->count() }};
    let totalNovas       = 0;

    function selecionarExistente(id) {
        document.querySelectorAll('.foto-existente, .foto-nova').forEach(el => el.classList.remove('selecionada'));
        document.querySelector(`.foto-existente[data-id="${id}"]`)?.classList.add('selecionada');
        fotoCapa.value = 'existente_' + id;
    }

    function selecionarNova(indice) {
        document.querySelectorAll('.foto-existente, .foto-nova').forEach(el => el.classList.remove('selecionada'));
        document.querySelector(`.foto-nova[data-indice="${indice}"]`)?.classList.add('selecionada');
        fotoCapa.value = 'nova_' + indice;
    }

    if (dropArea) {
        dropArea.addEventListener('dragover', e => { e.preventDefault(); dropArea.classList.add('bg-indigo-100'); });
        dropArea.addEventListener('dragleave', () => dropArea.classList.remove('bg-indigo-100'));
        dropArea.addEventListener('drop', e => { e.preventDefault(); dropArea.classList.remove('bg-indigo-100'); processarArquivos(e.dataTransfer.files); });
        inputFotos?.addEventListener('change', () => processarArquivos(inputFotos.files));
    }

    function processarArquivos(files) {
        const disp = MAX - totalExistentes - totalNovas;
        if (disp <= 0) { alert('Limite de 5 fotos atingido.'); return; }
        Array.from(files).slice(0, disp).forEach((file, i) => {
            const reader = new FileReader();
            const indice = totalNovas + i;
            reader.onload = e => adicionarPreview(e.target.result, indice);
            reader.readAsDataURL(file);
        });
        totalNovas += Math.min(files.length, disp);
        atualizarContador();
    }

    function adicionarPreview(src, indice) {
        const item = document.createElement('div');
        item.className = 'foto-nova';
        item.dataset.indice = indice;
        item.innerHTML = `<img src="${src}"><div class="overlay"></div><span class="badge-capa">Capa</span>`;
        item.addEventListener('click', () => selecionarNova(indice));
        previewNovas.appendChild(item);
    }

    function atualizarContador() {
        contador.textContent = `${totalExistentes + totalNovas}/5 fotos`;
    }
</script>
@endpush

@endsection