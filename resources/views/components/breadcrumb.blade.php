@props(['items' => []])
<nav class="bg-white border-b border-gray-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center gap-2 py-3 text-sm flex-wrap">
      <a href="{{ route('dashboard') }}"
         class="text-gray-400 hover:text-gray-600 transition-colors 
                flex items-center gap-1 shrink-0">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" 
             viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" 
                stroke-width="2" 
                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 
                   2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 
                   011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        Home
      </a>
      @foreach($items as $label => $url)
        <span class="text-gray-300 shrink-0">›</span>
        @if($loop->last || empty($url))
          <span class="text-gray-700 font-medium truncate max-w-xs">
            {{ $label }}
          </span>
        @else
          <a href="{{ $url }}"
             class="text-gray-400 hover:text-gray-600 transition-colors 
                    truncate max-w-xs shrink-0">
            {{ $label }}
          </a>
        @endif
      @endforeach
    </div>
  </div>
</nav>