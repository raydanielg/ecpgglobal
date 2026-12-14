{{-- Cookie consent banner + preferences modal --}}
<div id="cookie-banner" class="fixed inset-x-0 bottom-0 z-[60] hidden" role="dialog" aria-label="Cookie consent" aria-describedby="cookie-banner-text">
    <div class="mx-auto max-w-7xl px-4 pb-4 sm:px-6 lg:px-8">
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-2xl sm:flex sm:items-center sm:justify-between sm:gap-8">
            <div class="flex items-start gap-3">
                <x-site.icon name="cookie" class="mt-0.5 w-5 h-5 shrink-0 text-ecpg-orange" />
                <p id="cookie-banner-text" class="text-sm leading-relaxed text-gray-600">
                    We use essential cookies to keep this site working and optional cookies to improve it.
                    You can accept all, reject non-essential cookies, or customise your choices. See our
                    <a href="{{ route('legal.cookie-policy') }}" class="font-medium text-ecpg-navy underline underline-offset-2 hover:text-ecpg-orange">Cookie Policy</a>.
                </p>
            </div>
            <div class="mt-4 flex shrink-0 flex-wrap gap-2 sm:mt-0">
                <button type="button" data-cookie-action="reject" class="rounded-md border border-gray-300 px-4 py-2 text-xs font-semibold text-ecpg-navy hover:bg-gray-50 transition-colors">
                    Reject non-essential
                </button>
                <button type="button" data-cookie-action="customize" class="rounded-md border border-gray-300 px-4 py-2 text-xs font-semibold text-ecpg-navy hover:bg-gray-50 transition-colors">
                    Customise
                </button>
                <button type="button" data-cookie-action="accept" class="rounded-md bg-ecpg-orange px-4 py-2 text-xs font-semibold text-white hover:bg-ecpg-orange-dark transition-colors">
                    Accept all
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Preferences modal --}}
<div id="cookie-modal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Cookie preferences">
    <div class="absolute inset-0 bg-ecpg-navy/60 backdrop-blur-sm" data-cookie-action="close"></div>
    <div class="relative w-full max-w-md rounded-lg bg-white p-7 shadow-2xl">
        <div class="flex items-start justify-between">
            <h2 class="text-lg font-semibold text-ecpg-navy">Cookie Preferences</h2>
            <button type="button" data-cookie-action="close" aria-label="Close" class="-m-1 rounded p-1 text-gray-400 hover:text-ecpg-navy">
                <x-site.icon name="x" class="w-5 h-5" />
            </button>
        </div>
        <p class="mt-2 text-sm text-gray-600">Choose which optional cookies may be set. Essential cookies are always on.</p>

        <div class="mt-6 space-y-4">
            <div class="flex items-start justify-between gap-6">
                <div>
                    <p class="text-sm font-semibold text-ecpg-navy">Strictly necessary</p>
                    <p class="mt-0.5 text-xs text-gray-500">Security, forms, sessions, your cookie choices.</p>
                </div>
                <span class="rounded-full bg-ecpg-navy/10 px-3 py-1 text-xs font-medium text-ecpg-navy">Always on</span>
            </div>
            <div class="flex items-start justify-between gap-6 border-t border-gray-100 pt-4">
                <div>
                    <p class="text-sm font-semibold text-ecpg-navy">Analytics &amp; performance</p>
                    <p class="mt-0.5 text-xs text-gray-500">Anonymous usage measurement.</p>
                </div>
                <label class="relative inline-flex cursor-pointer items-center">
                    <input type="checkbox" data-cookie-pref="analytics" class="peer sr-only">
                    <span class="h-6 w-11 rounded-full bg-gray-300 transition-colors peer-checked:bg-ecpg-orange after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-transform peer-checked:after:translate-x-5"></span>
                    <span class="sr-only">Toggle analytics cookies</span>
                </label>
            </div>
            <div class="flex items-start justify-between gap-6 border-t border-gray-100 pt-4">
                <div>
                    <p class="text-sm font-semibold text-ecpg-navy">Functional preferences</p>
                    <p class="mt-0.5 text-xs text-gray-500">Language, region and display choices.</p>
                </div>
                <label class="relative inline-flex cursor-pointer items-center">
                    <input type="checkbox" data-cookie-pref="functional" class="peer sr-only">
                    <span class="h-6 w-11 rounded-full bg-gray-300 transition-colors peer-checked:bg-ecpg-orange after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-transform peer-checked:after:translate-x-5"></span>
                    <span class="sr-only">Toggle functional cookies</span>
                </label>
            </div>
        </div>

        <div class="mt-7 flex gap-2">
            <button type="button" data-cookie-action="save" class="flex-1 rounded-md bg-ecpg-navy px-4 py-2.5 text-sm font-semibold text-white hover:bg-ecpg-navy-light transition-colors">
                Save preferences
            </button>
            <button type="button" data-cookie-action="accept" class="rounded-md bg-ecpg-orange px-4 py-2.5 text-sm font-semibold text-white hover:bg-ecpg-orange-dark transition-colors">
                Accept all
            </button>
        </div>
    </div>
</div>

<script>
    (function () {
        var KEY = 'ecpg_cookie_consent';
        var banner = document.getElementById('cookie-banner');
        var modal = document.getElementById('cookie-modal');
        var modalToggles = modal.querySelectorAll('[data-cookie-pref]');

        function read() {
            try { return JSON.parse(localStorage.getItem(KEY) || 'null'); } catch (e) { return null; }
        }
        function write(prefs) {
            prefs.necessary = true;
            prefs.ts = new Date().toISOString();
            localStorage.setItem(KEY, JSON.stringify(prefs));
            document.cookie = 'ecpg_consent=1; path=/; max-age=' + (60 * 60 * 24 * 365) + '; SameSite=Lax';
            document.dispatchEvent(new CustomEvent('ecpg:consent', { detail: prefs }));
        }
        function syncToggles(prefs) {
            document.querySelectorAll('[data-cookie-pref]').forEach(function (el) {
                el.checked = prefs && prefs[el.dataset.cookiePref] === true;
            });
        }
        function openModal() {
            syncToggles(read());
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        if (!read()) banner.classList.remove('hidden');

        document.addEventListener('click', function (e) {
            var trigger = e.target.closest('[data-cookie-action]');
            if (trigger) {
                var action = trigger.dataset.cookieAction;
                if (action === 'accept') { write({ analytics: true, functional: true }); banner.classList.add('hidden'); closeModal(); }
                if (action === 'reject') { write({ analytics: false, functional: false }); banner.classList.add('hidden'); closeModal(); }
                if (action === 'customize') { openModal(); }
                if (action === 'save') {
                    var prefs = {};
                    modalToggles.forEach(function (el) { prefs[el.dataset.cookiePref] = el.checked; });
                    write(prefs); banner.classList.add('hidden'); closeModal();
                }
                if (action === 'close') { closeModal(); }
                return;
            }
            // "Cookie Preferences" links anywhere on the site open the modal
            var link = e.target.closest('a[href*="cookie-preferences"]');
            if (link && !document.getElementById('cookie-preferences')) {
                e.preventDefault();
                openModal();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeModal();
        });

        // Keep the on-page preferences panel (cookie policy) in sync
        document.querySelectorAll('[data-cookie-pref]').forEach(function (el) {
            if (modal.contains(el)) return;
            el.addEventListener('change', function () {
                var prefs = read() || {};
                prefs[el.dataset.cookiePref] = el.checked;
                write(prefs);
                var status = document.getElementById('cookie-preferences-status');
                if (status) status.classList.remove('hidden');
            });
        });
        syncToggles(read());
    })();
</script>
