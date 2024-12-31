<div>
    <!-- Comments List -->
    <div class="space-y-4 mt-6 p-4">
        @forelse ($comments as $comment)
            <div x-data="{ expanded: false }" class="bg-gray-100 dark:bg-gray-800 p-4 rounded shadow">
                <p class="text-lg font-semibold">{{ $comment->user->name ?? 'Anonymous' }}</p>

                <p class="text-justify">
                    <span x-show="!expanded">
                        {{ Str::limit($comment->comment, 100, '...') }}
                    </span>
                    <span x-show="expanded">
                        {{ $comment->comment }}
                    </span>
                </p>

                <button class="text-xs text-blue-600 hover:underline focus:outline-none mt-2" x-on:click="expanded = !expanded">
                    <span x-show="!expanded">Show More</span>
                    <span x-show="expanded">Show Less</span>
                </button>

                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                    {{ $comment->created_at->format('F j, Y \a\t g:i A') }}
                </p>
            </div>
        @empty
            <div class="text-center">
                <p>No comments yet</p>
            </div>
        @endforelse
    </div>
    <!-- Comments Section -->
    <section class="container mx-auto p-4">
        <h3 class="text-2xl font-bold mb-4">Comments</h3>

        <!-- Comment Form -->
        <form wire:submit="submitComment" class="mb-6">
            <textarea wire:model="comment" class="w-full p-4 rounded border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500" rows="4" placeholder="Leave a comment..."></textarea>
            <div>
                @error('comment')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="mt-2 bg-blue-500 text-white px-6 py-2 rounded shadow hover:bg-blue-600">Post Comment</button>
        </form>
    </section>
</div>
