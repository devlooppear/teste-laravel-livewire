@php
    $initial = array_filter([
        'success' => session('success'),
        'error' => session('error'),
        'warning' => session('warning'),
    ]);
    $toasts = collect($initial)->map(fn ($message, $type) => ['id' => uniqid('toast-'), 'type' => $type, 'message' => $message])->values()->all();
@endphp
<div id="flash-toasts-container" aria-live="polite" class="fixed top-4 right-4 z-50 flex flex-col gap-3 max-w-sm w-full pointer-events-none">
    {{-- Toasts da sessão (HTML estático: aparecem mesmo sem Alpine) --}}
    @foreach ($toasts as $toast)
        @php
            $classes = match ($toast['type']) {
                'success' => 'bg-emerald-50 dark:bg-emerald-900/30 border-emerald-200 dark:border-emerald-700 text-emerald-800 dark:text-emerald-200',
                'error' => 'bg-red-50 dark:bg-red-900/30 border-red-200 dark:border-red-700 text-red-800 dark:text-red-200',
                'warning' => 'bg-amber-50 dark:bg-amber-900/30 border-amber-200 dark:border-amber-700 text-amber-800 dark:text-amber-200',
            };
        @endphp
        <div
            class="flash-toast-static pointer-events-auto flex items-start gap-3 rounded-xl border px-4 py-3 shadow-lg {{ $classes }}"
            data-toast-id="{{ $toast['id'] }}"
            data-dismiss-ms="5000"
        >
            @if ($toast['type'] === 'success')
                <span class="shrink-0 mt-0.5"><svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg></span>
            @elseif ($toast['type'] === 'error')
                <span class="shrink-0 mt-0.5"><svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></span>
            @else
                <span class="shrink-0 mt-0.5"><svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg></span>
            @endif
            <p class="flex-1 text-sm font-medium">{{ $toast['message'] }}</p>
            <button type="button" class="flash-toast-close shrink-0 rounded p-1 hover:opacity-70 focus:outline-none focus:ring-2 focus:ring-offset-1" aria-label="Fechar">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
    @endforeach

    {{-- Toasts dinâmicos (Livewire / evento flash-toast) — Alpine --}}
    <div
        x-data="{
            toasts: [],
            dismissDelay: 5000,
            add(type, message) {
                const id = 'toast-' + Date.now();
                this.toasts.push({ id, type, message });
                setTimeout(() => this.remove(id), this.dismissDelay);
            },
            remove(id) {
                this.toasts = this.toasts.filter(t => t.id !== id);
            }
        }"
        @flash-toast.window="add($event.detail.type, $event.detail.message)"
        class="contents"
    >
        <template x-for="toast in toasts" :key="toast.id">
            <div
                x-show="true"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-x-8"
                x-transition:enter-end="opacity-100 translate-x-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                :class="{
                    'bg-emerald-50 dark:bg-emerald-900/30 border-emerald-200 dark:border-emerald-700 text-emerald-800 dark:text-emerald-200': toast.type === 'success',
                    'bg-red-50 dark:bg-red-900/30 border-red-200 dark:border-red-700 text-red-800 dark:text-red-200': toast.type === 'error',
                    'bg-amber-50 dark:bg-amber-900/30 border-amber-200 dark:border-amber-700 text-amber-800 dark:text-amber-200': toast.type === 'warning'
                }"
                class="pointer-events-auto flex items-start gap-3 rounded-xl border px-4 py-3 shadow-lg"
            >
                <span class="shrink-0 mt-0.5" x-show="toast.type === 'success'">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                </span>
                <span class="shrink-0 mt-0.5" x-show="toast.type === 'error'">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </span>
                <span class="shrink-0 mt-0.5" x-show="toast.type === 'warning'">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                </span>
                <p class="flex-1 text-sm font-medium" x-text="toast.message"></p>
                <button type="button" @click="remove(toast.id)" class="shrink-0 rounded p-1 hover:opacity-70 focus:outline-none focus:ring-2 focus:ring-offset-1" aria-label="Fechar">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        </template>
    </div>
</div>
<script>
(function () {
    var container = document.getElementById('flash-toasts-container');
    if (!container) return;
    var delay = 5000;
    container.querySelectorAll('.flash-toast-static').forEach(function (el) {
        var ms = parseInt(el.getAttribute('data-dismiss-ms'), 10) || delay;
        var t = setTimeout(function () { el.remove(); }, ms);
        el.querySelector('.flash-toast-close')?.addEventListener('click', function () {
            clearTimeout(t);
            el.remove();
        });
    });
})();
</script>
