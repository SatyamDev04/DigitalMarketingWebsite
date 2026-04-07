<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        $seo = [
            'title'       => 'About Us — NexusGrow Digital Marketing & Development Agency',
            'description' => 'Learn about NexusGrow Digital, our team, our values, and our approach to transparent, results-oriented digital marketing and development services.',
        ];
        return view('pages.about', compact('seo'));
    }

    public function services()
    {
        $seo = [
            'title'       => 'Our Services — SEO, PPC, Apps, AI & More | NexusGrow Digital',
            'description' => 'Explore our services: SEO, Google Ads (PPC), Social Media Marketing, Content Marketing, Email Marketing, Web Design, iOS & Android App Development, and AI-powered solutions.',
        ];
        return view('pages.services', compact('seo'));
    }

    public function privacy()
    {
        $seo = [
            'title'       => 'Privacy Policy | NexusGrow Digital',
            'description' => 'Read NexusGrow Digital\'s Privacy Policy to understand how we collect, use, and protect your personal information.',
        ];
        return view('pages.privacy', compact('seo'));
    }

    public function terms()
    {
        $seo = [
            'title'       => 'Terms & Conditions | NexusGrow Digital',
            'description' => 'Review the Terms and Conditions governing use of NexusGrow Digital\'s website and services.',
        ];
        return view('pages.terms', compact('seo'));
    }

    public function disclaimer()
    {
        $seo = [
            'title'       => 'Disclaimer | NexusGrow Digital',
            'description' => 'Important disclaimer about results, earnings, and the nature of digital marketing services provided by NexusGrow Digital.',
        ];
        return view('pages.disclaimer', compact('seo'));
    }

    public function refund()
    {
        $seo = [
            'title'       => 'Refund Policy | NexusGrow Digital',
            'description' => 'NexusGrow Digital\'s Refund Policy — understand eligibility, timelines, and the refund process for our services.',
        ];
        return view('pages.refund', compact('seo'));
    }

    public function cancellation()
    {
        $seo = [
            'title'       => 'Cancellation Policy | NexusGrow Digital',
            'description' => 'Learn about NexusGrow Digital\'s service cancellation terms, notice periods, and procedures.',
        ];
        return view('pages.cancellation', compact('seo'));
    }

    public function delivery()
    {
        $seo = [
            'title'       => 'Service Delivery Policy | NexusGrow Digital',
            'description' => 'Understand how NexusGrow Digital delivers its digital marketing services, timelines, and client responsibilities.',
        ];
        return view('pages.delivery', compact('seo'));
    }

    public function cookie()
    {
        $seo = [
            'title'       => 'Cookie Policy | NexusGrow Digital',
            'description' => 'Understand how NexusGrow Digital uses cookies and similar technologies on our website.',
        ];
        return view('pages.cookie', compact('seo'));
    }
}
