<div class="w-full">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <a
            href="{{ route('home') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-zinc-500 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 transition w-fit group"
        >
            <svg class="w-4 h-4 shrink-0 transition group-hover:-translate-x-0.5" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Voltar
        </a>
        <div class="flex items-center gap-3 order-first sm:order-none">
            <div class="flex items-center justify-center w-11 h-11 rounded-xl bg-amber-500/10 dark:bg-amber-400/10 text-amber-600 dark:text-amber-400">
                <svg class="w-6 h-6 shrink-0" width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-zinc-900 dark:text-zinc-50 tracking-tight">
                    Busca de Produtos
                </h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">Filtre por nome, categoria e marca</p>
            </div>
        </div>
    </div>

    <div class="flex flex-col xl:flex-row xl:gap-8">
        {{-- Sidebar filtros --}}
        <aside class="xl:w-80 xl:shrink-0 mb-6 xl:mb-0">
            <div class="bg-white dark:bg-zinc-900/80 rounded-2xl shadow-lg shadow-zinc-200/50 dark:shadow-none border border-zinc-200/80 dark:border-zinc-700/50 p-5 lg:p-6 sticky xl:top-6 backdrop-blur-sm">
                <div class="flex items-center gap-2 mb-5">
                    <svg class="w-5 h-5 text-amber-500 dark:text-amber-400 shrink-0" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span class="text-sm font-semibold text-zinc-700 dark:text-zinc-300 uppercase tracking-wider">Filtros</span>
                </div>
                <form wire:submit.prevent class="space-y-5">
                    <div>
                        <label for="productName" class="flex items-center gap-2 text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-2">
                            <svg class="w-4 h-4 shrink-0 text-zinc-400" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Nome do produto
                        </label>
                        <input
                            type="text"
                            id="productName"
                            wire:model.live.debounce.300ms="productName"
                            placeholder="Ex: notebook, camiseta..."
                            class="w-full min-w-0 rounded-xl border border-zinc-200 dark:border-zinc-600 bg-zinc-50/50 dark:bg-zinc-800/50 px-4 py-3 text-sm text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500 dark:focus:ring-amber-400/30 dark:focus:border-amber-400 transition"
                        />
                    </div>

                    <fieldset class="border-0 p-0 m-0">
                        <legend class="flex items-center gap-2 text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-3">
                            <svg class="w-4 h-4 shrink-0 text-zinc-400" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            Categoria(s)
                        </legend>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($this->categories as $category)
                                <label class="inline-flex items-center gap-2 cursor-pointer px-3 py-2 rounded-lg border border-zinc-200 dark:border-zinc-600 hover:bg-amber-50 dark:hover:bg-amber-500/10 hover:border-amber-200 dark:hover:border-amber-500/30 transition has-[:checked]:bg-amber-50 dark:has-[:checked]:bg-amber-500/10 has-[:checked]:border-amber-500/50 dark:has-[:checked]:border-amber-400/50">
                                    <input
                                        type="checkbox"
                                        wire:model.live="categoryIds"
                                        value="{{ $category->id }}"
                                        class="rounded border-zinc-300 dark:border-zinc-500 text-amber-500 focus:ring-amber-500/30"
                                    />
                                    <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ $category->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <fieldset class="border-0 p-0 m-0">
                        <legend class="flex items-center gap-2 text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-3">
                            <svg class="w-4 h-4 shrink-0 text-zinc-400" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            Marca(s)
                        </legend>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($this->brands as $brand)
                                <label class="inline-flex items-center gap-2 cursor-pointer px-3 py-2 rounded-lg border border-zinc-200 dark:border-zinc-600 hover:bg-amber-50 dark:hover:bg-amber-500/10 hover:border-amber-200 dark:hover:border-amber-500/30 transition has-[:checked]:bg-amber-50 dark:has-[:checked]:bg-amber-500/10 has-[:checked]:border-amber-500/50 dark:has-[:checked]:border-amber-400/50">
                                    <input
                                        type="checkbox"
                                        wire:model.live="brandIds"
                                        value="{{ $brand->id }}"
                                        class="rounded border-zinc-300 dark:border-zinc-500 text-amber-500 focus:ring-amber-500/30"
                                    />
                                    <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ $brand->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <div class="pt-2">
                        <button
                            type="button"
                            wire:click="clearFilters"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 text-sm font-medium rounded-xl border border-zinc-200 dark:border-zinc-600 text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-800 hover:border-zinc-300 dark:hover:border-zinc-500 transition"
                        >
                            <svg class="w-4 h-4 shrink-0" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Limpar filtros
                        </button>
                    </div>
                </form>
            </div>
        </aside>

        {{-- Lista de produtos --}}
        <section class="flex-1 min-w-0">
            <div class="bg-white dark:bg-zinc-900/80 rounded-2xl shadow-lg shadow-zinc-200/50 dark:shadow-none border border-zinc-200/80 dark:border-zinc-700/50 overflow-hidden backdrop-blur-sm">
                @if ($products->isEmpty())
                    <div class="p-12 sm:p-16 text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-zinc-100 dark:bg-zinc-800 text-zinc-400 dark:text-zinc-500 mb-4">
                            <svg class="w-8 h-8 shrink-0" width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8 4-8-4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <p class="text-zinc-600 dark:text-zinc-400 text-sm sm:text-base font-medium">
                            Nenhum produto encontrado
                        </p>
                        <p class="text-zinc-500 dark:text-zinc-500 text-sm mt-1">Tente ajustar os filtros acima.</p>
                    </div>
                @else
                    <ul class="divide-y divide-zinc-100 dark:divide-zinc-700/50">
                        @foreach ($products as $product)
                            <li class="p-4 sm:p-5 flex items-center gap-4 hover:bg-zinc-50/50 dark:hover:bg-zinc-800/30 transition">
                                <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-amber-500/10 dark:bg-amber-400/10 text-amber-600 dark:text-amber-400 shrink-0">
                                    <svg class="w-6 h-6 shrink-0" width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8 4-8-4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <span class="font-semibold text-zinc-900 dark:text-zinc-100 block truncate">{{ $product->name }}</span>
                                    <div class="flex flex-wrap items-center gap-2 mt-1.5">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-xs font-medium bg-zinc-100 dark:bg-zinc-700 text-zinc-600 dark:text-zinc-300">
                                            {{ $product->category->name }}
                                        </span>
                                        <span class="text-zinc-400 dark:text-zinc-500">·</span>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-xs font-medium bg-zinc-100 dark:bg-zinc-700 text-zinc-600 dark:text-zinc-300">
                                            {{ $product->brand->name }}
                                        </span>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <div class="p-4 sm:p-5 border-t border-zinc-100 dark:border-zinc-700/50 bg-zinc-50/30 dark:bg-zinc-800/20">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
