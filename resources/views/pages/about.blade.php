@extends('layouts.app')

@section('content')

<section class="page-hero">
    <div class="container">
        <h1 data-aos="fade-up">About NexusGrow Digital</h1>
        <p data-aos="fade-up" data-aos-delay="100">A transparent digital marketing and development agency built on honesty, craft, and measurable results.</p>
    </div>
</section>

<section class="section about-intro-section">
    <div class="container">
        <div class="about-intro-grid">
            <div data-aos="fade-right">
                <span class="section-label">Our Story</span>
                <h2>We Started Because We Were Tired of Vague Marketing and Development Promises</h2>
                <p>NexusGrow Digital was founded in 2016 by a team of digital marketers and builders who had seen too many businesses waste money on agencies that couldn't explain what they were doing or show the results it was producing.</p>
                <p>We built NexusGrow on three pillars: <strong>transparency</strong> (we show you everything), <strong>accountability</strong> (we own our performance), and <strong>honesty</strong> (we tell you what's realistic, not what's convenient).</p>
                <p>Today, we work with businesses across India and internationally — from early-stage startups to established enterprises — helping them build sustainable digital channels, websites, apps, and AI workflows that grow their business.</p>
            </div>
            <div class="about-values-grid" data-aos="fade-left">
                @php $vals = [['icon'=>'fas fa-eye','label'=>'Transparency'],['icon'=>'fas fa-scale-balanced','label'=>'Accountability'],['icon'=>'fas fa-heart','label'=>'Honesty'],['icon'=>'fas fa-graduation-cap','label'=>'Expertise'],['icon'=>'fas fa-handshake','label'=>'Partnership'],['icon'=>'fas fa-chart-bar','label'=>'Results']] @endphp
                @foreach($vals as $v)
                <div class="value-chip"><i class="{{ $v['icon'] }}"></i> {{ $v['label'] }}</div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="section team-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Our Team</span>
            <h2>The People Behind Your Growth</h2>
        </div>
        <div class="team-grid">
            @php
            $team = [
                ['name'=>'danial corner','role'=>'Founder & CEO','bio'=>'12 years in digital marketing. Former head of performance at a leading Delhi agency. Obsessed with attribution, measurement, and honest reporting.','initials'=>'DC'],
                ['name'=>'Peter thoms','role'=>'Head of SEO','bio'=>'Ex-Google. 9 years building organic search programmes for e-commerce and SaaS businesses across India and Southeast Asia.','initials'=>'PT'],
                ['name'=>'pack jhonshon','role'=>'Head of Paid Media','bio'=>'Certified Google Ads & Meta specialist. Managed over ₹40 crore in ad spend. Believes every rupee should be accounted for.','initials'=>'PJ'],
                ['name'=>'monica jhonshon','role'=>'Content Strategy Lead','bio'=>'Former journalist turned content strategist. Builds content that ranks, converts, and genuinely helps readers make better decisions.','initials'=>'MJ'],
            ];
            @endphp
            @foreach($team as $i => $member)
            <div class="team-card" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                <div class="team-avatar">{{ $member['initials'] }}</div>
                <h3>{{ $member['name'] }}</h3>
                <span class="team-role">{{ $member['role'] }}</span>
                <p>{{ $member['bio'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section about-cta-section">
    <div class="container text-center">
        <h2 data-aos="fade-up">Interested in Working With Us?</h2>
        <p data-aos="fade-up" data-aos-delay="100">Book a free, no-obligation 30-minute discovery call. No hard sell — just an honest conversation about your goals.</p>
        <a href="{{ route('contact') }}" class="btn btn-primary btn-lg" data-aos="fade-up" data-aos-delay="200">
            <i class="fas fa-phone"></i> Book a Free Call
        </a>
    </div>
</section>

@endsection
