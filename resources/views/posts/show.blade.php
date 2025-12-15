<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Post Details') }}
        </h2>
        <div class="w-full flex items-center justify-between">
            <a href="{{route('dashboard')}}" class="font-semibold text-xl text-blue-800 hover:text-blue-500  leading-tight">
                {{ __('back to dashboard') }}
            </a>

            <a href="{{ route('posts.edit', $post->id) }}" class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                Edit Post
                <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9" />
                </svg>
            </a>
        </div>
    </x-slot>


    <section>
        <div class="mx-auto max-w-screen-xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="w-full flex flex-col">

            <div class="w-full">
                   <div class="w-full">
                   <img
                        src="{{ asset('storage/' . $post->post_image) }}"
                        class="rounded w-full"
                        alt="" />
                   </div>
                    <div class="flex justify-between items-center text-xm capitalize text-violet-500 mt-5">
                        <span>{{ $post->category }}</span>
                        <span>{{ $post->is_published === 'published' ? 'Published' : 'Unpublished' }}</span>
                    </div>
                </div>

                <div class="max-w-lg md:max-w-none">
                    <h1 class="text-2xl font-semibold text-white capitalize sm:text-3xl">
                        {{ $post->title }}
                    </h1>
                    <div class=" text-white">
                        {!! $post->description !!}
                    </div>
                </div>
            </div>
        </div>
    </section>



</x-app-layout>