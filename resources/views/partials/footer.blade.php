<footer class="site-footer">
    <div class="footer-top">
        <div class="container">
            <div class="footer-grid">
                {{-- Brand Column --}}
                <div class="footer-brand">
                    <a href="{{ route('home') }}" class="logo">
                        <span class="logo-mark">N</span>
                        <span class="logo-text">Nexus<em>Grow</em></span>
                    </a>
                    <p class="footer-tagline">A Delhi-based digital marketing and development agency helping businesses grow through transparent, data-backed strategies.</p>
                    <div class="footer-contact-info">
                        <p><i class="fas fa-map-marker-alt"></i> FIRST FLOOR, KH NO-615/3, 1/4 FIRST FLOOR KH NO-615/3,<br>&nbsp;&nbsp;&nbsp;&nbsp;SABHAPUR, Saba Pur Delhi, New Delhi, Shahdara, Delhi, 110094</p>
                        <p><i class="fas fa-phone"></i> <a href="tel:+919891187955">+91 9891187955</a></p>
                        <p><i class="fas fa-envelope"></i> <a href="mailto:info@printshreeshyam.online">info@printshreeshyam.online</a></p>
                    </div>
                </div>

                {{-- Services Column --}}
                <div class="footer-col">
                    <h4 class="footer-heading">Services</h4>
                    <ul>
                        <li><a href="{{ route('page.services') }}#seo">Search Engine Optimisation</a></li>
                        <li><a href="{{ route('page.services') }}#ppc">Google Ads / PPC</a></li>
                        <li><a href="{{ route('page.services') }}#social">Social Media Marketing</a></li>
                        <li><a href="{{ route('page.services') }}#content">Content Marketing</a></li>
                        <li><a href="{{ route('page.services') }}#email">Email Marketing</a></li>
                        <li><a href="{{ route('page.services') }}#web">Web Design & Development</a></li>
                        <li><a href="{{ route('page.services') }}#apps">iOS & Android App Development</a></li>
                        <li><a href="{{ route('page.services') }}#ai">AI Solutions & Automation</a></li>
                    </ul>
                </div>

                {{-- Company Column --}}
                <div class="footer-col">
                    <h4 class="footer-heading">Company</h4>
                    <ul>
                        <li><a href="{{ route('page.about') }}">About Us</a></li>
                        <li><a href="{{ route('blog.index') }}">Blog</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        <li><a href="{{ route('contact') }}">Request a Quote</a></li>
                    </ul>
                </div>

                {{-- Legal Column --}}
                <div class="footer-col">
                    <h4 class="footer-heading">Legal & Policies</h4>
                    <ul>
                        <li><a href="{{ route('page.privacy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('page.terms') }}">Terms &amp; Conditions</a></li>
                        <li><a href="{{ route('page.disclaimer') }}">Disclaimer</a></li>
                        <li><a href="{{ route('page.refund') }}">Refund Policy</a></li>
                        <li><a href="{{ route('page.cancellation') }}">Cancellation Policy</a></li>
                        <li><a href="{{ route('page.delivery') }}">Service Delivery Policy</a></li>
                        <li><a href="{{ route('page.cookie') }}">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer Bottom --}}
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-inner">
                <p class="copyright">
                    &copy; {{ date('Y') }} NexusGrow Digital. All rights reserved. | GSTIN: 07EIAPG1475H1ZF
                </p>
                <p class="disclaimer-note">
                    <i class="fas fa-info-circle"></i>
                    Results from digital marketing vary by industry, competition, budget, and execution. Past performance does not guarantee future results.
                </p>
                <p class="footer-note">
                    Business details, policies, and service terms are available in the footer and on the contact page.
                </p>
            </div>
        </div>
    </div>
</footer>
