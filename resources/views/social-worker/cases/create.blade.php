@include('partials.header')
<div class="bg-slate-100 font-sans min-h-screen flex">
@include('partials.navSocialWorker')
<main class="flex-1 min-w-0 p-6 md:p-8">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div><h1 class="text-2xl font-bold text-slate-800">{{ isset($intake) ? 'Edit VAWC Case' : 'Add VAWC Case' }}</h1><p class="text-slate-500">General Intake Form — MSWDO Virac</p></div>
        <a href="{{ route('social-worker.cases.index') }}" class="px-4 py-2 bg-white border rounded-lg">Back to My Cases</a>
    </div>
    @if(isset($clientDocuments))
        <section id="client-documents" class="mb-6 rounded-xl border border-slate-200 bg-white p-6">
            <h2 class="text-lg font-bold text-slate-800">Client Documents</h2>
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
    <form action="{{ isset($intake) ? route('social-worker.cases.update', $intake->id) : route('social-worker.cases.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="space-y-6">
        @csrf
        @if(isset($intake)) @method('PUT') @endif
        <fieldset class="bg-white rounded-xl border border-slate-200 p-6">
            <legend class="font-bold text-lg px-2">Client login and case status</legend>
            <label for="client-email" class="block font-medium">Client email *</label>
            <input id="client-email" type="email" name="client_email" value="{{ old('client_email', $caseValues['client_email'] ?? '') }}" maxlength="255" required class="w-full border rounded-lg p-3 mt-1">
            @error('client_email')<p class="text-red-700">{{ $message }}</p>@enderror
            <p class="text-sm text-slate-500 mt-2">A new email creates a client user account and a printable temporary login. Editing a linked account keeps its password. An email already used by another account cannot be linked here.</p>
            <label for="case-status" class="block font-medium mt-4">Case status *</label>
            <select id="case-status" name="status" required class="w-full border rounded-lg p-3 mt-1">
                @foreach(['pending' => 'Pending', 'in_progress' => 'In progress', 'referred' => 'Referred', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $key => $label)
                    <option value="{{ $key }}" @selected(old('status', $caseValues['status'] ?? 'pending') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <label for="client-status-note" class="block font-medium mt-4">Update visible to the client</label>
            <textarea id="client-status-note" name="client_status_note" rows="3" maxlength="5000" class="w-full border rounded-lg p-3 mt-1">{{ old('client_status_note', $caseValues['client_status_note'] ?? '') }}</textarea>
            <p class="text-sm text-slate-500">Only this update and the status appear in the client portal. Internal assessment notes stay in the worker form.</p>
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
        <div class="flex flex-wrap gap-3 pb-8"><button type="submit" class="bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">{{ isset($intake) ? 'Update Case' : 'Save Case' }}</button><a href="{{ route('social-worker.cases.index') }}" class="px-6 py-3 border rounded-lg bg-white">Cancel</a></div>
    </form>
</main>
</div>
@include('partials.footer')
