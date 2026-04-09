<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Welcome Banner --}}
            <div class="rounded-xl bg-indigo-600 px-6 py-5 flex items-center justify-between">
                <div>
                    <h2 class="text-white text-xl font-semibold">
                        Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }},
                        {{ Auth::user()->name }}! 👋
                    </h2>
                    <p class="text-indigo-200 text-sm mt-1">Here's what's happening with your projects today.</p>
                </div>
                <div class="text-right hidden sm:block">
                    <p class="text-white text-sm font-medium">{{ now()->format('l, F j, Y') }}</p>
                    <p class="text-indigo-300 text-xs mt-1">No time logged today yet</p>
                </div>
            </div>

            {{-- Stats Cards --}}
            @if(Auth::user()->role === 'admin')
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-xl border-l-4 border-indigo-500 p-5 shadow-sm flex items-center gap-4">
                        <div class="text-indigo-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 17v-2a4 4 0 00-4-4H3m18 6v-2a4 4 0 00-4-4h-2M9 7a4 4 0 118 0 4 4 0 01-8 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Active Projects</p>
                            <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Project::count() }}</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl border-l-4 border-blue-400 p-5 shadow-sm flex items-center gap-4">
                        <div class="text-blue-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 7h18M3 12h18M3 17h18"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Total Projects</p>
                            <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Project::count() }}</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl border-l-4 border-green-500 p-5 shadow-sm flex items-center gap-4">
                        <div class="text-green-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12h6m-3-3v6M4 6h16M4 18h16"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">My Documentations</p>
                            <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Documentation::count() }}</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl border-l-4 border-purple-400 p-5 shadow-sm flex items-center gap-4">
                        <div class="text-purple-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m4-4a4 4 0 100-8 4 4 0 000 8z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Total Users</p>
                            <p class="text-2xl font-bold text-gray-800">{{ \App\Models\User::count() }}</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-white rounded-xl border-l-4 border-indigo-500 p-5 shadow-sm flex items-center gap-4">
                        <div class="text-indigo-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 17v-2a4 4 0 00-4-4H3"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Active Projects</p>
                            <p class="text-2xl font-bold text-gray-800">{{ Auth::user()->projects->where('status', 'active')->count() }}</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl border-l-4 border-blue-400 p-5 shadow-sm flex items-center gap-4">
                        <div class="text-blue-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 7h18M3 12h18"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Total Projects</p>
                            <p class="text-2xl font-bold text-gray-800">{{ Auth::user()->projects->count() }}</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl border-l-4 border-green-500 p-5 shadow-sm flex items-center gap-4">
                        <div class="text-green-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12h6m-3-3v6"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">My Documentations</p>
                            <p class="text-2xl font-bold text-gray-800">
                                {{ Auth::user()->projects->sum(fn($p) => $p->documentations->count()) }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- My Active Projects --}}
            <div class="bg-white rounded-xl shadow-sm">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">My Active Projects</h3>
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.projects.index') : route('user.projects.index') }}" class="text-indigo-600 text-sm hover:underline">View All →</a>
                </div>
                <div class="p-6">
                    @php
                        $activeProjects = Auth::user()->role === 'admin'
                            ? \App\Models\Project::with('documentations','users')->latest()->take(6)->get()
                            : Auth::user()->projects()->with('documentations')->take(6)->get();
                    @endphp
                    @if($activeProjects->count())
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($activeProjects as $project)
                                <a href="{{ Auth::user()->role === 'admin' ? route('admin.projects.show', $project) : route('user.projects.show', $project) }}"
                                   class="block border border-gray-100 rounded-lg p-4 hover:shadow-md transition-shadow">
                                    <h4 class="font-medium text-indigo-600 truncate">{{ $project->name }}</h4>
                                    <p class="text-sm text-gray-500 mt-1">{{ Str::limit($project->description, 60) }}</p>
                                    <p class="text-xs text-gray-400 mt-2">
                                        {{ $project->documentations->count() }} docs
                                        @if(Auth::user()->role === 'admin') • {{ $project->users->count() }} users @endif
                                    </p>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-10">
                            <svg class="w-10 h-10 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-3-3v6M4 6h16v14H4z"/>
                            </svg>
                            <p class="text-gray-500 text-sm">No active projects</p>
                            <p class="text-gray-400 text-xs mt-1">You haven't been assigned to any projects yet. Please contact your administrator.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Recent Documentation --}}
            <div class="bg-white rounded-xl shadow-sm">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">Recent Documentation</h3>
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.documentations.index') : route('user.documentations.index') }}" class="text-indigo-600 text-sm hover:underline">View All →</a>
                </div>
                <div class="p-6">
                    @php
                        $recentDocs = Auth::user()->role === 'admin'
                            ? \App\Models\Documentation::with('project')->latest()->take(5)->get()
                            : \App\Models\Documentation::whereHas('project.users', fn($q) => $q->where('user_id', Auth::id()))
                                ->with('project')->latest()->take(5)->get();
                    @endphp
                    @if($recentDocs->count())
                        <div class="divide-y divide-gray-50">
                            @foreach($recentDocs as $doc)
                                <div class="py-3 flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">{{ $doc->title }}</p>
                                        <p class="text-xs text-gray-400">{{ $doc->project->name ?? '—' }} · {{ $doc->created_at->diffForHumans() }}</p>
                                    </div>
                                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.documentations.show', $doc) : route('user.documentations.show', $doc) }}"
                                       class="text-xs text-indigo-500 hover:underline shrink-0 ml-4">View</a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-10">
                            <svg class="w-10 h-10 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-3-3v6M4 6h16v14H4z"/>
                            </svg>
                            <p class="text-gray-500 text-sm">No documentation yet</p>
                            <p class="text-gray-400 text-xs mt-1">Start documenting your projects</p>
                            <a href="{{ Auth::user()->role === 'admin' ? route('admin.documentations.create') : route('user.documentations.create') }}"
                               class="inline-block mt-3 bg-indigo-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-indigo-700">
                                New Documentation
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Admin Quick Actions --}}
            @if(Auth::user()->role === 'admin')
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Quick Actions</h3>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.projects.create') }}"
                           class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                            + New Project
                        </a>
                        <a href="{{ route('admin.projects.index') }}"
                           class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg transition">
                            Manage Projects
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>