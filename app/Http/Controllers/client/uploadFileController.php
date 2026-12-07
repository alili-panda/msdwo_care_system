<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class uploadFileController extends Controller
{
    public function index(Request $request): Response
    {
        $client = $request->user();
        abort_unless($client?->role === 'client', 403);

        $cases = DB::table('vawc_intakes')
            ->where('client_user_id', $client->id)
            ->orderByDesc('id')
            ->get(['id', 'case_number']);

        foreach ($cases as $case) {
            $case->documents = collect(Storage::disk('local')->files("vawc/client-documents/{$case->id}"))
                ->map(fn (string $path) => basename($path));
        }

        $documentRequests = DB::table('case_document_requests as r')
            ->join('vawc_intakes as i', 'i.id', '=', 'r.vawc_intake_id')
            ->where('i.client_user_id', $client->id)->where('r.client_user_id', $client->id)
            ->latest('r.id')->get(['r.id', 'r.vawc_intake_id', 'r.title', 'r.instructions', 'r.submitted_document', 'i.case_number']);

        return response()->view('client.uploadFile', compact('cases', 'documentRequests'))
            ->header('Cache-Control', 'no-store, private');
    }

    public function store(Request $request): RedirectResponse
    {
        $client = $request->user();
        abort_unless($client?->role === 'client', 403);

        $document = $request->file('document');

        if ($document instanceof UploadedFile && ! $document->isValid()) {
            $message = match ($document->getError()) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The file exceeds the server upload limit. Choose a smaller PDF, JPG, or PNG.',
                UPLOAD_ERR_PARTIAL => 'The file upload was interrupted. Choose the file again and retry.',
                UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE => 'The server could not write the upload to temporary storage.',
                default => 'The server could not receive the file. Choose the file again and retry.',
            };

            throw ValidationException::withMessages(['document' => $message]);
        }

        $data = $request->validate([
            'case_id' => ['required', 'integer'],
            'document_request_id' => ['nullable', 'integer'],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ], [
            'document.max' => 'Choose a file no larger than 10 MB.',
            'document.mimes' => 'Choose a PDF, JPG, or PNG file.',
        ]);

        $case = DB::table('vawc_intakes')
            ->where('client_user_id', $client->id)
            ->where('id', $data['case_id'])
            ->firstOrFail(['id']);

        $originalName = pathinfo($document->getClientOriginalName(), PATHINFO_FILENAME);
        $safeName = Str::limit(Str::slug($originalName), 100, '') ?: 'document';
        $filename = Str::uuid().'_'.$safeName.'.'.$document->extension();

        if (isset($data['document_request_id'])) {
            $path = null;
            try {
                DB::transaction(function () use ($case, $client, $data, $document, $filename, &$path): void {
                    DB::table('vawc_intakes')->where('id', $case->id)
                        ->where('client_user_id', $client->id)->lockForUpdate()->firstOrFail();
                    $submission = DB::table('case_document_requests')->where('id', $data['document_request_id'])
                        ->where('vawc_intake_id', $case->id)->where('client_user_id', $client->id)
                        ->lockForUpdate()->firstOrFail();
                    if ($submission->submitted_document !== null) {
                        throw ValidationException::withMessages(['document' => 'A file has already been submitted for this request.']);
                    }

                    $path = $document->storeAs("vawc/client-document-requests/{$submission->id}", $filename, 'local');
                    if ($path === false) {
                        throw ValidationException::withMessages(['document' => 'The document could not be saved. Please try again.']);
                    }

                    DB::table('case_document_requests')->where('id', $submission->id)
                        ->update(['submitted_document' => $filename, 'updated_at' => now()]);
                });
            } catch (\Throwable $exception) {
                if (is_string($path)) {
                    Storage::disk('local')->delete($path);
                }

                throw $exception;
            }

            return redirect()->route('client.uploadFile')->withFragment('document-requests')
                ->with('success', 'Requested document submitted successfully.');
        }

        $path = $document->storeAs("vawc/client-documents/{$case->id}", $filename, 'local');

        if ($path === false) {
            return back()->withInput()->withErrors(['document' => 'The document could not be saved. Please try again.']);
        }

        return redirect()->route('client.uploadFile', ['case' => $case->id])
            ->with('success', 'Document uploaded successfully.');
    }

    public function destroy(Request $request, int $case, string $document): RedirectResponse
    {
        $client = $request->user();
        abort_unless($client?->role === 'client', 403);

        $intake = DB::table('vawc_intakes')
            ->where('client_user_id', $client->id)
            ->where('id', $case)
            ->firstOrFail(['id']);

        $path = "vawc/client-documents/{$intake->id}/{$document}";
        $redirect = redirect()->route('client.uploadFile', ['case' => $intake->id]);

        if (! Storage::disk('local')->delete($path)) {
            return $redirect->withErrors(['document' => 'The document could not be removed. Please try again.']);
        }

        return $redirect->with('success', 'Document removed.');
    }
}
