<x-app-layout>
    <x-slot name="header">
        <div class="w-full flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Dashboard ') }}
            </h2>
            @if(auth()->user()->status == 'admin')
            <a
                class="inline-block rounded border border-gray-200 px-5 py-3 font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 hover:text-gray-900 dark:border-gray-700 dark:text-indigo-600 dark:hover:bg-gray-800 dark:hover:text-white"
                href="{{route('all.user')}}">
                Show all user
            </a>
            @endif
        </div>

    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class=" capitalize p-6 text-gray-900 dark:text-gray-100 text-center">
                    {{ __("Welcome To you ") }} : {{auth()->user()->name}}
                </div>
            </div>
        </div>
    </div>


    <section class="bg-white lg:grid  lg:place-content-center dark:bg-gray-900">
        <div class="mx-auto w-screen max-w-screen-xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8 lg:py-32">
            <div class="max-w-prose">
                <h1 class="text-4xl font-bold text-gray-900 sm:text-5xl dark:text-white">
                    Page For
                    <strong class="text-indigo-600"> {{auth()->user()->name}} </strong>
                    conversions
                </h1>

                <p class="mt-4 text-base text-pretty text-gray-700 sm:text-lg/relaxed dark:text-gray-200">
                    Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eaque, nisi. Natus, provident
                    accusamus impedit minima harum corporis iusto.
                </p>

                <div class="mt-4 flex gap-4 sm:mt-6">
                    @if(auth()->user()->status == 'admin')
                    <a
                        href="{{ route('create.user') }}"
                        class="inline-block rounded border border-indigo-600 bg-indigo-600 px-5 py-3 font-medium text-white shadow-sm transition-colors hover:bg-indigo-700">
                        Add User
                    </a>

                    @endif
                    <a
                        class="inline-block rounded border border-gray-200 px-5 py-3 font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 hover:text-gray-900 dark:border-gray-700 dark:text-indigo-600 dark:hover:bg-gray-800 dark:hover:text-white"
                        href="{{route('create.posts')}}">
                        Create Post
                    </a>
                    <a
                        class="inline-block rounded border border-gray-200 px-5 py-3 font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 hover:text-gray-900 dark:border-gray-700 dark:text-indigo-600 dark:hover:bg-gray-800 dark:hover:text-white"
                        href="{{route('posts.index')}}">
                        Show Posts
                    </a>
                    <a
                        class="inline-block rounded border border-gray-200 px-5 py-3 font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 hover:text-gray-900 dark:border-gray-700 dark:text-indigo-600 dark:hover:bg-gray-800 dark:hover:text-white"
                        href="{{route('post.usercreate',auth()->user()->id)}}">
                        Show My Posts
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>