<div>
    <button onclick="history.back()" class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white ms-6">&larr; Back</button>
    <main class="container mx-auto p-4 flex flex-col md:flex-row gap-6 mt-6">
        <!-- Product Image -->
        <div class="flex-1">
            <img src="{{ $product->coverPhoto }}" alt="Product Image" class="w-full h-auto rounded shadow-lg">
        </div>

        <!-- Product Details -->
        <div class="flex-1">
            <div class="flex mb-4 place-items-center">
                <h2 class="text-3xl font-bold">
                    {{ $product->title }}
                </h2>
                @livewire('favouritise-product', ['productId' => $product->id], key($product->id))
            </div>
            <p class="text-lg mb-4">
                {{ $product->description }}
            </p>

            <div class="flex items-center justify-between mb-4">
                <span class="text-2xl font-semibold text-green-600 dark:text-green-400">
                    ${{ $product->price }}
                </span>
                @if ($product->stock > 0)
                    <span class="text-sm bg-blue-100 text-blue-700 px-3 py-1 rounded">In Stock</span>
                @endif
                <div class="flex items-center space-x-1">
                    @for ($i = 1; $i <= 5; $i++)
                        <svg wire:click="setRating({{ $i }})" wire:mouseover="$set('rating', {{ $i }})" wire:mouseout="$set('rating', 0)" xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 cursor-pointer transition-colors duration-200
                            @if ($i <= $rating) text-yellow-500 @else text-gray-400 dark:text-gray-600 @endif" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.429 8.214 1.179-5.93 5.8 1.4 8.18L12 18.897l-7.352 3.878 1.4-8.18-5.93-5.8 8.214-1.179L12 .587z" />
                        </svg>
                    @endfor
                </div>
            </div>
        </div>
    </main>
    <livewire:product-comments :$product>
</div>
