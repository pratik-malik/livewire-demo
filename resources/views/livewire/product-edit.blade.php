<div>
    <div x-data="{ tab: 'details' }">
        @if (session()->has('product-updated'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition class="p-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
                <span class="font-medium">{{ session('product-updated') }}</span>
            </div>
        @endif
        <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
            <ul class="flex flex-wrap -mb-px text-sm font-medium text-center">
                <li class="me-2">
                    <button @click="tab = 'details'" :class="tab === 'details' ? 'border-blue-500 text-blue-500' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="inline-block p-4 border-b-2 rounded-t-lg">
                        Details
                    </button>
                </li>
                <li class="me-2">
                    <button @click="tab = 'images'" :class="tab === 'images' ? 'border-blue-500 text-blue-500' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="inline-block p-4 border-b-2 rounded-t-lg">
                        Images
                    </button>
                </li>
                <li class="me-2">
                    <button @click="tab = 'comments'" :class="tab === 'comments' ? 'border-blue-500 text-blue-500' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="inline-block p-4 border-b-2 rounded-t-lg">
                        Comments
                    </button>
                </li>
            </ul>
        </div>

        <div id="default-tab-content">
            {{-- Profile Tab --}}
            <div x-show="tab === 'details'" x-cloak class=" p-4 rounded-lg bg-gray-50 dark:bg-gray-800">
                <form wire:submit.prevent="save" class="p-4 md:p-5" enctype="multipart/form-data">
                    <div class="grid gap-4 mb-4 grid-cols-2">
                        <div class="col-span-2 sm:col-span-1">
                            <label for="title" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Title</label>
                            <input type="text" wire:model="title" id="title" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Type product name">
                            @error('title')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-span-2 sm:col-span-1">
                            <label for="price" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Price</label>
                            <input type="number" wire:model="price" id="price" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="$2999">
                            @error('price')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-span-2 sm:col-span-1">
                            <label for="stock" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Stock</label>
                            <input type="number" wire:model="stock" id="stock" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="1000">
                            @error('stock')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-span-2 sm:col-span-1">
                            <label for="categories" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Select Category</label>
                            <select wire:model="category" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-2 sm:col-span-1">
                            <div class="flex items-center my-4">
                                <input id="status-checkbox" type="checkbox" wire:model="status" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600" {{ $this->status ? 'checked' : '' }}>
                                <label for="status-checkbox" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Status</label>
                            </div>
                        </div>

                        <div class="col-span-2 sm:col-span-1">
                            <label for="message" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Description</label>
                            <textarea wire:model="description" id="message" rows="4" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Write your thoughts here...">{{ $this->description }}</textarea>
                        </div>

                        <div class="mb-4 col-span-2 sm:col-span-1">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="cover">Upload Cover Photo</label>
                            <input type="file" wire:model="cover" id="cover" class="block w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 cursor-pointer dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white focus:outline-none">
                        </div>

                        <div class="col-span-2 sm:col-span-1">
                            <img class="h-auto max-w-lg mx-auto" src="{{ $currentCover }}" alt="image description">
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                            Update
                        </button>
                        <a href="{{ route('product.list') }}" class="text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                            Cancel
                        </a>
                    </div>
                </form>
                @filepondScripts
            </div>

            {{-- Image Tab --}}
            <div x-show="tab === 'images'" x-cloak class=" p-4 rounded-lg bg-gray-50 dark:bg-gray-800">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 items-center">
                    @foreach ($this->product->images as $image)
                        <div>
                            <img class="h-auto max-w-full rounded-lg" src="{{ asset('storage/photos/' . $image->title) }}" alt="">
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Comments Tab --}}
            <div x-show="tab === 'comments'" x-cloak class="p-4 rounded-lg bg-gray-50 dark:bg-gray-800">
                @php
                    $previousDate = null;
                @endphp

                @foreach ($this->groupedComments as $comment)
                    @php
                        $currentDate = $comment->created_at->format('F jS, Y');
                        $isNewDate = $currentDate !== $previousDate;
                    @endphp

                    @if ($isNewDate)
                        {{-- Close previous date's list if it's not the first one --}}
                        @if (!is_null($previousDate))
                            </ol>
            </div>
            @endif

            {{-- New date section --}}
            <div class="p-5 mb-4 border border-gray-100 rounded-lg bg-gray-50 dark:bg-gray-800 dark:border-gray-700">
                <time class="text-lg font-semibold text-gray-900 dark:text-white">{{ $currentDate }}</time>
                <ol class="mt-3 divide-y divide-gray-200 dark:divide-gray-700">
                    @endif

                    {{-- Comment item --}}
                    <li>
                        <div class="flex justify-between items-start p-3 rounded-lg">
                            <div class="flex items-start space-x-3">
                                <img class="w-8 h-8 rounded-full" src="{{ $comment->user->profile_photo_url }}" alt="{{ $comment->user->name }} image" />
                                <div class="text-gray-600 dark:text-gray-400">
                                    <div class="text-base font-normal">
                                        <span class="font-medium text-gray-900 dark:text-white">{{ $comment->user->name }}</span>
                                        posted in
                                        <span class="font-medium text-gray-900 dark:text-white">{{ $title }}</span>
                                    </div>
                                    <div class="text-sm font-normal">"{{ $comment->comment }}"</div>
                                </div>
                            </div>
                        </div>
                    </li>
                    @php
                        $previousDate = $currentDate;
                    @endphp
                    @endforeach
                    {{-- Close last group --}}
                    @if (!is_null($previousDate))
                </ol>
            </div>
            @endif
        </div>
    </div>
</div>
