<div>
    <livewire:category-tabs :id="$category">

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse ($products as $product)
            <livewire:product-card :$product :$favourites :key="$product->id">
            @empty
                @php($empty = true)
        @endforelse
    </div>
    @if (isset($empty))
        <div class="flex items-center justify-center py-4 md:py-8">
            <h5 class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white">No records found</h5>
        </div>
    @endif
</div>
