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
                    <p class="footer-tagline">A results-driven digital marketing agency helping businesses grow through transparent, data-backed strategies.</p>
                    <div class="footer-contact-info">
                        <p><i class="fas fa-map-marker-alt"></i> Level 12, Cyber Hub, DLF Cyber City,<br>&nbsp;&nbsp;&nbsp;&nbsp;Gurugram, Haryana 122002, India</p>
                        <p><i class="fas fa-phone"></i> <a href="tel:+911145678900">+91-11-4567-8900</a></p>
                        <p><i class="fas fa-envelope"></i> <a href="mailto:info@nexusgrow.com">info@nexusgrow.com</a></p>
                    </div>
                    <div class="social-links">
                        <a href="#" aria-label="LinkedIn" rel="noopener"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" aria-label="Twitter/X" rel="noopener"><i class="fab fa-x-twitter"></i></a>
                        <a href="#" aria-label="Instagram" rel="noopener"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="Facebook" rel="noopener"><i class="fab fa-facebook-f"></i></a>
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
                    &copy; {{ date('Y') }} NexusGrow Digital Pvt. Ltd. All rights reserved. | CIN: U74999HR2020PTC000001
                </p>
                <p class="disclaimer-note">
                    <i class="fas fa-info-circle"></i>
                    Results from digital marketing vary by industry, competition, budget, and execution. Past performance does not guarantee future results.
                </p>
            </div>
        </div>
    </div>
</footer>
