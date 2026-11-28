@extends('layouts.app')

@section('title', 'Cheekcanvas Face Art')
@section('meta_description', 'Full-face designs, cheek art, and glitter bars with hypoallergenic paint notes Portland hosts can share with parents — artist hours and kit stock tracked so festival lines stay moving.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Cheekcanvas<br>Face Art</h1>
        <p>Full-face designs, cheek art, and glitter bars with hypoallergenic paint notes Portland hosts can share with parents — artist hours and kit stock tracked so festival lines stay moving.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an artist block</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse design menus</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cheekcanvas provides full-face painting, cheek art, glitter bars, festival artist blocks, adult metallics, and party packages across Portland and the Willamette Valley.</p>
        <div class="grid-3">
            @foreach([
                ['full-face-design','Full-Face Design','Animals, heroes, and fantasy faces.','https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1600&q=80'],
                ['cheek-art','Cheek Art','Fast designs for busy lines.','https://images.unsplash.com/photo-1476703993599-0035a21b17a9?auto=format&fit=crop&w=1600&q=80'],
                ['glitter-bar','Glitter Bar','Gems and glitter with wipe stock.','https://images.unsplash.com/photo-1560421683-6856ea585c78?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland books Cheekcanvas</h2>
        <p class="lede">Artists who publish design menus and paint safety notes before the party starts.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Menu-based designs</h3>
                <p>Guests pick from boards sized for birthday speed or festival detail.</p>
            </div>
            <div class="panel">
                <h3>Kit & hygiene stock</h3>
                <p>Sponges, brushes, and wipe counts live on the job.</p>
            </div>
            <div class="panel">
                <h3>ERP-run bookings</h3>
                <p>Deposits, travel, and artist hours sit next to the event window.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Cheekcanvas ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Weekend blocks</div>
                    <div class="metric"><strong>$48k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> Artist kits</div>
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
