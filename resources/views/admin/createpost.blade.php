<x-app-layout>
    <x-slot name="header">
        <a href="{{ route('dashboard') }}" class="font-semibold text-xl text-blue-800 hover:text-blue-500 leading-tight">
            {{ __('Back to Dashboard') }}
        </a>
    </x-slot>

    <div class="mt-28">
        <form class="max-w-md mx-auto " method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
            @csrf


            <div class="relative z-0 w-full mb-5 group">
                <input type="text" name="title" id="title" class="block py-2.5 px-0 w-full text-sm text-white bg-transparent border-b-2 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " required />
                <label for="title" class="absolute text-sm text-gray-500 duration-300 transform -translate-y-6 scale-75 top-3 origin-[0] peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Post Title</label>
            </div>


            <div class="flex items-center justify-center w-full mb-5">
                <label for="post_image" class="flex flex-col items-center justify-center w-full h-64 border-2 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 relative overflow-hidden">

                    <div id="upload-placeholder" class="flex flex-col items-center justify-center pt-5 pb-6">
                        <svg class="w-8 h-8 mb-4 text-gray-500" fill="none" viewBox="0 0 20 16" xmlns="http://www.w3.org/2000/svg">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5A5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                        </svg>
                        <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                        <p class="text-xs text-gray-500">PNG, JPG or GIF</p>
                    </div>

                    <img id="preview-image" src="#" alt="Preview" class="absolute w-full h-full object-cover hidden" />

                    <input id="post_image" name="post_image" type="file" class="hidden" />
                </label>
            </div>


            <div class="relative z-0 w-full mb-5 group">
                <label for="category" class="sr-only">Category</label>
                <select id="category" name="category" class="block py-2.5 px-0 w-full text-sm text-white border-b-2 border-gray-300 bg-transparent focus:outline-none focus:ring-0 focus:border-blue-600 peer">
                    <option selected disabled>Choose category</option>
                    <option value="trips">Trips</option>
                    <option value="travels">Travels</option>
                </select>
            </div>


            <div class="relative z-0 w-full mb-5 group">
                <label for="is_published" class="sr-only">Publish</label>
                <select id="is_published" name="is_published" class="block py-2.5 px-0 w-full text-sm text-white border-b-2 border-gray-300 bg-transparent focus:outline-none focus:ring-0 focus:border-blue-600 peer">
                    <option selected disabled>Publish status</option>
                    <option value="published">Published</option>
                    <option value="unpublished">Unpublished</option>
                </select>
            </div>


            <textarea name="description" id="basic-conf">
</textarea>

            <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm w-full px-5 py-2.5 text-center mt-9">Create Post</button>
        </form>
    </div>
</x-app-layout>


<script src="https://cdn.tiny.cloud/1/iy0dwpoj8c9cmunewwb8r8ls4hsaofq6t04upyidqb0hm1qm/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    tinymce.init({
    selector: '#basic-conf',
    width: 600,
    height: 300,
    plugins: [
        'advlist', 'autolink', 'link', 'image', 'lists', 'charmap', 'preview', 'anchor', 'pagebreak',
        'searchreplace', 'wordcount', 'visualblocks', 'code', 'fullscreen', 'insertdatetime', 'media',
        'table', 'emoticons', 'help'
    ],
    toolbar: 'undo redo | styles | bold italic | alignleft aligncenter alignright alignjustify | ' +
        'bullist numlist outdent indent | link image | print preview media fullscreen | ' +
        'forecolor backcolor emoticons | help',
    menu: {
        favs: {
            title: 'My Favorites',
            items: 'code visualaid | searchreplace | emoticons'
        }
    },
    menubar: 'favs file edit view insert format tools table help',
    content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }',
    
    images_upload_handler: function (blobInfo, progress) {
        return new Promise((resolve, reject) => {
            const formData = new FormData();
            formData.append('file', blobInfo.blob(), blobInfo.filename());
            
            fetch('{{ route("upload.image") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Upload failed');
                }
                return response.json();
            })
            .then(data => {
                if (data.location) {
                    resolve(data.location);
                } else {
                    reject('Upload failed: No location returned');
                }
            })
            .catch(error => {
                reject('Upload failed: ' + error.message);
            });
        });
    }
});

    const fileInput = document.getElementById('post_image');
    const previewImage = document.getElementById('preview-image');
    const placeholder = document.getElementById('upload-placeholder');

    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                previewImage.src = event.target.result;
                previewImage.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>