<div x-data="{
    observe() {
        let observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    Livewire.dispatch('loadMoreProducts')
                }
            })
        }, { threshold: 1.0 })

        observer.observe(this.$el)
    }
}">
    <livewire:category-tabs :id="$category" />

    <div class="mb-4 text-sm text-gray-600 dark:text-gray-200">
        Showing {{ $products->count() }} of {{ $products->total() }} products
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ($products as $product)
            <livewire:product-card :$product :$favourites :key="$product->id" />
        @endforeach
    </div>

    @if ($products->hasMorePages())
        <div x-init="observe" class="w-full h-8 my-6 flex justify-center items-center">
            <span class="text-sm text-gray-500">Loading more...</span>
        </div>
    @endif
</div>
