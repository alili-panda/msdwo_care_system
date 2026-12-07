@include('partials.header')
<div class="flex min-h-screen bg-slate-100">
    @include('partials.navAdmin')
    <main class="min-w-0 flex-1 p-6 md:p-8">
        <h1 class="mb-6 text-2xl font-bold text-blue-950">Case Monitoring</h1>
        <section class="rounded-xl border border-slate-200 bg-white p-6">
            <form method="GET" action="{{ route('admin.caseMonitoring') }}" class="mb-6 flex flex-wrap items-end gap-3">
                <label class="text-sm font-semibold text-slate-700">
                    Case number
                    <input name="search" value="{{ $search }}" maxlength="100" class="mt-1 block rounded-lg border border-slate-300 p-2">
                </label>
                <label class="text-sm font-semibold text-slate-700">
                    Status
                    <select name="status" class="mt-1 block rounded-lg border border-slate-300 p-2">
                        <option value="">All statuses</option>
                        @foreach($statusLabels as $key => $label)
                            <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white">Filter</button>
            </form>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-700">
                        <tr><th class="p-3">Case number</th><th class="p-3">Date received</th><th class="p-3">Status</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($cases as $case)
                            <tr>
                                <td class="p-3 font-semibold">{{ $case->case_number }}</td>
                                <td class="p-3">{{ $case->referred_admitted_date ?? 'Unavailable' }}</td>
                                <td class="p-3"><x-case-status-badge :status="$case->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="p-3 text-slate-600">No matching cases.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $cases->links() }}</div>
        </section>
    </main>
</div>
@include('partials.footer')
