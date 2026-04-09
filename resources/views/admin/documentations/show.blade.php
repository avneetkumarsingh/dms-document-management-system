<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('admin.documentations.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center gap-1">
                    ← All Documentations
                </a>
                <h1 class="text-3xl font-bold text-gray-900 mt-3">{{ $documentation->title }}</h1>
            </div>

            <div class="flex items-center gap-3">
                {{-- 🔥 View Documentation --}}
                @if($documentation->status === 'published' && $documentation->project)
                    <a href="{{ route('larecipe.show', ['version' => 'project-' . $documentation->project->id, 'page' => \Illuminate\Support\Str::slug($documentation->project->name) . '/' . \Illuminate\Support\Str::slug($documentation->title) . '/introduction']) }}"
                       target="_blank"
                       class="inline-flex items-center justify-center rounded-full bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 text-sm font-semibold transition-colors">
                        View Documentation
                    </a>
                @endif

                <a href="{{ route('admin.documentations.edit', $documentation) }}"
                   class="border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    Edit
                </a>

                {{-- DELETE --}}
                <form action="{{ route('admin.documentations.destroy', $documentation) }}" method="POST" onsubmit="return confirm('Delete this documentation? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <x-breadcrumb :items="[
        'Documentation' => route('admin.documentations.index'),
        $documentation->title => ''
    ]" />

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">

                {{-- HEADER INFO --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 pb-6 border-b border-gray-100">
                    <div class="space-y-2">
                        <div class="inline-flex items-center gap-2 text-sm text-gray-600">
                            <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                            {{ $documentation->project?->name ?? 'No Project' }}
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-full text-xs font-medium">
                                v{{ $documentation->version }}
                            </span>

                            <span class="px-2 py-1 rounded-full text-xs font-medium 
                                {{ $documentation->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($documentation->status) }}
                            </span>
                        </div>

                        <div class="text-sm text-gray-500">
                            Created by 
                            <span class="font-medium text-gray-900">
                                {{ $documentation->creator?->name }}
                            </span>
                        </div>
                    </div>

                    <div class="text-sm text-gray-500 text-right">
                        <div>Created {{ $documentation->created_at->format('M j, Y') }}</div>
                        <div>Updated {{ $documentation->updated_at->diffForHumans() }}</div>
                    </div>
                </div>

                {{-- MAIN CONTENT --}}
                <div class="doc-content prose lg:prose-lg max-w-none">
                    {!! \Illuminate\Support\Str::markdown($documentation->content) !!}
                </div>

            </div>
        </div>
    </div>

    {{-- STYLING --}}
    @push('styles')
        <style>
            .prose h1 { font-size: 2rem; font-weight: 700; margin-bottom: 1rem; }
            .prose h2 { font-size: 1.5rem; font-weight: 600; margin-top: 1.5rem; margin-bottom: 0.75rem; }
            .prose h3 { font-size: 1.25rem; font-weight: 600; margin-top: 1rem; margin-bottom: 0.5rem; }
            .prose p { margin-bottom: 1rem; line-height: 1.75; }
            .prose ul { padding-left: 1.5rem; margin-bottom: 1rem; }
            .prose li { margin-bottom: 0.25rem; }
            .prose code { background: #f3f4f6; padding: 2px 6px; border-radius: 4px; }
            .prose pre { background: #1f2937; color: white; padding: 1rem; border-radius: 8px; overflow-x: auto; }
        </style>
    @endpush

</x-app-layout>