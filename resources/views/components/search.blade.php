
<div x-data="{ open: false, search: '' }" class="relative">
  <button
    type="button"
    @click="open = !open"
    :aria-expanded="open"
    :class="open ? 'bg-gray-500' : 'bg-black/80'"
    class="flex items-center gap-2 rounded-lg border border-gray-500 bg-black/80 px-2 py-2">

    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#ffffff" class="size-6">
      <path fill-rule="evenodd" d="M10.5 3.75a6.75 6.75 0 1 0 0 13.5 6.75 6.75 0 0 0 0-13.5ZM2.25 10.5a8.25 8.25 0 1 1 14.59 5.28l4.69 4.69a.75.75 0 1 1-1.06 1.06l-4.69-4.69A8.25 8.25 0 0 1 2.25 10.5Z" clip-rule="evenodd"/>
    </svg>
  </button>

  <div
    x-cloak
    x-show="open"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 -translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 -translate-y-2"
    @click.outside="open = false"
    @keydown.escape.window="open = false"
    class="fixed left-0 top-auto z-50 mt-5 w-screen px-4">

    <form action="#" method="GET">
      <div class="mx-auto flex w-full items-center gap-2 rounded-xl bg-gray-800 border-2 border-blue-300 px-4 py-3 shadow-xl">

        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-5 shrink-0 text-white">
          <circle cx="11" cy="11" r="7"/>
          <path d="m20 20-4-4"/>
        </svg>

        <input
          type="search"
          name="q"
          x-model="search"
          placeholder="{{ __('messages.search') }}"
          class="w-full bg-transparent text-sm text-white outline-none placeholder:text-gray-500"
          autofocus>
      </div>
    </form>
  </div>
</div>
