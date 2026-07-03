<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NetCurso — Aprenda sem sair de casa')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    @stack('head')

    <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-F8C8MEP3NS"></script>
        <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-F8C8MEP3NS');
        </script>
</head>

<body class="bg-gray-50 text-gray-900">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm border-b sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center h-16">

                <!-- Logo -->
                <a href="{{ route('home') }}" class="text-2xl font-extrabold text-indigo-700 tracking-tight">
                    NetCurso
                </a>

                <!-- Links no meio -->
                <div class="hidden md:flex items-center gap-8">

                    <a href="{{ route('home') }}"
                       class="text-gray-600 hover:text-indigo-600 font-medium transition-colors">
                        Início
                    </a>

                    <a href="{{ route('produtos.listar.publico') }}"
                       class="text-gray-600 hover:text-indigo-600 font-medium transition-colors">
                        Cursos
                    </a>

                    <!-- Dropdown Categorias -->
                    @isset($categorias)
                    <div class="relative group">
                        <button class="flex items-center gap-1 text-gray-600 hover:text-indigo-600 font-medium transition-colors">
                            Categorias
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div class="absolute opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 bg-white shadow-2xl rounded-2xl top-full pt-3 w-80 z-50 border border-gray-100 py-2">
                            @forelse($categorias as $categoria)
                                <div class="{{ !$loop->last ? 'border-b border-gray-100' : '' }} py-1">
                                    <a href="#"
                                       class="block px-4 py-2 font-semibold text-gray-800 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg mx-2 transition-colors">
                                        {{ $categoria->nome }}
                                    </a>
                                    @foreach($categoria->categoriaFilhas as $sub)
                                        <a href="#"
                                           class="block px-6 py-1.5 text-sm text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg mx-2 transition-colors">
                                            ↳ {{ $sub->nome }}
                                        </a>
                                    @endforeach
                                </div>
                            @empty
                                <p class="px-4 py-3 text-gray-400 text-sm">Nenhuma categoria cadastrada.</p>
                            @endforelse
                        </div>
                    </div>
                    @endisset

                </div>

                <!-- Canto direito -->
                <div class="flex items-center gap-3">

                    @guest
                        <a href="{{ route('login') }}"
                           class="text-indigo-700 font-semibold hover:text-indigo-900 transition-colors">
                            Entrar
                        </a>
                        <a href="{{ route('register') }}"
                           class="bg-indigo-600 text-white px-4 py-2 rounded-xl font-semibold hover:bg-indigo-700 transition-colors shadow-sm">
                            Criar Conta
                        </a>
                    @endguest

                    @auth
                        <!-- Carrinho -->
                        <a href="{{ route('cliente.carrinho.index') }}"
                           class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl hover:bg-indigo-50 transition-colors text-gray-600 hover:text-indigo-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            @php $qtdCarrinho = collect(session('carrinho', []))->sum('quantidade'); @endphp
                            @if($qtdCarrinho > 0)
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center font-bold">
                                    {{ $qtdCarrinho > 9 ? '9+' : $qtdCarrinho }}
                                </span>
                            @endif
                        </a>

                        <!-- Menu do Usuario -->
                        <div class="relative group">
                            <button class="flex items-center gap-2 pl-3 pr-4 py-2 rounded-xl hover:bg-gray-50 border border-gray-200 transition-colors">
                                <div class="w-7 h-7 rounded-full bg-indigo-600 flex items-center justify-center text-white text-xs font-bold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="text-sm font-medium text-gray-700 max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 transition-transform group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div class="absolute right-0 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 top-full pt-2 bg-white shadow-2xl rounded-2xl w-56 z-50 border border-gray-100 py-2">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-xs text-gray-400">Logado como</p>
                                    <p class="font-semibold text-gray-800 text-sm truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-indigo-600 truncate">{{ auth()->user()->email }}</p>
                                </div>

                                <div class="py-1">
                                    <a href="{{ route('cliente.vendas.meus_cursos') }}"
                                       class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                        Meus Cursos
                                    </a>

                                    <a href="{{ route('cliente.vendas.minhas_compras') }}"
                                       class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                        Minhas compras
                                    </a>

                                    <a href="{{ route('cliente.enderecos.listar') }}"
                                       class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        Meus Endereços
                                    </a>

                                    @if(auth()->user()->isAdmin())
                                        <hr class="my-1 border-gray-100">
                                        <a href="{{ route('admin.admin_pagina') }}"
                                           class="flex items-center gap-2 px-4 py-2 text-sm text-indigo-700 font-semibold hover:bg-indigo-50 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            Painel Admin
                                        </a>
                                    @endif

                                    <hr class="my-1 border-gray-100">
                                    <a href="/sair"
                                       class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        Sair
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endauth

                </div>

            </div>
        </div>
    </nav>

    <!-- Página -->
    <main>
        @yield('content')
    </main>
    
    <footer class="bg-indigo-900 text-white mt-20 py-10">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h3 class="text-2xl font-extrabold tracking-tight">NetCurso</h3>
            <p class="text-indigo-300 mt-2 text-sm">
                Plataforma de cursos online para aprender onde e quando quiser.
            </p>
            <p class="text-indigo-500 text-xs mt-4">© {{ date('Y') }} NetCurso. Todos os direitos reservados.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>