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
        <ul @class(['space-y-3 p-4 lg:hidden' => $canEditCases, 'divide-y divide-slate-200' => ! $canEditCases])>
            @forelse($recentCases as $case)
                <li @class(['rounded-lg border border-slate-200 p-4' => $canEditCases, 'px-6 py-4' => ! $canEditCases])>
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div class="min-w-0 wrap-anywhere">
                            <p class="font-semibold text-slate-800">Case {{ $case->case_number }}</p>
                            @if($case->referred_admitted_date)
                                <p class="text-sm text-slate-600">{{ $case->referred_admitted_date }}</p>
                            @endif
                        </div>
                        <x-case-status-badge :status="$case->status" />
                    </div>
                    @if($canEditCases)
                        <div class="mt-3 flex flex-wrap gap-x-4 gap-y-2 border-t border-slate-100 pt-3 text-sm font-semibold text-blue-700">
                            <a href="{{ route('social-worker.cases.edit', $case->id) }}">Edit Case</a>
                            <a href="{{ route('social-worker.cases.edit', $case->id) }}#case-problem_presented">Assessment</a>
                        </div>
                    @endif
                </li>
            @empty
                <li class="px-6 py-8 text-sm text-slate-600">No cases to display.</li>
            @endforelse
        </ul>
        @if($canEditCases)
            <div class="hidden overflow-x-auto lg:block">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-700">
                        <tr>
                            <th scope="col" class="px-6 py-3">Case number</th>
                            <th scope="col" class="px-4 py-3">Date admitted</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($recentCases as $case)
                            <tr>
                                <th scope="row" class="px-6 py-4 wrap-anywhere font-semibold text-slate-800">{{ $case->case_number }}</th>
                                <td class="px-4 py-4 text-slate-600">{{ $case->referred_admitted_date ?? '—' }}</td>
                                <td class="px-4 py-4"><x-case-status-badge :status="$case->status" /></td>
                                <td class="px-4 py-4">
                                    <div class="flex flex-wrap gap-x-4 gap-y-2 font-semibold text-blue-700">
                                        <a href="{{ route('social-worker.cases.edit', $case->id) }}">Edit Case</a>
                                        <a href="{{ route('social-worker.cases.edit', $case->id) }}#case-problem_presented">Assessment</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-8 text-slate-600">No cases to display.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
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
