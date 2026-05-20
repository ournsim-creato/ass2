@extends('layouts.app')

@section('content')
    <section class="page-hero">
        <div class="hero-inner">
            <div>
                <p class="page-subtitle">Menu</p>
                <h1>Explore our iPhone collection.</h1>
                <p class="card-text">Choose from the strongest performance models, best-selling classics, and budget-friendly options shaped for every user.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="{{ route('contact') }}">Ask about stock</a>
                    <a class="btn btn-secondary" href="{{ route('about') }}">Learn more</a>
                </div>
            </div>
            <div class="card">
                <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=800&q=80" alt="iPhone hero">
            </div>
        </div>
    </section>

    <section class="section">
        <div class="page-subtitle">9 items</div>
        <h2>Featured iPhone models</h2>
        <div class="grid-3" style="margin-top: 1.5rem;">
            @foreach($items as $item)
                <article class="card">
                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                    <div class="card-body">
                        <h3 class="card-title">{{ $item['name'] }}</h3>
                        <p class="card-text">{{ $item['description'] }}</p>
                        <div class="card-price">{{ $item['price'] }}</div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
