@extends('layouts.app')

@section('slot')
<div class="min-h-[70vh] flex flex-col items-center justify-center text-center px-4 sm:px-6">
    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-amber-500/10 dark:bg-amber-400/10 text-amber-600 dark:text-amber-400 mb-6">
        <svg class="w-8 h-8 shrink-0" width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
    </div>
    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-zinc-900 dark:text-zinc-50 mb-4 sm:mb-6 max-w-2xl tracking-tight">
        Busca de Produtos
    </h1>
    <p class="text-base sm:text-lg text-zinc-500 dark:text-zinc-400 max-w-xl mb-8 sm:mb-10 leading-relaxed">
        Use os filtros por nome, categoria e marca para encontrar os produtos que você precisa.
    </p>
    <a
        href="{{ route('produtos.index') }}"
        class="inline-flex items-center justify-center gap-2 px-6 py-3 sm:px-8 sm:py-3.5 text-base font-medium rounded-xl bg-amber-500 hover:bg-amber-600 dark:bg-amber-500 dark:hover:bg-amber-400 text-white focus:ring-2 focus:ring-offset-2 focus:ring-amber-500/50 dark:focus:ring-amber-400/50 transition"
    >
        <svg class="w-5 h-5 shrink-0" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        Buscar produtos
    </a>
</div>
@endsection
