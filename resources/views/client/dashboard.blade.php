@include('partials.header')

<div class="bg-slate-100 font-sans">

<div class="flex min-h-screen">
@include('partials.navClient')

    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0">

        <!-- HEADER -->
        <header class="bg-white shadow-sm px-8 py-5 flex justify-between items-center">

            <div>
                <h2 class="text-xl font-bold text-blue-950">
                    Client Dashboard
                </h2>

                <p class="text-sm text-slate-500">
                    Monitor your case progress and submit required documents.
                </p>
            </div>

            <!-- USER PROFILE -->
            <div class="flex items-center gap-3">

                <div class="text-right">
                    <p class="font-semibold text-slate-800">
                        {{ Auth::user()->name }}
                    </p>

                    <p class="text-xs text-slate-500">
                        Client
                    </p>
                </div>

                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-900
                            flex items-center justify-center font-bold">

                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                </div>

            </div>

        </header>


        <!-- DASHBOARD BODY -->
        <div class="p-8">

            <!-- WELCOME BANNER -->
            <div class="bg-gradient-to-r from-blue-950 to-blue-800
                        rounded-2xl p-7 text-white mb-8">

                <h2 class="text-2xl font-bold mb-2">
                    Welcome, {{ Auth::user()->name }}!
                </h2>

                <p class="text-blue-100 text-sm">
                    Stay informed about your case progress through MSWDO CARE.
                    You can also submit supporting documents when requested
                    by your assigned social worker.
                </p>

            </div>


            <div class="mb-8 grid gap-6 md:grid-cols-2">
                <a href="{{ route('client.caseStatus') }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:border-blue-300">
                    <p class="text-sm font-semibold text-slate-600">Cases linked to your account</p>
                    <p class="mt-2 text-2xl font-bold text-blue-950">{{ $cases->count() }}</p>
                    <p class="mt-2 text-sm text-blue-800">View case status</p>
                </a>
                <a href="{{ route('client.uploadFile') }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:border-blue-300">
                    <p class="text-sm font-semibold text-slate-600">Uploaded documents</p>
                    <p class="mt-2 text-2xl font-bold text-blue-950">{{ $documentCount }}</p>
                    <p class="mt-2 text-sm text-blue-800">Manage documents</p>
                </a>
            </div>

            <section id="case-status" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="mb-5 text-lg font-bold text-blue-950">My Case Status</h3>
                @include('client.caseCards')
            </section>

        </div>

    </main>

</div>

</div>
@include('partials.footer')
