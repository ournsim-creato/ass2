@extends('layouts.app')

@section('content')
    <section class="page-hero">
        <div class="hero-inner">
            <div>
                <p class="page-subtitle">Welcome</p>
                <h1>Welcome to iPhone Shop.</h1>
                <p class="card-text">Your trusted source for top Apple phones, fast shipping, and expert advice. Explore the latest models or choose a great value option today.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="{{ route('menu') }}">Shop the menu</a>
                    <a class="btn btn-secondary" href="{{ route('about') }}">Learn more</a>
                </div>
            </div>
            <div class="card">
                <img src="https://thumbs.dreamstime.com/b/iphone-models-displayed-apple-store-showroom-paris-france-feb-several-iphones-various-colors-sleek-wooden-tables-373959886.jpg">
            </div>
        </div>
    </section>

    <section class="section">
        <div class="page-subtitle">Why choose us</div>
        <h2>Handpicked iPhones for every budget and style.</h2>
        <p class="card-text">From premium flagship models to smart entry-level phones, our shop gives you a curated selection backed by fast support and secure checkout.</p>
        <div class="grid-3" style="margin-top: 1.5rem;">
            <div class="card">
                <div class="card-body">
                    <span class="badge">Fast</span>
                    <h3 class="card-title">Quick delivery</h3>
                    <p class="card-text">Get your new iPhone sent fast with reliable shipping and tracking.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <span class="badge">Secure</span>
                    <h3 class="card-title">Trusted selection</h3>
                    <p class="card-text">All models are carefully chosen so you can buy with confidence.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <span class="badge">Smart</span>
                    <h3 class="card-title">Helpful support</h3>
                    <p class="card-text">Questions? Our team is ready to help you find the perfect iPhone.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
