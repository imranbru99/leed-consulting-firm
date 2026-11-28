@extends('layouts.app')

@section('title', 'Leafmark LEED Advisors')
@section('meta_description', 'Chicago LEED consulting — BD+C, O+M, credit strategy, documentation management, and recertification by Leafmark LEED Advisors.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Leafmark<br>LEED Advisors</h1>
        <p>Credit strategy and documentation discipline for Midwest teams pursuing LEED — BD+C, O+M, and recertification without last-minute panic.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View LEED services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>LEED services</h2>
        <p class="lede">From credit roadmaps to O+M recertification — advisory packages for owners, architects, and facility teams.</p>
        <div class="grid-3">
            @foreach([
                ['leed-bdc','LEED BD+C Consulting','Credit roadmaps and documentation coaching for new construction and major renovations.','https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=80'],
                ['leed-om','LEED O+M Programs','Operational sustainability programs for existing buildings seeking O+M certification.','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80'],
                ['credit-strategy','Credit Strategy Workshops','Pressure-test target levels against Midwest climate, utilities, and budget.','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Leafmark</h2>
        <p class="lede">Advisors who treat credit strategy, evidence quality, and schedule risk as one practice.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Credit realism early</h3>
                <p>We pressure-test ambitious credit lists against Midwest climate, utilities, and construction practice before fees are locked.</p>
            </div>
            <div class="panel">
                <h3>Evidence that survives review</h3>
                <p>Templates and QA habits reduce GBCI back-and-forth so teams are not rewriting narratives after substantial completion.</p>
            </div>
            <div class="panel">
                <h3>ERP-run certification ops</h3>
                <p>Credits, tasks, invoices, and workshops live in one stack so owners see transparent progress.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Leafmark ERP used to track credits, documentation tasks, and engagement invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Active certifications</div>
                    <div class="metric"><strong>$246k</strong> Pipeline</div>
                    <div class="metric"><strong>99%</strong> Docs on-time</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0;font-size:1.4rem">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>LEED projects & credit trackers</li>
                    <li>Documentation task queues</li>
                    <li>Invoices & retainers</li>
                    <li>AI content + troubleshooting</li>
                </ul>
                <a class="btn btn-primary" style="margin-top:1rem" href="/admin">Open admin ERP</a>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the certification desk</h2>
        <p class="lede">Practical notes for Chicago owners, AEC teams, and facility managers.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @empty
                <div class="panel"><p>Blog posts will appear after seeding.</p></div>
            @endforelse
        </div>
    </div>
</section>
@endsection
