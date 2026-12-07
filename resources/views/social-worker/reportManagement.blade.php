@include('partials.header')
<div class="flex min-h-screen bg-slate-100 print:block print:bg-white">
    <div class="print:hidden">@include('partials.navSocialWorker')</div>
    <main class="min-w-0 flex-1 p-6 md:p-8">
        @include('partials.caseStatusReport', ['reportScope' => 'Cases in My Cases'])
    </main>
</div>
@include('partials.footer')
