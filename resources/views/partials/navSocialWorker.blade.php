<style>
    #social-worker-mobile-bar, #social-worker-menu-backdrop { display: none; }

    @media screen and (width < 64rem) {
        body:has(#social-worker-mobile-bar) { padding-top: 3.5rem; }

        #social-worker-mobile-bar {
            display: flex;
            align-items: center;
            position: fixed;
            inset: 0 0 auto;
            height: 3.5rem;
            padding-inline: 1rem;
            background: #172554;
            color: white;
            z-index: 50;
        }

        #social-worker-menu-toggle {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            min-height: 2.75rem;
            padding-inline: .5rem;
            font-weight: 600;
            cursor: pointer;
        }

        #social-worker-sidebar {
            display: none;
            position: fixed;
            inset: 3.5rem auto 0 0;
            width: min(16rem, 100%);
            min-height: 0;
            overflow-y: auto;
            z-index: 40;
        }

        #social-worker-sidebar[data-open] { display: flex; }

        #social-worker-menu-backdrop:not([hidden]) {
            display: block;
            position: fixed;
            inset: 3.5rem 0 0;
            background: rgb(0 0 0 / 40%);
            z-index: 39;
        }
    }
</style>

<div id="social-worker-mobile-bar">
    <button id="social-worker-menu-toggle" type="button" aria-expanded="false" aria-controls="social-worker-sidebar">
        <span aria-hidden="true" data-menu-icon class="text-xl leading-none">☰</span>
        <span data-menu-label>Menu</span>
    </button>
</div>
<div id="social-worker-menu-backdrop" aria-hidden="true" hidden></div>

<!-- SIDEBAR -->
<aside id="social-worker-sidebar"
    class="w-64 bg-blue-950 text-white flex flex-col min-h-screen">

    {{-- Logo and System Name --}}
    <div class="px-6 py-6 border-b border-blue-900">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/mswdo-logo.jpg') }}"
                 alt="MSWDO Logo"
                 class="w-12 h-12 rounded-full bg-white object-contain p-1">

            <div>
                <h1 class="font-extrabold text-lg">MSWDO CARE</h1>
                <p class="text-xs text-blue-300">Social Worker Portal</p>
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 px-4 py-6 space-y-2">

        <p class="text-xs uppercase tracking-widest text-blue-400 px-3 mb-3">
            Workspace
        </p>

        {{-- Dashboard --}}
        <a href="/social-worker/dashboard"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition
           {{ request()->is('social-worker/dashboard')
                ? 'bg-blue-700 text-white font-semibold shadow-md'
                : 'text-blue-100 hover:bg-blue-900' }}">
            <span>▦</span> Dashboard
        </a>

        {{-- My Cases --}}
        <a href="/social-worker/myCases"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition
           {{ request()->is('social-worker/myCases*')
                ? 'bg-blue-700 text-white font-semibold shadow-md'
                : 'text-blue-100 hover:bg-blue-900' }}">
            <span>▤</span> My Cases
        </a>

        {{-- Referral Management --}}
        <a href="/social-worker/referralManagement"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition
           {{ request()->is('social-worker/referralManagement*')
                ? 'bg-blue-700 text-white font-semibold shadow-md'
                : 'text-blue-100 hover:bg-blue-900' }}">
            <span>↗</span> Referral Management
        </a>

        <p class="text-xs uppercase tracking-widest text-blue-400 px-3 pt-6 mb-3">
            Records
        </p>

        {{-- Reports --}}
        <a href="/social-worker/reportManagement"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition
           {{ request()->is('social-worker/reportManagement*')
                ? 'bg-blue-700 text-white font-semibold shadow-md'
                : 'text-blue-100 hover:bg-blue-900' }}">
            <span>▥</span> Reports
        </a>

        {{-- My Profile --}}
        <a href="{{ route('social-worker.myProfile') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition
           {{ request()->is('social-worker/myProfile*')
                ? 'bg-blue-700 text-white font-semibold shadow-md'
                : 'text-blue-100 hover:bg-blue-900' }}">
            <span>♙</span> My Profile
        </a>

    </nav>

    {{-- Footer --}}
    <div class="p-4 border-t border-blue-900">
        <p class="text-xs text-blue-400">
            MSWDO Virac, Catanduanes
        </p>
        <p class="text-xs text-blue-500 mt-1">
            © {{ date('Y') }} MSWDO CARE
        </p>
    </div>

</aside>

<script>
    (() => {
        const toggle = document.getElementById('social-worker-menu-toggle');
        const icon = toggle.querySelector('[data-menu-icon]');
        const label = toggle.querySelector('[data-menu-label]');
        const sidebar = document.getElementById('social-worker-sidebar');
        const backdrop = document.getElementById('social-worker-menu-backdrop');
        const desktop = window.matchMedia('(min-width: 64rem)');

        function setOpen(open, restoreFocus = false) {
            toggle.setAttribute('aria-expanded', String(open));
            icon.textContent = open ? '×' : '☰';
            label.textContent = open ? 'Close menu' : 'Menu';
            sidebar.toggleAttribute('data-open', open);
            backdrop.hidden = !open;

            if (open) {
                sidebar.querySelector('a').focus();
            } else if (restoreFocus) {
                toggle.focus();
            }
        }

        toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true', true));
        backdrop.addEventListener('click', () => setOpen(false, true));
        desktop.addEventListener('change', () => setOpen(false));
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
                setOpen(false, true);
            }
        });
    })();
</script>
