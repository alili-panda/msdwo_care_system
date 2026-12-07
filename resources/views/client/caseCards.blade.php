@forelse($cases as $case)
    <article class="mb-4 rounded-lg border border-slate-200 p-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h4 class="font-semibold text-slate-800">Case {{ $case->case_number }}</h4>
            <x-case-status-badge :status="$case->status" />
        </div>

        <p class="mt-2 text-sm text-slate-600">
            Date received {{ $case->referred_admitted_date ?? 'Unavailable' }}
        </p>

        @if(filled($case->client_status_note))
            <h5 class="mt-4 text-sm font-semibold text-slate-700">Update from your social worker</h5>
            <p class="mt-1 whitespace-pre-wrap text-sm text-slate-700">{{ $case->client_status_note }}</p>
        @endif
        <a href="{{ route('client.uploadFile', ['case' => $case->id]) }}" class="mt-4 inline-block font-semibold text-blue-800 underline">
            Upload a document
        </a>
    </article>
@empty
    <p class="text-sm text-slate-600">No case is linked to your account yet.</p>
@endforelse
