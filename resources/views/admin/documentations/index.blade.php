<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-semibold text-gray-900">All Documentation</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $totalCount }} total documents across all projects</p>
            </div>
            {{-- Action Buttons --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.documentations.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Create Documentation
                </a>
                <button onclick="document.getElementById('adminImportModal').classList.remove('hidden')"
                        class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    Import README
                </button>
            </div>
        </div>
    </x-slot>

    <x-breadcrumb :items="['Documentation' => '']" />

    <div class="py-8" x-data="{ groupView: false, search: '' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 flex-1">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 border-l-4 border-indigo-500">
                        <p class="text-sm text-gray-500">Total Documents</p>
                        <p class="mt-3 text-3xl font-bold text-gray-900">{{ $totalCount }}</p>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 border-l-4 border-green-500">
                        <p class="text-sm text-gray-500">Published</p>
                        <p class="mt-3 text-3xl font-bold text-gray-900">{{ $publishedCount }}</p>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 border-l-4 border-gray-500">
                        <p class="text-sm text-gray-500">Drafts</p>
                        <p class="mt-3 text-3xl font-bold text-gray-900">{{ $draftCount }}</p>
                    </div>
                </div>
                <div class="w-full lg:w-96">
                    <input type="text" x-model="search" placeholder="Search documentation..." class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <button @click="groupView = false" :class="groupView ? 'border-gray-200 text-gray-600' : 'border-indigo-600 text-indigo-700'" class="border rounded-lg px-4 py-2 text-sm font-medium transition-colors">List View</button>
                        <button @click="groupView = true" :class="groupView ? 'border-indigo-600 text-indigo-700' : 'border-gray-200 text-gray-600'" class="border rounded-lg px-4 py-2 text-sm font-medium transition-colors">Group by Project</button>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-gray-500">Showing {{ $documentations->count() }} of {{ $totalCount }} documents</span>
                    </div>
                </div>

                <div x-show="!groupView" class="px-6 py-4">
                    <div class="overflow-x-auto rounded-xl">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Project</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created By</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Version</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($documentations as $doc)
                                    <tr x-show="!search || $el.dataset.search.includes(search.toLowerCase())" data-search="{{ strtolower($doc->title . ' ' . ($doc->project?->name ?? '') . ' ' . ($doc->creator?->name ?? '') . ' ' . $doc->status) }}" class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 align-top">
                                            <a href="{{ route('admin.documentations.show', $doc) }}" class="font-semibold text-gray-900 hover:text-indigo-600">{{ $doc->title }}</a>
                                            <p class="text-xs text-gray-400 mt-1">{{ $doc->project?->name ?? 'Unassigned Project' }}</p>
                                        </td>
                                        <td class="px-6 py-4 align-top text-sm text-gray-600">{{ $doc->project?->name ?? 'Unassigned Project' }}</td>
                                        <td class="px-6 py-4 align-top text-sm text-gray-600">
                                            <div class="inline-flex items-center gap-2">
                                                <span class="inline-flex h-8 w-8 overflow-hidden rounded-full bg-indigo-100">
                                                    @if($doc->creator?->profile_picture)
                                                        <img src="{{ asset('storage/' . $doc->creator->profile_picture) }}" alt="{{ $doc->creator->name }}" class="h-8 w-8 object-cover">
                                                    @else
                                                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-xs font-semibold">{{ strtoupper(substr($doc->creator?->name ?? 'NA', 0, 2)) }}</span>
                                                    @endif
                                                </span>
                                                <span>{{ $doc->creator?->name ?? 'Unknown' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 align-top">
                                            <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-full text-xs font-medium">v{{ $doc->version }}</span>
                                        </td>
                                        <td class="px-6 py-4 align-top">
                                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $doc->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $doc->status }}</span>
                                        </td>
                                        <td class="px-6 py-4 align-top text-sm text-gray-500">{{ $doc->created_at->format('M j, Y') }}</td>
                                        <td class="px-6 py-4 align-top">
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('admin.documentations.show', $doc) }}" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-indigo-50 text-gray-400 hover:text-indigo-600 transition-colors" title="View">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                                </a>
                                                <a href="{{ route('admin.documentations.edit', $doc) }}" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-blue-50 text-gray-400 hover:text-blue-600 transition-colors" title="Edit">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                                </a>
                                                <button onclick="confirmDelete({{ $doc->id }}, '{{ addslashes($doc->title) }}', '{{ route('admin.documentations.destroy', $doc) }}')" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-red-50 text-gray-400 hover:text-red-600 transition-colors" title="Delete">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div x-show="groupView" class="px-6 py-4">
                    @foreach($byProject as $projectGroup)
                        @php $project = $projectGroup->first()->project; @endphp
                        <div class="mb-8">
                            <div class="flex items-center justify-between mb-2 border-b border-gray-100 pb-2">
                                <div>
                                    <h3 class="text-lg font-semibold text-indigo-700">{{ $project?->name ?? 'Unassigned Project' }}</h3>
                                    <p class="text-sm text-gray-500">{{ $projectGroup->count() }} documents</p>
                                </div>
                            </div>
                            <div class="overflow-x-auto rounded-xl">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created By</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Version</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created Date</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($projectGroup as $doc)
                                            <tr x-show="!search || $el.dataset.search.includes(search.toLowerCase())" data-search="{{ strtolower($doc->title . ' ' . ($doc->creator?->name ?? '') . ' ' . $doc->status) }}" class="hover:bg-gray-50 transition-colors">
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <a href="{{ route('admin.documentations.show', $doc) }}" class="font-semibold text-gray-900 hover:text-indigo-600">{{ $doc->title }}</a>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $doc->creator?->name ?? 'Unknown' }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-full text-xs font-medium">v{{ $doc->version }}</span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $doc->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $doc->status }}</span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $doc->created_at->format('M j, Y') }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                    <div class="flex items-center gap-2">
                                                        <a href="{{ route('admin.documentations.show', $doc) }}" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-indigo-50 text-gray-400 hover:text-indigo-600 transition-colors" title="View">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                                        </a>
                                                        <button onclick="confirmDelete({{ $doc->id }}, '{{ addslashes($doc->title) }}', '{{ route('admin.documentations.destroy', $doc) }}')" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-red-50 text-gray-400 hover:text-red-600 transition-colors" title="Delete">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $documentations->links() }}
                </div>
            </div>

            <x-confirm-modal />
        </div>
    </div>

    {{-- ===== ADMIN IMPORT README MODAL ===== --}}
    <div id="adminImportModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4">

            {{-- Modal Header --}}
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
                <button onclick="document.getElementById('adminImportModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Modal Body --}}
            <form action="{{ route('admin.documentations.importReadme') }}" method="POST" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
                @csrf

                {{-- File Upload --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">README File <span class="text-red-500">*</span></label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-indigo-400 transition-colors cursor-pointer" onclick="document.getElementById('adminReadmeFile').click()">
                        <svg class="mx-auto w-8 h-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <p class="text-sm text-gray-500" id="adminFileLabel">Click to select README.md or drag & drop</p>
                        <p class="text-xs text-gray-400 mt-1">.md or .txt — max 5MB</p>
                        <input type="file" id="adminReadmeFile" name="readme" accept=".md,.txt" class="hidden"
                               onchange="document.getElementById('adminFileLabel').textContent = this.files[0]?.name || 'Click to select README.md'">
                    </div>
                </div>

                {{-- Project --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Project <span class="text-red-500">*</span></label>
                    <select name="project_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Select a project...</option>
                        @foreach(\App\Models\Project::orderBy('name')->get() as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Assign To User --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Assign To <span class="text-red-500">*</span></label>
                    <select name="created_by" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Select a user...</option>
                        @foreach(\App\Models\User::where('role','!=','admin')->orderBy('name')->get() as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    {{-- Version --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Version</label>
                        <input type="text" name="version" placeholder="Auto-detect" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"/>
                        <p class="text-xs text-gray-400 mt-1">Leave blank to auto-detect</p>
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>
                </div>

                {{-- Info box --}}
                <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-3 text-xs text-indigo-700">
                    <strong>Auto-detected from README:</strong> Title (from first # heading), Version (e.g. v1.2.0 in content)
                </div>

                {{-- Buttons --}}
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('adminImportModal').classList.add('hidden')"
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

    @push('scripts')
        <script>
            function confirmDelete(id, title, action) {
                window.dispatchEvent(new CustomEvent('open-confirm-modal', {
                    detail: {
                        title: `Delete "${title}"?`,
                        message: `Delete '${title}'? This cannot be undone.`,
                        action: action
                    }
                }));
            }
        </script>
    @endpush
</x-app-layout>