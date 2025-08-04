<div>
    <!-- Comments List -->
    <div class="space-y-4 mt-6 p-4">
        @forelse ($comments as $comment)
            <div x-data="{ expanded: false }" class="bg-gray-100 dark:bg-gray-800 p-4 rounded-xl shadow">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <img class="w-8 h-8 rounded-full" src="{{ $comment->user->profile_photo_url }}" alt="{{ $comment->user->name }}">
                    </div>
                    <div class="flex-1 min-w-0 ms-4">
                        <p class="text-sm font-medium text-gray-900 truncate dark:text-white">
                            {{ $comment->user->name }}
                        </p>
                        <p class="text-sm text-gray-500 truncate dark:text-gray-400">
                            {{ $comment->created_at->format('F j, Y \a\t g:i A') }}
                        </p>
                    </div>
                </div>

                <p class="text-justify ms-10 mt-2">
                    <span x-text="expanded
                            ? @js($comment->comment)
                            : @js(Str::limit($comment->comment, 50, '...'))">
                    </span>
                </p>

                @if (Str::length($comment->comment) > 50)
                    <button class="text-xs text-blue-600 hover:underline focus:outline-none mt-2" x-on:click="expanded = !expanded">
                        <span x-text="expanded ? 'Show Less' : 'Show More'"></span>
                    </button>
                @endif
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

            <button type="submit" class="mt-2 bg-blue-500 text-white px-6 py-2 rounded shadow hover:bg-blue-600">
                Post Comment
            </button>
        </form>
    </section>
</div>
