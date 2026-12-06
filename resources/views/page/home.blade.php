@extends('layouts.app')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
<section class="w-full mb-6">
    <div class="flex items-center gap-2">
        <div class="min-w-0">
            <h2 class="font-oswald text-2xl font-extrabold tracking-tight text-white">🔥 POPULER SEKARANG!</h2>
        </div>
    </div>

    <p class="ml-6 mb-6 text-[11px] sm:text-xs leading-relaxed text-slate-400">
        Berikut adalah beberapa produk yang paling populer saat ini.
    </p>

    <div class="grid grid-cols-2 gap-3">
        @forelse ($games as $game)
            <a href="{{ route('games.show', ['locale' => app()->getLocale(), 'slug' => $game->slug,]) }}" class="relative h-32 sm:h-36 overflow-hidden rounded-xl bg-cover bg-center group">
                @if ($game->cover)
                    <img src="{{ Storage::disk('public')->url($game->cover) }}" alt="{{ $game->title }}" loading="lazy" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-300">
                @else
                    <div class="w-full h-full bg-slate-800 flex items-center justify-center">
                        <span class="text-slate-500 text-xs">No Image</span>
                    </div>
                @endif

                <div class="absolute bottom-0 left-0 w-full bg-linear-to-r from-blue-200 to-blue-400 px-3 py-2.5">
                    <h3 class="text-[13px] font-semibold font-roboto text-gray-800 truncate">{{ $game->title }}</h3>
                    <p class="text-[10px] font-medium font-poppins text-gray-800 truncate">{{ $game->publisher }}</p>
                </div>
            </a>
        @empty
            <div class="col-span-2 text-center py-8">
                <p class="text-sm text-slate-400">Belum ada game tersedia.</p>
            </div>
        @endforelse
    </div>
</section>
@endsection