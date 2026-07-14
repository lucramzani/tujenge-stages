@props([
    'user',
    'size' => 'h-10 w-10',
    'textSize' => 'text-sm',
])

@php
    $photo = $user?->stagiaire?->photoUrl();
    $initials = collect(explode(' ', trim((string) ($user?->name ?? 'U'))))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');

    $avatarClasses = trim("inline-flex items-center justify-center overflow-hidden rounded-full bg-slate-200 text-slate-700 ring-1 ring-slate-300 {$size}");
@endphp

<span {{ $attributes->merge(['class' => $avatarClasses]) }}>
    @if ($photo)
        <img src="{{ $photo }}" alt="{{ $user?->name }}" class="h-full w-full object-cover">
    @else
        <span class="{{ $textSize }} font-semibold">{{ $initials }}</span>
    @endif
</span>
