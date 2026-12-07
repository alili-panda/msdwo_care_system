@include('partials.header')

<div class="bg-slate-100 font-sans">

<div class="min-h-screen flex">

@include('partials.navSocialWorker')

    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0">

        <!-- HEADER -->
        <header class="bg-white border-b border-slate-200 px-4 md:px-8 py-5 flex flex-wrap justify-between items-center gap-y-4">

            <div>
                <h2 class="text-xl font-bold text-slate-800">
                    Social Worker Dashboard
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Manage your assigned cases and client services.
                </p>
            </div>

            <div class="flex items-center gap-4">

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

            @include('partials.caseDashboard', [
                'dashboardCards' => [
                    'My cases' => $caseCounts->sum(),
                    'Pending cases' => $caseCounts['pending'] ?? 0,
                    'In progress' => $caseCounts['in_progress'] ?? 0,
                    'Referred cases' => $caseCounts['referred'] ?? 0,
                ],
                'allCasesUrl' => route('social-worker.cases.index'),
                'canEditCases' => true,
                'quickActions' => [
                    'View My Cases' => route('social-worker.cases.index'),
                    'Conduct Assessment' => route('social-worker.cases.index').'#cases',
                    'Manage Referrals' => route('social-worker.referralManagement'),
                    'Generate Reports' => route('social-worker.reportManagement'),
                ],
            ])

        </div>
    </main>

</div>

</div>
@include('partials.footer')
