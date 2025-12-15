<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white capitalize leading-tight">
            {{ __(' my created Post') }}
        </h2>
        <div class="w-full flex items-center justify-between">
            <a href="{{route('dashboard')}}" class="font-semibold text-xl text-blue-800 hover:text-blue-500  leading-tight">
                {{ __('back to dashboard') }}
            </a>
        </div>
    </x-slot>

    <div class=" w-full flex items-center justify-center p-5 gap-8">
        @if($posts)
            @foreach($posts as $post)
                <div class="max-w-sm  bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">

                    <img class="rounded-t-lg" src="{{ asset('storage/' . $post->post_image) }}" alt="" />

                    <div class="p-5">
                        <a href="#">
                            <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">{{ $post->title }}</h5>
                        </a>
                        <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">{{ $post->category }}</p>
                        <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">{{ $post->is_published === 'published' ? 'Published' : 'Unpublished' }}</p>
                        <div class="flex items-center justify-between">
                            <a href="{{ route('posts.show', $post->id) }}" class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                Read more
                                <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9" />
                                </svg>
                            </a>
                            @if(auth()->user()->status == 'admin')
                            <form method="post" action="{{route('post.delete',$post->id)}}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="focus:outline-none text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900">Delete</button>
                            </form>

                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
         @else
            <div class="p-5">
                <h1 class="text-white text-2xl font-bold capitalize"> thre is not found created post for you yet </h1>
            </div>
        @endif
    </div>
</x-app-layout>