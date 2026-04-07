@extends('layouts.app')

@section('content')

<section class="page-hero">
    <div class="container">
        <h1 data-aos="fade-up">Contact Us</h1>
        <p data-aos="fade-up" data-aos-delay="100">Let's talk about your goals. Book a free strategy call or send us a message.</p>
    </div>
</section>

<section class="section contact-section">
    <div class="container">
        <div class="contact-grid">

            {{-- Contact Form --}}
            <div class="contact-form-wrap" data-aos="fade-right">
                <h2>Get a Free Strategy Consultation</h2>
                <p class="contact-intro">Fill in the form below and a member of our team will be in touch within 1 business day. All information is kept strictly confidential.</p>
                <p class="contact-intro">
                    We use these details only to respond to your enquiry and, if you opt in, to follow up about our services.
                    You can review our <a href="{{ route('page.privacy') }}">Privacy Policy</a>,
                    <a href="{{ route('page.terms') }}">Terms</a>, and
                    <a href="{{ route('page.cancellation') }}">Cancellation Policy</a> at any time.
                </p>

                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="contact-form" novalidate>
                    @csrf

                    {{-- Honeypot --}}
                    <input type="text" name="website" class="honeypot-field" tabindex="-1" autocomplete="off">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name <span class="required">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                   placeholder="Your full name" required autocomplete="name"
                                   class="{{ $errors->has('name') ? 'is-invalid' : '' }}">
                            @error('name')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   placeholder="you@company.com" required autocomplete="email"
                                   class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
                            @error('email')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                   placeholder="+91 98765 43210" autocomplete="tel">
                        </div>
                        <div class="form-group">
                            <label for="service">Service You're Interested In</label>
                            <select id="service" name="service">
                                <option value="">— Select a service —</option>
                                <option value="SEO" {{ old('service') == 'SEO' ? 'selected' : '' }}>Search Engine Optimisation (SEO)</option>
                                <option value="PPC" {{ old('service') == 'PPC' ? 'selected' : '' }}>Google Ads / PPC</option>
                                <option value="Social Media" {{ old('service') == 'Social Media' ? 'selected' : '' }}>Social Media Marketing</option>
                                <option value="Content" {{ old('service') == 'Content' ? 'selected' : '' }}>Content Marketing</option>
                                <option value="Email" {{ old('service') == 'Email' ? 'selected' : '' }}>Email Marketing</option>
                                <option value="Web Design" {{ old('service') == 'Web Design' ? 'selected' : '' }}>Web Design & Development</option>
                                <option value="Mobile App Development" {{ old('service') == 'Mobile App Development' ? 'selected' : '' }}>iOS & Android App Development</option>
                                <option value="AI Solutions" {{ old('service') == 'AI Solutions' ? 'selected' : '' }}>AI Solutions & Automation</option>
                                <option value="Full Service" {{ old('service') == 'Full Service' ? 'selected' : '' }}>Full Service / Not Sure Yet</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="budget">Monthly Marketing Budget <span class="optional">(Optional)</span></label>
                        <select id="budget" name="budget">
                            <option value="">— Select budget range —</option>
                            <option value="Under ₹25,000">Under ₹25,000/month</option>
                            <option value="₹25,000–₹60,000">₹25,000 – ₹60,000/month</option>
                            <option value="₹60,000–₹1,50,000">₹60,000 – ₹1,50,000/month</option>
                            <option value="₹1,50,000–₹5,00,000">₹1,50,000 – ₹5,00,000/month</option>
                            <option value="Over ₹5,00,000">Over ₹5,00,000/month</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Tell Us About Your Goals <span class="required">*</span></label>
                        <textarea id="message" name="message" rows="5"
                                  placeholder="What are you trying to achieve? What's your current situation? Any specific challenges?"
                                  required class="{{ $errors->has('message') ? 'is-invalid' : '' }}">{{ old('message') }}</textarea>
                        @error('message')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="checkbox-label {{ $errors->has('privacy_consent') ? 'is-invalid' : '' }}">
                            <input type="checkbox" name="privacy_consent" value="1" required {{ old('privacy_consent') ? 'checked' : '' }}>
                            <span>
                                I have read and agree to the <a href="{{ route('page.privacy') }}" target="_blank">Privacy Policy</a>.
                                I consent to NexusGrow Digital contacting me regarding my enquiry.
                                <span class="required">*</span>
                            </span>
                        </label>
                        @error('privacy_consent')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                        <i class="fas fa-paper-plane"></i> Send My Enquiry
                    </button>

                    <p class="form-disclaimer">
                        <i class="fas fa-shield-halved"></i>
                        Your information is secure and will never be sold or shared with third parties.
                        See our <a href="{{ route('page.privacy') }}">Privacy Policy</a> and <a href="{{ route('page.disclaimer') }}">Disclaimer</a>.
                    </p>
                </form>
            </div>

            {{-- Contact Info --}}
            <div class="contact-info-wrap" data-aos="fade-left">
                <div class="contact-info-card">
                    <h3>Our Contact Details</h3>
                    <p class="contact-intro">NexusGrow Digital is a Delhi-based digital marketing and development agency. Our business information is listed below so you can verify who you are contacting before you submit a form.</p>
                    <ul class="contact-details">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <strong>Office Address</strong>
                                <span>FIRST FLOOR, KH NO-615/3, 1/4 FIRST FLOOR KH NO-615/3,<br>SABHAPUR, Saba Pur Delhi, New Delhi, Shahdara, Delhi, 110094</span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <div>
                                <strong>Phone</strong>
                                <span><a href="tel:+919891187955">+91 9891187955</a></span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <div>
                                <strong>Email</strong>
                                <span><a href="mailto:info@printshreeshyam.online">info@printshreeshyam.online</a></span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <div>
                                <strong>Working Hours</strong>
                                <span>Mon–Fri: 9:00 AM – 6:30 PM IST<br>Sat: 10:00 AM – 2:00 PM IST</span>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="contact-whatsapp-card">
                    <i class="fab fa-whatsapp"></i>
                    <div>
                        <strong>Prefer WhatsApp?</strong>
                        <p>Chat with us directly for quick queries.</p>
                    </div>
                    <a href="https://wa.me/919891187955" target="_blank" rel="noopener" class="btn btn-whatsapp">
                        Open WhatsApp
                    </a>
                </div>

                <div class="contact-response-card">
                    <i class="fas fa-reply"></i>
                    <div>
                        <strong>Response Time</strong>
                        <p>We typically respond to all enquiries within 1 business day. For urgent matters, please call us directly.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
