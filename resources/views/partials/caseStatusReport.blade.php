<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-bold text-blue-950">Case Status Report</h1>
    <button type="button" onclick="window.print()" class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white print:hidden">Print Report</button>
</div>
<p class="mb-4 text-sm text-slate-600">{{ $reportScope }}</p>

<form method="GET" action="{{ request()->url() }}" class="mb-6 rounded-xl border border-slate-200 bg-white p-4 print:hidden">
    <div class="flex flex-wrap items-end gap-4">
        <label class="text-sm font-semibold text-slate-700">
            Status
            <select name="status" class="mt-1 block rounded-lg border border-slate-300 p-2">
                <option value="">All statuses</option>
                @foreach($statusLabels as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $status) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-sm font-semibold text-slate-700">
            Date received from
            <input type="date" name="date_from" value="{{ is_string(old('date_from', $dateFrom)) ? old('date_from', $dateFrom) : '' }}"
                class="mt-1 block rounded-lg border border-slate-300 p-2">
        </label>
        <label class="text-sm font-semibold text-slate-700">
            Date received to
            <input type="date" name="date_to" value="{{ is_string(old('date_to', $dateTo)) ? old('date_to', $dateTo) : '' }}"
                class="mt-1 block rounded-lg border border-slate-300 p-2">
        </label>
        <button type="submit" class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white">Apply Filters</button>
        <a href="{{ request()->url() }}" class="px-2 py-2 text-sm font-semibold text-blue-700">Clear Filters</a>
    </div>
    @if($errors->any())
        <ul role="alert" class="mt-3 list-disc pl-5 text-sm text-red-700">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
</form>

<p class="mb-4 text-sm text-slate-600">
    Status: {{ $statusLabels[$status] ?? 'All statuses' }}.
    @if($dateFrom && $dateTo)
        Date received between {{ $dateFrom }} and {{ $dateTo }}.
    @elseif($dateFrom)
        Date received on or after {{ $dateFrom }}.
    @elseif($dateTo)
        Date received on or before {{ $dateTo }}.
    @else
        All dates.
    @endif
</p>

<dl aria-label="Case counts by status" class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-6 print:hidden">
    @foreach($statusLabels as $value => $label)
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <dt><x-case-status-badge :status="$value" /></dt>
            <dd class="mt-3 text-2xl font-bold text-blue-950">{{ $caseCounts[$value] ?? 0 }}</dd>
        </div>
    @endforeach
    <div class="rounded-xl border border-blue-200 bg-blue-50 p-4 shadow-sm">
        <dt class="inline-flex px-3 py-1 text-xs font-semibold text-blue-950">Total cases</dt>
        <dd class="mt-3 text-2xl font-bold text-blue-950">{{ $caseCounts->sum() }}</dd>
    </div>
</dl>

<h2 class="mb-3 mt-8 text-lg font-bold text-blue-950 print:mt-4">Matching Cases</h2>
<div class="overflow-x-auto print:overflow-visible">
    <table class="w-full border border-slate-200 bg-white text-left text-sm">
        <thead class="bg-slate-50 text-slate-700">
            <tr>
                <th class="p-3" scope="col">Case number</th>
                <th class="p-3" scope="col">Date received</th>
                <th class="p-3" scope="col">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($cases as $case)
                <tr>
                    <td class="p-3 font-semibold">{{ $case->case_number }}</td>
                    <td class="p-3">{{ $case->referred_admitted_date ?? 'Unavailable' }}</td>
                    <td class="p-3"><x-case-status-badge :status="$case->status" /></td>
                </tr>
            @empty
                <tr><td class="p-3 text-slate-600" colspan="3">No cases match these filters.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
