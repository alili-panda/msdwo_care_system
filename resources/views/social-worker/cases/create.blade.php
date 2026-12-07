@include('partials.header')
<div class="bg-slate-100 font-sans min-h-screen flex">
@include(($isAdminIntake ?? false) ? 'partials.navAdmin' : 'partials.navSocialWorker')
<main class="flex-1 min-w-0 p-6 md:p-8">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div><h1 class="text-2xl font-bold text-slate-800">{{ isset($intake) ? 'Edit VAWC Case' : 'Add VAWC Case' }}</h1><p class="text-slate-500">General Intake Form — MSWDO Virac</p></div>
        <a href="{{ route(($isAdminIntake ?? false) ? 'admin.caseAssignment' : 'social-worker.cases.index') }}" class="px-4 py-2 bg-white border rounded-lg">{{ ($isAdminIntake ?? false) ? 'Back to Case Assignment' : 'Back to My Cases' }}</a>
    </div>
    @if(isset($clientDocuments))
        <section id="client-documents" class="mb-6 rounded-xl border border-slate-200 bg-white p-6">
            <h2 class="text-lg font-bold text-slate-800">Client Documents</h2>
            @if(session('document_request_success'))
                <p role="status" class="mt-3 rounded-lg bg-green-50 p-3 text-sm text-green-800">{{ session('document_request_success') }}</p>
            @endif
            @if($intake->client_user_id)
                <form method="POST" action="{{ route('social-worker.cases.document-requests.store', $intake->id) }}" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label for="requested-document-title" class="block font-medium">Document to request</label>
                        <input id="requested-document-title" name="title" value="{{ old('title') }}" required maxlength="150"
                            class="mt-1 w-full rounded-lg border border-slate-300 p-2">
                        @error('title')<p role="alert" class="text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="document-request-instructions" class="block font-medium">Instructions for the client (optional)</label>
                        <textarea id="document-request-instructions" name="instructions" rows="2" maxlength="2000"
                            class="mt-1 w-full rounded-lg border border-slate-300 p-2">{{ old('instructions') }}</textarea>
                        @error('instructions')<p role="alert" class="text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white">Request Document</button>
                </form>
            @else
                <p class="mt-3 text-sm text-slate-600">Link a client account to this case to request a document.</p>
            @endif

            @if($documentRequests->isNotEmpty())
                <h3 class="mt-5 font-semibold text-slate-800">Document Requests</h3>
                <ul class="mt-2 divide-y divide-slate-200">
                    @foreach($documentRequests as $documentRequest)
                        <li class="flex flex-wrap items-center justify-between gap-2 py-3">
                            <span class="min-w-0 wrap-anywhere">{{ $documentRequest->title }}</span>
                            @if($documentRequest->submitted_document)
                                <a href="{{ route('social-worker.cases.document-requests.download', [$intake->id, $documentRequest->id]) }}"
                                    class="font-semibold text-blue-700 underline">Download submitted file</a>
                            @else
                                <span class="text-sm text-slate-600">Awaiting upload</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
            <h3 class="mt-5 font-semibold text-slate-800">Other Uploaded Documents</h3>
            <ul class="mt-3 space-y-2">
                @forelse($clientDocuments as $path)
                    @php($filename = basename($path))
                    <li>
                        <a href="{{ route('social-worker.cases.documents.download', [$intake->id, $filename]) }}"
                            class="break-all font-semibold text-blue-700 underline">
                            {{ \Illuminate\Support\Str::after($filename, '_') }}
                        </a>
                    </li>
                @empty
                    <li class="text-sm text-slate-600">The client hasn’t uploaded any documents for this case yet.</li>
                @endforelse
            </ul>
        </section>
    @endif
    @if($errors->any())
        <div role="alert" class="bg-red-100 text-red-800 p-4 rounded-lg mb-6"><strong>Please correct these fields:</strong><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul><p>Re-select any signature files before submitting again.</p></div>
    @endif
    <form action="{{ isset($intake) ? route('social-worker.cases.update', $intake->id) : route(($isAdminIntake ?? false) ? 'admin.cases.store' : 'social-worker.cases.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="space-y-6">
        @csrf
        @if(isset($intake)) @method('PUT') @endif
        <fieldset class="bg-white rounded-xl border border-slate-200 p-6">
            <legend class="font-bold text-lg px-2">Client login</legend>
            <label for="client-email" class="block font-medium">Client email *</label>
            <input id="client-email" type="email" name="client_email" list="client-email-options"
                data-lookup-url="{{ route('cases.client-emails') }}" value="{{ old('client_email', $caseValues['client_email'] ?? '') }}"
                maxlength="255" required class="w-full border rounded-lg p-3 mt-1">
            <datalist id="client-email-options"></datalist>
            @error('client_email')<p class="text-red-700">{{ $message }}</p>@enderror
            <p class="text-sm text-slate-500 mt-2">Use the same email for additional cases for this client. Each case you link is visible through that account’s existing login. A new email creates a client account and a printable temporary login.</p>
        </fieldset>
        @foreach(config('vawc.sections') as $sectionTitle => $fields)
            @if($loop->index === 4)
                @include('social-worker.cases.family')
            @endif
            <fieldset class="bg-white rounded-xl border border-slate-200 p-6">
                <legend class="font-bold text-lg text-slate-800 px-2">{{ $sectionTitle }}</legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach($fields as $field)
                        @continue($field['name'] === 'email')
                        @include('social-worker.cases.field', ['field' => $field])
                    @endforeach
                </div>
            </fieldset>
        @endforeach
        <fieldset class="bg-white rounded-xl border border-slate-200 p-6">
            <legend class="font-bold text-lg px-2">Case status</legend>
            <label for="case-status" class="block font-medium">Case status *</label>
            <select id="case-status" name="status" required class="w-full border rounded-lg p-3 mt-1">
                @foreach(['pending' => 'Pending', 'in_progress' => 'In progress', 'referred' => 'Referred', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $key => $label)
                    <option value="{{ $key }}" @selected(old('status', $caseValues['status'] ?? 'pending') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <label for="client-status-note" class="block font-medium mt-4">Update visible to the client</label>
            <textarea id="client-status-note" name="client_status_note" rows="3" maxlength="5000" class="w-full border rounded-lg p-3 mt-1">{{ old('client_status_note', $caseValues['client_status_note'] ?? '') }}</textarea>
            <p class="text-sm text-slate-500">Only this update and the status appear in the client portal. Internal assessment notes stay in the worker form.</p>
        </fieldset>
        @if($isAdminIntake ?? false)
            <div class="bg-white rounded-xl border border-slate-200 p-6">
                <label for="social-worker-id" class="block font-medium">Assign to social worker *</label>
                <select id="social-worker-id" name="social_worker_id" required class="w-full border rounded-lg p-3 mt-1">
                    <option value="">Select a social worker</option>
                    @foreach($workers as $worker)
                        <option value="{{ $worker->id }}" @selected(old('social_worker_id') == $worker->id)>{{ $worker->name }}</option>
                    @endforeach
                </select>
                @error('social_worker_id')<p class="text-red-700">{{ $message }}</p>@enderror
            </div>
            <fieldset class="bg-white rounded-xl border border-slate-200 p-6">
                <legend class="font-bold text-lg px-2">Referral (optional)</legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="receiving-agency" class="block font-medium">Receiving Agency</label>
                        <select id="receiving-agency" name="receiving_agency" class="w-full border rounded-lg p-3 mt-1">
                            <option value="">No referral</option>
                            @foreach($referralAgencies as $agency)
                                <option value="{{ $agency }}" @selected(old('receiving_agency') === $agency)>{{ $agency }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="referral-date" class="block font-medium">Referral Date</label>
                        <input id="referral-date" name="referral_date" type="date"
                            value="{{ old('referral_date', now()->toDateString()) }}" class="w-full border rounded-lg p-3 mt-1">
                    </div>
                </div>
            </fieldset>
        @endif
        <div class="flex flex-wrap gap-3 pb-8"><button type="submit" class="bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">{{ isset($intake) ? 'Update Case' : 'Save Case' }}</button><a href="{{ route('social-worker.cases.index') }}" class="px-6 py-3 border rounded-lg bg-white">Cancel</a></div>
    </form>
</main>
</div>
<script>
    (() => {
        const input = document.getElementById('client-email');
        const options = document.getElementById('client-email-options');
        let pendingRequest;
        let searchTimer;

        function queueLookup(delay) {
            clearTimeout(searchTimer);
            pendingRequest?.abort();
            options.replaceChildren();
            searchTimer = setTimeout(async () => {
                const request = new AbortController();
                pendingRequest = request;
                const url = new URL(input.dataset.lookupUrl);
                url.searchParams.set('search', input.value.trim());

                try {
                    const response = await fetch(url, {
                        signal: request.signal,
                        headers: { Accept: 'application/json' },
                    });
                    if (response.ok) {
                        const emails = await response.json();
                        if (!request.signal.aborted) {
                            options.replaceChildren(...emails.map(email => new Option(email, email)));
                        }
                    }
                } catch {
                    // The field also accepts a manually entered email.
                }
            }, delay);
        }

        input.addEventListener('focus', () => queueLookup(0));
        input.addEventListener('input', () => queueLookup(200));
    })();
</script>
@include('partials.footer')
