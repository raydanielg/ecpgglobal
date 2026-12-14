<x-legal-page title="Cookie Policy" intro="This policy explains how ECPG GLOBAL, a strategic initiative of Xerin Logistics Limited within Xerin Group Limited, uses cookies and similar technologies on this website.">
    <h2 class="text-lg font-semibold text-ecpg-navy">What cookies we use</h2>
    <p>
        This website uses a small number of cookies and similar storage technologies.
        Strictly necessary cookies keep the site secure and functioning — for example,
        session and security cookies required for forms and authenticated areas. These
        cannot be switched off.
    </p>

    <h2 class="text-lg font-semibold text-ecpg-navy">Optional cookies</h2>
    <p>
        Where enabled, optional preference and analytics cookies help us understand how
        the website is used so we can improve it. Optional cookies are only set with
        your consent, which you can change at any time below.
    </p>

    <h2 id="cookie-preferences" class="scroll-mt-32 text-lg font-semibold text-ecpg-navy">Cookie Preferences</h2>
    <p>Manage your optional cookie preferences below. Your choice is stored in this browser.</p>

    <div class="rounded-lg border border-gray-200 bg-gray-50 p-6" id="cookie-preferences-panel">
        <div class="space-y-4">
            <div class="flex items-start justify-between gap-6">
                <div>
                    <p class="font-semibold text-ecpg-navy">Strictly necessary</p>
                    <p class="mt-1 text-xs text-gray-500">Required for security, forms and sessions. Always on.</p>
                </div>
                <span class="rounded-full bg-ecpg-navy/10 px-3 py-1 text-xs font-medium text-ecpg-navy">Always on</span>
            </div>
            <div class="flex items-start justify-between gap-6 border-t border-gray-200 pt-4">
                <div>
                    <p class="font-semibold text-ecpg-navy">Analytics &amp; performance</p>
                    <p class="mt-1 text-xs text-gray-500">Anonymous usage measurement to improve the website.</p>
                </div>
                <label class="relative inline-flex cursor-pointer items-center">
                    <input type="checkbox" id="cookie-analytics" class="peer sr-only">
                    <span class="h-6 w-11 rounded-full bg-gray-300 transition-colors peer-checked:bg-ecpg-orange peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-ecpg-orange after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-transform peer-checked:after:translate-x-5"></span>
                    <span class="sr-only">Toggle analytics cookies</span>
                </label>
            </div>
            <div class="flex items-start justify-between gap-6 border-t border-gray-200 pt-4">
                <div>
                    <p class="font-semibold text-ecpg-navy">Functional preferences</p>
                    <p class="mt-1 text-xs text-gray-500">Remembers choices such as language or region.</p>
                </div>
                <label class="relative inline-flex cursor-pointer items-center">
                    <input type="checkbox" id="cookie-functional" class="peer sr-only">
                    <span class="h-6 w-11 rounded-full bg-gray-300 transition-colors peer-checked:bg-ecpg-orange peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-ecpg-orange after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-transform peer-checked:after:translate-x-5"></span>
                    <span class="sr-only">Toggle functional cookies</span>
                </label>
            </div>
        </div>
        <p id="cookie-preferences-status" class="mt-4 hidden text-xs font-medium text-green-700" role="status">Preferences saved.</p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var stored = {};
            try { stored = JSON.parse(localStorage.getItem('ecpg_cookie_consent') || '{}'); } catch (e) {}
            ['analytics', 'functional'].forEach(function (key) {
                var el = document.getElementById('cookie-' + key);
                el.checked = stored[key] === true;
                el.addEventListener('change', function () {
                    stored[key] = el.checked;
                    localStorage.setItem('ecpg_cookie_consent', JSON.stringify(stored));
                    document.getElementById('cookie-preferences-status').classList.remove('hidden');
                });
            });
        });
    </script>

    <h2 class="text-lg font-semibold text-ecpg-navy">Changes to this policy</h2>
    <p>
        We may update this policy as the website develops. Material changes will be
        reflected on this page. Questions about cookies can be sent through our
        <a href="{{ route('contact') }}" class="font-medium text-ecpg-navy underline underline-offset-2">contact page</a>.
    </p>
</x-legal-page>
