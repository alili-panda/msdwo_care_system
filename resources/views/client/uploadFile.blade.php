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
                   Documents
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

            <!-- DOCUMENT UPLOAD -->
            <section id="documents"
                class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

                <h3 class="text-lg font-bold text-blue-950 mb-2">
                    Upload Required Documents
                </h3>

                <p class="text-sm text-slate-500 mb-5">
                    Upload supporting documents only when requested by
                    your assigned MSWDO social worker.
                </p>


                <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 mb-5">

                    <p class="text-sm text-blue-900 font-semibold">
                        Document Submission Reminder
                    </p>

                    <p class="text-xs text-blue-800 mt-1">
                        Please ensure that the uploaded documents are clear,
                        complete, and related to your case.
                    </p>

                </div>


                @if(session('success'))
                    <p role="status" class="mb-4 rounded-lg bg-green-50 p-3 text-green-800">{{ session('success') }}</p>
                @endif

                @if($errors->any())
                    <ul role="alert" class="mb-4 list-disc rounded-lg bg-red-50 p-3 pl-8 text-red-800">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                <div id="document-requests" class="mb-6 scroll-mt-4">
                    <h4 class="font-semibold text-blue-950">Document Requests</h4>
                    <ul class="mt-2 space-y-3">
                        @forelse($documentRequests as $documentRequest)
                            <li class="rounded-lg border border-slate-200 p-4">
                                <p class="text-sm text-slate-600">Case {{ $documentRequest->case_number }}</p>
                                <p class="font-semibold text-slate-800">{{ $documentRequest->title }}</p>
                                @if($documentRequest->instructions)
                                    <p class="mt-1 whitespace-pre-wrap wrap-anywhere text-sm text-slate-700">{{ $documentRequest->instructions }}</p>
                                @endif
                                @if($documentRequest->submitted_document)
                                    <p class="mt-2 text-sm text-green-800">Submitted</p>
                                @else
                                    <form action="{{ route('client.uploadFile.store') }}" method="POST" enctype="multipart/form-data"
                                        class="mt-3 flex flex-wrap items-end gap-3">
                                        @csrf
                                        <input type="hidden" name="case_id" value="{{ $documentRequest->vawc_intake_id }}">
                                        <input type="hidden" name="document_request_id" value="{{ $documentRequest->id }}">
                                        <div>
                                            <label for="document-request-{{ $documentRequest->id }}" class="mb-1 block text-sm font-semibold">File (PDF, JPG, or PNG, up to 10 MB)</label>
                                            <input id="document-request-{{ $documentRequest->id }}" type="file" name="document"
                                                accept=".pdf,.jpg,.jpeg,.png" required class="block max-w-full text-sm">
                                        </div>
                                        <button type="submit" class="rounded-lg bg-blue-950 px-4 py-2 text-sm font-semibold text-white">Submit Requested File</button>
                                    </form>
                                @endif
                            </li>
                        @empty
                            <li class="text-sm text-slate-600">You have no document requests.</li>
                        @endforelse
                    </ul>
                </div>

                @if($cases->isEmpty())
                    <p class="text-sm text-slate-600">A case must be linked to your account before you can upload documents.</p>
                @else
                <form action="{{ route('client.uploadFile.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf
                    <label for="case-id" class="mb-1 block font-semibold text-slate-700">Case</label>
                    <select id="case-id" name="case_id" required class="mb-4 w-full rounded-lg border border-slate-300 bg-white p-2">
                        <option value="">Choose a case</option>
                        @foreach($cases as $case)
                            <option value="{{ $case->id }}"
                                @selected((string) old('case_id', request()->query('case', $cases->count() === 1 ? $case->id : '')) === (string) $case->id)>
                                {{ $case->case_number }}
                            </option>
                        @endforeach
                    </select>

                    <div class="border-2 border-dashed border-slate-300
                                rounded-xl p-8 text-center">

                        <div class="text-4xl mb-3 text-blue-700">
                            ⇧
                        </div>

                        <p class="font-semibold text-slate-700 mb-2">
                            Select a document to upload
                        </p>

                        <p class="text-xs text-slate-500 mb-5">
                            PDF, JPG, or PNG, up to 10 MB
                        </p>

                        <input
                            id="supporting-document"
                            type="file"
                            name="document"
                            accept=".pdf,.jpg,.jpeg,.png"
                            aria-label="Supporting document"
                            required
                            aria-describedby="document-size-error"
                            class="block w-full max-w-md mx-auto text-sm text-slate-500"
                        >
                        <p id="document-size-error" role="alert" class="mt-2 text-sm text-red-700" hidden></p>

                    </div>


                    <button type="submit"
                        class="mt-5 bg-blue-950 hover:bg-blue-800
                               text-white px-6 py-3 rounded-lg
                               text-sm font-semibold transition">

                        Upload Document

                    </button>

                </form>

                @foreach($cases as $case)
                    @if($case->documents->isNotEmpty())
                        <h4 class="mt-6 font-semibold text-blue-950">Uploaded for case {{ $case->case_number }}</h4>
                        <ul class="mt-2 list-disc pl-5 text-sm text-slate-700">
                            @foreach($case->documents as $document)
                                <li class="mb-2">
                                    <form action="{{ route('client.uploadFile.destroy', [$case->id, $document]) }}" method="POST"
                                        onsubmit="return confirm('Remove this document from your case?');"
                                        class="flex flex-wrap items-center gap-3">
                                        @csrf
                                        @method('DELETE')
                                        @php($documentName = \Illuminate\Support\Str::after($document, '_'))
                                        <span class="break-all">{{ $documentName }}</span>
                                        <button type="submit" aria-label="Remove {{ $documentName }}"
                                            class="rounded-lg border border-red-200 px-3 py-1 font-semibold text-red-700 hover:bg-red-50">
                                            Remove
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @endforeach
                @endif

            </section>

        </div>

    </main>

</div>

</div>
@if($cases->isNotEmpty())
    <script>
        const documentInput = document.getElementById('supporting-document');
        const documentSizeError = document.getElementById('document-size-error');
        const documentSizeLimit = 10 * 1024 * 1024;

        documentInput.addEventListener('change', () => {
            const file = documentInput.files[0];
            const message = file && file.size > documentSizeLimit
                ? 'This file is larger than 10 MB. Choose a smaller file.'
                : '';

            documentInput.setCustomValidity(message);
            documentSizeError.textContent = message;
            documentSizeError.hidden = !message;
        });
    </script>
@endif
@include('partials.footer')
