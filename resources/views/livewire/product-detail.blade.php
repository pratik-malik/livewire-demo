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
            </div>
        </div>
    </main>
    <!-- Comments Section -->
    <section class="container mx-auto p-4 mt-6">
        <h3 class="text-2xl font-bold mb-4">Comments</h3>

        <!-- Comment Form -->
        <form class="mb-6">
            <textarea class="w-full p-4 rounded border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500" rows="4" placeholder="Leave a comment..."></textarea>
            <button class="mt-2 bg-blue-500 text-white px-6 py-2 rounded shadow hover:bg-blue-600">Post Comment</button>
        </form>

        <!-- Comments List -->
        <div class="space-y-4">
            <div class="bg-gray-100 dark:bg-gray-800 p-4 rounded shadow">
                <p class="font-semibold">User1</p>
                <p>Great product! Highly recommend it.</p>
            </div>

            <div class="bg-gray-100 dark:bg-gray-800 p-4 rounded shadow">
                <p class="font-semibold">User2</p>
                <p>Quality is amazing, but shipping was slow.</p>
            </div>
        </div>
    </section>
</div>
