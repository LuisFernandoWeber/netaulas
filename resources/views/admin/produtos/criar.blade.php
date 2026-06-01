{{-- resources/views/admin/produtos/criar.blade.php --}}

@extends('admin.layouts.app')

@section('title', 'NetCurso — Novo Produto')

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
            <h1 class="text-2xl font-bold text-gray-800">Novo Produto</h1>
            <p class="text-sm text-gray-500 mt-0.5">Cadastre um novo curso na plataforma NetCurso.</p>
        </div>
    </div>

    {{-- Erros --}}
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

    <form action="{{ route('admin.produtos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- Dados do produto --}}
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="bg-indigo-900 px-6 py-4">
                <h2 class="text-white font-semibold text-base flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Dados do Produto
                </h2>
            </div>
            <div class="p-6 space-y-5">

                {{-- Nome --}}
                <div>
                    <label for="nome" class="block text-sm font-semibold text-gray-700 mb-1">
                        Nome <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nome" name="nome" value="{{ old('nome') }}"
                           placeholder="Ex: Curso de PHP do Zero ao Avançado"
                           class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('nome') border-red-400 @enderror">
                    @error('nome') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Descrição --}}
                <div>
                    <label for="descricao" class="block text-sm font-semibold text-gray-700 mb-1">
                        Descrição <span class="text-red-500">*</span>
                    </label>
                    <textarea id="descricao" name="descricao" rows="4"
                              placeholder="Descreva o conteúdo do curso..."
                              class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('descricao') border-red-400 @enderror">{{ old('descricao') }}</textarea>
                    @error('descricao') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- URL do Vídeo --}}
                <div>
                    <label for="url_video" class="block text-sm font-semibold text-gray-700 mb-1">
                        URL do Vídeo (YouTube)
                    </label>
                    <input type="url" id="url_video" name="url_video" value="{{ old('url_video') }}"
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
                               value="{{ old('valor') }}" placeholder="0,00"
                               class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('valor') border-red-400 @enderror">
                        @error('valor') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="quantidade" class="block text-sm font-semibold text-gray-700 mb-1">
                            Qtd. em Estoque <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="quantidade" name="quantidade" min="0"
                               value="{{ old('quantidade', 0) }}"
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
                                <option value="{{ $cat->id }}" {{ old('id_categoria') == $cat->id ? 'selected' : '' }}>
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
                <span id="contador" class="text-indigo-300 text-sm font-medium">0/5 fotos</span>
            </div>
            <div class="p-6">

                <p class="text-sm text-gray-500 mb-4">
                    Adicione até <strong>5 fotos</strong>. Clique em uma foto para defini-la como <strong>capa</strong>.
                    Formatos aceitos: JPG, JPEG, PNG, WEBP. Tamanho máximo: 2 MB por foto.
                </p>

                {{-- Drop area --}}
                <div id="dropArea"
                     onclick="document.getElementById('inputFotos').click()"
                     class="border-2 border-dashed border-indigo-300 rounded-xl p-8 text-center bg-indigo-50 hover:bg-indigo-100 cursor-pointer transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mx-auto text-indigo-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                    <p class="text-sm text-gray-500">Clique para selecionar as fotos</p>
                    <p class="text-xs text-gray-400 mt-1">ou arraste e solte aqui</p>
                </div>

                <input type="file" id="inputFotos" name="fotos[]" multiple accept="image/*" class="hidden">
                <input type="hidden" name="foto_capa" id="fotoCapa" value="0">

                @error('fotos') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
                @error('fotos.*') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror

                <div id="previewGrid" class="flex flex-wrap gap-3 mt-4"></div>

                <p class="text-xs text-gray-400 mt-3">
                    A primeira foto adicionada será automaticamente a capa. Clique em outra para alterar.
                </p>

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
                Salvar Produto
            </button>
        </div>

    </form>
</div>

@push('scripts')
<style>
    .foto-preview {
        position: relative; width: 112px; height: 112px;
        border-radius: 12px; overflow: hidden;
        border: 3px solid #e5e7eb; cursor: pointer;
        transition: border-color 0.2s;
    }
    .foto-preview img { width: 100%; height: 100%; object-fit: cover; }
    .foto-preview.selecionada { border-color: #4338ca; }
    .foto-preview .badge-capa {
        position: absolute; top: 4px; left: 4px;
        background: #4338ca; color: white;
        font-size: 0.6rem; font-weight: 700; letter-spacing: 0.05em;
        padding: 2px 6px; border-radius: 4px; display: none;
        text-transform: uppercase;
    }
    .foto-preview.selecionada .badge-capa { display: block; }
    .foto-preview .overlay {
        position: absolute; inset: 0;
        background: rgba(67,56,202,0.12); display: none;
    }
    .foto-preview.selecionada .overlay { display: block; }
</style>
<script>
    const input     = document.getElementById('inputFotos');
    const grid      = document.getElementById('previewGrid');
    const fotoCapa  = document.getElementById('fotoCapa');
    const contador  = document.getElementById('contador');
    const dropArea  = document.getElementById('dropArea');
    const MAX = 5;

    dropArea.addEventListener('dragover', e => { e.preventDefault(); dropArea.classList.add('bg-indigo-100'); });
    dropArea.addEventListener('dragleave', () => dropArea.classList.remove('bg-indigo-100'));
    dropArea.addEventListener('drop', e => { e.preventDefault(); dropArea.classList.remove('bg-indigo-100'); processarArquivos(e.dataTransfer.files); });
    input.addEventListener('change', () => processarArquivos(input.files));

    function processarArquivos(files) {
        const atuais = grid.querySelectorAll('.foto-preview').length;
        const disp = MAX - atuais;
        if (disp <= 0) { alert('Limite de 5 fotos atingido.'); return; }
        Array.from(files).slice(0, disp).forEach((file, i) => {
            const indice = atuais + i;
            const reader = new FileReader();
            reader.onload = e => adicionarPreview(e.target.result, indice);
            reader.readAsDataURL(file);
        });
    }

    function adicionarPreview(src, indice) {
        const item = document.createElement('div');
        item.className = 'foto-preview' + (indice === 0 ? ' selecionada' : '');
        item.dataset.indice = indice;
        item.innerHTML = `<img src="${src}"><div class="overlay"></div><span class="badge-capa">Capa</span>`;
        item.addEventListener('click', () => selecionarCapa(indice));
        grid.appendChild(item);
        if (indice === 0) fotoCapa.value = 0;
        atualizarContador();
    }

    function selecionarCapa(indice) {
        grid.querySelectorAll('.foto-preview').forEach(el => el.classList.remove('selecionada'));
        grid.querySelector(`[data-indice="${indice}"]`)?.classList.add('selecionada');
        fotoCapa.value = indice;
    }

    function atualizarContador() {
        contador.textContent = `${grid.querySelectorAll('.foto-preview').length}/5 fotos`;
    }
</script>
@endpush

@endsection