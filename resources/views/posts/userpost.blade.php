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