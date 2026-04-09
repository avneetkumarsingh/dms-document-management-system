<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-gray-900">Dashboard</h2>
                <p class="text-gray-500 text-sm mt-1">{{ now()->format('l, F j, Y') }}</p>
            </div>
            <a href="{{ route('user.projects.index') }}"
               class="mt-4 sm:mt-0 udash-btn-primary inline-flex items-center px-4 py-2.5 font-medium rounded-xl text-sm gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                </svg>
                My Projects
            </a>
        </div>
    </x-slot>

    <div class="udash-wrapper">

        {{-- ── Welcome Banner ── --}}
        <div class="udash-banner mb-8">
            <div>
                <h2 class="udash-banner__title">
                    Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }},
                    {{ auth()->user()->name }}! 👋
                </h2>
                <p class="udash-banner__sub">Here's what's happening with your projects today.</p>
            </div>
            <div class="udash-banner__meta">
                <p class="udash-banner__date">{{ now()->format('l, F j, Y') }}</p>
                @php
                    $loggedToday = auth()->user()->timeLogs()->whereDate('log_date', today())->exists();
                @endphp
                <p class="udash-banner__time">{{ $loggedToday ? '✓ Time logged today' : 'No time logged today yet' }}</p>
            </div>
        </div>

        {{-- ── Stat Cards ── --}}
        <div class="udash-grid-4 mb-8">

            <a href="{{ route('user.projects.index', ['filter' => 'active']) }}" class="ustat-card ustat-card--indigo">
                <div class="ustat-card__icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m8 0V8a2 2 0 01-2 2H8a2 2 0 01-2-2V6m8 0H8"/>
                    </svg>
                </div>
                <div class="ustat-card__body">
                    <span class="ustat-card__label">Active Projects</span>
                    <span class="ustat-card__value">{{ $activeProjectCount }}</span>
                    <span class="ustat-card__sub">View active →</span>
                </div>
                <div class="ustat-card__glow"></div>
            </a>

            <a href="{{ route('user.projects.index') }}" class="ustat-card ustat-card--sky">
                <div class="ustat-card__icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                    </svg>
                </div>
                <div class="ustat-card__body">
                    <span class="ustat-card__label">Total Projects</span>
                    <span class="ustat-card__value">{{ $totalProjectCount }}</span>
                    <span class="ustat-card__sub">All projects →</span>
                </div>
                <div class="ustat-card__glow"></div>
            </a>

            @if(auth()->user()->role !== 'sales')
                <a href="{{ route('user.documentations.index') }}" class="ustat-card ustat-card--emerald">
                    <div class="ustat-card__icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div class="ustat-card__body">
                        <span class="ustat-card__label">My Docs</span>
                        <span class="ustat-card__value">{{ $totalDocs }}</span>
                        <span class="ustat-card__sub">View all →</span>
                    </div>
                    <div class="ustat-card__glow"></div>
                </a>
            @endif

            <a href="{{ route('user.projects.index') }}" class="ustat-card ustat-card--violet">
                <div class="ustat-card__icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ustat-card__body">
                    <span class="ustat-card__label">Hours Logged</span>
                    <span class="ustat-card__value">{{ number_format($totalHours, 1) }}</span>
                    <span class="ustat-card__sub">hrs total</span>
                </div>
                <div class="ustat-card__glow"></div>
            </a>

        </div>

        {{-- ── My Active Projects ── --}}
        <div class="udash-card mb-8">
            <div class="udash-card__header">
                <div>
                    <h3 class="udash-card__title">My Active Projects</h3>
                    <p class="udash-card__sub">Projects currently assigned to you</p>
                </div>
                <a href="{{ route('user.projects.index', ['filter' => 'active']) }}" class="uview-all-btn">View All →</a>
            </div>

            @if($activeProjects->count() > 0)
                <div class="p-6">
                    <div class="uproject-grid">
                        @foreach($activeProjects as $project)
                            <div class="uproject-card">
                                <div class="uproject-card__top">
                                    <h4 class="uproject-card__name">{{ $project->name }}</h4>
                                    <span class="ubadge ubadge--green">● Active</span>
                                </div>
                                <p class="uproject-card__desc">{{ Str::limit($project->description ?? 'No description', 80) }}</p>
                                <div class="uproject-card__meta">
                                    <span>📅 {{ $project->start_date ? $project->start_date->format('M j, Y') : 'No date' }}</span>
                                    <span>⏱ {{ $project->timeLogs->sum('hours_spent') ?? 0 }} hrs</span>
                                    <span>📄 {{ $project->documentations_count ?? 0 }} docs</span>
                                </div>
                                <a href="{{ route('user.projects.show', $project) }}" class="uproject-card__btn">
                                    View Project →
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="uempty-state">
                    <div class="uempty-state__icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h4>No active projects</h4>
                    <p>You haven't been assigned to any projects yet. Please contact your administrator.</p>
                </div>
            @endif
        </div>

        @if(auth()->user()->role !== 'sales')
            {{-- ── Recent Documentation ── --}}
            <div class="udash-card mb-8">
                <div class="udash-card__header">
                    <div>
                        <h3 class="udash-card__title">Recent Documentation</h3>
                        <p class="udash-card__sub">Your latest documentation activity</p>
                    </div>
                    <a href="{{ route('user.documentations.index') }}" class="uview-all-btn">View All →</a>
                </div>

                @if($recentDocs->count() > 0)
                    <div class="utable-wrap">
                        <table class="udash-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Project</th>
                                    <th>Version</th>
                                    <th>Status</th>
                                    <th>Updated</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentDocs as $doc)
                                    <tr>
                                        <td>
                                            <a href="{{ route('user.documentations.show', $doc) }}"
                                               class="font-semibold text-gray-900 hover:text-indigo-600 transition-colors text-sm">
                                                {{ $doc->title }}
                                            </a>
                                        </td>
                                        <td class="text-sm text-gray-500">{{ $doc->project->name ?? '—' }}</td>
                                        <td><span class="ubadge ubadge--gray">v{{ $doc->version ?? '1.0' }}</span></td>
                                        <td>
                                            @if($doc->status === 'published')
                                                <span class="ubadge ubadge--green">● Published</span>
                                            @else
                                                <span class="ubadge ubadge--yellow">● Draft</span>
                                            @endif
                                        </td>
                                        <td class="text-sm text-gray-400">{{ $doc->updated_at->diffForHumans() }}</td>
                                        <td>
                                            <div class="uaction-btns">
                                                <a href="{{ route('user.documentations.show', $doc) }}" class="uaction-btn uaction-btn--view">View</a>
                                                <a href="{{ route('user.documentations.edit', $doc) }}" class="uaction-btn uaction-btn--edit">Edit</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="uempty-state">
                        <div class="uempty-state__icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <h4>No documentation yet</h4>
                        <p>Start documenting your projects.</p>
                        <a href="{{ route('user.documentations.create') }}" class="udash-btn-primary inline-flex items-center gap-2 mt-4 px-5 py-2.5 rounded-xl text-sm font-medium">
                            New Documentation
                        </a>
                    </div>
                @endif
            </div>
        @endif

        {{-- ── All My Projects Table ── --}}
        <div class="udash-card">
            <div class="udash-card__header">
                <div>
                    <h3 class="udash-card__title">All My Projects</h3>
                    <p class="udash-card__sub">Complete list of your assigned projects</p>
                </div>
                <a href="{{ route('user.projects.index') }}" class="uview-all-btn">View All →</a>
            </div>

            @if($allProjects->count() > 0)
                <div class="utable-wrap">
                    <table class="udash-table">
                        <thead>
                            <tr>
                                <th>Project</th>
                                <th>Status</th>
                                @if(auth()->user()->role !== 'sales')
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Time Logged</th>
                                    <th>Docs</th>
                                @endif
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allProjects as $project)
                                <tr>
                                    <td>
                                        <div>
                                            <div class="text-sm font-semibold text-gray-900">{{ $project->name }}</div>
                                            <div class="text-xs text-gray-400">{{ Str::limit($project->description ?? '', 45) }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($project->status === 'active')
                                            <span class="ubadge ubadge--green">● Active</span>
                                        @elseif($project->status === 'completed')
                                            <span class="ubadge ubadge--indigo">● Completed</span>
                                        @else
                                            <span class="ubadge ubadge--yellow">● On Hold</span>
                                        @endif
                                    </td>
                                    @if(auth()->user()->role !== 'sales')
                                        <td class="text-sm text-gray-500">{{ $project->start_date ? $project->start_date->format('M j, Y') : '—' }}</td>
                                        <td class="text-sm text-gray-500">{{ $project->end_date ? $project->end_date->format('M j, Y') : '—' }}</td>
                                        <td class="text-sm text-gray-600">{{ $project->timeLogs->sum('hours_spent') ?? 0 }} hrs</td>
                                        <td class="text-sm text-gray-600">{{ $project->documentations_count ?? 0 }}</td>
                                    @endif
                                    <td>
                                        <a href="{{ route('user.projects.show', $project) }}" class="uaction-btn uaction-btn--view">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="uempty-state">
                    <div class="uempty-state__icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                        </svg>
                    </div>
                    <h4>No projects assigned</h4>
                    <p>You haven't been assigned to any projects yet.</p>
                </div>
            @endif
        </div>

    </div>

    @push('styles')
    <style>
        /* ── Layout ── */
        .udash-wrapper { max-width:80rem; margin:0 auto; padding:2rem 1.5rem; }
        .udash-grid-4 { display:grid; grid-template-columns:repeat(4,1fr); gap:1.25rem; }
        @media(max-width:1024px){ .udash-grid-4{ grid-template-columns:repeat(2,1fr); } }
        @media(max-width:640px){ .udash-grid-4{ grid-template-columns:1fr; } }

        /* ── Buttons ── */
        .udash-btn-primary { background:linear-gradient(135deg,#6366f1,#4f46e5); color:#fff; box-shadow:0 4px 14px rgba(99,102,241,.35); transition:all .2s; }
        .udash-btn-primary:hover { background:linear-gradient(135deg,#4f46e5,#4338ca); transform:translateY(-1px); box-shadow:0 6px 20px rgba(99,102,241,.45); }

        /* ── Welcome Banner ── */
        .udash-banner { background:linear-gradient(135deg,#6366f1 0%,#4f46e5 50%,#4338ca 100%); border-radius:1.25rem; padding:1.75rem 2rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem; box-shadow:0 8px 30px rgba(99,102,241,.35); }
        .udash-banner__title { color:#fff; font-size:1.25rem; font-weight:700; }
        .udash-banner__sub { color:#c7d2fe; font-size:.875rem; margin-top:.25rem; }
        .udash-banner__meta { text-align:right; }
        .udash-banner__date { color:#e0e7ff; font-size:.875rem; font-weight:600; }
        .udash-banner__time { color:#a5b4fc; font-size:.75rem; margin-top:.25rem; }

        /* ── Stat Cards ── */
        .ustat-card { position:relative; display:flex; align-items:center; gap:1rem; padding:1.5rem; border-radius:1.25rem; overflow:hidden; text-decoration:none; border:1px solid transparent; transition:all .25s ease; }
        .ustat-card:hover { transform:translateY(-3px); }
        .ustat-card__icon { flex-shrink:0; width:3.25rem; height:3.25rem; border-radius:.875rem; display:flex; align-items:center; justify-content:center; }
        .ustat-card__icon svg { width:1.6rem; height:1.6rem; }
        .ustat-card__body { display:flex; flex-direction:column; gap:.15rem; }
        .ustat-card__label { font-size:.72rem; font-weight:700; letter-spacing:.05em; text-transform:uppercase; opacity:.65; }
        .ustat-card__value { font-size:2.25rem; font-weight:800; line-height:1.1; }
        .ustat-card__sub { font-size:.75rem; font-weight:500; opacity:.65; margin-top:.1rem; }
        .ustat-card__glow { position:absolute; right:-1.5rem; bottom:-1.5rem; width:6rem; height:6rem; border-radius:50%; opacity:.15; pointer-events:none; }

        .ustat-card--indigo { background:linear-gradient(135deg,#eef2ff,#e0e7ff); border-color:#c7d2fe; color:#3730a3; }
        .ustat-card--indigo .ustat-card__icon { background:#c7d2fe; color:#4338ca; }
        .ustat-card--indigo .ustat-card__glow { background:#6366f1; }
        .ustat-card--indigo:hover { box-shadow:0 20px 40px -10px rgba(99,102,241,.3); }

        .ustat-card--sky { background:linear-gradient(135deg,#f0f9ff,#e0f2fe); border-color:#bae6fd; color:#0c4a6e; }
        .ustat-card--sky .ustat-card__icon { background:#bae6fd; color:#0284c7; }
        .ustat-card--sky .ustat-card__glow { background:#38bdf8; }
        .ustat-card--sky:hover { box-shadow:0 20px 40px -10px rgba(56,189,248,.3); }

        .ustat-card--emerald { background:linear-gradient(135deg,#ecfdf5,#d1fae5); border-color:#a7f3d0; color:#065f46; }
        .ustat-card--emerald .ustat-card__icon { background:#a7f3d0; color:#059669; }
        .ustat-card--emerald .ustat-card__glow { background:#10b981; }
        .ustat-card--emerald:hover { box-shadow:0 20px 40px -10px rgba(16,185,129,.3); }

        .ustat-card--violet { background:linear-gradient(135deg,#f5f3ff,#ede9fe); border-color:#ddd6fe; color:#4c1d95; }
        .ustat-card--violet .ustat-card__icon { background:#ddd6fe; color:#7c3aed; }
        .ustat-card--violet .ustat-card__glow { background:#8b5cf6; }
        .ustat-card--violet:hover { box-shadow:0 20px 40px -10px rgba(139,92,246,.3); }

        /* ── Dashboard Card ── */
        .udash-card { background:#fff; border-radius:1.25rem; border:1.5px solid #e5e7eb; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,.04); }
        .udash-card__header { display:flex; justify-content:space-between; align-items:center; padding:1.5rem; border-bottom:1px solid #f3f4f6; }
        .udash-card__title { font-size:1rem; font-weight:700; color:#111827; }
        .udash-card__sub { font-size:.8rem; color:#9ca3af; margin-top:.2rem; }
        .uview-all-btn { font-size:.8rem; font-weight:600; color:#6366f1; text-decoration:none; }
        .uview-all-btn:hover { color:#4f46e5; }

        /* ── Project Grid ── */
        .uproject-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; }
        @media(max-width:1024px){ .uproject-grid{ grid-template-columns:repeat(2,1fr); } }
        @media(max-width:640px){ .uproject-grid{ grid-template-columns:1fr; } }

        .uproject-card { border:1.5px solid #e5e7eb; border-radius:1rem; padding:1.25rem; display:flex; flex-direction:column; gap:.75rem; transition:all .2s; }
        .uproject-card:hover { border-color:#a5b4fc; box-shadow:0 8px 24px -4px rgba(99,102,241,.15); transform:translateY(-2px); }
        .uproject-card__top { display:flex; align-items:flex-start; justify-content:space-between; gap:.5rem; }
        .uproject-card__name { font-size:.9rem; font-weight:700; color:#111827; }
        .uproject-card__desc { font-size:.8rem; color:#6b7280; line-height:1.5; flex:1; }
        .uproject-card__meta { display:flex; flex-wrap:wrap; gap:.5rem; font-size:.72rem; color:#9ca3af; }
        .uproject-card__btn { display:block; text-align:center; background:#f5f3ff; color:#6366f1; font-size:.8rem; font-weight:600; padding:.5rem 1rem; border-radius:.625rem; text-decoration:none; transition:all .15s; margin-top:auto; }
        .uproject-card__btn:hover { background:#e0e7ff; }

        /* ── Table ── */
        .utable-wrap { overflow-x:auto; }
        .udash-table { width:100%; border-collapse:collapse; }
        .udash-table thead tr { background:#f9fafb; border-bottom:1px solid #e5e7eb; }
        .udash-table th { padding:.85rem 1.25rem; text-align:left; font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#6b7280; white-space:nowrap; }
        .udash-table tbody tr { border-bottom:1px solid #f3f4f6; transition:background .15s; }
        .udash-table tbody tr:last-child { border-bottom:none; }
        .udash-table tbody tr:hover { background:#fafafa; }
        .udash-table td { padding:.9rem 1.25rem; vertical-align:middle; }

        /* ── Badges ── */
        .ubadge { display:inline-flex; align-items:center; gap:.35rem; padding:.3rem .7rem; border-radius:9999px; font-size:.7rem; font-weight:600; white-space:nowrap; }
        .ubadge--green { background:#dcfce7; color:#15803d; }
        .ubadge--indigo { background:#e0e7ff; color:#4338ca; }
        .ubadge--yellow { background:#fef9c3; color:#a16207; }
        .ubadge--gray { background:#f3f4f6; color:#6b7280; }

        /* ── Action Buttons ── */
        .uaction-btns { display:flex; gap:.4rem; }
        .uaction-btn { padding:.3rem .75rem; border-radius:.5rem; font-size:.7rem; font-weight:600; text-decoration:none; border:none; cursor:pointer; transition:all .15s; }
        .uaction-btn--view { background:#e0e7ff; color:#4338ca; }
        .uaction-btn--view:hover { background:#c7d2fe; }
        .uaction-btn--edit { background:#dbeafe; color:#1d4ed8; }
        .uaction-btn--edit:hover { background:#bfdbfe; }

        /* ── Empty State ── */
        .uempty-state { display:flex; flex-direction:column; align-items:center; padding:4rem 2rem; text-align:center; }
        .uempty-state__icon { width:4rem; height:4rem; border-radius:1rem; background:#f1f5f9; display:flex; align-items:center; justify-content:center; margin-bottom:1rem; }
        .uempty-state__icon svg { width:2rem; height:2rem; color:#94a3b8; }
        .uempty-state h4 { font-size:.95rem; font-weight:700; color:#111827; }
        .uempty-state p { font-size:.85rem; color:#9ca3af; margin-top:.35rem; }

        /* ── Animations ── */
        .ustat-card { animation:ufadeUp .4s ease both; }
        .ustat-card:nth-child(1){ animation-delay:.05s }
        .ustat-card:nth-child(2){ animation-delay:.1s }
        .ustat-card:nth-child(3){ animation-delay:.15s }
        .ustat-card:nth-child(4){ animation-delay:.2s }
        .udash-card { animation:ufadeUp .4s ease both; animation-delay:.25s; }
        @keyframes ufadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
    </style>
    @endpush
</x-app-layout>