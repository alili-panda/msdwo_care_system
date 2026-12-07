<style>
    #client-credentials {
        width: min(36rem, calc(100% - 2rem));
        max-height: calc(100% - 2rem);
        margin: auto;
        padding: 1.5rem;
        border-radius: .75rem;
        background: white;
        color: #172b42;
        overflow-wrap: anywhere;
    }

    #client-credentials::backdrop { background: rgb(15 23 42 / .6); }

    @media print {
        #my-cases-page, #client-credentials .no-print { display: none !important; }
        #client-credentials {
            position: static;
            width: auto;
            max-width: none;
            max-height: none;
            margin: 0;
            padding: 0;
        }
        #client-credentials::backdrop { display: none; }
    }
</style>

<dialog id="client-credentials" aria-labelledby="client-credentials-title">
    <h1 id="client-credentials-title" class="text-xl font-bold">MSWDO Client Login Slip</h1>
    <p class="no-print mt-2 text-sm text-slate-600">Print this slip for the client before closing. You are still signed in as a social worker.</p>

    <dl class="my-4 space-y-3 rounded-lg border border-slate-200 p-4">
        <div>
            <dt class="font-semibold">Client</dt>
            <dd>{{ $credentials['name'] }}</dd>
        </div>
        <div>
            <dt class="font-semibold">Email</dt>
            <dd>{{ $credentials['email'] }}</dd>
        </div>
        <div>
            <dt class="font-semibold">Temporary password</dt>
            <dd class="font-mono text-lg">{{ $credentials['password'] }}</dd>
        </div>
        <div>
            <dt class="font-semibold">Login address</dt>
            <dd>{{ route('login') }}</dd>
        </div>
    </dl>

    <p>On your own device, open the login address and enter the email and password above. Keep this slip private.</p>

    <form method="dialog" class="no-print mt-5 flex flex-wrap justify-end gap-3">
        <button type="button" onclick="window.print()" class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white">Print Login Slip</button>
        <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2" autofocus>Close</button>
    </form>
</dialog>

<script>
    const credentialsDialog = document.getElementById('client-credentials');

    credentialsDialog.addEventListener('close', () => credentialsDialog.remove());
    window.addEventListener('pagehide', () => credentialsDialog.remove(), { once: true });
    credentialsDialog.showModal();
</script>
