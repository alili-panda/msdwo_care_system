@include('partials.header')


<div id="case-assignment-page" class="bg-slate-100 font-sans">

<div class="min-h-screen flex">
    
@include('partials.navAdmin')

      {{-- MAIN CONTENT --}}
    <main class="flex-1 min-w-0 p-6 lg:p-8">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-800">
                    Case Assignment
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Assign registered cases to authorized social workers.
                </p>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('admin.cases.create') }}" class="rounded-lg bg-blue-950 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-900">+ Add Case</a>
                <span class="text-sm text-slate-500">Administration Panel</span>
            </div>
        </div>

        {{-- SUMMARY CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">

            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-sm text-slate-500">Total Cases</p>
                <h2 class="text-3xl font-extrabold text-slate-800 mt-2">{{ $caseOptions->count() }}</h2>
                <p class="text-xs text-slate-400 mt-2">Registered cases</p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-sm text-slate-500">Unassigned Cases</p>
                <h2 class="text-3xl font-extrabold text-amber-600 mt-2">{{ $caseOptions->count() - $assignedCount }}</h2>
                <p class="text-xs text-slate-400 mt-2">Waiting for assignment</p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-sm text-slate-500">Assigned Cases</p>
                <h2 class="text-3xl font-extrabold text-blue-600 mt-2">{{ $assignedCount }}</h2>
                <p class="text-xs text-slate-400 mt-2">Assigned to social workers</p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-sm text-slate-500">Social Workers</p>
                <h2 class="text-3xl font-extrabold text-green-600 mt-2">{{ $workers->count() }}</h2>
                <p class="text-xs text-slate-400 mt-2">Registered accounts</p>
            </div>

        </div>

        {{-- ASSIGNMENT FORM --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm mb-8">

            <div class="p-6 border-b border-slate-200">
                <h2 class="text-lg font-bold text-slate-800">
                    Assign a Case
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Select a registered case and assign it to a social worker.
                </p>
            </div>

            <form action="{{ route('admin.caseAssignment.store') }}" method="POST" class="p-6">
                @csrf

                @if(session('success'))
                    <p role="status" class="text-sm text-green-700 mb-4">{{ session('success') }}</p>
                @endif
                @if($errors->any())
                    <ul role="alert" class="text-sm text-red-700 mb-4">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Case Reference Number
                        </label>
                        <select name="case_id" required
                            class="w-full border border-slate-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="">{{ $caseOptions->count() === $assignedCount ? 'No unassigned cases' : 'Select a case' }}</option>
                            @foreach($caseOptions->whereNull('worker_id') as $case)
                                <option value="{{ $case->id }}" @selected(old('case_id') == $case->id)>
                                    {{ $case->case_number }} - {{ trim($case->given_name.' '.$case->last_name) ?: 'Name unavailable' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Assign to Social Worker
                        </label>
                        <select name="social_worker_id" required
                            class="w-full border border-slate-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="">Select a social worker</option>
                            @foreach($workers as $worker)
                                <option value="{{ $worker->id }}" @selected(old('social_worker_id') == $worker->id)>
                                    {{ $worker->name }} ({{ trans_choice('{1} :count case|[0,*] :count cases', $workerCaseCounts->get($worker->id, 0)) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Assignment Date
                        </label>
                        <input type="date" name="assignment_date" required
                            value="{{ old('assignment_date', now()->toDateString()) }}"
                            class="w-full border border-slate-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Assignment Notes
                        </label>
                        <input type="text" name="notes" maxlength="5000" value="{{ old('notes') }}"
                            placeholder="Enter assignment notes (optional)"
                            class="w-full border border-slate-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                </div>

                <div class="flex justify-end mt-6">
                    <button type="submit"
                        class="bg-blue-950 hover:bg-blue-900 text-white px-6 py-3 rounded-lg text-sm font-semibold transition">
                        Assign Case
                    </button>
                </div>

            </form>

        </div>

        {{-- ASSIGNMENT RECORDS --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">

            <div class="p-6 border-b border-slate-200">
                <h2 class="text-lg font-bold text-slate-800">
                    Case Assignment Records
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    View the social workers assigned to each case.
                </p>

                <form method="GET" action="{{ route('admin.caseAssignment') }}"
                    class="flex flex-col md:flex-row gap-3 mt-5">

                    <input type="text" name="search"
                        value="{{ $search }}"
                        placeholder="Search case ID or social worker..."
                        class="flex-1 border border-slate-300 rounded-lg px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500">

                    <select name="status"
                        class="border border-slate-300 rounded-lg px-4 py-2.5 text-sm">
                        <option value="">All Assignments</option>
                        <option value="Assigned" @selected($status === 'Assigned')>Assigned</option>
                        <option value="Unassigned" @selected($status === 'Unassigned')>Unassigned</option>
                    </select>

                    <button type="submit"
                        class="bg-blue-950 text-white px-6 py-2.5 rounded-lg text-sm hover:bg-blue-900">
                        Search
                    </button>

                </form>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4">Case ID</th>
                            <th class="px-6 py-4">Client Name</th>
                            <th class="px-6 py-4">Case Category</th>
                            <th class="px-6 py-4">Social Worker</th>
                            <th class="px-6 py-4">Assignment Date</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($assignments as $assignment)

                            <tr class="hover:bg-slate-50">

                                <td class="px-6 py-4 font-semibold text-blue-950">
                                    {{ $assignment->case_number }}
                                </td>

                                <td class="px-6 py-4 text-slate-700">
                                    {{ trim($assignment->given_name.' '.$assignment->last_name) ?: '—' }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $categories->filter(fn ($label, $field) => $assignment->{$field})->implode(', ') ?: '—' }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $assignment->worker_name ?? 'Not yet assigned' }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $assignment->worker_id && $assignment->assignment_date ? \Illuminate\Support\Carbon::parse($assignment->assignment_date)->format('M d, Y') : '—' }}
                                </td>

                                <td class="px-6 py-4">
                                    @if($assignment->worker_id)
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            Assigned
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                            Unassigned
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="p-5 border-t border-slate-200">
                <p class="text-xs text-slate-500">
                    Showing {{ $assignments->count() }} of {{ $assignments->total() }} case records
                </p>
                {{ $assignments->links() }}
            </div>

        </div>

        {{-- FOOTER --}}
        <p class="text-xs text-slate-400 mt-6 text-center">
            © {{ date('Y') }} MSWDO CARE | MSWDO Virac, Catanduanes
        </p>

    </main>

</div>

</div>

@if($credentials)
    @include('social-worker.cases.credentials')
@endif
@include('partials.footer')
