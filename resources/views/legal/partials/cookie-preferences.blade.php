<section id="cookie-preferences" class="mt-12 scroll-mt-32 border-t border-gray-100 pt-12">
    <h2 class="flex items-baseline gap-3 text-xl font-semibold tracking-tight text-ecpg-navy sm:text-2xl">
        <span class="font-mono text-sm font-normal text-ecpg-orange">＋</span>
        Cookie Preferences
    </h2>
    <div class="legal-body mt-5 text-[15px] leading-relaxed text-gray-600">
        <p>Manage your optional cookie preferences below. Your choice is stored in this browser and can be changed at any time.</p>
    </div>

    <div class="mt-6 rounded-lg border border-gray-200 bg-gray-50 p-6" id="cookie-preferences-panel">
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
                    <input type="checkbox" id="cookie-analytics" class="peer sr-only" data-cookie-pref="analytics">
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
                    <input type="checkbox" id="cookie-functional" class="peer sr-only" data-cookie-pref="functional">
                    <span class="h-6 w-11 rounded-full bg-gray-300 transition-colors peer-checked:bg-ecpg-orange peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-ecpg-orange after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-transform peer-checked:after:translate-x-5"></span>
                    <span class="sr-only">Toggle functional cookies</span>
                </label>
            </div>
        </div>
        <p id="cookie-preferences-status" class="mt-4 hidden text-xs font-medium text-green-700" role="status">Preferences saved.</p>
    </div>
</section>
