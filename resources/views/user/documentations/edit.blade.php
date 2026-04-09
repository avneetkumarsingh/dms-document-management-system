<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <a href="{{ route('user.documentations.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center gap-1">
                    ← Back to Documentation
                </a>
                <h1 class="text-2xl font-bold text-gray-900 mt-3">Edit Documentation</h1>
            </div>
        </div>
    </x-slot>

    <x-breadcrumb :items="[
        'My Documentation' => route('user.documentations.index'),
        'Edit Document' => ''
    ]" />

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('user.documentations.update', $documentation->id) }}" method="POST" id="docForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" id="statusInput" value="{{ old('status', $documentation->status) }}">

                <div class="flex flex-col lg:flex-row gap-6">
                    <div class="flex-1">
                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-4">
                            <input type="text" name="title" id="titleInput" placeholder="Documentation Title..." value="{{ old('title', $documentation->title) }}" class="w-full text-2xl font-bold text-gray-900 border-0 border-b-2 border-gray-200 pb-3 mb-2 focus:outline-none focus:border-indigo-500 bg-transparent placeholder-gray-300" />
                            @error('title')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
                            <div id="editor" class="min-h-[500px] p-4"></div>
                            <textarea name="content" id="contentInput" class="hidden">{{ old('content', $documentation->content) }}</textarea>
                        </div>
                        @error('content')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="w-full lg:w-80 flex-shrink-0">
                        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 sticky top-6">
                            <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Document Settings</h3>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Project <span class="text-red-500">*</span></label>
                                <select name="project_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <option value="">Select a project...</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" {{ old('project_id', $documentation->project_id) == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                                    @endforeach
                                </select>
                                @error('project_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Version</label>
                                <input type="text" name="version" value="{{ old('version', $documentation->version) }}" placeholder="1.0" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                            </div>

                            <div x-data="{ status: '{{ old('status', $documentation->status) }}' }" class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <button type="button" @click="status = 'draft'; document.getElementById('statusInput').value = 'draft'" :class="status === 'draft' ? 'border-indigo-500 bg-indigo-50 text-indigo-700' : 'border-gray-200 text-gray-600'" class="border-2 rounded-lg p-3 text-sm font-medium transition-all text-center">📝 Draft</button>
                                    <button type="button" @click="status = 'published'; document.getElementById('statusInput').value = 'published'" :class="status === 'published' ? 'border-green-500 bg-green-50 text-green-700' : 'border-gray-200 text-gray-600'" class="border-2 rounded-lg p-3 text-sm font-medium transition-all text-center">✅ Published</button>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <button type="submit" id="saveDraft" onclick="document.getElementById('statusInput').value='draft'" class="w-full border border-indigo-600 text-indigo-600 hover:bg-indigo-50 px-4 py-2 rounded-lg text-sm font-medium transition-colors">Save as Draft</button>
                                <button type="submit" id="publishBtn" onclick="document.getElementById('statusInput').value='published'" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">Update & Publish</button>
                            </div>

                            <p class="text-xs text-gray-400 mt-3 text-center">Draft: Only you can see this<br>Published: Visible in project docs</p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('styles')
        <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
        <style>
            .ql-editor { min-height: 500px; font-size: 15px; line-height: 1.7; }
            .ql-toolbar { border-radius: 0.75rem 0.75rem 0 0; border-color: #e5e7eb !important; }
            .ql-container { border-radius: 0 0 0.75rem 0.75rem; border-color: #e5e7eb !important; font-family: inherit; }
            .ql-editor.ql-blank::before { color: #9ca3af; font-style: normal; }
        </style>
    @endpush

    @push('scripts')
        <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
        <script>
            var quill = new Quill('#editor', {
                theme: 'snow',
                placeholder: 'Write your documentation here...',
                modules: {
                    toolbar: {
                        container: [
                            [{ 'header': [1, 2, 3, false] }],
                            ['bold', 'italic', 'underline', 'strike'],
                            ['blockquote', 'code-block'],
                            [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                            ['link', 'image'],
                            ['clean']
                        ],
                        handlers: {
                            image: imageUploadHandler
                        }
                    }
                }
            });

            quill.root.innerHTML = {!! json_encode(old('content', $documentation->content)) !!};

            document.getElementById('docForm').addEventListener('submit', function(e) {
                var content = quill.root.innerHTML;
                if (content === '<p><br></p>' || content.trim() === '') {
                    e.preventDefault();
                    alert('Please add some content to your documentation.');
                    return;
                }
                document.getElementById('contentInput').value = content;
            });

            function imageUploadHandler() {
                var input = document.createElement('input');
                input.setAttribute('type', 'file');
                input.setAttribute('accept', 'image/*');
                input.click();

                input.onchange = function() {
                    var file = input.files[0];
                    if (!file) return;

                    var formData = new FormData();
                    formData.append('image', file);
                    formData.append('_token', '{{ csrf_token() }}');

                    fetch('{{ route('user.documentations.uploadImage') }}', {
                        method: 'POST',
                        body: formData
                    })
                    .then(function(response) { return response.json(); })
                    .then(function(data) {
                        if (data.success) {
                            var range = quill.getSelection(true);
                            quill.insertEmbed(range.index, 'image', data.url);
                        }
                    })
                    .catch(function(error) {
                        console.error('Image upload failed:', error);
                    });
                };
            }
        </script>
    @endpush
</x-app-layout>
