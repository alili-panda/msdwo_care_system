@props(['status'])

@php
    [$label, $colors] = match ($status) {
        'pending' => ['Pending', 'bg-amber-100 text-amber-900'],
        'in_progress' => ['In progress', 'bg-sky-100 text-sky-900'],
        'referred' => ['Referred', 'bg-violet-100 text-violet-900'],
        'resolved' => ['Resolved', 'bg-emerald-100 text-emerald-900'],
        'closed' => ['Closed', 'bg-slate-200 text-slate-800'],
        default => ['Status unavailable', 'bg-slate-100 text-slate-700'],
    };
@endphp

<span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $colors }}">{{ $label }}</span>
