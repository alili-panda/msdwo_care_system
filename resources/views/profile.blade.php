@include('partials.header')

<div class="flex min-h-screen bg-slate-100">
    @include($navigation)

    <main class="min-w-0 flex-1 p-6 md:p-8">
        <h1 class="mb-6 text-2xl font-bold text-blue-950">My Profile</h1>

        <div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @if(session('success'))
                <p role="status" class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-900">{{ session('success') }}</p>
            @endif

            <form action="{{ request()->url() }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="profile-name" class="block text-sm font-medium text-slate-700">Name</label>
                    <input id="profile-name" name="name" type="text" value="{{ is_string(old('name', $user->name)) ? old('name', $user->name) : $user->name }}"
                        autocomplete="name" maxlength="255" required class="mt-1 w-full rounded-lg border border-slate-300 p-2">
                    @error('name')<p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="profile-email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input id="profile-email" name="email" type="email" value="{{ is_string(old('email', $user->email)) ? old('email', $user->email) : $user->email }}"
                        autocomplete="email" maxlength="255" required class="mt-1 w-full rounded-lg border border-slate-300 p-2">
                    @error('email')<p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <dl>
                    <dt class="text-sm font-medium text-slate-600">Role</dt>
                    <dd class="mt-1 text-slate-900">{{ $roleLabel }}</dd>
                </dl>
                <button type="submit" class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">
                    Save Changes
                </button>
            </form>

            <form action="{{ url('/logout') }}" method="POST" class="mt-6 border-t border-slate-200 pt-4">
                @csrf
                <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-50">
                    Log Out
                </button>
            </form>
        </div>
    </main>
</div>

@include('partials.footer')
