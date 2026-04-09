<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('user.documentations.index') }}"
                   class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center gap-1">
                    ← My Documentation
                </a>
                <h1 class="text-3xl font-bold text-gray-900 mt-3">{{ $documentation->title }}</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                {{-- LaRecipe view button — only for published docs --}}
                @if($documentation->status === 'published' && $documentation->project)
                    <a href="{{ url('/docs/project-' . $documentation->project->id . '/' . Str::slug($documentation->project->name) . '/' . Str::slug($documentation->title) . '/introduction') }}"
                       target="_blank"
                       class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        View in LaRecipe
                    </a>
                @endif
                @if(auth()->user()->role !== 'sales')
                    @if(isset($project))
                        <a href="{{ route('projects.documentations.edit', [$project, $documentation]) }}"
                           class="border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            Edit
                        </a>
                        <form action="{{ route('projects.documentations.destroy', [$project, $documentation]) }}"
                              method="POST"
                              onsubmit="return confirm('Delete this documentation? This cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                Delete
                            </button>
                        </form>
                    @else
                        <a href="{{ route('user.documentations.edit', $documentation->id) }}"
                           class="border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            Edit
                        </a>
                        <form action="{{ route('user.documentations.destroy', $documentation->id) }}"
                              method="POST"
                              onsubmit="return confirm('Delete this documentation? This cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                Delete
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </div>
    </x-slot>

    <x-breadcrumb :items="[
        'My Documentation' => route('user.documentations.index'),
        $documentation->title => ''
    ]" />

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Meta bar --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-4 flex flex-wrap items-center gap-3">
                <span class="flex items-center gap-2 text-sm text-gray-600">
                    <span class="w-2 h-2 bg-indigo-500 rounded-full"></span>
                    {{ $documentation->project?->name ?? 'No Project' }}
                </span>
                <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs font-medium">
                    v{{ $documentation->version }}
                </span>
                <span class="px-2 py-1 rounded-full text-xs font-medium capitalize
                    {{ $documentation->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                    {{ $documentation->status }}
                </span>
                <span class="text-xs text-gray-400 ml-auto">
                    Created {{ $documentation->created_at->diffForHumans() }} · Updated {{ $documentation->updated_at->diffForHumans() }}
                </span>
            </div>

            {{-- Published: show admin-style rendered markdown --}}
            @if($documentation->status === 'published')
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                    <div class="doc-content prose lg:prose-lg max-w-none">
                        {!! Str::markdown($documentation->content) !!}
                    </div>
                </div>

            {{-- Draft: show simple preview with notice --}}
            @else
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-4 flex items-center gap-3">
                    <svg class="w-5 h-5 text-yellow-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-sm text-yellow-700">
                        This documentation is a <strong>draft</strong>. Publish it to view it in LaRecipe format.
                    </p>
                    <a href="{{ route('user.documentations.edit', $documentation->id) }}"
                       class="ml-auto text-xs bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1.5 rounded-lg font-medium transition-colors flex-shrink-0">
                        Edit & Publish
                    </a>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                    <div class="doc-content text-gray-700">
                        {!! $documentation->content !!}
                    </div>
                </div>
            @endif

            @if(auth()->user()->role !== 'sales' && auth()->user()->role !== 'developer')
            {{-- COMMENTS SECTION -- Always show for user's own documentation --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mt-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Change Requests</h3>

                @if($documentation->comments && $documentation->comments->count() > 0)
                    <div class="space-y-4 mb-6">
                        @foreach($documentation->comments->sortByDesc('created_at') as $comment)
                            <div class="bg-gray-50 rounded-lg p-4 border border-gray-100">
                                <div class="flex items-start justify-between mb-2">
                                    <div>
                                        <span class="font-semibold text-gray-900">{{ $comment->user->name }}</span>
                                        <span class="text-xs text-gray-500 ml-2">
                                            {{ $comment->user->role ? '(' . ucfirst($comment->user->role) . ')' : '' }}
                                        </span>
                                    </div>
                                    <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-gray-700">{{ $comment->comment }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <p class="text-gray-500">No change requests yet</p>
                    </div>
                @endif

                {{-- Comment form for project documentation --}}
                @if(isset($project))
                    <form method="POST" action="{{ route('projects.documentations.comments.store', [$project, $documentation]) }}">
                        @csrf

                        <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">Add a comment</label>
                        <textarea id="comment" name="comment" rows="4"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            placeholder="Describe the change you need...">{{ old('comment') }}</textarea>
                        @error('comment')
                            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror

                        <div class="mt-4 text-right">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition-colors">
                                Send Comment
                            </button>
                        </div>
                    </form>
                @endif
            </div>
            @endif

        </div>
    </div>

</x-app-layout>