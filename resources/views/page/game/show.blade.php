@extends('layouts.app')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
<div class="relative left-1/2 -translate-x-1/2 w-screen pt-[150px]">
    <div class="absolute -top-5 left-0 w-full aspect-video overflow-hidden">
        <img
            src="{{ Storage::disk('public')->url($game->banner) }}"
            alt="{{ $game->title }}"
            class="w-full h-full object-cover object-center"
        />
        <div class="absolute inset-0 bg-black/10"></div>
    </div>

    <div
        class="relative top-14 w-full h-[150px]"
        style="background: repeating-linear-gradient(
            45deg,
            #151515 0px,
            #151515 5px,
            #202020 5px,
            #202020 25px
        );"
    >
        <img
            src="{{ Storage::disk('public')->url($game->cover) }}"
            alt="{{ $game->title }}"
            class="absolute left-4 top-0 -translate-y-1/4 w-24 aspect-[4/5] object-cover rounded-lg z-10"
        />

        <div class="absolute left-32 top-0 h-[120px] flex flex-col justify-center px-2">
            <h3 class="text-[20px] font-bold font-oswald text-white truncate">
                {{ $game->title }}
            </h3>
            <p class="text-[13px] font-medium font-poppins text-gray-400 truncate">
                {{ $game->publisher }}
            </p>
        </div>

        <div class="absolute bottom-5 left-0 right-0 flex items-center justify-center gap-5 px-2">
            <div class="flex items-center gap-1.5">
                <svg viewBox="0 0 24 24" fill="none" class="w-5 h-5 shrink-0 text-yellow-400">
                    <path d="M13 2L4 14H11L10 22L20 9H13L13 2Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="text-[10px] sm:text-xs font-semibold font-poppins text-white whitespace-nowrap">
                    {{ __('messages.instan') }}
                </span>
            </div>

            <div class="flex items-center gap-1.5">
                <svg viewBox="0 0 24 24" fill="none" class="w-5 h-5 shrink-0 text-blue-500">
                    <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="text-[10px] sm:text-xs font-semibold font-poppins text-white whitespace-nowrap">
                    {{ __('messages.chat_service') }}
                </span>
            </div>

            <div class="flex items-center gap-1.5">
                <svg viewBox="0 0 24 24" fill="none" class="w-5 h-5 shrink-0 text-blue-500">
                    <circle cx="12" cy="12" r="10" fill="currentColor"/>
                    <path d="M7.5 12.5L10.5 15.5L16.5 9" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="text-[10px] sm:text-xs font-semibold font-poppins text-white whitespace-nowrap">
                    {{ __('messages.trusted_payment') }}
                </span>
            </div>
        </div>
    </div>
</div>

<div x-data="{ activeTab: 'transaksi' }" class="w-full mt-20">

    <div class="grid grid-cols-2 gap-1 p-1 rounded-xl bg-gray-800">

        <button
            @click="activeTab = 'transaksi'"
            :class="activeTab === 'transaksi'
                ? 'bg-linear-to-r from-blue-200 to-blue-400 text-gray-700 shadow-md'
                : 'bg-transparent text-white'"
            class="py-3 md:py-4 rounded-2xl text-sm md:text-lg font-oswald transition-all duration-300"
        >
            Transaksi
        </button>

        <button
            @click="activeTab = 'keterangan'"
            :class="activeTab === 'keterangan'
                ? 'bg-linear-to-r from-blue-200 to-blue-400 text-gray-700 shadow-md'
                : 'bg-transparent text-white'"
            class="py-3 md:py-4 rounded-2xl text-sm md:text-lg font-oswald transition-all duration-300"
        >
            Keterangan
        </button>

    </div>

    <div class="mt-6">

        <div
            x-show="activeTab === 'transaksi'"
            x-transition.opacity.duration.300ms
        >
            <x-tabs.transaction :game="$game" :input-fields="$inputFields" />
        </div>

        <div
            x-show="activeTab === 'keterangan'"
            x-transition.opacity.duration.300ms
            x-cloak
        >
            <x-tabs.detail />
        </div>

    </div>

</div>

@endsection
