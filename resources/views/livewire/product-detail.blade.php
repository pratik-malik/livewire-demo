<div>
    @if (empty(auth()->user()))
        @livewire('login-required')
    @endif
    <button onclick="history.back()" class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white ms-6">&larr; Back</button>
    <main class="container mx-auto p-4 flex flex-col md:flex-row gap-6 mt-6">
        <!-- Product Image -->
        <div class="flex-1">
            <div id="controls-carousel" class="relative w-full" data-carousel="slide">
                <!-- Carousel wrapper -->
                <div class="relative h-56 overflow-hidden rounded-lg md:h-96">
                    @foreach ($product->images as $index => $image)
                        <div class="{{ $index === 0 ? 'block' : 'hidden' }} duration-700 ease-in-out" data-carousel-item>
                            <img src="{{ 'https://picsum.photos/1280/720?random=' . $image->title }}" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="{{ $product->title }}">
                        </div>
                    @endforeach
                </div>

                <!-- Slider indicators -->
                {{-- <div class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3 rtl:space-x-reverse">
                    @foreach ($product->images as $index => $image)
                        <button type="button" class="w-3 h-3 rounded-full" aria-current="{{ $index === 0 ? 'true' : 'false' }}" aria-label="Slide {{ $index + 1 }}" data-carousel-slide-to="{{ $index }}">
                        </button>
                    @endforeach
                </div> --}}

                <!-- Slider controls -->
                <button type="button" class="absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-prev>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                        <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4" />
                        </svg>
                        <span class="sr-only">Previous</span>
                    </span>
                </button>
                <button type="button" class="absolute top-0 end-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-next>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                        <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4" />
                        </svg>
                        <span class="sr-only">Next</span>
                    </span>
                </button>
            </div>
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
