<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white capitalize leading-tight">
            {{ __('Post ') }}
        </h2>
        <div class="w-full flex items-center justify-between">
            <a href="{{route('dashboard')}}" class="font-semibold text-xl text-blue-800 hover:text-blue-500  leading-tight">
                {{ __('back to dashboard') }}
            </a>
        </div>
    </x-slot>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-white bg-slate-600" id="search-table">
        <thead class="text-xs text-gray-700 uppercase bg-red-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3" >
                        Title
                        </th>
                        <th scope="col" class="px-6 py-3" >
                        Category
                        </th>
                        <th scope="col" class="px-6 py-3" >
                        Status
                        </th>
                        <th scope="col" class="px-6 py-3" >
                        Image
                        </th>
                        <th scope="col" class="px-6 py-3" >
                        Action
                        </th>
                        @if(auth()->user()->status == 'admin')
                        <th scope="col" class="px-6 py-3" >
                            
                        </th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                @foreach($posts as $post)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600">
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                  {{ $post->title }} </td>
                        <td>{{ $post->category }}</td>
                        <td>{{ $post->is_published === 'published' ? 'Published' : 'Unpublished' }}</td>
                        <td> <img style="width: 50px;height:50px;" class="rounded-t-lg" src="{{ asset('storage/' . $post->post_image) }}" alt="" /> </td>
                        <td><a href="{{ route('posts.show', $post->id) }}" class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                Read more
                            </a></td>
                        @if(auth()->user()->status == 'admin')
                        <td>
                            <form method="post" action="{{route('post.delete',$post->id)}}" onsubmit="return confirm('are you sure to delete this post');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="focus:outline-none text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900">Delete</button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination mt-5">
    {{ $posts->links() }}
</div>
       
    </div>
</x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@9.0.3"></script>
<script>
if (document.getElementById("search-table") && typeof simpleDatatables.DataTable !== 'undefined') {
    const dataTable = new simpleDatatables.DataTable("#search-table", {
        searchable: true,
        sortable: false
    });
}
</script>