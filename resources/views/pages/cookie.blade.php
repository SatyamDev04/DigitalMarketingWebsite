@extends('layouts.app')
@section('content')
<section class="page-hero"><div class="container"><h1>Cookie Policy</h1><p>Last updated: 1 January 2025</p></div></section>
<section class="section policy-section"><div class="container"><div class="policy-content">

<p>This Cookie Policy explains how <strong>NexusGrow Digital Pvt. Ltd.</strong> uses cookies and similar tracking technologies on our website. For information about how we use your personal data more broadly, see our <a href="{{ route('page.privacy') }}">Privacy Policy</a>.</p>

<h2>1. What Are Cookies?</h2>
<p>Cookies are small text files placed on your device by a website when you visit it. They allow the website to remember information about your visit, such as your preferred settings or whether you've visited before.</p>

<h2>2. Types of Cookies We Use</h2>

<h3>2.1 Strictly Necessary Cookies</h3>
<p>These cookies are essential for the website to function and cannot be switched off. They include session cookies for form CSRF protection and your cookie preference setting.</p>
<table class="policy-table">
<thead><tr><th>Cookie Name</th><th>Purpose</th><th>Duration</th></tr></thead>
<tbody>
<tr><td>XSRF-TOKEN</td><td>CSRF protection for forms</td><td>Session</td></tr>
<tr><td>laravel_session</td><td>Session management</td><td>Session</td></tr>
<tr><td>cookie_consent</td><td>Stores your cookie consent preference</td><td>12 months</td></tr>
</tbody>
</table>

<h3>2.2 Analytics Cookies</h3>
<p>These cookies help us understand how visitors use our website, allowing us to improve it. They are only set if you accept analytics cookies.</p>
<table class="policy-table">
<thead><tr><th>Cookie Name</th><th>Provider</th><th>Purpose</th><th>Duration</th></tr></thead>
<tbody>
<tr><td>_ga</td><td>Google Analytics</td><td>Distinguishes unique users</td><td>2 years</td></tr>
<tr><td>_ga_*</td><td>Google Analytics</td><td>Session state persistence</td><td>2 years</td></tr>
</tbody>
</table>

<h3>2.3 Marketing Cookies</h3>
<p>If you accept marketing cookies, these allow us to track the effectiveness of our own advertising and show relevant ads to our website visitors on other platforms. We only activate these with your consent.</p>

<h2>3. How to Manage Cookies</h2>
<p>You can manage your cookie preferences at any time by:</p>
<ul>
<li>Using the cookie consent banner when you first visit our website</li>
<li>Adjusting your browser settings to block or delete cookies</li>
<li>Opting out of Google Analytics at: <a href="https://tools.google.com/dlpage/gaoptout" target="_blank" rel="noopener">tools.google.com/dlpage/gaoptout</a></li>
</ul>
<p>Note: blocking strictly necessary cookies will affect website functionality.</p>

<h2>4. Changes</h2>
<p>We may update this Cookie Policy from time to time. Check this page periodically for the latest version.</p>

<h2>5. Contact</h2>
<p>Email: <a href="mailto:info@printshreeshyam.online">info@printshreeshyam.online</a></p>

</div></div></section>
@endsection
