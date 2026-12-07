@include('partials.header')

<div id="my-cases-page" class="bg-slate-100 font-sans">

<div class="min-h-screen flex">

@include('partials.navSocialWorker')

    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0">

        <!-- HEADER -->
        <header class="bg-white border-b border-slate-200 px-4 md:px-8 py-5 flex flex-wrap justify-between items-center gap-y-4">

            <div>
                <h2 class="text-xl font-bold text-slate-800">
                    My Cases
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Manage your assigned cases and client services.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 md:gap-4">

                <a href="{{ route('social-worker.cases.create') }}" class="px-4 py-2 rounded-lg bg-blue-700 text-white font-semibold">+ Add Case</a>
                <div class="text-right">
                    <p class="font-semibold text-sm text-slate-800">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-xs text-slate-500">Social Worker</p>
                </div>

                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-900
                            flex items-center justify-center font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <form action="{{ url('/logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="text-sm font-semibold text-red-600 hover:text-red-800">
                        Logout
                    </button>
                </form>

            </div>
        </header>

        <div class="p-4 md:p-8">

            <!-- WELCOME -->
            <div class="mb-8">
                <h1 class="text-2xl font-extrabold text-blue-950">
                    Good day, {{ auth()->user()->name }}!
                </h1>
                <p class="text-slate-500 mt-1">
                    Here's your current casework overview.
                </p>
            </div>

            <!-- MAIN LOWER CONTENT -->
            <div class="mt-8">

                <!-- MY RECENT CASES -->
                <div id="cases" class="bg-white rounded-xl shadow-sm border border-slate-200">

                    <div class="px-6 py-5 border-b border-slate-200 flex justify-between">
                        <div>
                            <h3 class="font-bold text-slate-800">My Recent Cases</h3>
                            <p class="text-sm text-slate-500 mt-1">
                                Overview of your assigned case records
                            </p>
                        </div>

                        <a href="#cases" class="text-sm font-semibold text-blue-700">
                            View All
                        </a>
                    </div>

                    @if(session('success'))<p class="p-4 text-green-800" role="status">{{ session('success') }}</p>@endif
                    <ul class="space-y-3 p-4 lg:hidden">
                        @forelse($cases as $case)
                            <li class="rounded-lg border border-slate-200 p-4">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <h4 class="min-w-0 wrap-anywhere font-semibold text-slate-800">{{ $case->case_number }}</h4>
                                    <x-case-status-badge :status="$case->status" />
                                </div>
                                <dl class="mt-3 grid grid-cols-2 gap-3 text-sm">
                                    <div class="min-w-0">
                                        <dt class="text-slate-500">Client</dt>
                                        <dd class="wrap-anywhere text-slate-800">{{ trim($case->given_name.' '.$case->last_name) ?: '—' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-slate-500">Date admitted</dt>
                                        <dd class="text-slate-800">{{ $case->referred_admitted_date ?? '—' }}</dd>
                                    </div>
                                </dl>
                                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 border-t border-slate-100 pt-3 text-sm font-semibold text-blue-800">
                                    <a href="{{ route('social-worker.cases.edit', $case->id) }}" class="rounded-lg bg-blue-100 px-3 py-2">Edit</a>
                                    <a href="{{ route('social-worker.cases.edit', $case->id) }}#case-problem_presented" class="underline">Assessment</a>
                                    <a href="{{ route('social-worker.cases.edit', $case->id) }}#client-documents" class="underline">Documents</a>
                                </div>
                            </li>
                        @empty
                            <li class="py-6 text-center text-sm text-slate-500">No cases yet. Select Add Case to create one.</li>
                        @endforelse
                    </ul>
                    <div class="hidden overflow-x-auto lg:block"><table class="w-full text-sm text-left">
                      <thead><tr><th class="p-4">Case number</th><th class="p-4">Client</th><th class="p-4">Date admitted</th><th class="p-4">Status</th><th class="p-4">Actions</th></tr></thead>
                      <tbody>@forelse($cases as $case)
                        <tr class="border-t"><td class="p-4">{{ $case->case_number }}</td><td class="p-4">{{ $case->given_name }} {{ $case->last_name }}</td><td class="p-4">{{ $case->referred_admitted_date ?? '—' }}</td>
                        <td class="p-4"><x-case-status-badge :status="$case->status" /></td><td class="p-4">
                            <a href="{{ route('social-worker.cases.edit', $case->id) }}" class="px-3 py-2 bg-blue-100 text-blue-800 rounded-lg">Edit</a>
                            <a href="{{ route('social-worker.cases.edit', $case->id) }}#case-problem_presented" class="ml-2 text-blue-800 underline">Assessment</a>
                            <a href="{{ route('social-worker.cases.edit', $case->id) }}#client-documents" class="ml-2 text-blue-800 underline">Documents</a>
                        </td></tr>
                      @empty<tr><td colspan="5" class="p-10 text-center text-slate-500">No cases yet. Select Add Case to create one.</td></tr>@endforelse</tbody>
                    </table></div><div class="p-4">{{ $cases->links() }}</div>

                </div>

            </div>

            <!-- WORKFLOW REMINDER -->
            <div class="mt-8 bg-blue-950 rounded-xl p-6 text-white">
                <h3 class="font-bold text-lg">Your Casework Responsibilities</h3>
                <p class="text-sm text-blue-200 mt-2">
                    Review assigned cases, document assessments, update case
                    progress, coordinate referrals, and record evaluation
                    results to maintain accurate and updated client records.
                </p>
            </div>

        </div>
    </main>

</div>

</div>
@if($credentials)
    @include('social-worker.cases.credentials')
@endif
@include('partials.footer')
