<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
          /* Transitions */
          tbody tr { transition: background-color 0.1s ease; }
          .card-hover { 
            transition: transform 0.2s ease, box-shadow 0.2s ease; 
          }
          .card-hover:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 10px 25px -5px rgb(0 0 0 / 0.1); 
          }
          [x-cloak] { display: none !important; }

          /* Scrollbar */
          ::-webkit-scrollbar { width: 5px; height: 5px; }
          ::-webkit-scrollbar-track { background: #f1f5f9; }
          ::-webkit-scrollbar-thumb { 
            background: #cbd5e1; border-radius: 3px; 
          }

          /* Doc content styles */
          .doc-content h1 { font-size:1.875rem; font-weight:700; 
                            margin-bottom:1rem; color:#111827; }
          .doc-content h2 { font-size:1.5rem; font-weight:600; 
                            margin-bottom:0.75rem; color:#1f2937; 
                            padding-top:1rem; }
          .doc-content h3 { font-size:1.25rem; font-weight:600; 
                            margin-bottom:0.5rem; color:#374151; }
          .doc-content p  { margin-bottom:1rem; line-height:1.75; 
                            color:#4b5563; }
          .doc-content ul { list-style:disc; padding-left:1.5rem; 
                            margin-bottom:1rem; color:#4b5563; }
          .doc-content ol { list-style:decimal; padding-left:1.5rem; 
                            margin-bottom:1rem; color:#4b5563; }
          .doc-content li { margin-bottom:0.25rem; }
          .doc-content blockquote { border-left:4px solid #6366f1; 
            padding-left:1rem; color:#6b7280; margin:1rem 0; 
            font-style:italic; }
          .doc-content code { background:#f3f4f6; 
            padding:0.125rem 0.375rem; border-radius:0.25rem; 
            font-size:0.875rem; color:#dc2626; font-family:monospace; }
          .doc-content pre { background:#1f2937; color:#f9fafb; 
            padding:1.25rem; border-radius:0.75rem; 
            overflow-x:auto; margin-bottom:1rem; }
          .doc-content pre code { background:transparent; 
            color:#f9fafb; padding:0; }
          .doc-content img { max-width:100%; border-radius:0.75rem; 
            margin:1rem 0; }
          .doc-content a { color:#6366f1; text-decoration:underline; }
          .doc-content strong { font-weight:600; color:#111827; }
          .doc-content table { width:100%; border-collapse:collapse; 
            margin-bottom:1rem; }
          .doc-content th, .doc-content td { border:1px solid #e5e7eb; 
            padding:0.5rem 0.75rem; }
          .doc-content th { background:#f9fafb; font-weight:600; }
        </style>
        
        <!-- Custom Button Styles -->
        <style>
            .btn {
                display: inline-block !important;
                padding: 12px 24px !important;
                margin: 4px !important;
                font-weight: 600 !important;
                text-align: center !important;
                text-decoration: none !important;
                border-radius: 8px !important;
                border: none !important;
                cursor: pointer !important;
                transition: all 0.3s ease !important;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
            }
            .btn-primary {
                background-color: #3b82f6 !important;
                color: white !important;
            }
            .btn-primary:hover {
                background-color: #2563eb !important;
                transform: translateY(-1px) !important;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2) !important;
            }
            .btn-success {
                background-color: #10b981 !important;
                color: white !important;
            }
            .btn-success:hover {
                background-color: #059669 !important;
                transform: translateY(-1px) !important;
            }
            .btn-danger {
                background-color: #ef4444 !important;
                color: white !important;
            }
            .btn-danger:hover {
                background-color: #dc2626 !important;
            }
            .btn-secondary {
                background-color: #6b7280 !important;
                color: white !important;
            }
            .btn-secondary:hover {
                background-color: #4b5563 !important;
            }
            .btn-large {
                padding: 16px 32px !important;
                font-size: 18px !important;
            }
        </style>
        @stack('styles')
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Flash Messages -->
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     x-transition
                     class="fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-xl
                              shadow-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     x-transition
                     class="fixed top-4 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-xl
                              shadow-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
        @stack('scripts')
    </body>
</html>
