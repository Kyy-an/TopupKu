@php
    use App\Models\WebsiteSetting;

    $logo = WebsiteSetting::getValue('site_logo');
    $siteName = WebsiteSetting::getValue('site_name');
@endphp

<a href="{{ url('/') }}" class="flex items-center gap-2">
    @if ($logo)
        <img
            src="{{ \Illuminate\Support\Facades\Storage::url($logo) }}"
            alt="{{ $siteName ?: 'Logo Website' }}"
            class="h-8 w-auto object-contain"
        >
    @endif
</a>
