<div>
    <div class="w-full max-w-[85rem] py-10 px-4 sm:px-6 lg:px-8 mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
            @forelse ($categories as $category)
                <a href="{{ route('products', ['selectedCategories' => [$category->id]]) }}" wire:navigate
                    wire:key="category-{{ $category->id }}"
                    class="group flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl hover:shadow-md transition dark:bg-slate-900 dark:border-gray-800 focus:outline-none focus-visible:ring-1 focus-visible:ring-blue-500">
                    <div class="p-4 md:p-5">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center min-w-0">
                                @if ($category->image)
                                    <img class="h-20 w-20 rounded-lg object-cover shrink-0"
                                        src="{{ \Illuminate\Support\Facades\Storage::url($category->image) }}"
                                        alt="{{ $category->name }}">
                                @endif

                                <div class="ms-3 min-w-0">
                                    <h3
                                        class="group-hover:text-blue-600 text-2xl font-semibold text-gray-800 truncate dark:group-hover:text-blue-400 dark:text-gray-200">
                                        {{ $category->name }}
                                    </h3>
                                </div>
                            </div>

                            <div
                                class="ps-3 shrink-0 text-gray-500 group-hover:text-blue-600 dark:text-gray-400 dark:group-hover:text-blue-400">
                                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full text-center py-10 text-gray-500 dark:text-gray-400">
                    No categories available.
                </div>
            @endforelse
        </div>
    </div>
</div>
