<x-legal title="Privacy Policy" description="How Ovia collects, uses and protects your personal data when you order food from us.">
    <p>This policy explains how {{ config('ovia.legal_name') }} ("Ovia", "we", "us") handles your personal data when you use our website and order food from us. We follow the Data Protection Act, 2019 of Kenya.</p>

    <h2>1. Who we are</h2>
    <p>{{ config('ovia.legal_name') }} is the data controller for the information described here.</p>
    <ul>
        <li>Address: {{ config('ovia.street') }}, {{ config('ovia.city') }}, {{ config('ovia.country') }}</li>
        <li>Phone: <a href="tel:{{ config('ovia.phone') }}">{{ config('ovia.phone') }}</a></li>
        <li>Privacy questions: <a href="mailto:{{ config('ovia.privacy_email') }}">{{ config('ovia.privacy_email') }}</a></li>
        @if(config('ovia.odpc_registration'))
            <li>Data Protection Commissioner registration number: {{ config('ovia.odpc_registration') }}</li>
        @endif
    </ul>

    <h2>2. What we collect</h2>
    <ul>
        <li><strong>Account details:</strong> your name, phone number, optional email and a password (stored in a scrambled form that we cannot read).</li>
        <li><strong>Order details:</strong> the dishes you order, delivery address, delivery notes, order time and status.</li>
        <li><strong>Payment details:</strong> the M-Pesa phone number you pay from, the amount, the M-Pesa transaction code and whether the payment succeeded. We never see or store your M-Pesa PIN or card details.</li>
        <li><strong>Technical data:</strong> your IP address, browser and device type, and the pages you open, kept in our server logs for security and troubleshooting.</li>
        <li><strong>Cookies:</strong> see our <a href="/cookies">cookie policy</a>.</li>
    </ul>

    <h2>3. Why we use it</h2>
    <ul>
        <li>To create your account, take, prepare, deliver and collect payment for your orders. <em>(Performing our contract with you.)</em></li>
        <li>To contact you about an order, for example if an item is unavailable or a rider cannot find you. <em>(Performing our contract with you.)</em></li>
        <li>To keep the site secure, prevent fraud and fix problems. <em>(Our legitimate interests.)</em></li>
        <li>To keep financial and tax records. <em>(Our legal obligations.)</em></li>
        <li>To measure how the site is used, only if you accept analytics cookies. <em>(Your consent.)</em></li>
    </ul>
    <p>We do not send marketing messages unless you have agreed to receive them, and we do not sell your personal data.</p>

    <h2>4. Who we share it with</h2>
    <ul>
        <li><strong>Safaricom (M-Pesa):</strong> to process your payment.</li>
        <li><strong>Our delivery team:</strong> your name, phone number and delivery address, so your order reaches you.</li>
        <li><strong>Service providers working for us:</strong> for example website hosting, email and SMS delivery. They may only use your data to provide their service to us.</li>
        <li><strong>Authorities:</strong> where the law requires it.</li>
    </ul>

    <h2>5. Transfers outside Kenya</h2>
    <p>Some of our providers, such as hosting or email services, may process data outside Kenya. When that happens we make sure your data stays protected as the Data Protection Act requires.</p>

    <h2>6. How long we keep it</h2>
    <ul>
        <li>Account details: for as long as you have an account, and until you ask us to delete it.</li>
        <li>Order and payment records: for as long as the law requires us to keep financial and tax records.</li>
        <li>Server logs: for a short period, then deleted.</li>
    </ul>

    <h2>7. Keeping your data safe</h2>
    <p>We use secure connections (HTTPS), scrambled passwords, restricted staff access and regular software updates. No system is perfectly secure, so please choose a strong password and keep it private. If a breach is likely to harm you, we will tell you and the Data Protection Commissioner as the law requires.</p>

    <h2>8. Your rights</h2>
    <p>Under the Data Protection Act, 2019 you may:</p>
    <ul>
        <li>be told how your data is used;</li>
        <li>ask to see the data we hold about you;</li>
        <li>object to some uses of your data;</li>
        <li>ask us to correct data that is wrong or incomplete;</li>
        <li>ask us to delete data we no longer need;</li>
        <li>ask for a copy of your data in a common format.</li>
    </ul>
    <p>You can fix your name, phone number and email yourself in <a href="/account">My account</a>. For anything else, email <a href="mailto:{{ config('ovia.privacy_email') }}">{{ config('ovia.privacy_email') }}</a>. We will reply within the time the law allows. Some records, such as payment records, we must keep even if you ask for deletion.</p>

    <h2>9. Children</h2>
    <p>Our website is meant for adults and young people who can order with a parent or guardian's permission. We do not knowingly collect data from children without that permission.</p>

    <h2>10. Changes to this policy</h2>
    <p>If we change this policy we will update the date at the top of this page. For big changes we will tell you on the website.</p>

    <h2>11. Contact and complaints</h2>
    <p>Questions or concerns? Email <a href="mailto:{{ config('ovia.privacy_email') }}">{{ config('ovia.privacy_email') }}</a> or call <a href="tel:{{ config('ovia.phone') }}">{{ config('ovia.phone') }}</a>. If you are not happy with our answer you can complain to the Office of the Data Protection Commissioner of Kenya at <a href="https://www.odpc.go.ke" rel="noopener" target="_blank">www.odpc.go.ke</a>.</p>
</x-legal>