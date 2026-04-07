@extends('layouts.app')

@section('content')

<section class="page-hero">
    <div class="container">
        <h1 data-aos="fade-up">Our Services</h1>
        <p data-aos="fade-up" data-aos-delay="100">End-to-end digital marketing, web development, mobile apps, AI solutions, strategy, execution, and transparent reporting.</p>
    </div>
</section>

@php
$services = [
    ['id'=>'seo','icon'=>'fas fa-search','color'=>'#6C63FF','title'=>'Search Engine Optimisation (SEO)','intro'=>'Increase your organic search visibility and attract more qualified visitors to your website — without ongoing ad spend.','desc'=>'Our SEO service covers every layer of the discipline: technical health (crawlability, Core Web Vitals, schema), on-page optimisation (keyword targeting, content structure, internal linking), and off-page authority building (digital PR, quality link acquisition).','includes'=>['Full technical SEO audit','Keyword research & mapping','On-page optimisation','Content strategy & creation','Link building & digital PR','Monthly performance reporting'],'note'=>'SEO results typically become visible over 4–12 months. Timeline depends on domain authority, competition, and scope of work. We set realistic expectations from day one.'],
    ['id'=>'ppc','icon'=>'fas fa-bullseye','color'=>'#FF6584','title'=>'Google Ads & PPC Management','intro'=>'Targeted, data-driven pay-per-click advertising that puts your business in front of people actively searching for what you offer.','desc'=>'We manage Google Search, Display, Shopping, YouTube, and Performance Max campaigns. Our approach prioritises account structure, match-type strategy, Quality Score optimisation, and conversion tracking — so every rupee is accounted for.','includes'=>['Campaign strategy & account structure','Search, Display, Shopping & YouTube ads','Conversion tracking setup (GA4)','A/B testing of ad copy & landing pages','Negative keyword management','Weekly performance monitoring & reports'],'note'=>'PPC performance depends on industry CPCs, Quality Score, and landing page conversion rates. Ad spend is paid directly to Google by you — we charge a management fee only.'],
    ['id'=>'social','icon'=>'fas fa-hashtag','color'=>'#43E8B5','title'=>'Social Media Marketing','intro'=>'Build brand presence, grow engaged audiences, and generate leads across the platforms your customers use most.','desc'=>'We create platform-specific strategies for Instagram, LinkedIn, Facebook, YouTube, and X/Twitter. Services include organic content calendars, community management, paid social campaigns, and influencer coordination where relevant.','includes'=>['Platform strategy & channel selection','Content calendar & creative production','Organic posting & community management','Meta Ads & LinkedIn Ads management','Social analytics & monthly reporting','Influencer identification (on request)'],'note'=>'Social media growth is a long-term investment. Follower counts and engagement vary by industry and content quality. We focus on metrics that connect to business outcomes.'],
    ['id'=>'content','icon'=>'fas fa-pen-nib','color'=>'#FFB347','title'=>'Content Marketing','intro'=>'Build authority, attract organic traffic, and educate your prospects with content that genuinely helps — and converts.','desc'=>'Our content team produces SEO-optimised blog posts, long-form guides, whitepapers, case studies, email copy, and video scripts. Every piece of content is mapped to a keyword opportunity and a stage of the buyer journey.','includes'=>['Content strategy & editorial calendar','SEO-optimised blog articles','Long-form guides & whitepapers','Email copy & sequences','Video scripts','Internal linking strategy'],'note'=>'Content marketing builds compound value over time. Results are typically stronger after 6+ months of consistent publication.'],
    ['id'=>'email','icon'=>'fas fa-envelope-open-text','color'=>'#4FC3F7','title'=>'Email Marketing','intro'=>'Nurture leads, retain customers, and drive repeat revenue with well-crafted, compliant email campaigns.','desc'=>'We design and implement email marketing programmes covering welcome sequences, nurture drips, product/service announcements, re-engagement campaigns, and newsletters. We work on platforms including Mailchimp, Klaviyo, ActiveCampaign, and others.','includes'=>['Email strategy & segmentation','Template design & copywriting','Automation sequences & drip campaigns','List management & hygiene','Deliverability monitoring','A/B testing & performance reporting'],'note'=>'Email performance (open rates, click-through rates) varies by list quality, industry, and content relevance. We follow all anti-spam regulations.'],
    ['id'=>'web','icon'=>'fas fa-code','color'=>'#CE93D8','title'=>'Web Design & Development','intro'=>'Professional, fast, mobile-first websites designed to convert visitors into leads and customers.','desc'=>'We design and build websites on WordPress, Webflow, and custom stacks. Every project focuses on performance (Core Web Vitals), conversion rate optimisation, accessibility, and SEO-friendly architecture. From landing pages to full e-commerce stores.','includes'=>['UX/UI design','WordPress & Webflow development','Landing page design & build','E-commerce (WooCommerce / Shopify)','Speed & Core Web Vitals optimisation','On-site SEO setup'],'note'=>'Web design projects are quoted individually based on scope. Timelines and costs vary by complexity.'],
    ['id'=>'apps','icon'=>'fas fa-mobile-screen-button','color'=>'#12B5CB','title'=>'iOS & Android App Development','intro'=>'Build modern mobile apps for customers, teams, or internal operations with a polished native or cross-platform experience.','desc'=>'We design and develop mobile apps for iPhone and Android using practical product planning, clean UI/UX, secure authentication, API integrations, and scalable release workflows. Whether you need an MVP or a full product build, we can help scope and ship it.','includes'=>['Product discovery & feature scoping','iOS and Android development','Cross-platform builds where suitable','Backend and API integration','Push notifications and user authentication','App store launch support'],'note'=>'Mobile app timelines depend on scope, integrations, and approval requirements for app stores. We recommend starting with a focused MVP.'],
    ['id'=>'ai','icon'=>'fas fa-wand-magic-sparkles','color'=>'#F97316','title'=>'AI Solutions & Automation','intro'=>'Use AI to reduce repetitive work, improve response times, and create smarter internal workflows for your team.','desc'=>'We build practical AI-powered solutions such as content assistants, lead qualification flows, chat assistants, knowledge-base search, workflow automations, and reporting helpers. The goal is to make day-to-day work faster and more consistent, not to add unnecessary complexity.','includes'=>['AI workflow discovery','Content and research assistants','Lead triage and routing automations','Internal knowledge-base helpers','Dashboard and reporting support','Implementation guidance and documentation'],'note'=>'AI solutions should be deployed with human oversight, data controls, and clear fallback processes. We tailor the implementation to your business use case.'],
];
@endphp

@foreach($services as $i => $s)
<section class="section service-detail-section {{ $i % 2 == 1 ? 'alt' : '' }}" id="{{ $s['id'] }}">
    <div class="container">
        <div class="service-detail-grid">
            <div class="service-detail-content" data-aos="{{ $i % 2 == 0 ? 'fade-right' : 'fade-left' }}">
                <div class="service-detail-icon" style="--icon-color: {{ $s['color'] }}">
                    <i class="{{ $s['icon'] }}"></i>
                </div>
                <h2>{{ $s['title'] }}</h2>
                <p class="service-intro">{{ $s['intro'] }}</p>
                <p>{{ $s['desc'] }}</p>
                <div class="service-includes">
                    <h4>What's Included:</h4>
                    <ul>
                        @foreach($s['includes'] as $inc)
                        <li><i class="fas fa-check"></i> {{ $inc }}</li>
                        @endforeach
                    </ul>
                </div>
                <p class="service-note"><i class="fas fa-circle-info"></i> {{ $s['note'] }}</p>
                <a href="{{ route('contact') }}" class="btn btn-primary mt-4">Enquire About This Service</a>
            </div>
            <div class="service-detail-visual" data-aos="{{ $i % 2 == 0 ? 'fade-left' : 'fade-right' }}">
                <div class="service-visual-card" style="--icon-color: {{ $s['color'] }}">
                    <i class="{{ $s['icon'] }}"></i>
                </div>
            </div>
        </div>
    </div>
</section>
@endforeach

@endsection
