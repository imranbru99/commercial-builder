@extends('layouts.app')

@section('title', 'Spanwright Commercial')
@section('meta_description', 'Tenant improvements, light commercial builds, and shell build-outs in Chicago — night shifts, landlord rules, and ERP-tracked RFIs so openings stay on calendar.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Spanwright<br>Commercial</h1>
        <p>Tenant improvements, light commercial builds, and shell build-outs in Chicago — night shifts, landlord rules, and ERP-tracked RFIs so openings stay on calendar.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a TI bid</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View commercial services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Spanwright delivers tenant improvements, light commercial construction, shell build-outs, core & shell coordination, night-shift TI, and turnover documentation across Chicago.</p>
        <div class="grid-3">
            @foreach([
                ['tenant-improvement','Tenant Improvement','Office and retail TI with landlord rules.','https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=80'],
                ['light-commercial-build','Light Commercial Build','Small commercial structures and additions.','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80'],
                ['night-shift-ti','Night-Shift TI','After-hours work in occupied towers.','https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Chicago tenants pick Spanwright</h2>
        <p class="lede">Commercial builders who treat landlord rules, after-hours logistics, and punch documentation as part of the bid — not day-one surprises.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Landlord-aware TI</h3>
                <p>Building rules and freight elevators are mapped before crews mobilize.</p>
            </div>
            <div class="panel">
                <h3>After-hours ready</h3>
                <p>Night TI shifts planned with security and noise windows.</p>
            </div>
            <div class="panel">
                <h3>ERP-run RFIs</h3>
                <p>RFIs, submittals, and invoices share one job file.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Spanwright ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>7</strong> Active TIs</div>
                    <div class="metric"><strong>$3.4M</strong> Pipeline</div>
                    <div class="metric"><strong>118</strong> Submittals</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
