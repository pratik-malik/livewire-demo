<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>
    @if ($productCount > 0)
        <div class="py-2">
            <div class="flex max-w-7xl mx-auto sm:px-6 lg:px-8 justify-end">
                @livewire('product-create')
            </div>
        </div>
    @endif
    <div class="mt-5 pb-5">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                @livewire('product')
            </div>
        </div>
    </div>
</x-app-layout>
