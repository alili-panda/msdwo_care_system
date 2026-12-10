<form action="{{ route('client.uploadFile.store') }}" method="POST" enctype="multipart/form-data"
    class="mt-3 flex flex-wrap items-end gap-3">
    @csrf
    <input type="hidden" name="case_id" value="{{ $caseId }}">
    <input type="hidden" name="{{ $targetField }}" value="{{ $targetValue }}">
    <div class="min-w-0">
        <label for="{{ $inputId }}" class="mb-1 block text-sm font-semibold">File (PDF, JPG, or PNG, up to 10 MB)</label>
        <input id="{{ $inputId }}" type="file" name="document"
            accept=".pdf,.jpg,.jpeg,.png" required class="block max-w-full text-sm">
    </div>
    <button type="submit" class="rounded-lg bg-blue-950 px-4 py-2 text-sm font-semibold text-white">
        {{ $buttonLabel }}
    </button>
</form>
