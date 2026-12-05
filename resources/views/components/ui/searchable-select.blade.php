@props(['id', 'placeholder' => 'Pilih opsi', 'searchPlaceholder' => 'Cari pilihan...'])
@php($model = $attributes->wire('model')->value())
<div wire:key="{{ $attributes->get('wire:key', $id) }}" x-data="searchableSelect(@js($placeholder))" x-effect="sync($wire.$get(@js($model)))" @click.outside="hide()" @keydown.escape.stop.prevent="hide(true)" class="relative min-w-0">
    <select id="{{ $id }}-native" x-ref="native" tabindex="-1" aria-hidden="true" {{ $attributes->except('wire:key')->merge(['class' => 'sr-only']) }}>
        {{ $slot }}
    </select>
    <button id="{{ $id }}" x-ref="trigger" type="button" @click="toggle()" @keydown.arrow-down.prevent="show()" @keydown.arrow-up.prevent="show(true)" :disabled="disabled" :aria-expanded="open" aria-haspopup="listbox" aria-controls="{{ $id }}-options" class="flex min-h-[44px] w-full items-center justify-between gap-3 rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-left text-sm text-gray-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 disabled:opacity-50 dark:border-gray-800 dark:bg-gray-950 dark:text-white">
        <span class="min-w-0 truncate" x-text="selectedLabel">{{ $placeholder }}</span>
        <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-gray-500" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m6 8 4 4 4-4" stroke-linecap="round" stroke-linejoin="round" /></svg>
    </button>
    <div x-show="open" x-cloak :style="{ top: above ? 'auto' : 'calc(100% + 4px)', bottom: above ? 'calc(100% + 4px)' : 'auto', maxHeight: menuHeight + 'px' }" class="absolute left-0 right-0 z-[60] flex flex-col overflow-hidden rounded-lg border border-gray-300 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-900">
        <div class="shrink-0 border-b border-gray-200 p-2 dark:border-gray-800">
            <input x-ref="search" type="search" x-model="search" placeholder="{{ $searchPlaceholder }}" aria-label="{{ $searchPlaceholder }}" role="combobox" aria-autocomplete="list" :aria-expanded="open" aria-controls="{{ $id }}-options" :aria-activedescendant="filtered.length ? '{{ $id }}-option-' + activeIndex : null" @keydown.arrow-down.prevent="move(1)" @keydown.arrow-up.prevent="move(-1)" @keydown.enter.prevent="chooseActive()" @keydown.tab="hide()" autocomplete="off" autocorrect="off" autocapitalize="none" spellcheck="false" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-base text-gray-900 outline-none focus:border-blue-600 dark:border-gray-700 dark:bg-gray-950 dark:text-white">
        </div>
        <ul id="{{ $id }}-options" x-ref="list" role="listbox" aria-label="{{ $placeholder }}" class="min-h-0 overflow-y-auto overscroll-contain py-1">
            <template x-for="(option, index) in filtered" :key="option.value">
                <li :id="'{{ $id }}-option-' + index" role="option" :aria-selected="value === option.value" :data-active="activeIndex === index ? 'true' : null" @click="choose(option.value)" @mouseenter="activeIndex = index" :class="{ 'bg-blue-50 dark:bg-blue-950': activeIndex === index, 'font-semibold text-blue-700 dark:text-blue-300': value === option.value }" class="flex min-h-[44px] cursor-pointer items-center px-3 py-2 text-sm leading-relaxed" x-text="option.label"></li>
            </template>
            <li x-show="!filtered.length" role="presentation" class="px-3 py-3 text-sm text-gray-500 dark:text-gray-400">Tidak ada hasil yang cocok.</li>
        </ul>
    </div>
</div>
