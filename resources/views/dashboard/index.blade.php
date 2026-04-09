<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-gray-900">{{ __('Admin Dashboard') }}</h2>
                <p class="text-gray-500 text-sm mt-1">{{ now()->format('l, F j, Y') }}</p>
            </div>
            <div class="mt-4 sm:mt-0 flex gap-3">
                <a href="{{ route('admin.users.create') }}"
                   class="dash-btn-secondary inline-flex items-center px-4 py-2.5 font-medium rounded-xl transition-all text-sm gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    New User
                </a>
                <a href="{{ route('admin.projects.create') }}"
                   class="dash-btn-primary inline-flex items-center px-4 py-2.5 font-medium rounded-xl transition-all text-sm gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    New Project
                </a>
            </div>
        </div>
    </x-slot>

    <x-breadcrumb :items="['Dashboard' => '']" />

    <div class="dash-wrapper">

        {{-- ── Stat Cards ── --}}
        <div class="dash-grid-4 mb-8">

            <a href="{{ route('admin.projects.index') }}" class="stat-card stat-card--indigo">
                <div class="stat-card__icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"/>
                    </svg>
                </div>
                <div class="stat-card__body">
                    <span class="stat-card__label">Total Projects</span>
                    <span class="stat-card__value">{{ $totalProjects }}</span>
                    <span class="stat-card__sub">View all →</span>
                </div>
                <div class="stat-card__glow"></div>
            </a>

            <a href="{{ route('admin.documentations.index') }}" class="stat-card stat-card--emerald">
                <div class="stat-card__icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="stat-card__body">
                    <span class="stat-card__label">Total Docs</span>
                    <span class="stat-card__value">{{ $totalDocs }}</span>
                    <span class="stat-card__sub">{{ $publishedDocs }} published</span>
                </div>
                <div class="stat-card__glow"></div>
            </a>

            <a href="{{ route('admin.users.index') }}" class="stat-card stat-card--violet">
                <div class="stat-card__icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div class="stat-card__body">
                    <span class="stat-card__label">Total Users</span>
                    <span class="stat-card__value">{{ $totalUsers }}</span>
                    <span class="stat-card__sub">Manage team →</span>
                </div>
                <div class="stat-card__glow"></div>
            </a>

            <a href="{{ route('admin.users.index') }}" class="stat-card stat-card--sky">
                <div class="stat-card__icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="stat-card__body">
                    <span class="stat-card__label">Active Users</span>
                    <span class="stat-card__value">{{ $activeUsers }}</span>
                    <span class="stat-card__sub">Online & active</span>
                </div>
                <div class="stat-card__glow"></div>
            </a>

        </div>

        {{-- ── Quick Actions ── --}}
        <div class="mb-8">
            <h3 class="section-title">Quick Actions</h3>
            <div class="dash-grid-4">

                <a href="{{ route('admin.projects.create') }}" class="quick-action quick-action--indigo">
                    <div class="quick-action__icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    </div>
                    <div>
                        <p class="quick-action__title">Create Project</p>
                        <p class="quick-action__sub">Start a new project</p>
                    </div>
                    <svg class="quick-action__arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                <a href="{{ route('admin.users.create') }}" class="quick-action quick-action--violet">
                    <div class="quick-action__icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    </div>
                    <div>
                        <p class="quick-action__title">Create User</p>
                        <p class="quick-action__sub">Add a team member</p>
                    </div>
                    <svg class="quick-action__arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                <a href="{{ route('admin.users.index') }}" class="quick-action quick-action--sky">
                    <div class="quick-action__icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg>
                    </div>
                    <div>
                        <p class="quick-action__title">Manage Users</p>
                        <p class="quick-action__sub">View all members</p>
                    </div>
                    <svg class="quick-action__arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                <a href="{{ route('admin.documentations.index') }}" class="quick-action quick-action--emerald">
                    <div class="quick-action__icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <p class="quick-action__title">All Docs</p>
                        <p class="quick-action__sub">Browse documentation</p>
                    </div>
                    <svg class="quick-action__arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

            </div>
        </div>

        {{-- ── Recent Projects ── --}}
        <div class="dash-card mb-8">
            <div class="dash-card__header">
                <div>
                    <h3 class="dash-card__title">Recent Projects</h3>
                    <p class="dash-card__sub">Overview of your latest projects</p>
                </div>
                <a href="{{ route('admin.projects.index') }}" class="view-all-btn">View All →</a>
            </div>

            @if($recentProjects->count() > 0)
                <div class="table-wrap">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>Project</th>
                                <th>Assigned Users</th>
                                <th>Status</th>
                                <th>Total Time</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentProjects as $project)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.projects.show', $project) }}"
                                           class="font-semibold text-gray-900 hover:text-indigo-600 transition-colors text-sm">
                                            {{ $project->name }}
                                        </a>
                                        @if($project->description)
                                            <p class="text-xs text-gray-400 mt-0.5 truncate max-w-xs">{{ $project->description }}</p>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="avatar-stack">
                                            @if($project->users->count() > 0)
                                                @foreach($project->users->take(4) as $u)
                                                    <div class="avatar" title="{{ $u->name }}">
                                                        @if($u->profile_picture)
                                                            <img src="{{ asset('storage/' . $u->profile_picture) }}" alt="{{ $u->name }}" class="h-full w-full rounded-full object-cover">
                                                        @else
                                                            {{ strtoupper(substr($u->name, 0, 2)) }}
                                                        @endif
                                                    </div>
                                                @endforeach
                                                @if($project->users->count() > 4)
                                                    <div class="avatar avatar--more">+{{ $project->users->count() - 4 }}</div>
                                                @endif
                                            @else
                                                <span class="text-xs text-gray-400">None assigned</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($project->status === 'active')
                                            <span class="badge badge--green">● Active</span>
                                        @elseif($project->status === 'completed')
                                            <span class="badge badge--indigo">● Completed</span>
                                        @else
                                            <span class="badge badge--yellow">● On Hold</span>
                                        @endif
                                    </td>
                                    <td class="text-sm text-gray-500">
                                        {{ $project->timeLogs->sum('hours_spent') }} hrs
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="{{ route('admin.projects.show', $project) }}" class="action-btn action-btn--view">View</a>
                                            <a href="{{ route('admin.projects.edit', $project) }}" class="action-btn action-btn--edit">Edit</a>
                                            <button onclick="confirmDelete({{ $project->id }})" class="action-btn action-btn--delete">Delete</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state__icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                    </div>
                    <h4>No projects yet</h4>
                    <p>Create your first project to get started.</p>
                    <a href="{{ route('admin.projects.create') }}" class="dash-btn-primary inline-flex items-center gap-2 mt-4 px-5 py-2.5 rounded-xl text-sm font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        Create Project
                    </a>
                </div>
            @endif
        </div>

        {{-- ── Recently Registered Users ── --}}
        <div class="dash-card">
            <div class="dash-card__header">
                <div>
                    <h3 class="dash-card__title">Recently Registered Users</h3>
                    <p class="dash-card__sub">Newest members of your team</p>
                </div>
                <a href="{{ route('admin.users.create') }}" class="dash-btn-secondary inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Add User
                </a>
            </div>

            @if($recentUsers->count() > 0)
                <div class="table-wrap">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Status</th>
                                <th>Projects</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentUsers as $u)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="user-avatar">{{ strtoupper(substr($u->name, 0, 2)) }}</div>
                                            <div>
                                                <div class="text-sm font-semibold text-gray-900">{{ $u->name }}</div>
                                                <div class="text-xs text-gray-400">{{ $u->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($u->status === 'active')
                                            <span class="badge badge--green">● Active</span>
                                        @else
                                            <span class="badge badge--gray">● Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-sm text-gray-600">{{ $u->projects->count() }} project(s)</td>
                                    <td class="text-sm text-gray-400">{{ $u->created_at->diffForHumans() }}</td>
                                    <td>
                                        <a href="{{ route('admin.users.show', $u) }}" class="action-btn action-btn--view">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-100">
                    <a href="{{ route('admin.users.index') }}" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">View all users →</a>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state__icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg>
                    </div>
                    <h4>No users yet</h4>
                    <p>Users appear here when they register or are created by you.</p>
                    <a href="{{ route('admin.users.create') }}" class="dash-btn-secondary inline-flex items-center gap-2 mt-4 px-5 py-2.5 rounded-xl text-sm font-medium">
                        Create First User
                    </a>
                </div>
            @endif
        </div>

    </div>

    {{-- Delete Modal --}}
    <div x-data="{ show: false, projectId: null }"
         x-show="show" x-cloak
         @confirm-delete.window="show = true; projectId = $event.detail"
         class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="show"
             x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="show = false"></div>
        <div x-show="show"
             x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
             class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
            <div class="flex items-start gap-4">
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-red-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Delete Project</h3>
                    <p class="mt-1 text-sm text-gray-500">This action is permanent and cannot be undone.</p>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button @click="show = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">Cancel</button>
                <form method="POST" :action="'/admin/projects/' + projectId" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors">Delete Project</button>
                </form>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .dash-wrapper { max-width:80rem; margin:0 auto; padding:2rem 1.5rem; }
        .dash-grid-4 { display:grid; grid-template-columns:repeat(4,1fr); gap:1.25rem; }
        @media(max-width:1024px){ .dash-grid-4{ grid-template-columns:repeat(2,1fr); } }
        @media(max-width:640px){ .dash-grid-4{ grid-template-columns:1fr; } }

        .dash-btn-primary { background:linear-gradient(135deg,#6366f1,#4f46e5); color:#fff; box-shadow:0 4px 14px rgba(99,102,241,.35); }
        .dash-btn-primary:hover { background:linear-gradient(135deg,#4f46e5,#4338ca); box-shadow:0 6px 20px rgba(99,102,241,.45); transform:translateY(-1px); }
        .dash-btn-secondary { background:#f1f5f9; color:#475569; border:1px solid #e2e8f0; }
        .dash-btn-secondary:hover { background:#e2e8f0; color:#1e293b; }

        .stat-card { position:relative; display:flex; align-items:center; gap:1rem; padding:1.5rem; border-radius:1.25rem; overflow:hidden; text-decoration:none; border:1px solid transparent; transition:all .25s ease; }
        .stat-card:hover { transform:translateY(-3px); box-shadow:0 20px 40px -10px rgba(0,0,0,.15); }
        .stat-card__icon { flex-shrink:0; width:3.25rem; height:3.25rem; border-radius:.875rem; display:flex; align-items:center; justify-content:center; }
        .stat-card__icon svg { width:1.6rem; height:1.6rem; }
        .stat-card__body { display:flex; flex-direction:column; gap:.15rem; }
        .stat-card__label { font-size:.72rem; font-weight:700; letter-spacing:.05em; text-transform:uppercase; opacity:.65; }
        .stat-card__value { font-size:2.25rem; font-weight:800; line-height:1.1; }
        .stat-card__sub { font-size:.75rem; font-weight:500; opacity:.65; margin-top:.15rem; }
        .stat-card__glow { position:absolute; right:-1.5rem; bottom:-1.5rem; width:6rem; height:6rem; border-radius:50%; opacity:.15; pointer-events:none; }

        .stat-card--indigo { background:linear-gradient(135deg,#eef2ff,#e0e7ff); border-color:#c7d2fe; color:#3730a3; }
        .stat-card--indigo .stat-card__icon { background:#c7d2fe; color:#4338ca; }
        .stat-card--indigo .stat-card__glow { background:#6366f1; }
        .stat-card--indigo:hover { box-shadow:0 20px 40px -10px rgba(99,102,241,.3); }

        .stat-card--emerald { background:linear-gradient(135deg,#ecfdf5,#d1fae5); border-color:#a7f3d0; color:#065f46; }
        .stat-card--emerald .stat-card__icon { background:#a7f3d0; color:#059669; }
        .stat-card--emerald .stat-card__glow { background:#10b981; }
        .stat-card--emerald:hover { box-shadow:0 20px 40px -10px rgba(16,185,129,.3); }

        .stat-card--violet { background:linear-gradient(135deg,#f5f3ff,#ede9fe); border-color:#ddd6fe; color:#4c1d95; }
        .stat-card--violet .stat-card__icon { background:#ddd6fe; color:#7c3aed; }
        .stat-card--violet .stat-card__glow { background:#8b5cf6; }
        .stat-card--violet:hover { box-shadow:0 20px 40px -10px rgba(139,92,246,.3); }

        .stat-card--sky { background:linear-gradient(135deg,#f0f9ff,#e0f2fe); border-color:#bae6fd; color:#0c4a6e; }
        .stat-card--sky .stat-card__icon { background:#bae6fd; color:#0284c7; }
        .stat-card--sky .stat-card__glow { background:#38bdf8; }
        .stat-card--sky:hover { box-shadow:0 20px 40px -10px rgba(56,189,248,.3); }

        .quick-action { display:flex; align-items:center; gap:1rem; padding:1.1rem 1.25rem; background:#fff; border:1.5px solid #e5e7eb; border-radius:1rem; text-decoration:none; transition:all .2s ease; }
        .quick-action:hover { transform:translateY(-2px); }
        .quick-action__icon { flex-shrink:0; width:2.6rem; height:2.6rem; border-radius:.75rem; display:flex; align-items:center; justify-content:center; }
        .quick-action__icon svg { width:1.25rem; height:1.25rem; }
        .quick-action__title { font-size:.875rem; font-weight:600; color:#111827; }
        .quick-action__sub { font-size:.75rem; color:#6b7280; margin-top:.1rem; }
        .quick-action__arrow { width:1rem; height:1rem; color:#d1d5db; margin-left:auto; flex-shrink:0; transition:transform .2s, color .2s; }
        .quick-action:hover .quick-action__arrow { transform:translateX(3px); }

        .quick-action--indigo:hover { border-color:#a5b4fc; background:#f5f3ff; }
        .quick-action--indigo:hover .quick-action__arrow { color:#6366f1; }
        .quick-action--indigo .quick-action__icon { background:#e0e7ff; color:#4f46e5; }
        .quick-action--violet:hover { border-color:#c4b5fd; background:#faf5ff; }
        .quick-action--violet:hover .quick-action__arrow { color:#7c3aed; }
        .quick-action--violet .quick-action__icon { background:#ede9fe; color:#7c3aed; }
        .quick-action--sky:hover { border-color:#7dd3fc; background:#f0f9ff; }
        .quick-action--sky:hover .quick-action__arrow { color:#0284c7; }
        .quick-action--sky .quick-action__icon { background:#e0f2fe; color:#0284c7; }
        .quick-action--emerald:hover { border-color:#6ee7b7; background:#f0fdf4; }
        .quick-action--emerald:hover .quick-action__arrow { color:#059669; }
        .quick-action--emerald .quick-action__icon { background:#d1fae5; color:#059669; }

        .section-title { font-size:1rem; font-weight:700; color:#111827; margin-bottom:1rem; }

        .dash-card { background:#fff; border-radius:1.25rem; border:1.5px solid #e5e7eb; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,.04); }
        .dash-card__header { display:flex; justify-content:space-between; align-items:center; padding:1.5rem; border-bottom:1px solid #f3f4f6; }
        .dash-card__title { font-size:1rem; font-weight:700; color:#111827; }
        .dash-card__sub { font-size:.8rem; color:#9ca3af; margin-top:.2rem; }
        .view-all-btn { font-size:.8rem; font-weight:600; color:#6366f1; text-decoration:none; }
        .view-all-btn:hover { color:#4f46e5; }

        .table-wrap { overflow-x:auto; }
        .dash-table { width:100%; border-collapse:collapse; }
        .dash-table thead tr { background:#f9fafb; border-bottom:1px solid #e5e7eb; }
        .dash-table th { padding:.85rem 1.25rem; text-align:left; font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#6b7280; white-space:nowrap; }
        .dash-table tbody tr { border-bottom:1px solid #f3f4f6; transition:background .15s; }
        .dash-table tbody tr:last-child { border-bottom:none; }
        .dash-table tbody tr:hover { background:#fafafa; }
        .dash-table td { padding:.9rem 1.25rem; vertical-align:middle; }

        .avatar-stack { display:flex; }
        .avatar { width:2rem; height:2rem; border-radius:50%; background:linear-gradient(135deg,#6366f1,#8b5cf6); color:#fff; font-size:.6rem; font-weight:700; display:flex; align-items:center; justify-content:center; border:2px solid #fff; margin-left:-.4rem; }
        .avatar:first-child { margin-left:0; }
        .avatar--more { background:#e5e7eb; color:#6b7280; }

        .user-avatar { width:2.5rem; height:2.5rem; border-radius:50%; background:linear-gradient(135deg,#6366f1,#8b5cf6); color:#fff; font-size:.7rem; font-weight:700; display:flex; align-items:center; justify-content:center; flex-shrink:0; }

        .badge { display:inline-flex; align-items:center; gap:.35rem; padding:.3rem .7rem; border-radius:9999px; font-size:.7rem; font-weight:600; white-space:nowrap; }
        .badge--green { background:#dcfce7; color:#15803d; }
        .badge--indigo { background:#e0e7ff; color:#4338ca; }
        .badge--yellow { background:#fef9c3; color:#a16207; }
        .badge--gray { background:#f3f4f6; color:#6b7280; }

        .action-btns { display:flex; gap:.4rem; }
        .action-btn { padding:.3rem .75rem; border-radius:.5rem; font-size:.7rem; font-weight:600; text-decoration:none; border:none; cursor:pointer; transition:all .15s; }
        .action-btn--view { background:#e0e7ff; color:#4338ca; }
        .action-btn--view:hover { background:#c7d2fe; }
        .action-btn--edit { background:#dbeafe; color:#1d4ed8; }
        .action-btn--edit:hover { background:#bfdbfe; }
        .action-btn--delete { background:#fee2e2; color:#dc2626; }
        .action-btn--delete:hover { background:#fecaca; }

        .empty-state { display:flex; flex-direction:column; align-items:center; padding:4rem 2rem; text-align:center; }
        .empty-state__icon { width:4rem; height:4rem; border-radius:1rem; background:#f1f5f9; display:flex; align-items:center; justify-content:center; margin-bottom:1rem; }
        .empty-state__icon svg { width:2rem; height:2rem; color:#94a3b8; }
        .empty-state h4 { font-size:.95rem; font-weight:700; color:#111827; }
        .empty-state p { font-size:.85rem; color:#9ca3af; margin-top:.35rem; }

        .stat-card { animation:fadeUp .4s ease both; }
        .stat-card:nth-child(1){ animation-delay:.05s }
        .stat-card:nth-child(2){ animation-delay:.1s }
        .stat-card:nth-child(3){ animation-delay:.15s }
        .stat-card:nth-child(4){ animation-delay:.2s }
        @keyframes fadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
    </style>
    @endpush

    <script>
        function confirmDelete(projectId) {
            window.dispatchEvent(new CustomEvent('confirm-delete', { detail: projectId }));
        }
    </script>
</x-app-layout>