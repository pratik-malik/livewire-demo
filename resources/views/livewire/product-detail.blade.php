<div>
    @if (empty(auth()->user()))
        @livewire('login-required')
    @endif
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
            <p class="text-lg mb-4 text-justify">
                {{ $product->description }}
            </p>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0 mb-4">
                <span class="text-xl sm:text-2xl font-semibold text-green-600 dark:text-green-400">
                    ${{ $product->price }}
                </span>
                @if ($product->stock > 0)
                    <span class="text-sm bg-blue-100 text-blue-700 px-3 py-1 rounded self-start sm:self-center">
                        In Stock
                    </span>
                @endif
                <div class="flex items-center justify-center sm:justify-end space-x-1">
                    @for ($i = 1; $i <= 5; $i++)
                        <svg wire:click="setRating({{ $i }})" wire:mouseover="$set('rating', {{ $i }})" wire:mouseout="$set('rating', {{ $this->product->total_rating }})" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 sm:w-8 sm:h-8 cursor-pointer
                            @if ($i <= $rating) text-blue-700 dark:text-yellow-100 @else text-gray-400 dark:text-gray-600 @endif" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.429 8.214 1.179-5.93 5.8 1.4 8.18L12 18.897l-7.352 3.878 1.4-8.18-5.93-5.8 8.214-1.179L12 .587z" />
                        </svg>
                    @endfor
                </div>
            </div>
        </div>
    </main>
    <livewire:product-comments :$product>
</div>
