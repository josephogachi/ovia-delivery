<x-legal title="Terms of Service" description="The terms for ordering food from Ovia: orders, payment, delivery, cancellations and refunds.">
    <p>These terms apply when you use the {{ config('ovia.name') }} website and order food from {{ config('ovia.legal_name') }} ("Ovia", "we", "us"). By placing an order you agree to them.</p>

    <h2>1. Your account</h2>
    <p>You need an account to place an order. Give us correct details, keep your password private, and tell us if you think someone else is using your account. You are responsible for orders placed from it.</p>

    <h2>2. Orders and prices</h2>
    <ul>
        <li>All prices are in Kenyan shillings (Ksh.). The price shown at checkout is the price you pay.</li>
        <li>An order is accepted when we confirm it. We may refuse or cancel an order if an item is unavailable, a price was shown by mistake, or we cannot deliver to your address. We will tell you and refund anything you already paid.</li>
        <li>Pictures are for guidance. Your dish may look slightly different.</li>
    </ul>

    <h2>3. Payment</h2>
    <p>You pay by M-Pesa. After you place an order, a payment request is sent to the phone number you give. We start preparing your order once the payment is received. Unpaid orders may be cancelled.</p>

    <h2>4. Delivery</h2>
    <ul>
        <li>We deliver to the areas we serve. Enter your full delivery address and a phone number that rider can reach.</li>
        <li>"In less than 30 minutes" is the time we aim for, not a guarantee. Weather, traffic and busy times can add delay.</li>
        <li>If we cannot reach you or find your address, we may have to cancel the order and no refund will be due for food already prepared.</li>
    </ul>

    <h2>5. Cancellations and refunds</h2>
    <ul>
        <li>You can cancel before we start preparing your order by calling us on <a href="tel:{{ config('ovia.phone') }}">{{ config('ovia.phone') }}</a>. Once preparation has started we cannot cancel it.</li>
        <li>If an item is missing, wrong or not what you should expect, contact us within 24 hours. We will replace it or refund you to your M-Pesa number.</li>
        <li>Refunds are sent to the M-Pesa number used for payment.</li>
    </ul>

    <h2>6. Offers and promotions</h2>
    <p>Offers are valid for the dates shown and may apply only to selected dishes. We may change or withdraw an offer at any time, but not for an order already confirmed.</p>

    <h2>7. Food allergies</h2>
    <p>Tell us about any allergy before you order, by calling us or adding a note at checkout. Our kitchen handles common allergens such as nuts, milk, eggs, wheat and fish, so we cannot guarantee any dish is completely free of traces.</p>

    <h2>8. Using the website</h2>
    <p>Do not misuse the site: do not try to break it, access other people's accounts, or place false orders.</p>

    <h2>9. Our responsibility</h2>
    <p>We take care to prepare food safely and deliver it on time. We are not responsible for losses we could not reasonably have foreseen, or for delays outside our control. Nothing in these terms limits your rights under Kenyan consumer protection law, or any liability that cannot be excluded by law.</p>

    <h2>10. Privacy and cookies</h2>
    <p>How we handle your data is explained in our <a href="/privacy">Privacy Policy</a> and <a href="/cookies">cookie policy</a>.</p>

    <h2>11. Changes</h2>
    <p>We may update these terms. The date at the top shows the latest version. If you keep ordering after a change, you accept the new terms.</p>

    <h2>12. Governing law</h2>
    <p>These terms are governed by the laws of Kenya, and the courts of Kenya will hear any dispute.</p>

    <h2>13. Contact</h2>
    <p>{{ config('ovia.legal_name') }}, {{ config('ovia.street') }}, {{ config('ovia.city') }}, {{ config('ovia.country') }}.<br>
    Phone: <a href="tel:{{ config('ovia.phone') }}">{{ config('ovia.phone') }}</a> &middot; Email: <a href="mailto:{{ config('ovia.info_email') }}">{{ config('ovia.info_email') }}</a></p>
</x-legal>