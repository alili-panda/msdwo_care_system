@include('partials.header')


<div class="bg-slate-100 font-sans">

<div class="min-h-screen flex">
    
@include('partials.navAdmin')

       {{-- MAIN CONTENT --}}
    <main class="flex-1 min-w-0 p-6 lg:p-8">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-800">
                    Referral Management
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Monitor and track referrals made to partner agencies.
                </p>
            </div>

            <span class="text-sm text-slate-500">
                Administration Panel
            </span>
        </div>

        {{-- SUMMARY CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">

            {{-- Total Referrals --}}
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-sm text-slate-500">Total Referrals</p>
                <h2 class="text-3xl font-extrabold text-slate-800 mt-2">{{ $counts->sum() }}</h2>
                <p class="text-xs text-slate-400 mt-2">All recorded referrals</p>
            </div>

            {{-- Pending --}}
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-sm text-slate-500">Pending</p>
                <h2 class="text-3xl font-extrabold text-amber-600 mt-2">{{ $counts->get('pending', 0) }}</h2>
                <p class="text-xs text-slate-400 mt-2">Awaiting response</p>
            </div>

            {{-- In Progress --}}
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-sm text-slate-500">In Progress</p>
                <h2 class="text-3xl font-extrabold text-blue-600 mt-2">{{ $counts->get('in_progress', 0) }}</h2>
                <p class="text-xs text-slate-400 mt-2">Being processed</p>
            </div>

            {{-- Completed --}}
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-sm text-slate-500">Completed</p>
                <h2 class="text-3xl font-extrabold text-green-600 mt-2">{{ $counts->get('completed', 0) }}</h2>
                <p class="text-xs text-slate-400 mt-2">Successfully completed</p>
            </div>

        </div>

        {{-- REFERRAL RECORDS --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">

            {{-- TABLE HEADER --}}
            <div class="p-6 border-b border-slate-200">

                <h2 class="text-lg font-bold text-slate-800">
                    Referral Records
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    View and monitor referrals and their current progress.
                </p>

                @if(session('success'))
                    <p role="status" class="mt-4 text-sm text-green-700">{{ session('success') }}</p>
                @endif
                @error('referral_status')
                    <p role="alert" class="mt-4 text-sm text-red-700">{{ $message }}</p>
                @enderror

                {{-- SEARCH AND FILTER --}}
                <form method="GET" action="{{ route('admin.referral') }}"
                    class="flex flex-col md:flex-row gap-3 mt-5">

                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search referral ID, case ID, or agency..."
                        class="flex-1 border border-slate-300 rounded-lg px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500">

                    <select name="status"
                        class="border border-slate-300 rounded-lg px-4 py-2.5 text-sm">

                        <option value="">All Status</option>
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                        @endforeach

                    </select>

                    <button type="submit"
                        class="bg-blue-950 text-white px-6 py-2.5 rounded-lg text-sm hover:bg-blue-900 transition">
                        Search
                    </button>

                </form>

            </div>

            {{-- REFERRAL TABLE --}}
            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4">Referral ID</th>
                            <th class="px-6 py-4">Case ID</th>
                            <th class="px-6 py-4">Receiving Agency</th>
                            <th class="px-6 py-4">Referral Date</th>
                            <th class="px-6 py-4">Social Worker</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($referrals as $referral)

                            <tr class="hover:bg-slate-50 transition">

                                <td class="px-6 py-4 font-semibold text-blue-950">
                                    {{ sprintf('REF-%03d', $referral->id) }}
                                </td>

                                <td class="px-6 py-4 text-slate-700">
                                    {{ $referral->case_number }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $referral->receiving_agency }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ \Illuminate\Support\Carbon::parse($referral->referral_date)->format("M d, Y") }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $referral->worker_name ?? 'Unassigned' }}
                                </td>

                                <td class="px-6 py-4">

                                    @if($referral->status === 'pending')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                            Pending
                                        </span>

                                    @elseif($referral->status === 'in_progress')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                            In Progress
                                        </span>

                                    @elseif($referral->status === 'completed')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            Completed
                                        </span>

                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Declined
                                        </span>
                                    @endif

                                </td>

                                <td class="px-6 py-4 text-center">
                                    <details>
                                        <summary class="cursor-pointer text-blue-700 font-semibold hover:text-blue-900">View Details</summary>
                                        <form method="POST" action="{{ route('admin.referral.update', $referral->id) }}" class="mt-2 flex flex-wrap items-center justify-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="referral_status" aria-label="Referral status" class="rounded-lg border border-slate-300 px-2 py-1 text-sm">
                                                @foreach($statuses as $key => $label)
                                                    <option value="{{ $key }}" @selected($referral->status === $key)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="font-semibold text-blue-700 hover:text-blue-900">Save Status</button>
                                        </form>
                                    </details>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- TABLE FOOTER --}}
            <div class="px-6 py-4 border-t border-slate-200 flex justify-between items-center">

                <p class="text-xs text-slate-500">
                    Showing {{ $referrals->count() }} of {{ $referrals->total() }} referral records
                </p>

                {{ $referrals->links() }}

            </div>

        </div>

        {{-- FOOTER --}}
        <p class="text-xs text-slate-400 mt-6 text-center">
            © {{ date('Y') }} MSWDO CARE | MSWDO Virac, Catanduanes
        </p>

    </main>

</div>

</div>

@include('partials.footer')