<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class clientDashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $client = $request->user();
        abort_unless($client?->role === 'client', 403);

        $cases = DB::table('vawc_intakes')
            ->where('client_user_id', $client->id)
            ->orderByDesc('id')
            ->get(['id', 'case_number', 'referred_admitted_date', 'status', 'client_status_note']);

        $disk = Storage::disk('local');
        $documentCount = $cases->sum(fn ($case) => count($disk->files("vawc/client-documents/{$case->id}")));

        return response()->view('client.dashboard', compact('cases', 'documentCount'))
            ->header('Cache-Control', 'no-store, private');
    }
}
