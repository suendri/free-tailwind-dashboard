@props(['message' => null])

@if ($message)
    @php($alertId = 'success-alert-'.Illuminate\Support\Str::uuid())
    <div hidden wire:key="{{ $alertId }}" data-success-alert="{{ $alertId }}" x-data="{ open: true }" x-on:keydown.escape.window="open = false">
        <template x-teleport="body">
            <div x-show="open" x-cloak x-transition.opacity x-on:click.self="open = false" class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-gray-950/45 px-4 py-6">
                <section role="alertdialog" aria-modal="true" aria-labelledby="{{ $alertId }}-title" aria-describedby="{{ $alertId }}-message" x-trap.inert.noscroll="open" class="my-auto w-full max-w-md rounded-2xl bg-white px-6 py-8 text-center shadow-2xl dark:bg-gray-900 sm:px-8">
                    <svg aria-hidden="true" class="mx-auto mb-5 h-20 w-20 text-emerald-500" viewBox="0 0 80 80" fill="none">
                        <circle cx="40" cy="40" r="36" stroke="currentColor" stroke-opacity="0.25" stroke-width="4" />
                        <path d="m23 41 11 11 23-25" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <h2 id="{{ $alertId }}-title" class="text-2xl font-semibold text-gray-900 dark:text-white">Sukses</h2>
                    <p id="{{ $alertId }}-message" class="mt-3 break-words text-base leading-relaxed text-gray-600 dark:text-gray-300">{{ $message }}</p>
                    <button type="button" x-on:click="open = false" class="mt-6 min-h-11 rounded-lg bg-blue-600 px-7 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">OK</button>
                </section>
            </div>
        </template>
    </div>
@endif
