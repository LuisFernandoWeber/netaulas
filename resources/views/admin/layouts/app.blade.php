{{-- resources/views/admin/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NetCurso — Painel Administrativo')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    @stack('head')
</head>

<body class="bg-gray-100 min-h-screen text-gray-900">

    {{-- ===== NAVBAR ===== --}}
    <nav class="bg-indigo-900 shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center h-16">

                {{-- Logo --}}
                <a href="{{ route('admin.admin_pagina') }}"
                   class="text-white text-2xl font-extrabold tracking-tight">
                    NetCurso
                </a>

                {{-- Links centrais --}}
                <div class="hidden md:flex items-center gap-8">

                    <a href="{{ route('admin.usuarios.listar') }}"
                       class="text-indigo-200 hover:text-white font-medium transition-colors">
                        Usuários
                    </a>

                    <a href="{{ route('admin.categorias_produto.listar') }}"
                       class="text-indigo-200 hover:text-white font-medium transition-colors">
                        Categorias
                    </a>

                    <a href="{{ route('admin.produtos.listar') }}"
                       class="text-indigo-200 hover:text-white font-medium transition-colors">
                        Cursos
                    </a>

                    <a href="{{ route('admin.cidades.listar') }}"
                       class="text-indigo-200 hover:text-white font-medium transition-colors">
                        Cidades
                    </a>

                    {{-- Dropdown Gerenciar --}}
                    <div class="relative group">
                        <button class="flex items-center gap-1 text-indigo-200 hover:text-white font-medium transition-colors">
                            Gerenciar
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div class="absolute opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 bg-white shadow-2xl rounded-2xl top-full mt-3 w-72 z-50 border border-gray-100 py-2">

                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-xs text-gray-400">Administração</p>
                                <p class="font-semibold text-gray-800">NetCurso</p>
                            </div>

                            <div class="py-2">

                                <p class="px-4 py-2 text-xs uppercase text-gray-400 font-bold tracking-wide">Categorias</p>
                                <a href="{{ route('admin.categorias_produto.listar') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors">
                                    Listar Categorias
                                </a>
                                <a href="{{ route('admin.categorias_produto.create') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors">
                                    Criar Categoria
                                </a>

                                <hr class="my-2 border-gray-100">

                                <p class="px-4 py-2 text-xs uppercase text-gray-400 font-bold tracking-wide">Cursos</p>
                                <a href="{{ route('admin.produtos.listar') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors">
                                    Listar Cursos
                                </a>
                                <a href="{{ route('admin.produtos.create') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors">
                                    Criar Curso
                                </a>
                                <p class="px-4 py-1 text-xs text-gray-400">
                                    Fotos gerenciadas dentro da edição de cada curso.
                                </p>

                                <hr class="my-2 border-gray-100">

                                <p class="px-4 py-2 text-xs uppercase text-gray-400 font-bold tracking-wide">Sistema</p>
                                <a href="{{ route('admin.usuarios.listar') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors">
                                    Gerenciar Usuários
                                </a>
                                <a href="{{ route('admin.cidades.listar') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors">
                                    Gerenciar Cidades
                                </a>

                            </div>
                        </div>
                    </div>

                </div>

                {{-- Lado direito: menu do usuário --}}
                <div class="flex items-center gap-3">

                    {{-- Avatar + dropdown --}}
                    <div class="relative group">
                        <button class="flex items-center gap-2 pl-3 pr-4 py-2 rounded-xl hover:bg-indigo-800 border border-indigo-700 transition-colors">
                            <div class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center text-white text-xs font-bold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <span class="text-sm font-medium text-indigo-100 max-w-[100px] truncate">
                                {{ auth()->user()->name }}
                            </span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-300 transition-transform group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                                <a href="{{ route('admin.admin_pagina') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    Painel Admin
                                </a>

                                <a href="{{ route('home') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    Ver Loja
                                </a>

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

                </div>

            </div>
        </div>
    </nav>

    {{-- ===== CONTEÚDO DA PÁGINA ===== --}}
    <main>
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-indigo-900 text-white mt-20 py-10">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h3 class="text-2xl font-extrabold tracking-tight">NetCurso</h3>
            <p class="text-indigo-300 mt-2 text-sm">Painel Administrativo</p>
            <p class="text-indigo-500 text-xs mt-4">© {{ date('Y') }} NetCurso. Todos os direitos reservados.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>