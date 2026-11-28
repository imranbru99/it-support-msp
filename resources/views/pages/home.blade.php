@extends('layouts.app')

@section('title', 'Stacknest MSP')
@section('meta_description', 'Dallas managed IT with helpdesk, patching, and security hygiene — every ticket, asset, and invoice stays on one ops record your team can trust.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Stacknest<br>MSP</h1>
        <p>Dallas managed IT with helpdesk, patching, and security hygiene — every ticket, asset, and invoice stays on one ops record your team can trust.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request an IT assessment</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View MSP services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Stacknest provides managed helpdesk, endpoint management, network support, backup monitoring, security hardening, and onsite IT projects across DFW.</p>
        <div class="grid-3">
            @foreach([
                ['managed-helpdesk','Managed Helpdesk','Documented ticket support that sticks.','https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1600&q=80'],
                ['endpoint-management','Endpoint Management','Patching and inventory for your fleet.','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
                ['backup-monitoring','Backup Monitoring','Verified backups with restore drills.','https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why DFW SMEs stay with Stacknest</h2>
        <p class="lede">Technicians who document root cause — not just reboot and hope — with SLAs that match how your office actually works.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Ticket discipline</h3>
                <p>Every incident gets notes, time, and next steps on the job record.</p>
            </div>
            <div class="panel">
                <h3>Patch & backup hygiene</h3>
                <p>Endpoints and backups are scheduled, verified, and reported.</p>
            </div>
            <div class="panel">
                <h3>ERP-run MSP</h3>
                <p>Assets, appointments, and invoices live in Filament for owners and techs.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Stacknest ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>38</strong> Open tickets</div>
                    <div class="metric"><strong>$162k</strong> MRR pipeline</div>
                    <div class="metric"><strong>210</strong> Managed endpoints</div>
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
