<div x-data="{ open: false }" class="relative">
  <button 
    type="button" 
    @click="open = !open" 
    :aria-expanded="open"
    :class="open ? 'bg-gray-500' : 'bg-black/80'"
    class="flex items-center gap-2 rounded-lg border border-gray-500 bg-black/80 px-2 py-2">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" class="h-auto w-4">
        <circle cx="50" cy="50" r="50" fill="white"/>
        <path d="M0 50 A50 50 0 0 1 100 50 H0Z" fill="red"/>
      </svg>
      <span class="text-md font-roboto font-semibold text-white">
        {{ app()->getLocale() === 'id' ? 'ID / IDR' : 'EN / IDR' }}
      </span>
  </button>
  
  <div 
    x-cloak x-show="open" 
    x-transition:enter="transition-opacity ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-in duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click.self="open = false"
    @keydown.escape.window="open = false"
    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/75 px-3">
    <div 
      x-show="open"
      x-transition:enter="transition ease-out duration-300"
      x-transition:enter-start="opacity-0 scale-95"
      x-transition:enter-end="opacity-100 scale-100"
      x-transition:leave="transition ease-in duration-300"
      x-transition:leave-start="opacity-100 scale-100"
      x-transition:leave-end="opacity-0 scale-95"
      class="w-full max-w-md overflow-hidden rounded-2xl bg-gray-800 p-5 shadow-2xl">
      
      {{-- Location --}}
      <div class="mb-5">
        <p class="mb-3 text-base font-bold text-white">{{ __('messages.location') }}</p>
        <div class="flex items-center justify-between rounded-md border border-blue-300 bg-linear-to-r from-blue-950 to-black px-4 py-2">
          <div class="flex items-center gap-4">
            <span class="flex size-7 shrink-0 items-center justify-center overflow-hidden rounded-full">
              <span class="text-2xl leading-none">🇮🇩</span>
            </span>
            <span class="text-sm font-[Merriweather] font-bold text-white">
              Indonesia (IDR)
            </span>
          </div>
          <span class="text-2xl font-bold text-blue-300">✓</span>
        </div>
      </div>
      
      {{-- Language --}}
      <div>
        <p class="mb-3 text-base font-bold text-white">{{ __('messages.language') }}</p>
        <div class="grid grid-cols-2 gap-3">
          
          {{-- Indonesia --}}
          <a 
            href="{{ route(request()->route()->getName(), array_merge(request()->route()->parameters(), ['locale' => 'id'])) }}"
            class="flex items-center justify-between rounded-md border px-3 py-2 transition {{ app()->getLocale() === 'id' ? 'border-blue-300 bg-linear-to-r from-blue-950 to-black' : 'border-transparent bg-linear-to-r from-blue-950 to-black hover:bg-[#44414f]' }}">
            <div class="flex items-center gap-3">
              <span class="flex size-7 shrink-0 items-center justify-center overflow-hidden rounded-full">
                <span class="text-2xl leading-none">🇮🇩</span>
              </span>
              <span class="text-sm font-[Merriweather] font-bold text-white">
                Indonesia
              </span>
            </div>
            
            @if(app()->getLocale() === 'id')
              <span class="text-2xl font-bold text-blue-300">✓</span>
            @endif
          </a>
          
          {{-- English --}}
          <a 
            href="{{ route(request()->route()->getName(), array_merge(request()->route()->parameters(), ['locale' => 'en'])) }}"
            class="flex items-center justify-between rounded-md border px-2 py-2 transition {{ app()->getLocale() === 'en' ? 'border-blue-300 bg-linear-to-r from-blue-950 to-black' : 'border-transparent bg-linear-to-r from-blue-950 to-black hover:bg-[#44414f]' }}">
            <div class="flex items-center gap-3">
              <span class="flex size-7 shrink-0 items-center justify-center overflow-hidden rounded-full">
                <span class="text-2xl leading-none">🇬🇧</span>
              </span>
              <span class="text-sm font-[Merriweather] font-bold text-white">
                English
              </span>
            </div>
            
            @if(app()->getLocale() === 'en')
              <span class="text-2xl font-bold text-blue-300">✓</span>
            @endif
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
