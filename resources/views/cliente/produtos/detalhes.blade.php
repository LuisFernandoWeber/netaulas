{{--
    ============================================================
    cliente/produtos/detalhes.blade.php
    Página exclusiva do curso
    ============================================================
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetCurso - {{ $produto->nome }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-cliente { background-color: #1a237e; }
        .navbar-cliente .navbar-brand { color: #fff; font-weight: 700; font-size: 1.4rem; letter-spacing: 1px; }
        .navbar-cliente .nav-link { color: #c5cae9 !important; font-weight: 500; transition: color 0.2s; }
        .navbar-cliente .nav-link:hover { color: #fff !important; }
        .btn-logout { color: #ef9a9a; border-color: #ef9a9a; }
        .btn-logout:hover { background-color: #ef9a9a; color: #1a237e; }
        .badge-carrinho { background-color: #ef5350; color: white; font-size: 0.7rem; padding: 3px 6px; border-radius: 50px; margin-left: 4px; }

        /* ======================================================
           HERO - foto principal
        ====================================================== */
        .curso-hero {
            width: 100%;
            max-height: 420px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
        }
        .curso-hero-vazio {
            width: 100%;
            height: 320px;
            background: linear-gradient(135deg, #3949ab, #7986cb);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
        }

        /* Miniaturas */
        .thumb-mini {
            width: 80px;
            height: 54px;
            object-fit: cover;
            border-radius: 6px;
            border: 2px solid transparent;
            cursor: pointer;
            transition: border-color 0.2s, opacity 0.2s;
            opacity: 0.7;
        }
        .thumb-mini:hover, .thumb-mini.ativa { border-color: #1a237e; opacity: 1; }

        /* Card lateral de compra */
        .card-compra {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(26,35,126,0.1);
            position: sticky;
            top: 80px;
        }
        .preco-destaque {
            font-size: 2rem;
            font-weight: 800;
            color: #1a237e;
        }
        .btn-comprar {
            background: #1a237e;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-size: 1rem;
            font-weight: 600;
            width: 100%;
            transition: background 0.2s, transform 0.15s;
        }
        .btn-comprar:hover { background: #283593; transform: translateY(-1px); }
        .btn-carrinho-outline {
            border: 2px solid #1a237e;
            color: #1a237e;
            border-radius: 8px;
            padding: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            width: 100%;
            background: transparent;
            transition: background 0.2s;
        }
        .btn-carrinho-outline:hover { background: #e8eaf6; }

        /* Badge categoria */
        .badge-categoria { background: #e8eaf6; color: #3949ab; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; font-weight: 600; }

        /* Seção de descrição */
        .secao-titulo { font-size: 1rem; font-weight: 700; color: #1a237e; border-left: 3px solid #1a237e; padding-left: 10px; margin-bottom: 12px; }
    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-cliente sticky-top shadow">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="{{ route('cliente.pagina_principal') }}">
                <i class="bi bi-play-circle-fill me-2"></i>NetCurso
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCliente">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCliente">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cliente.produtos.listar') }}">
                            <i class="bi bi-shop me-1"></i>Cursos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-cart-fill me-1"></i>Carrinho
                            <span class="badge-carrinho">{{ count(session('carrinho', [])) }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cliente.enderecos.listar') }}">
                            <i class="bi bi-geo-alt-fill me-1"></i>Meus Endereços
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-bag-check-fill me-1"></i>Minhas Compras
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item"><span class="nav-link text-white"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</span></li>
                    <li class="nav-item"><a class="btn btn-sm btn-outline-light btn-logout" href="/sair"><i class="bi bi-box-arrow-right me-1"></i>Sair</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">

        {{-- BREADCRUMB --}}
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('cliente.produtos.listar') }}" class="text-decoration-none">Cursos</a></li>
                @if($produto->categoria)
                    <li class="breadcrumb-item text-muted">{{ $produto->categoria->nome }}</li>
                @endif
                <li class="breadcrumb-item active text-truncate" style="max-width: 200px;">{{ $produto->nome }}</li>
            </ol>
        </nav>

        <div class="row g-4">

            {{-- COLUNA PRINCIPAL --}}
            <div class="col-lg-8">

                {{-- FOTO PRINCIPAL --}}
                @php
                    $capa = $produto->fotos->firstWhere('capa', true) ?? $produto->fotos->first();
                    $outrasFootos = $produto->fotos->where('id', '!=', $capa?->id);
                @endphp

                @if($capa)
                    <img src="{{ asset('storage/' . $capa->caminho) }}"
                         alt="{{ $produto->nome }}"
                         class="curso-hero w-100 mb-3"
                         id="fotoPrincipal">
                @else
                    <div class="curso-hero-vazio mb-3">
                        <i class="bi bi-play-circle-fill"></i>
                    </div>
                @endif

                {{-- MINIATURAS --}}
                @if($produto->fotos->count() > 1)
                    <div class="d-flex gap-2 mb-4 flex-wrap">
                        @foreach($produto->fotos as $foto)
                            <img src="{{ asset('storage/' . $foto->caminho) }}"
                                 alt="{{ $foto->nome }}"
                                 class="thumb-mini {{ $foto->capa ? 'ativa' : '' }}"
                                 onclick="trocarFoto('{{ asset('storage/' . $foto->caminho) }}', this)">
                        @endforeach
                    </div> 
                @endif

                {{-- TÍTULO E CATEGORIA --}}
                <div class="mb-3">
                    @if($produto->categoria)
                        <span class="badge-categoria mb-2 d-inline-block">{{ $produto->categoria->nome }}</span>
                    @endif
                    <h3 class="fw-bold mt-1">{{ $produto->nome }}</h3>
                </div>

                {{-- DESCRIÇÃO --}}
                <div class="card border-0 shadow-sm p-4 mb-4">
                    <p class="secao-titulo mb-3">Sobre o curso</p>
                    <p class="text-muted mb-0" style="line-height: 1.7;">{{ $produto->descricao }}</p>
                </div>

            </div>

            {{-- COLUNA LATERAL - COMPRA --}}
            <div class="col-lg-4">
                <div class="card card-compra p-4">

                    <div class="preco-destaque mb-1">
                        R$ {{ number_format($produto->valor, 2, ',', '.') }}
                    </div>

                    <p class="text-muted small mb-4">
                        <i class="bi bi-people-fill me-1"></i>
                        {{ $produto->quantidade }} vaga{{ $produto->quantidade != 1 ? 's' : '' }} disponível{{ $produto->quantidade != 1 ? 'is' : '' }}
                    </p>

                    {{-- Botão comprar direto - método a ser implementado --}}
                    <button class="btn-comprar mb-2" onclick="alert('Funcionalidade em breve!')">
                        <i class="bi bi-lightning-charge-fill me-2"></i>Comprar Agora
                    </button>

                    <form action="{{ route('cliente.carrinho.adicionar', $produto->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-carrinho-outline">
                            <i class="bi bi-cart-plus-fill me-2"></i>Adicionar ao Carrinho
                        </button>
                    </form>

                    <hr class="my-3">

                    <ul class="list-unstyled small text-muted mb-0">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Acesso imediato após a compra</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Conteúdo em vídeo online</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Aprenda no seu ritmo</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Suporte da plataforma</li>
                    </ul>

                </div>
            </div>

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function trocarFoto(src, el) {
            document.getElementById('fotoPrincipal').src = src;
            document.querySelectorAll('.thumb-mini').forEach(t => t.classList.remove('ativa'));
            el.classList.add('ativa');
        }
    </script>
</body>
</html>