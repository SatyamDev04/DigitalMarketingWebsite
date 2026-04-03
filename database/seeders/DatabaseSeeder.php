<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@nexusgrow.com'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('Admin@123456'),
                'is_admin' => true,
            ]
        );

        // Sample blog posts
        $posts = [
            [
                'title'            => '10 Proven SEO Strategies to Increase Organic Traffic in 2025',
                'slug'             => '10-proven-seo-strategies-2025',
                'excerpt'          => 'Discover practical, data-backed SEO techniques our team has tested across 50+ client campaigns. From technical audits to content strategy, learn what actually works.',
                'content'          => '<h2>Why SEO Still Matters in 2025</h2><p>Search engine optimisation remains one of the most cost-effective digital marketing channels available. Organic search drives over 53% of all website traffic, making it an essential component of any growth strategy.</p><h2>1. Prioritise Core Web Vitals</h2><p>Google\'s Core Web Vitals—LCP, FID/INP, and CLS—are confirmed ranking signals. Websites that score "Good" on all three metrics tend to rank higher and experience lower bounce rates.</p><h2>2. Create Topic Clusters, Not Isolated Pages</h2><p>Instead of optimising individual pages in isolation, build comprehensive topic clusters with a pillar page supported by tightly related cluster content. This architecture signals topical authority to search engines.</p><h2>3. Optimise for Search Intent First</h2><p>Before writing a single word, analyse the top 10 results for your target query. Understand whether users want informational, navigational, commercial, or transactional content—then deliver exactly that.</p><h2>4. Build High-Quality Backlinks Through Digital PR</h2><p>Earning backlinks from authoritative publications in your industry remains a top ranking factor. Invest in original research, data studies, and expert commentary that journalists and bloggers want to cite.</p><p><em>Results from SEO campaigns vary depending on industry competitiveness, website authority, and content quality. We recommend tracking improvements over a 6–12 month period.</em></p>',
                'meta_title'       => '10 SEO Strategies for 2025 | NexusGrow Digital',
                'meta_description' => 'Practical, tested SEO strategies to grow organic traffic in 2025. From Core Web Vitals to topic clusters—learn what moves the needle.',
                'status'           => 'published',
                'published_at'     => now()->subDays(5),
            ],
            [
                'title'            => 'How to Structure Google Ads Campaigns for Maximum ROI',
                'slug'             => 'google-ads-campaign-structure-roi',
                'excerpt'          => 'A well-structured Google Ads account is the foundation of efficient spend. Learn how we organise campaigns, ad groups, and keywords to maximise return on ad spend.',
                'content'          => '<h2>The Importance of Account Structure</h2><p>A poorly structured Google Ads account wastes budget through irrelevant clicks, low Quality Scores, and missed conversion opportunities. A logical, granular structure—where campaigns, ad groups, and keywords align tightly—reduces CPC and improves conversion rates.</p><h2>Single Theme Ad Groups (STAGs)</h2><p>Each ad group should focus on one tightly related theme. This allows you to write highly relevant ad copy, which improves CTR and Quality Score, which in turn lowers your cost-per-click.</p><h2>Match Type Strategy</h2><p>In 2025, we recommend leading with Broad Match with Smart Bidding for prospecting, and Exact Match for your highest-converting, most profitable keywords. Phrase Match fills the middle ground effectively.</p><h2>Negative Keywords Are Non-Negotiable</h2><p>A robust negative keyword list prevents your ads from showing for irrelevant searches. Review your Search Terms Report weekly and add negatives at the campaign and account level.</p><p><em>Advertising results depend on budget, industry, competition, and landing page quality. Past campaign performance does not guarantee future results.</em></p>',
                'meta_title'       => 'Google Ads Campaign Structure for ROI | NexusGrow Digital',
                'meta_description' => 'Structure your Google Ads account for efficiency and profitability. Campaign organisation tips from an experienced PPC agency.',
                'status'           => 'published',
                'published_at'     => now()->subDays(12),
            ],
            [
                'title'            => 'Social Media Marketing: Building a Strategy That Converts',
                'slug'             => 'social-media-marketing-strategy-converts',
                'excerpt'          => 'Posting consistently is not a social media strategy. Learn how to build a goal-driven social media plan that generates awareness, engagement, and leads.',
                'content'          => '<h2>Start With Goals, Not Platforms</h2><p>Before choosing which platforms to focus on, define what you want social media to achieve. Brand awareness, lead generation, customer retention, and community building all require different approaches.</p><h2>Know Your Audience Deeply</h2><p>Build detailed audience personas using a combination of your CRM data, social analytics, and customer interviews. The more precisely you understand your audience\'s challenges, aspirations, and content consumption habits, the more effective your content will be.</p><h2>Content Mix: The 80/20 Rule</h2><p>Aim for 80% of your content to educate, entertain, or inspire—with no direct sell. Reserve 20% for promotional content. Audiences disengage quickly from brands that only broadcast sales messages.</p><h2>Measure What Matters</h2><p>Reach and impressions tell you how many people saw your content. Engagement rate, link clicks, and conversion events tell you how many people cared. Focus on metrics that connect to your business goals.</p>',
                'meta_title'       => 'Social Media Strategy That Converts | NexusGrow Digital',
                'meta_description' => 'Build a social media marketing strategy that goes beyond posting—drive real engagement and leads for your business.',
                'status'           => 'published',
                'published_at'     => now()->subDays(20),
            ],
        ];

        foreach ($posts as $post) {
            Post::firstOrCreate(['slug' => $post['slug']], $post);
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin login: admin@nexusgrow.com / Admin@123456');
    }
}
