<div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
    @foreach($dashboardCards as $label => $count)
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-600">{{ $label }}</p>
            <p class="mt-3 text-3xl font-extrabold text-blue-950">{{ $count }}</p>
        </div>
    @endforeach
</div>

<div @class(['mt-8', 'grid gap-6 xl:grid-cols-3' => !empty($quickActions)])>
    <section @class(['rounded-xl border border-slate-200 bg-white shadow-sm', 'xl:col-span-2' => !empty($quickActions)])>
        <div class="flex items-center justify-between gap-4 border-b border-slate-200 px-6 py-5">
            <h2 class="font-bold text-slate-800">Recent Cases</h2>
            <a href="{{ $allCasesUrl }}" class="text-sm font-semibold text-blue-700">View All</a>
        </div>
        <ul class="divide-y divide-slate-200">
            @forelse($recentCases as $case)
                <li class="flex flex-wrap items-center justify-between gap-3 px-6 py-4">
                    <div>
                        <p class="font-semibold text-slate-800">Case {{ $case->case_number }}</p>
                        @if($case->referred_admitted_date)
                            <p class="text-sm text-slate-600">{{ $case->referred_admitted_date }}</p>
                        @endif
                    </div>
                    <x-case-status-badge :status="$case->status" />
                    @if($canEditCases)
                        <a href="{{ route('social-worker.cases.edit', $case->id) }}" class="text-sm font-semibold text-blue-700">Edit Case</a>
                        <a href="{{ route('social-worker.cases.edit', $case->id) }}#case-problem_presented" class="text-sm font-semibold text-blue-700">Assessment</a>
                    @endif
                </li>
            @empty
                <li class="px-6 py-8 text-sm text-slate-600">No cases to display.</li>
            @endforelse
        </ul>
    </section>
    @if(!empty($quickActions))
        <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <h2 class="border-b border-slate-200 px-6 py-5 font-bold text-slate-800">Quick Actions</h2>
            <div class="space-y-3 p-5">
                @foreach($quickActions as $label => $url)
                    <a href="{{ $url }}" class="block rounded-lg bg-blue-50 p-3 text-sm font-semibold text-blue-950 hover:bg-blue-100">{{ $label }}</a>
                @endforeach
            </div>
        </section>
    @endif
</div>
