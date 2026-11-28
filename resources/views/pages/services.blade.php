@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cheekcanvas provides full-face painting, cheek art, glitter bars, festival artist blocks, adult metallics, and party packages across Portland and the Willamette Valley.</p>
        <div class="grid-3">
            @foreach([
                ['full-face-design','Full-Face Design','https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1600&q=80'],
                ['cheek-art','Cheek Art','https://images.unsplash.com/photo-1476703993599-0035a21b17a9?auto=format&fit=crop&w=1600&q=80'],
                ['glitter-bar','Glitter Bar','https://images.unsplash.com/photo-1560421683-6856ea585c78?auto=format&fit=crop&w=1600&q=80'],
                ['festival-artist-block','Festival Artist Block','https://images.unsplash.com/photo-1516627142030-a162ef3f0389?auto=format&fit=crop&w=1600&q=80'],
                ['adult-metallics','Adult Metallics','https://images.unsplash.com/photo-1606092195730-5d7b9af1efc5?auto=format&fit=crop&w=1600&q=80'],
                ['party-package','Party Package','https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
