<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-semibold text-gray-900">My Documentation</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $totalCount }} total documents</p>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="document.getElementById('userImportModal').classList.remove('hidden')"
                        class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    Import README
                </button>
                <a href="{{ route('user.documentations.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    + New Documentation
                </a>
            </div>
        </div>
    </x-slot>

    <x-breadcrumb :items="['My Documentation' => '']" />

    {{-- Success message --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-50 border border-green-200 rounded-lg px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-50 border border-red-200 rounded-lg px-4 py-3">
                @foreach($errors->all() as $error)
                    <p class="text-sm text-red-600">{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div x-data="{ activeTab: 'all', search: '' }"
                 class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 px-6 py-4 border-b border-gray-100">
                    <div class="flex flex-wrap gap-2">
                        <button @click="activeTab = 'all'" :class="activeTab === 'all' ? 'bg-indigo-50 text-indigo-700 border-indigo-300' : 'bg-white text-gray-500 border-transparent'" class="border px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            All <span class="ml-1 bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full text-xs">{{ $totalCount }}</span>
                        </button>
                        <button @click="activeTab = 'published'" :class="activeTab === 'published' ? 'bg-indigo-50 text-indigo-700 border-indigo-300' : 'bg-white text-gray-500 border-transparent'" class="border px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            Published <span class="ml-1 bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs">{{ $publishedCount }}</span>
                        </button>
                        <button @click="activeTab = 'draft'" :class="activeTab === 'draft' ? 'bg-indigo-50 text-indigo-700 border-indigo-300' : 'bg-white text-gray-500 border-transparent'" class="border px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            Draft <span class="ml-1 bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full text-xs">{{ $draftCount }}</span>
                        </button>
                    </div>
                    <div class="w-full lg:w-96">
                        <input type="text" x-model="search" placeholder="Search documentation..."
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Project</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Version</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Updated</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($documentations as $doc)
                                <tr class="hover:bg-gray-50 transition-colors"
                                    x-show="
                                        (activeTab === 'all' || activeTab === '{{ $doc->status }}') &&
                                        (search === '' || '{{ strtolower($doc->title) }}'.includes(search.toLowerCase()) || '{{ strtolower($doc->project->name ?? '') }}'.includes(search.toLowerCase()))
                                    ">
                                    <td class="px-6 py-4">
                                        <a href="{{ route('user.documentations.show', $doc) }}" class="font-medium text-gray-900 hover:text-indigo-600">{{ $doc->title }}</a>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $doc->project->name ?? '—' }}</td>
                                    <td class="px-6 py-4">
                                        <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-full text-xs font-medium">v{{ $doc->version ?? '1.0' }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($doc->status === 'published')
                                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">Published</span>
                                        @else
                                            <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs font-medium">Draft</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $doc->updated_at->diffForHumans() }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('user.documentations.show', $doc) }}" class="text-gray-400 hover:text-indigo-600" title="View">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                            </a>
                                            <a href="{{ route('user.documentations.edit', $doc) }}" class="text-gray-400 hover:text-indigo-600" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                            </a>
                                            <form action="{{ route('user.documentations.destroy', $doc) }}" method="POST" class="inline" onsubmit="return confirm('Delete this documentation?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-gray-400 hover:text-red-600" title="Delete">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                        <h3 class="mt-2 text-sm font-medium text-gray-900">No documentation yet</h3>
                                        <p class="mt-1 text-sm text-gray-500">Start by creating your first document.</p>
                                        <a href="{{ route('user.documentations.create') }}" class="mt-4 inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">Create Documentation</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($documentations->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $documentations->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ===== USER IMPORT README MODAL ===== --}}
    {{-- Auto-reopen modal if there were validation errors --}}
    @if($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.getElementById('userImportModal').classList.remove('hidden');
            });
        </script>
    @endif

    <div id="userImportModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4">

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-indigo-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Import README</h3>
                        <p class="text-xs text-gray-500">Upload a .md file to auto-create documentation</p>
                    </div>
                </div>
                <button onclick="document.getElementById('userImportModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('user.documentations.importReadme') }}" method="POST" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
                @csrf

                {{-- Show errors inside modal --}}
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-lg px-4 py-3">
                        @foreach($errors->all() as $error)
                            <p class="text-sm text-red-600">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                {{-- File Upload --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">README File <span class="text-red-500">*</span></label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-indigo-400 transition-colors cursor-pointer" onclick="document.getElementById('userReadmeFile').click()">
                        <svg class="mx-auto w-8 h-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <p class="text-sm text-gray-500" id="userFileLabel">Click to select README.md or drag & drop</p>
                        <p class="text-xs text-gray-400 mt-1">.md or .txt — max 5MB</p>
                        <input type="file" id="userReadmeFile" name="readme" accept=".md,.txt" class="hidden"
                               onchange="document.getElementById('userFileLabel').textContent = this.files[0]?.name || 'Click to select README.md'">
                    </div>
                </div>

                {{-- Project --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Project <span class="text-red-500">*</span></label>
                    <select name="project_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Select a project...</option>
                        @foreach(auth()->user()->projects()->where('projects.status','active')->get() as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Version</label>
                        <input type="text" name="version" placeholder="Auto-detect" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"/>
                        <p class="text-xs text-gray-400 mt-1">Leave blank to auto-detect</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>
                </div>

                <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-3 text-xs text-indigo-700">
                    <strong>Auto-detected from README:</strong> Title (from first # heading), Version (e.g. v1.2.0 in content)
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('userImportModal').classList.add('hidden')"
                            class="border border-gray-300 text-gray-700 hover:bg-gray-50 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        Cancel
                    </button>
                    <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        Import README
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-app-layout>