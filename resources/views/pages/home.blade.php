@extends('layouts.app')

@section('title', 'Whiskerwell Grooming')
@section('meta_description', 'Breed-aware cuts, spa baths, and nail care for Austin pets — every appointment logged with coat notes so the next visit starts informed.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Whiskerwell<br>Grooming</h1>
        <p>Breed-aware cuts, spa baths, and nail care for Austin pets — every appointment logged with coat notes so the next visit starts informed.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a groom</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View grooming services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Whiskerwell offers full grooms, bath & brush, breed-specific cuts, deshed packages, nail & ear care, and puppy intro sessions across South Austin.</p>
        <div class="grid-3">
            @foreach([
                ['full-groom','Full Groom','Bath, cut, nails, and coat notes.','https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=1600&q=80'],
                ['deshed-package','Deshed Package','Undercoat release for heavy shedders.','https://images.unsplash.com/photo-1535294435445-d7249524ef2e?auto=format&fit=crop&w=1600&q=80'],
                ['puppy-intro','Puppy Intro','Gentle first-visit acclimation.','https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin books Whiskerwell</h2>
        <p class="lede">Groomers who read coat history, respect anxiety notes, and keep the shop calm — tracked so your pet is not starting from zero each visit.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Coat history</h3>
                <p>Prior cut photos and sensitivity notes live on the pet record.</p>
            </div>
            <div class="panel">
                <h3>Calm handling</h3>
                <p>We pace baths and dryers for nervous companions.</p>
            </div>
            <div class="panel">
                <h3>ERP-run bookings</h3>
                <p>Appointments, products, and invoices sync so rematches are easy.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Whiskerwell ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>24</strong> Bookings</div>
                    <div class="metric"><strong>$31k</strong> Pipeline</div>
                    <div class="metric"><strong>56</strong> Shampoo stock</div>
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
