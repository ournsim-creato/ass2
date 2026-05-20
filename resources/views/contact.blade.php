@extends('layouts.app')

@section('content')
    <section class="page-hero">
        <div class="hero-inner">
            <div>
                <p class="page-subtitle">Contact</p>
                <h1>Get in touch with iPhone Shop.</h1>
                <p class="card-text">Have a question about a model, warranty, or delivery? Send us a message and we’ll respond quickly.</p>
            </div>
            <div class="card">
                <div class="card-body">
                    <p class="card-text">Phone: <strong>+1 (555) 123-4567</strong></p>
                    <p class="card-text">Email: <strong>ournsim@gmail.com</strong></p>
                    <p class="card-text">Address: <strong>Preah sihanouk cambodia</strong></p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="page-subtitle">Send a note</div>
        <h2>Quick contact form</h2>
        <form action="#" method="post" style="margin-top: 1.25rem;">
            <div class="field-row">
                <div class="form-field">
                    <label for="name">Name</label>
                    <input id="name" class="input" type="text" placeholder="Your name">
                </div>
                <div class="form-field">
                    <label for="email">Email</label>
                    <input id="email" class="input" type="email" placeholder="you@example.com">
                </div>
            </div>
            <div class="form-field" style="margin-top: 1rem;">
                <label for="message">Message</label>
                <textarea id="message" class="textarea" placeholder="Tell us what you need"></textarea>
            </div>
            <button class="btn btn-primary" type="submit" style="margin-top: 1rem;">Send message</button>
        </form>
    </section>
@endsection
