<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NetCurso — Painel Administrativo')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        details > summary {
            list-style: none;
        }

        details > summary::-webkit-details-marker {
            display: none;
        }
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

<body class="bg-gray-100 min-h-screen text-gray-900">

    {{-- NAVBAR --}}
    <nav class="bg-indigo-900 shadow-lg sticky top-0 z-50">

        <div class="max-w-7xl mx-auto px-6">

            <div class="flex justify-between items-center h-16">

                {{-- LOGO --}}
                <div class="flex items-center gap-8">

                    <a href="{{ route('admin.admin_pagina') }}"
                       class="text-white text-2xl font-extrabold tracking-tight">
                        NetCurso
                    </a>

                    {{-- MENU DESKTOP --}}
                    <div class="hidden md:flex items-center gap-6">

                        <a href="{{ route('admin.admin_pagina') }}"
                           class="text-indigo-200 hover:text-white font-medium transition-colors">
                            Dashboard
                        </a>

                        {{-- DROPDOWN GERENCIAR --}}
                        <details class="relative">

                            <summary class="cursor-pointer flex items-center gap-1 text-indigo-200 hover:text-white font-medium transition-colors">
                                Gerenciar

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-4 h-4"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M19 9l-7 7-7-7" />
                                </svg>
                            </summary>

                            <div class="absolute left-0 top-full mt-4 bg-white shadow-2xl rounded-2xl w-80 z-50 border border-gray-100 overflow-hidden">

                                <div class="px-5 py-4 bg-gray-50 border-b border-gray-100">
                                    <p class="text-xs text-gray-400 uppercase font-bold tracking-wide">
                                        Administração
                                    </p>

                                    <p class="font-semibold text-gray-800">
                                        Módulos do sistema
                                    </p>
                                </div>

                                <div class="py-2">

                                    {{-- CURSOS --}}
                                    <div class="px-4 py-2">
                                        <p class="text-xs uppercase text-gray-400 font-bold tracking-wide mb-1">
                                            Cursos
                                        </p>

                                        <a href="{{ route('admin.produtos.listar') }}"
                                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 transition-colors">
                                            <span>Listar cursos</span>
                                            <span>📚</span>
                                        </a>

                                        <a href="{{ route('admin.produtos.create') }}"
                                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 transition-colors">
                                            <span>Criar curso</span>
                                            <span>＋</span>
                                        </a>

                                        <p class="px-3 mt-1 text-xs text-gray-400">
                                            As fotos são gerenciadas dentro da edição do curso.
                                        </p>
                                    </div>

                                    <hr class="my-2 border-gray-100">

                                    {{-- CATEGORIAS --}}
                                    <div class="px-4 py-2">
                                        <p class="text-xs uppercase text-gray-400 font-bold tracking-wide mb-1">
                                            Categorias
                                        </p>

                                        <a href="{{ route('admin.categorias_produto.listar') }}"
                                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-700 transition-colors">
                                            <span>Listar categorias</span>
                                            <span>🗂️</span>
                                        </a>

                                        <a href="{{ route('admin.categorias_produto.create') }}"
                                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-700 transition-colors">
                                            <span>Criar categoria</span>
                                            <span>＋</span>
                                        </a>
                                    </div>

                                    <hr class="my-2 border-gray-100">

                                    {{-- USUÁRIOS --}}
                                    <div class="px-4 py-2">
                                        <p class="text-xs uppercase text-gray-400 font-bold tracking-wide mb-1">
                                            Usuários
                                        </p>

                                        <a href="{{ route('admin.usuarios.listar') }}"
                                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors">
                                            <span>Listar usuários</span>
                                            <span>👥</span>
                                        </a>

                                        <a href="{{ route('admin.usuarios.create') }}"
                                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors">
                                            <span>Criar usuário</span>
                                            <span>＋</span>
                                        </a>
                                    </div>

                                    <hr class="my-2 border-gray-100">

                                    {{-- CIDADES --}}
                                    <div class="px-4 py-2">
                                        <p class="text-xs uppercase text-gray-400 font-bold tracking-wide mb-1">
                                            Cidades
                                        </p>

                                        <a href="{{ route('admin.cidades.listar') }}"
                                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                                            <span>Listar cidades</span>
                                            <span>📍</span>
                                        </a>

                                        <a href="{{ route('admin.cidades.create') }}"
                                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                                            <span>Criar cidade</span>
                                            <span>＋</span>
                                        </a>
                                    </div>

                                    
                                    {{-- CONFIGURAÇÃO --}}
                                    <div class="px-4 py-2">
                                        <p class="text-xs uppercase text-gray-400 font-bold tracking-wide mb-1">
                                            Configuração
                                        </p>

                                        <a href="{{ route('admin.configuracoes.edit') }}"
                                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-700 transition-colors">
                                            <span>Configurações</span>
                                            <span>🚑</span>
                                        </a>

                                    </div>

                                    <hr class="my-2 border-gray-100">

                                </div>

                            </div>

                        </details>

                        <a href="{{ route('home') }}"
                           class="text-indigo-200 hover:text-white font-medium transition-colors">
                            Ver Loja
                        </a>

                    </div>

                </div>

                {{-- MENU USUÁRIO --}}
                <div class="flex items-center gap-3">

                    <details class="relative">

                        <summary class="cursor-pointer flex items-center gap-2 pl-3 pr-4 py-2 rounded-xl hover:bg-indigo-800 border border-indigo-700 transition-colors">

                            <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-white text-xs font-bold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>

                            <span class="text-sm font-medium text-indigo-100 max-w-[120px] truncate">
                                {{ auth()->user()->name }}
                            </span>

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-4 h-4 text-indigo-300"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M19 9l-7 7-7-7" />
                            </svg>

                        </summary>

                        <div class="absolute right-0 top-full mt-3 bg-white shadow-2xl rounded-2xl w-64 z-50 border border-gray-100 overflow-hidden">

                            <div class="px-4 py-4 bg-gray-50 border-b border-gray-100">

                                <p class="text-xs text-gray-400">
                                    Logado como
                                </p>

                                <p class="font-semibold text-gray-800 text-sm truncate">
                                    {{ auth()->user()->name }}
                                </p>

                                <p class="text-xs text-indigo-600 truncate">
                                    {{ auth()->user()->email }}
                                </p>

                            </div>

                            <div class="py-2">

                                <a href="{{ route('admin.admin_pagina') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors">
                                    <span>🏠</span>
                                    <span>Painel Admin</span>
                                </a>

                                <a href="{{ route('home') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors">
                                    <span>👁️</span>
                                    <span>Ver Loja</span>
                                </a>

                                <a href="{{ route('admin.configuracoes.edit') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors">
                                    <span>👁️</span>
                                    <span>Configuração</span>
                                </a>

                                <hr class="my-2 border-gray-100">

                                <a href="/sair"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                    <span>🚪</span>
                                    <span>Sair</span>
                                </a>

                            </div>

                        </div>

                    </details>

                </div>

            </div>

        </div>

    </nav>

    {{-- CONTEÚDO DA PÁGINA --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-indigo-900 text-white mt-20 py-10">
        <div class="max-w-7xl mx-auto px-6 text-center">

            <h3 class="text-2xl font-extrabold tracking-tight">
                NetCurso
            </h3>

            <p class="text-indigo-300 mt-2 text-sm">
                Painel Administrativo
            </p>

            <p class="text-indigo-500 text-xs mt-4">
                © {{ date('Y') }} NetCurso. Todos os direitos reservados.
            </p>

        </div>
    </footer>

    @stack('scripts')

</body>
</html>