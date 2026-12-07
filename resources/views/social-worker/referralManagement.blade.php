@include('partials.header')
<div class="flex min-h-screen bg-slate-100">
    @include('partials.navSocialWorker')
    <main class="min-w-0 flex-1 p-6 md:p-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-bold text-blue-950">Referred Cases</h1>
            <a href="{{ route('social-worker.cases.index') }}" class="font-semibold text-blue-700">My Cases</a>
        </div>
        <section class="rounded-xl border border-slate-200 bg-white p-6">
            <p class="mb-4 text-sm text-slate-600">To refer a case, open it in My Cases and save its status as Referred.</p>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-700">
                        <tr><th class="p-3">Case number</th><th class="p-3">Date received</th><th class="p-3">Referring party</th><th class="p-3">Action</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($cases as $case)
                            <tr>
                                <td class="p-3 font-semibold">{{ $case->case_number }}</td>
                                <td class="p-3">{{ $case->referred_admitted_date ?? 'Unavailable' }}</td>
                                <td class="p-3">{{ $case->referring_party ?? 'Unavailable' }}</td>
                                <td class="p-3">
                                    <a href="{{ route('social-worker.cases.edit', $case->id) }}#case-status" class="font-semibold text-blue-700">Update Status</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="p-3 text-slate-600">You have no referred cases.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $cases->links() }}</div>
        </section>
    </main>
</div>
@include('partials.footer')
