<x-legal title="Cookie Policy" description="The cookies Ovia uses, why we use them and how you can control them.">
    <p>Cookies are small files a website saves in your browser. This page explains which ones {{ config('ovia.name') }} uses and how to control them.</p>

    <h2>Cookies we use</h2>
    <div class="scroll">
        <table>
            <thead><tr><th>Name</th><th>What it does</th><th>How long</th><th>Type</th></tr></thead>
            <tbody>
                <tr><td>laravel-session</td><td>Keeps you logged in and remembers your cart while you browse.</td><td>Until you close the browser, or about 2 hours of inactivity</td><td>Essential</td></tr>
                <tr><td>XSRF-TOKEN</td><td>Protects forms and buttons from being misused by other websites.</td><td>Same as above</td><td>Essential</td></tr>
                <tr><td>remember_customer_...</td><td>Keeps you logged in on this device if you choose "Keep me logged in".</td><td>Long-lasting, until you log out</td><td>Essential</td></tr>
                @if(config('ovia.analytics_id'))
                    <tr><td>_ga, _ga_...</td><td>Google Analytics: counts visits and shows which pages are popular.</td><td>Up to 2 years</td><td>Analytics (only if you accept)</td></tr>
                @endif
            </tbody>
        </table>
    </div>
    <p>We also save your cookie choice in your browser's storage under the name <code>ovia_consent</code>, so we do not ask you every time.</p>

    <h2>Essential cookies</h2>
    <p>These are needed for the site to work, for example to log in and to place an order. They do not need your consent and cannot be switched off in our settings. You can block them in your browser, but ordering will stop working.</p>

    @if(config('ovia.analytics_id'))
        <h2>Analytics cookies</h2>
        <p>These are off until you accept them. They give us anonymous statistics so we can improve the site. You can change your mind at any time.</p>
    @else
        <h2>Analytics and advertising</h2>
        <p>We do not use analytics or advertising cookies.</p>
    @endif

    <h2>Other companies' services</h2>
    <p>To load the site quickly we use fonts from Google Fonts and, in some cases, scripts from a content delivery network. When your browser fetches them, that company receives your IP address and browser details. They do not set cookies for us.</p>

    <h2>Your choices</h2>
    <p>You can change your choice here at any time:</p>
    <p><button type="button" onclick="window.dispatchEvent(new CustomEvent('open-cookie-settings'))" class="rounded-full bg-[#0b3d1e] px-6 py-3 font-bold text-white transition hover:bg-[#9a521c]">Open cookie settings</button></p>
    <p>You can also delete or block cookies in your browser settings. For how we handle personal data, read our <a href="/privacy">Privacy Policy</a>.</p>
</x-legal>