{{--
    ============================================================
    admin/produtos/criar.blade.php
    ============================================================
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetCurso - Novo Produto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-admin { background-color: #1a237e; }
        .navbar-admin .navbar-brand { color: #fff; font-weight: 700; font-size: 1.4rem; letter-spacing: 1px; }
        .navbar-admin .nav-link { color: #c5cae9 !important; font-weight: 500; }
        .navbar-admin .nav-link:hover { color: #fff !important; }
        .btn-logout { color: #ef9a9a; border-color: #ef9a9a; }
        .btn-logout:hover { background-color: #ef9a9a; color: #1a237e; }

        /* Preview das fotos */
        .preview-grid { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 12px; }
        .preview-item {
            position: relative;
            width: 120px;
            height: 120px;
            border-radius: 8px;
            overflow: hidden;
            border: 3px solid #dee2e6;
            cursor: pointer;
            transition: border-color 0.2s;
        }
        .preview-item img { width: 100%; height: 100%; object-fit: cover; }
        .preview-item.selecionada { border-color: #1a237e; }
        .preview-item .badge-capa {
            position: absolute;
            top: 4px;
            left: 4px;
            background: #1a237e;
            color: white;
            font-size: 0.65rem;
            padding: 2px 6px;
            border-radius: 4px;
            display: none;
        }
        .preview-item.selecionada .badge-capa { display: block; }
        .preview-item .overlay-capa {
            position: absolute;
            inset: 0;
            background: rgba(26,35,126,0.15);
            display: none;
        }
        .preview-item.selecionada .overlay-capa { display: block; }
        .drop-area {
            border: 2px dashed #7986cb;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            background: #f0f2ff;
            cursor: pointer;
            transition: background 0.2s;
        }
        .drop-area:hover { background: #e3e7ff; }
        .contador-fotos { font-size: 0.85rem; color: #5c6bc0; font-weight: 500; }
    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-admin sticky-top shadow">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="{{ route('admin.admin_pagina') }}">
                <i class="bi bi-play-circle-fill me-2"></i>NetCurso Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarAdmin">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.usuarios.listar') }}"><i class="bi bi-people-fill me-1"></i>Usuários</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.cidades.listar') }}"><i class="bi bi-geo-alt-fill me-1"></i>Cidades</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.categorias_produto.listar') }}"><i class="bi bi-tags-fill me-1"></i>Categorias</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ route('admin.produtos.listar') }}"><i class="bi bi-box-seam-fill me-1"></i>Produtos</a></li>
                </ul>
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item"><span class="nav-link text-white"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</span></li>
                    <li class="nav-item"><a class="btn btn-sm btn-outline-light btn-logout" href="/sair"><i class="bi bi-box-arrow-right me-1"></i>Sair</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4" style="max-width: 860px;">

        {{-- CABEÇALHO --}}
        <div class="d-flex align-items-center gap-2 mb-4">
            <a href="{{ route('admin.produtos.listar') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h4 class="mb-0 fw-bold"><i class="bi bi-plus-circle-fill me-2 text-primary"></i>Novo Produto</h4>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.produtos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- DADOS DO PRODUTO --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">
                    <i class="bi bi-info-circle-fill me-2 text-primary"></i>Dados do Produto
                </div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nome <span class="text-danger">*</span></label>
                        <input type="text" name="nome" class="form-control @error('nome') is-invalid @enderror"
                               value="{{ old('nome') }}" placeholder="Ex: Curso de PHP do Zero ao Avançado">
                        @error('nome')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Descrição <span class="text-danger">*</span></label>
                        <textarea name="descricao" rows="4" class="form-control @error('descricao') is-invalid @enderror"
                                  placeholder="Descreva o conteúdo do curso...">{{ old('descricao') }}</textarea>
                        @error('descricao')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Valor (R$) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="valor"
                                   class="form-control @error('valor') is-invalid @enderror"
                                   value="{{ old('valor') }}" placeholder="0,00">
                            @error('valor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Quantidade em Estoque <span class="text-danger">*</span></label>
                            <input type="number" min="0" name="quantidade"
                                   class="form-control @error('quantidade') is-invalid @enderror"
                                   value="{{ old('quantidade', 0) }}">
                            @error('quantidade')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Categoria <span class="text-danger">*</span></label>
                            <select name="id_categoria" class="form-select @error('id_categoria') is-invalid @enderror">
                                <option value="">Selecione...</option>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}" {{ old('id_categoria') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->categoriaPai ? $cat->categoriaPai->nome . ' › ' : '' }}{{ $cat->nome }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_categoria')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                </div>
            </div>

            {{-- FOTOS --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white fw-semibold border-bottom d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-images me-2 text-primary"></i>Fotos do Produto</span>
                    <span class="contador-fotos" id="contador">0/5 fotos</span>
                </div>
                <div class="card-body">

                    <p class="text-muted small mb-3">
                        Adicione até <strong>5 fotos</strong>. Clique em uma foto para definí-la como <strong>capa</strong>.
                        Formatos aceitos: JPG, JPEG, PNG, WEBP. Tamanho máximo: 2MB por foto.
                    </p>

                    {{-- Área de upload --}}
                    <div class="drop-area" id="dropArea" onclick="document.getElementById('inputFotos').click()">
                        <i class="bi bi-cloud-upload fs-2 text-primary"></i>
                        <p class="mb-0 mt-2 text-muted">Clique para selecionar as fotos</p>
                        <small class="text-muted">ou arraste e solte aqui</small>
                    </div>

                    <input type="file" id="inputFotos" name="fotos[]" multiple accept="image/*" class="d-none">

                    {{-- Campo oculto que guarda o índice da foto capa --}}
                    <input type="hidden" name="foto_capa" id="fotoCapa" value="0">

                    @error('fotos')<div class="text-danger small mt-2"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
                    @error('fotos.*')<div class="text-danger small mt-2"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror

                    {{-- Preview das fotos --}}
                    <div class="preview-grid" id="previewGrid"></div>

                    <p class="text-muted small mt-3 mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        A primeira foto adicionada será automaticamente a capa. Clique em outra para alterar.
                    </p>

                </div>
            </div>

            {{-- BOTÕES --}}
            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('admin.produtos.listar') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg me-1"></i>Cancelar
                </a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-lg me-1"></i>Salvar Produto
                </button>
            </div>

        </form>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const input       = document.getElementById('inputFotos');
        const grid        = document.getElementById('previewGrid');
        const fotoCapa    = document.getElementById('fotoCapa');
        const contador    = document.getElementById('contador');
        const dropArea    = document.getElementById('dropArea');
        const MAX_FOTOS   = 5;

        // Drag & drop
        dropArea.addEventListener('dragover', e => { e.preventDefault(); dropArea.style.background = '#e3e7ff'; });
        dropArea.addEventListener('dragleave', () => { dropArea.style.background = ''; });
        dropArea.addEventListener('drop', e => {
            e.preventDefault();
            dropArea.style.background = '';
            const dt = e.dataTransfer;
            processarArquivos(dt.files);
        });

        input.addEventListener('change', () => processarArquivos(input.files));

        function processarArquivos(files) {
            const itensAtuais = grid.querySelectorAll('.preview-item').length;
            const disponiveis = MAX_FOTOS - itensAtuais;

            if (disponiveis <= 0) {
                alert('Limite de 5 fotos atingido.');
                return;
            }

            const arquivos = Array.from(files).slice(0, disponiveis);
            arquivos.forEach((file, i) => {
                const indice = itensAtuais + i;
                const reader = new FileReader();
                reader.onload = e => adicionarPreview(e.target.result, indice);
                reader.readAsDataURL(file);
            });

            atualizarContador();
        }

        function adicionarPreview(src, indice) {
            const item = document.createElement('div');
            item.className = 'preview-item' + (indice === 0 ? ' selecionada' : '');
            item.dataset.indice = indice;
            item.innerHTML = `
                <img src="${src}" alt="Foto ${indice + 1}">
                <div class="overlay-capa"></div>
                <span class="badge-capa">Capa</span>
            `;
            item.addEventListener('click', () => selecionarCapa(indice));
            grid.appendChild(item);

            if (indice === 0) fotoCapa.value = 0;
            atualizarContador();
        }

        function selecionarCapa(indice) {
            grid.querySelectorAll('.preview-item').forEach(el => el.classList.remove('selecionada'));
            const selecionado = grid.querySelector(`[data-indice="${indice}"]`);
            if (selecionado) selecionado.classList.add('selecionada');
            fotoCapa.value = indice;
        }

        function atualizarContador() {
            const total = grid.querySelectorAll('.preview-item').length;
            contador.textContent = `${total}/5 fotos`;
        }
    </script>
</body>
</html>