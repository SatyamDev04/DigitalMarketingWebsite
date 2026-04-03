<header class="site-header" id="siteHeader">
    <div class="container">
        <nav class="nav-wrapper">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="logo" aria-label="NexusGrow Digital Home">
                <span class="logo-mark">N</span>
                <span class="logo-text">Nexus<em>Grow</em></span>
            </a>

            {{-- Desktop Nav --}}
            <ul class="nav-links" role="list">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('page.about') }}" class="{{ request()->routeIs('page.about') ? 'active' : '' }}">About</a></li>
                <li><a href="{{ route('page.services') }}" class="{{ request()->routeIs('page.services') ? 'active' : '' }}">Services</a></li>
                <li><a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'active' : '' }}">Blog</a></li>
                <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact*') ? 'active' : '' }}">Contact</a></li>
            </ul>

            {{-- CTA --}}
            <div class="nav-cta">
                <a href="{{ route('contact') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-rocket"></i> Get Free Quote
                </a>
            </div>

            {{-- Mobile Toggle --}}
            <button class="hamburger" id="hamburger" aria-label="Toggle navigation" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </nav>
    </div>

    {{-- Mobile Menu --}}
    <div class="mobile-menu" id="mobileMenu" aria-hidden="true">
        <ul role="list">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('page.about') }}">About</a></li>
            <li><a href="{{ route('page.services') }}">Services</a></li>
            <li><a href="{{ route('blog.index') }}">Blog</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
        <a href="{{ route('contact') }}" class="btn btn-primary mt-4">Get Free Quote</a>
    </div>
</header>
