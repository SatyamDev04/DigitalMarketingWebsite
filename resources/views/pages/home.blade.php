@extends('layouts.app')

@section('content')

{{-- ═══════════════════════════════════════════════════════ HERO ══ --}}
<section class="hero-section" id="home">
    <div class="hero-bg-grid"></div>
    <div class="hero-gradient-orb orb-1"></div>
    <div class="hero-gradient-orb orb-2"></div>

    <div class="container">
        <div class="hero-inner">
            <div class="hero-badge" data-aos="fade-down">
                <span class="badge-dot"></span>
                <span>Transparent · Data-Driven · Results-Focused</span>
            </div>

            <h1 class="hero-headline" data-aos="fade-up" data-aos-delay="100">
                Digital Marketing & Development That<br>
                <span class="gradient-text">Moves the Needle</span>
            </h1>

            <p class="hero-sub" data-aos="fade-up" data-aos-delay="200">
                NexusGrow Digital is a full-service agency helping Indian and global businesses grow through
                SEO, Google Ads, social media, content marketing, app development, and AI-powered solutions —
                with clear reporting and no vague promises.
            </p>

            <div class="hero-actions" data-aos="fade-up" data-aos-delay="300">
                <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-rocket"></i> Get a Free Strategy Call
                </a>
                <a href="{{ route('page.services') }}" class="btn btn-outline btn-lg">
                    Explore Services <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="hero-stats" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-item">
                    <strong>Delhi</strong>
                    <span>Based in India</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <strong>No</strong>
                    <span>Lock-in Contracts</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <strong>1-Day</strong>
                    <span>Response Target</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <strong>Monthly</strong>
                    <span>Reporting</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════ SERVICES ══ --}}
<section class="section services-section" id="services">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">What We Do</span>
            <h2>End-to-End Digital Marketing & Development Services</h2>
            <p>We offer a complete suite of digital marketing, web development, mobile app, and AI services, each backed by strategy, data, and transparent reporting.</p>
        </div>

        <div class="services-grid">
            @php
            $services = [
                ['icon'=>'fas fa-search','color'=>'#6C63FF','title'=>'Search Engine Optimisation','desc'=>'Improve your organic visibility with technical SEO, content strategy, and authoritative link building. We target keywords your customers actually search for.','link'=>route('page.services').'#seo'],
                ['icon'=>'fas fa-bullseye','color'=>'#FF6584','title'=>'Google Ads (PPC)','desc'=>'Precisely targeted pay-per-click campaigns on Google Search, Display, Shopping, and YouTube. Every rupee tracked, every conversion reported.','link'=>route('page.services').'#ppc'],
                ['icon'=>'fas fa-hashtag','color'=>'#43E8B5','title'=>'Social Media Marketing','desc'=>'Audience-first social strategies for Instagram, LinkedIn, Facebook, and YouTube. Organic content, paid campaigns, and community management.','link'=>route('page.services').'#social'],
                ['icon'=>'fas fa-pen-nib','color'=>'#FFB347','title'=>'Content Marketing','desc'=>'SEO-optimised blog posts, whitepapers, case studies, and video scripts that build authority and generate inbound leads.','link'=>route('page.services').'#content'],
                ['icon'=>'fas fa-envelope-open-text','color'=>'#4FC3F7','title'=>'Email Marketing','desc'=>'Automated email sequences, newsletters, and drip campaigns designed to nurture leads and retain existing customers.','link'=>route('page.services').'#email'],
                ['icon'=>'fas fa-code','color'=>'#CE93D8','title'=>'Web Design & Development','desc'=>'Fast, mobile-first websites optimised for conversion. From landing pages to full e-commerce stores built on proven platforms.','link'=>route('page.services').'#web'],
                ['icon'=>'fas fa-mobile-screen-button','color'=>'#12B5CB','title'=>'iOS & Android App Development','desc'=>'Native and cross-platform mobile apps designed for smooth user experiences, secure sign-in flows, push notifications, and scalable backend integrations.','link'=>route('page.services').'#apps'],
                ['icon'=>'fas fa-wand-magic-sparkles','color'=>'#F97316','title'=>'AI Solutions & Automation','desc'=>'Custom AI workflows, content assistants, lead triage automations, and smart internal tools that help your team move faster with less manual work.','link'=>route('page.services').'#ai'],
            ];
            @endphp

            @foreach($services as $i => $service)
            <div class="service-card" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                <div class="service-icon" style="--icon-color: {{ $service['color'] }}">
                    <i class="{{ $service['icon'] }}"></i>
                </div>
                <h3>{{ $service['title'] }}</h3>
                <p>{{ $service['desc'] }}</p>
                <a href="{{ $service['link'] }}" class="service-link">Learn more <i class="fas fa-arrow-right"></i></a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════════════════════════════════ WHY CHOOSE US ══ --}}
<section class="section why-section">
    <div class="container">
        <div class="why-grid">
            <div class="why-content" data-aos="fade-right">
                <span class="section-label">Why NexusGrow</span>
                <h2>A Marketing & Development Agency That Shows Its Work</h2>
                <p class="why-intro">Many agencies talk about results. We show you exactly what we're doing, why we're doing it, and what impact it's having — every single month.</p>

                <ul class="why-list">
                    <li>
                        <div class="why-icon"><i class="fas fa-chart-line"></i></div>
                        <div>
                            <strong>Transparent Monthly Reporting</strong>
                            <p>Detailed reports showing traffic, leads, conversions, and cost-per-result — no vanity metrics.</p>
                        </div>
                    </li>
                    <li>
                        <div class="why-icon"><i class="fas fa-users"></i></div>
                        <div>
                            <strong>Dedicated Account Manager</strong>
                            <p>One point of contact who knows your business, your goals, and your history — not a rotating helpdesk.</p>
                        </div>
                    </li>
                    <li>
                        <div class="why-icon"><i class="fas fa-handshake"></i></div>
                        <div>
                            <strong>No Lock-In Contracts</strong>
                            <p>We earn your business every month. Month-to-month engagements with 30-day cancellation notice.</p>
                        </div>
                    </li>
                    <li>
                        <div class="why-icon"><i class="fas fa-shield-halved"></i></div>
                        <div>
                            <strong>Honest Expectations</strong>
                            <p>We tell you what's realistic for your budget and timeline — no inflated promises, no bait-and-switch.</p>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="why-visual" data-aos="fade-left">
                <div class="why-card-stack">
                    <div class="metric-card">
                        <span class="metric-label">Avg. Organic Traffic Growth</span>
                        <div class="metric-chart">
                            <div class="bar" style="height:40%"><span>M1</span></div>
                            <div class="bar" style="height:55%"><span>M2</span></div>
                            <div class="bar" style="height:65%"><span>M3</span></div>
                            <div class="bar" style="height:75%"><span>M4</span></div>
                            <div class="bar active" style="height:90%"><span>M5</span></div>
                        </div>
                        <p class="metric-note">*Illustrative trend — individual results vary</p>
                    </div>
                    <div class="info-pill pill-1"><i class="fas fa-lock"></i> HTTPS Secure</div>
                    <div class="info-pill pill-2"><i class="fas fa-certificate"></i> Google Certified</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════ PROCESS ══ --}}
<section class="section process-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">How We Work</span>
            <h2>Our 4-Step Engagement Process</h2>
            <p>From your first call to ongoing optimisation — here's how we work together.</p>
        </div>

        <div class="process-steps">
            @php
            $steps = [
                ['num'=>'01','icon'=>'fas fa-comments','title'=>'Discovery Call','desc'=>'We start with a 30-minute call to understand your business, goals, existing efforts, and target audience.'],
                ['num'=>'02','icon'=>'fas fa-magnifying-glass-chart','title'=>'Audit & Strategy','desc'=>'Our team audits your current digital presence and delivers a custom strategy tailored to your goals and budget.'],
                ['num'=>'03','icon'=>'fas fa-play-circle','title'=>'Implementation','desc'=>'We execute the strategy — building campaigns, creating content, and optimising your channels systematically.'],
                ['num'=>'04','icon'=>'fas fa-rotate','title'=>'Report & Optimise','desc'=>'Monthly performance reviews, honest reporting, and continuous refinement based on data — not guesswork.'],
            ];
            @endphp

            @foreach($steps as $i => $step)
            <div class="process-step" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                <div class="step-number">{{ $step['num'] }}</div>
                <div class="step-icon"><i class="{{ $step['icon'] }}"></i></div>
                <h3>{{ $step['title'] }}</h3>
                <p>{{ $step['desc'] }}</p>
                @if(!$loop->last)
                    <div class="step-arrow"><i class="fas fa-arrow-right"></i></div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════ CASE STUDIES ══ --}}
<section class="section cases-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Client Results</span>
            <h2>Examples of Work We've Done</h2>
            <p>The following examples show outcomes achieved for clients in comparable situations. Individual results will vary based on industry, budget, and market conditions.</p>
        </div>

        <div class="cases-grid">
            <div class="case-card" data-aos="fade-up" data-aos-delay="0">
                <div class="case-tag">E-Commerce / SEO</div>
                <h3>Online Retailer: Organic Traffic Increase Over 12 Months</h3>
                <p>An online clothing retailer engaged us for a full SEO programme. Over 12 months, we addressed technical issues, rebuilt their content strategy, and developed a link-building plan.</p>
                <div class="case-metrics">
                    <div class="case-metric"><strong>+187%</strong><span>Organic Sessions</span></div>
                    <div class="case-metric"><strong>+124%</strong><span>Organic Revenue</span></div>
                    <div class="case-metric"><strong>-32%</strong><span>Bounce Rate</span></div>
                </div>
                <p class="case-disclaimer"><i class="fas fa-circle-info"></i> Results achieved over 12 months. Individual results depend on competition, budget, and site history.</p>
            </div>

            <div class="case-card" data-aos="fade-up" data-aos-delay="100">
                <div class="case-tag">B2B SaaS / Google Ads</div>
                <h3>SaaS Company: Reducing Cost-Per-Trial Acquisition</h3>
                <p>A B2B SaaS product was spending heavily on Google Ads with a high cost per free trial sign-up. We restructured account architecture, ad copy, and landing pages.</p>
                <div class="case-metrics">
                    <div class="case-metric"><strong>-41%</strong><span>Cost Per Acquisition</span></div>
                    <div class="case-metric"><strong>+68%</strong><span>Trial Sign-Ups</span></div>
                    <div class="case-metric"><strong>3.2x</strong><span>ROAS Improvement</span></div>
                </div>
                <p class="case-disclaimer"><i class="fas fa-circle-info"></i> Results over 6 months. PPC performance depends on industry CPCs, Quality Score, and landing page conversion rates.</p>
            </div>

            <div class="case-card" data-aos="fade-up" data-aos-delay="200">
                <div class="case-tag">Healthcare / Social Media</div>
                <h3>Healthcare Clinic: Building Local Awareness & Appointments</h3>
                <p>A multi-specialty clinic wanted to grow appointment bookings through organic social media and Meta Ads, while staying compliant with healthcare advertising guidelines.</p>
                <div class="case-metrics">
                    <div class="case-metric"><strong>4.1x</strong><span>Enquiry Growth</span></div>
                    <div class="case-metric"><strong>+210%</strong><span>Instagram Reach</span></div>
                    <div class="case-metric"><strong>₹180</strong><span>Avg. Cost Per Lead</span></div>
                </div>
                <p class="case-disclaimer"><i class="fas fa-circle-info"></i> Results over 8 months. Healthcare advertising is subject to platform policies. Results may vary by specialty and location.</p>
            </div>
        </div>
    </div>
</section>

{{-- ═════════════════════════════════════════════════ TESTIMONIALS ══ --}}
<section class="section testimonials-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Client Feedback</span>
            <h2>What Our Clients Say</h2>
            <p>Honest feedback from businesses we've worked with. We share real quotes with client permission.</p>
        </div>

        <div class="testimonials-grid">
            @php
            $testimonials = [
                ['name'=>'Priya Sharma','role'=>'Founder, StyleHaven India','rating'=>5,'text'=>'NexusGrow completely transformed our organic presence. What I appreciate most is their transparency — I receive a detailed report every month and always know exactly what\'s happening and why. No black-box marketing here.'],
                ['name'=>'Rahul Mehta','role'=>'CEO, CloudBridge SaaS','rating'=>5,'text'=>'We\'d worked with two other PPC agencies before NexusGrow. The difference is their honesty — they told us upfront which keywords weren\'t worth bidding on, which saved us significant budget. Our cost per trial dropped substantially in the first quarter.'],
                ['name'=>'Dr. Anita Kapoor','role'=>'Director, HealthFirst Clinics','rating'=>5,'text'=>'Managing healthcare advertising is complex due to platform restrictions. NexusGrow understood those constraints and built a compliant strategy that genuinely worked. Very professional team.'],
                ['name'=>'Vikram Nair','role'=>'Marketing Head, EduSpark','rating'=>4,'text'=>'Solid content marketing team. They took time to understand our audience before writing a single word. Blog traffic improved steadily over six months, though I\'d say set your expectations for a 3–6 month horizon on content results.'],
                ['name'=>'Sunita Joshi','role'=>'Owner, Artisan Home Decor','rating'=>5,'text'=>'As a small business owner, I was worried about wasting money on digital marketing. NexusGrow started small with us, showed results, and we grew together. I like that they don\'t oversell.'],
                ['name'=>'Arun Tiwari','role'=>'VP Sales, InfraCore Ltd','rating'=>5,'text'=>'Their LinkedIn advertising knowledge is excellent for B2B. We generated genuine qualified leads — decision-makers in our target industries. Worth every rupee for the right audience targeting alone.'],
            ];
            @endphp

            @foreach($testimonials as $i => $t)
            <div class="testimonial-card" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                <div class="testimonial-stars">
                    @for($s = 1; $s <= 5; $s++)
                        <i class="fas fa-star {{ $s <= $t['rating'] ? 'filled' : '' }}"></i>
                    @endfor
                </div>
                <p class="testimonial-text">"{{ $t['text'] }}"</p>
                <div class="testimonial-author">
                    <div class="author-avatar">{{ substr($t['name'], 0, 1) }}</div>
                    <div>
                        <strong>{{ $t['name'] }}</strong>
                        <span>{{ $t['role'] }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <p class="testimonials-note" data-aos="fade-up">Testimonials shared with client permission. Individual results and experiences vary.</p>
    </div>
</section>

{{-- ══════════════════════════════════════════════════ PRICING ══ --}}
<section class="section pricing-section" id="pricing">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Pricing</span>
            <h2>Straightforward, Transparent Pricing</h2>
            <p>Starting packages to give you a clear idea. Most clients require a custom proposal — contact us for accurate scoping.</p>
        </div>

        <div class="pricing-grid">
            @php
            $plans = [
                ['name'=>'Starter','price'=>'₹25,000','period'=>'/month','highlight'=>false,'desc'=>'For small businesses getting started with digital marketing.','features'=>['1 service channel','Monthly reporting','Dedicated account manager','Secure contact forms','Up to ₹50,000 ad spend managed','Email support'],'cta'=>'Get Started'],
                ['name'=>'Growth','price'=>'₹55,000','period'=>'/month','highlight'=>true,'desc'=>'For growing businesses wanting multi-channel marketing.','features'=>['3 service channels','Bi-weekly reporting','Dedicated account manager','4 blog posts per month','Up to ₹2,00,000 ad spend managed','Priority email & phone support'],'cta'=>'Most Popular'],
                ['name'=>'Scale','price'=>'Custom','period'=>'','highlight'=>false,'desc'=>'For established businesses needing a full-service engagement.','features'=>['All relevant channels','Weekly reporting & reviews','Senior strategist assigned','Content production based on scope','Ad spend management based on scope','Dedicated Slack channel'],'cta'=>'Get Custom Quote'],
            ];
            @endphp

            @foreach($plans as $i => $plan)
            <div class="pricing-card {{ $plan['highlight'] ? 'featured' : '' }}" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                @if($plan['highlight'])
                    <div class="pricing-badge">Most Popular</div>
                @endif
                <div class="pricing-header">
                    <h3>{{ $plan['name'] }}</h3>
                    <div class="pricing-amount">
                        <span class="price">{{ $plan['price'] }}</span>
                        @if($plan['period'])<span class="period">{{ $plan['period'] }}</span>@endif
                    </div>
                    <p>{{ $plan['desc'] }}</p>
                </div>
                <ul class="pricing-features">
                    @foreach($plan['features'] as $feat)
                        <li><i class="fas fa-check"></i> {{ $feat }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('contact') }}" class="btn {{ $plan['highlight'] ? 'btn-primary' : 'btn-outline' }} btn-block">{{ $plan['cta'] }}</a>
            </div>
            @endforeach
        </div>
        <p class="pricing-note" data-aos="fade-up">All prices are exclusive of GST. Ad spend is billed separately and paid directly to the platform. <a href="{{ route('page.refund') }}">Refund Policy</a> applies.</p>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════ FAQ ══ --}}
<section class="section faq-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">FAQs</span>
            <h2>Common Questions</h2>
        </div>

        <div class="faq-list">
            @php
            $faqs = [
                ['q'=>'How long does it take to see results from SEO?','a'=>'SEO is a medium to long-term investment. Most businesses see meaningful improvement in organic traffic and rankings within 4–6 months, with stronger growth over 12+ months. Timeline depends on your industry\'s competitiveness, your website\'s existing authority, and the scope of work.'],
                ['q'=>'Do you guarantee specific ranking positions or traffic numbers?','a'=>'No. Any agency that guarantees specific rankings is making a promise they cannot keep — search rankings are determined by Google\'s algorithm, not any agency. We commit to transparent effort, best-practice execution, and honest reporting of whatever results we achieve together.'],
                ['q'=>'Can I cancel my contract at any time?','a'=>'Yes. Our standard engagement is month-to-month with a 30-day written cancellation notice. We do not lock clients into long-term contracts. See our Cancellation Policy for full details.'],
                ['q'=>'What information do I need to get started?','a'=>'To scope your project accurately, it helps to know: your business goals, target audience, current website URL, monthly budget range, and which channels you\'ve tried previously. A 30-minute discovery call is the best starting point.'],
                ['q'=>'Do you work with businesses outside India?','a'=>'Yes. While we are headquartered in Gurugram, India, we work with clients across South Asia, the Middle East, and internationally. Reporting, communication, and billing are handled remotely.'],
                ['q'=>'How is my ad spend managed?','a'=>'Your ad budget is always held in your own Google/Meta/platform account — you retain full ownership and visibility of your spend. We charge a management fee separately from your ad budget. We will never hold your ad account hostage.'],
            ];
            @endphp

            @foreach($faqs as $i => $faq)
            <div class="faq-item" data-aos="fade-up" data-aos-delay="{{ $i * 60 }}">
                <button class="faq-question" aria-expanded="false">
                    <span>{{ $faq['q'] }}</span>
                    <i class="fas fa-plus faq-icon"></i>
                </button>
                <div class="faq-answer">
                    <p>{{ $faq['a'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════ BLOG PREVIEW ══ --}}
@if($recentPosts->count())
<section class="section blog-preview-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Insights</span>
            <h2>From Our Blog</h2>
            <p>Practical digital marketing advice from our team — no fluff, no filler.</p>
        </div>

        <div class="blog-grid">
            @foreach($recentPosts as $i => $post)
            <article class="blog-card" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                @if($post->image)
                    <div class="blog-img">
                        <img src="{{ $post->image }}" alt="{{ $post->title }}" loading="lazy">
                    </div>
                @else
                    <div class="blog-img blog-img-placeholder">
                        <i class="fas fa-newspaper"></i>
                    </div>
                @endif
                <div class="blog-body">
                    <div class="blog-meta">
                        <span><i class="far fa-clock"></i> {{ $post->read_time }} min read</span>
                        <span><i class="far fa-calendar"></i> {{ $post->published_at?->format('d M Y') }}</span>
                    </div>
                    <h3><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
                    <p>{{ Str::limit($post->excerpt, 120) }}</p>
                    <a href="{{ route('blog.show', $post->slug) }}" class="blog-link">Read Article <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>
            @endforeach
        </div>

        <div class="text-center mt-12" data-aos="fade-up">
            <a href="{{ route('blog.index') }}" class="btn btn-outline btn-lg">View All Articles</a>
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════ NEWSLETTER CTA ══ --}}
<section class="section newsletter-section">
    <div class="container">
        <div class="newsletter-card" data-aos="zoom-in">
            <div class="newsletter-content">
                <span class="section-label">Stay Updated</span>
                <h2>Digital Marketing Tips in Your Inbox</h2>
                <p>Monthly insights on SEO, paid ads, and growth strategy. No spam, unsubscribe anytime.</p>
            </div>
            @if(session('newsletter_success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('newsletter_success') }}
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

            <form class="newsletter-form" id="newsletterForm" method="POST" action="{{ route('newsletter.subscribe') }}" novalidate>
                @csrf

                {{-- Honeypot --}}
                <input type="text" name="website" class="honeypot-field" tabindex="-1" autocomplete="off">

                <div class="newsletter-input-group">
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email address"
                        required
                        aria-label="Email for newsletter"
                    >
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </div>

                <label class="checkbox-label newsletter-consent">
                    <input
                        type="checkbox"
                        name="privacy_consent"
                        value="1"
                        required
                        {{ old('privacy_consent') ? 'checked' : '' }}
                    >
                    <span>
                        I agree to receive marketing emails. I can unsubscribe at any time. See
                        <a href="{{ route('page.privacy') }}">Privacy Policy</a>.
                    </span>
                </label>
            </form>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════ CONTACT CTA ══ --}}
<section class="section cta-section">
    <div class="container">
        <div class="cta-card" data-aos="fade-up">
            <div class="cta-orb cta-orb-1"></div>
            <div class="cta-orb cta-orb-2"></div>
            <div class="cta-content">
                <h2>Ready to Grow Your Business Online?</h2>
                <p>Book a free, no-obligation strategy call with our team. We'll review your current digital presence and share honest recommendations — whether or not you choose to work with us.</p>
                <div class="cta-actions">
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-phone-volume"></i> Book Free Strategy Call
                    </a>
                    <a href="mailto:info@printshreeshyam.online" class="btn btn-ghost btn-lg">
                        <i class="fas fa-envelope"></i> Email Us Directly
                    </a>
                </div>
                <p class="cta-note"><i class="fas fa-clock"></i> Typical response time: within 1 business day</p>
            </div>
        </div>
    </div>
</section>

@endsection
