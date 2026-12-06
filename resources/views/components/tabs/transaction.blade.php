
@props([
    'game',
    'inputFields' => [],
])

@php
    $inputFields = collect($inputFields)
        ->filter(fn ($field) => !empty($field['name']))
        ->values();
@endphp

<form
    action="{{ route('games.account.submit', [
        'locale' => app()->getLocale(),
        'slug' => $game->slug,
    ]) }}"
    method="POST"
    class="w-full space-y-4"
>
    @csrf

    {{-- Account Information --}}
    <div class="w-full overflow-hidden rounded-xl bg-gray-800">

        {{-- Header --}}
        <div class="flex items-center bg-gray-600">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center bg-blue-300">
                <span class="text-xl font-bold text-slate-800">1</span>
            </div>

            <h3 class="px-3 text-sm font-oswald text-white md:text-base">
                Masukkan Data Akun
            </h3>
        </div>

        {{-- Dynamic Fields --}}
        <div class="grid grid-cols-2 gap-3 p-3 md:p-4">

            @forelse ($inputFields as $field)

                @php
                    $name = $field['name'];
                    $label = $field['label'] ?? $name;
                    $type = $field['type'] ?? 'text';
                    $placeholder = $field['placeholder'] ?? '';
                    $required = (bool) ($field['required'] ?? false);
                    $options = $field['options'] ?? [];
                    $helpText = $field['help_text'] ?? '';
                    $min = $field['min'] ?? null;
                    $max = $field['max'] ?? null;

                    $type = in_array($type, ['text', 'number', 'select'], true)
                        ? $type
                        : 'text';

                    $fieldId = 'customer_' . $name;
                    $fieldName = "customer_data[{$name}]";
                    $oldValue = old("customer_data.{$name}");
                @endphp

                <div class="flex min-w-0 flex-col gap-2">

                    {{-- Label --}}
                    <label
                        for="{{ $fieldId }}"
                        class="flex items-center gap-1.5 text-xs font-oswald text-white md:text-sm"
                    >
                        {{ $label }}

                        @if ($required)
                            <span class="text-red-400">*</span>
                        @endif

                        @if ($helpText)
                            <span class="group relative">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4 cursor-pointer text-white"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <circle cx="12" cy="12" r="9"/>
                                    <path
                                        stroke-linecap="round"
                                        d="M12 11v5m0-8h.01"
                                    />
                                </svg>

                                <span class="absolute bottom-full left-0 z-10 mb-2 hidden w-36 rounded-md bg-black p-2 text-[10px] text-white shadow-lg group-hover:block">
                                    {{ $helpText }}
                                </span>
                            </span>
                        @endif
                    </label>

                    {{-- Select Input --}}
                    @if ($type === 'select')

                        <select
                            id="{{ $fieldId }}"
                            name="{{ $fieldName }}"
                            @required($required)
                            class="h-10 w-full min-w-0 rounded-lg border border-white/5 bg-[#606970] px-2.5 text-xs text-white outline-none focus:border-[#b49a79] md:text-sm"
                        >
                            <option value="">
                                {{ $placeholder ?: 'Pilih ' . $label }}
                            </option>

                            @foreach ($options as $option)
                                <option
                                    value="{{ $option }}"
                                    @selected($oldValue == $option)
                                >
                                    {{ $option }}
                                </option>
                            @endforeach
                        </select>

                    {{-- Text / Number Input --}}
                    @else

                        <input
                            type="{{ $type }}"
                            id="{{ $fieldId }}"
                            name="{{ $fieldName }}"
                            value="{{ $oldValue }}"
                            placeholder="{{ $placeholder }}"
                            @required($required)
                            @if ($min !== null && $min !== '')
                                @if ($type === 'number')
                                    min="{{ $min }}"
                                @else
                                    minlength="{{ $min }}"
                                @endif
                            @endif
                            @if ($max !== null && $max !== '')
                                @if ($type === 'number')
                                    max="{{ $max }}"
                                @else
                                    maxlength="{{ $max }}"
                                @endif
                            @endif
                            class="h-10 w-full min-w-0 rounded-lg border border-white/5 bg-[#606970] px-2.5 text-xs text-white placeholder:text-gray-300 outline-none focus:border-[#b49a79] md:text-sm"
                        >

                    @endif

                </div>

            @empty

                <div class="col-span-2 rounded-lg bg-gray-700 p-3 text-center text-xs text-gray-300">
                    Belum ada konfigurasi data akun.
                </div>

            @endforelse

        </div>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="rounded-lg border border-red-500/20 bg-red-500/10 p-3">
            <p class="text-xs font-semibold text-red-400">
                {{ $errors->first() }}
            </p>
        </div>
    @endif

    {{-- Success Message --}}
    @if (session('account_success'))
        <div class="rounded-lg border border-green-500/20 bg-green-500/10 p-3">
            <p class="text-xs font-semibold text-green-400">
                {{ session('account_success') }}
            </p>
        </div>
    @endif

    {{-- Submit Button --}}
    <button
        type="submit"
        class="w-full rounded-xl bg-blue-300 px-4 py-3 text-sm font-bold font-oswald text-slate-800 transition duration-300 hover:bg-blue-400 active:scale-[0.98]"
    >
        Lanjutkan
    </button>

</form>
