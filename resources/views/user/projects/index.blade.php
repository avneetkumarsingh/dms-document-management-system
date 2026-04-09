<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-gray-900">
                    {{ __('My Projects') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">Projects assigned to you</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <a href="{{ route('user.projects.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    New Project
                </a>
            </div>
        </div>
    </x-slot>

    <x-breadcrumb :items="['My Projects' => '']" />

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Wrap EVERYTHING in one x-data so x-show works on cards --}}
            <div x-data="{ activeFilter: 'all' }">

                <!-- Filter Tabs -->
                <div class="mb-6">
                    <div class="border-b border-gray-200">
                        <nav class="-mb-px flex space-x-8">
                            <a @click="activeFilter = 'all'"
                               :class="activeFilter === 'all' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                               class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm cursor-pointer">
                                All
                                <span class="ml-1 bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full text-xs">{{ $projects->count() }}</span>
                            </a>
                            <a @click="activeFilter = 'active'"
                               :class="activeFilter === 'active' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                               class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm cursor-pointer">
                                Active
                                <span class="ml-1 bg-green-100 text-green-600 px-2 py-0.5 rounded-full text-xs">{{ $projects->where('status', 'active')->count() }}</span>
                            </a>
                            <a @click="activeFilter = 'completed'"
                               :class="activeFilter === 'completed' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                               class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm cursor-pointer">
                                Completed
                                <span class="ml-1 bg-indigo-100 text-indigo-600 px-2 py-0.5 rounded-full text-xs">{{ $projects->where('status', 'completed')->count() }}</span>
                            </a>
                            <a @click="activeFilter = 'on_hold'"
                               :class="activeFilter === 'on_hold' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                               class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm cursor-pointer">
                                On Hold
                                <span class="ml-1 bg-yellow-100 text-yellow-600 px-2 py-0.5 rounded-full text-xs">{{ $projects->where('status', 'on_hold')->count() }}</span>
                            </a>
                        </nav>
                    </div>
                </div>

                <!-- Projects Grid -->
                @if($projects->count() === 0)
                    <div class="text-center py-16">
                        <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                        <h3 class="mt-4 text-lg font-semibold text-gray-900">No projects assigned</h3>
                        <p class="mt-2 text-gray-600 mb-6">You haven't been assigned to any projects yet.</p>
                        <a href="{{ route('user.projects.create') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Create Your First Project
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($projects as $project)
                            <div x-show="activeFilter === 'all' || activeFilter === '{{ $project->status }}'"
                                 x-transition
                                 class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-all duration-200">
                                <div class="flex justify-between items-start mb-4">
                                    @if($project->status === 'active')
                                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">Active</span>
                                    @elseif($project->status === 'completed')
                                        <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full text-xs font-medium">Completed</span>
                                    @else
                                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs font-medium">On Hold</span>
                                    @endif
                                </div>

                                <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $project->name }}</h3>
                                <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ Str::limit($project->description ?? 'No description', 100) }}</p>

                                <div class="text-sm text-gray-500 mb-4">
                                    📅 {{ $project->start_date ? $project->start_date->format('M j') : '—' }} → {{ $project->end_date ? $project->end_date->format('M j, Y') : '—' }}
                                </div>

                                <div class="space-y-1 mb-4">
                                    <div class="text-sm text-gray-600">
                                        ⏱ {{ $project->timeLogs->sum('hours_spent') ?? 0 }} hrs logged
                                    </div>
                                    <div class="text-sm text-gray-600">
                                        📄 {{ $project->documentations->count() ?? 0 }} docs created
                                    </div>
                                </div>

                                <a href="{{ route('user.projects.show', $project) }}"
                                   class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors text-center block">
                                    View Project Details
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <!-- Filter-specific empty states -->
                    <div x-show="activeFilter === 'active' && {{ $projects->where('status', 'active')->count() }} === 0" class="text-center py-16">
                        <p class="text-gray-500 text-sm">No active projects.</p>
                    </div>
                    <div x-show="activeFilter === 'completed' && {{ $projects->where('status', 'completed')->count() }} === 0" class="text-center py-16">
                        <p class="text-gray-500 text-sm">No completed projects.</p>
                    </div>
                    <div x-show="activeFilter === 'on_hold' && {{ $projects->where('status', 'on_hold')->count() }} === 0" class="text-center py-16">
                        <p class="text-gray-500 text-sm">No projects on hold.</p>
                    </div>
                @endif

            </div>{{-- end x-data --}}
        </div>
    </div>
</x-app-layout>