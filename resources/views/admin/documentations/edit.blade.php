<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <a href="{{ route('admin.documentations.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center gap-1">
                    ← Back to Documentations
                </a>
                <h1 class="text-2xl font-bold text-gray-900 mt-3">Edit Documentation</h1>
            </div>
        </div>
    </x-slot>

    <x-breadcrumb :items="[
        'Documentation' => route('admin.documentations.index'),
        $documentation->title => ''
    ]" />

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('admin.documentations.update', $documentation) }}" method="POST" id="adminDocForm">
                @csrf
                @method('PUT')

                <div class="flex flex-col lg:flex-row gap-6">
                    <div class="flex-1">
                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-4">
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $documentation->title) }}"
                                   class="w-full text-2xl font-bold text-gray-900 border border-gray-200 rounded-lg px-3 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                   required>
                            @error('title')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-4">
                            <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">Slug</label>
                            <input type="text" name="slug" id="slug" value="{{ old('slug', $documentation->slug) }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                   required>
                            @error('slug')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Content</label>
                            <div id="editor" class="min-h-[500px] rounded-lg bg-white"></div>
                            <textarea name="content" id="contentInput" class="hidden">{{ old('content', $documentation->content) }}</textarea>
                            @error('content')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="w-full lg:w-80 flex-shrink-0">
                        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 sticky top-6">
                            <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Document Settings</h3>

                            <div class="mb-4">
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                <select name="status" id="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <option value="draft" {{ old('status', $documentation->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ old('status', $documentation->status) === 'published' ? 'selected' : '' }}>Published</option>
                                </select>
                                @error('status')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-3">
                                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-3 rounded-lg text-sm font-medium transition-colors">Update Documentation</button>
                                <a href="{{ route('admin.documentations.show', $documentation) }}" class="w-full inline-flex items-center justify-center border border-gray-200 text-gray-700 hover:bg-gray-50 px-4 py-3 rounded-lg text-sm font-medium transition-colors">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
    <style>
        .ql-editor { min-height: 500px; font-size: 15px; line-height: 1.7; }
        .ql-toolbar { border-radius: 0.75rem 0.75rem 0 0; border-color: #e5e7eb !important; }
        .ql-container { border-radius: 0 0 0.75rem 0.75rem; border-color: #e5e7eb !important; font-family: inherit; }
        .ql-editor.ql-blank::before { color: #9ca3af; font-style: normal; }
    </style>

    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
    <script>
        var quill = new Quill('#editor', {
            theme: 'snow',
            placeholder: 'Write your documentation here...',
            modules: {
                toolbar: [
                    [{ header: [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    ['blockquote', 'code-block'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['link', 'image'],
                    ['clean']
                ]
            }
        });

        quill.root.innerHTML = {!! json_encode(old('content', $documentation->content)) !!};

        document.getElementById('adminDocForm').addEventListener('submit', function(event) {
            var content = quill.root.innerHTML;
            document.getElementById('contentInput').value = content;
        });
    </script>
</x-app-layout>