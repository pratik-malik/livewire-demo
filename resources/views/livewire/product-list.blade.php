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
            <!-- Loader -->
            <div class="relative z-[1] h-[60px] w-[200px]">
                <!-- Circles -->
                <div class="animate-circle absolute left-[15%] h-5 w-5 rounded-full bg-gray-300 dark:bg-gray-200"></div>
                <div class="animate-circle absolute left-[45%] h-5 w-5 rounded-full bg-gray-300 [animation-delay:0.2s] dark:bg-gray-200"></div>
                <div class="animate-circle absolute right-[15%] h-5 w-5 rounded-full bg-gray-300 [animation-delay:0.3s] dark:bg-gray-200"></div>

                <!-- Shadows -->
                <div class="animate-shadow absolute left-[15%] top-[62px] z-[-1] h-1 w-5 rounded-full bg-black/90 blur-[1px] dark:bg-white/50"></div>
                <div class="animate-shadow absolute left-[45%] top-[62px] z-[-1] h-1 w-5 rounded-full bg-black/90 blur-[1px] [animation-delay:0.2s] dark:bg-white/50"></div>
                <div class="animate-shadow absolute right-[15%] top-[62px] z-[-1] h-1 w-5 rounded-full bg-black/90 blur-[1px] [animation-delay:0.3s] dark:bg-white/50"></div>
            </div>
        </div>
    @else
        <div class="text-center text-gray-500 dark:text-gray-400 mt-6">
            No more products to load.
        </div>
    @endif
</div>
