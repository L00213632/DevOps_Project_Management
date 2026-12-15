
@extends('layouts.app')

@section('title', "Wednesday's Wicked Adventures | Dare to Experience")

@section('content')

<section class="hero">
    <div class="hero-overlay"></div>

    <div class="hero-content">
        <span class="eyebrow">NOT YOUR ORDINARY ADVENTURE PARK</span>

        <h1>ENTER IF<br>YOU <span>DARE.</span></h1>

        <p>
            Step into a world of extraordinary thrills, mysterious experiences
            and unforgettable adventures. Your next obsession awaits.
        </p>

        <div class="hero-buttons">
            <a href="{{ route('activities.index') }}" class="btn-primary">
                Explore Adventures <span>→</span>
            </a>

            <a href="{{ route('booking.create') }}" class="btn-outline">
                Book Your Experience
            </a>
        </div>

        <div class="hero-note">
            <span class="note-line"></span>
            THE UNEXPECTED IS WAITING
        </div>
    </div>

    <div class="hero-side-text">WICKED EXPERIENCES · UNFORGETTABLE MEMORIES</div>
</section>

<section class="intro-section section-padding">
    <div class="section-label">01 / THE EXPERIENCE</div>

    <div class="intro-content">
        <div>
            <span class="eyebrow">WELCOME TO OUR WORLD</span>
            <h2>Ordinary is<br><span>overrated.</span></h2>
        </div>

        <div class="intro-description">
            <p>
                Welcome to Wednesday's Wicked Adventures, where excitement
                meets imagination. Discover experiences designed to challenge
                your courage, awaken your curiosity and leave you wanting more.
            </p>

            <p>
                Whether you're chasing adrenaline or looking for an unforgettable
                day out, there's something waiting around every corner.
            </p>

            <a href="{{ route('activities.index') }}" class="text-link">
                DISCOVER OUR WORLD <span>↗</span>
            </a>
        </div>
    </div>
</section>

<section class="featured-section">
    <div class="featured-image">
        <div class="featured-overlay"></div>
        <span class="featured-number">01</span>
    </div>

    <div class="featured-content">
        <span class="eyebrow">FEATURED EXPERIENCE</span>
        <h2>RISKY<br><span>ROLLERCOASTER</span></h2>

        <p>
            Are you ready to take the ultimate ride? Experience breathtaking
            twists, unexpected drops and a rush that stays with you long
            after the ride ends.
        </p>

        <div class="featured-details">
            <div>
                <strong>MAXIMUM</strong>
                <small>ADRENALINE</small>
            </div>
            <div>
                <strong>UNFORGETTABLE</strong>
                <small>EXPERIENCE</small>
            </div>
        </div>

        <a href="{{ route('activities.index') }}" class="btn-primary">
            Discover the Ride <span>→</span>
        </a>
    </div>
</section>

<section class="adventures-section section-padding">
    <div class="section-heading">
        <div>
            <span class="eyebrow">FIND YOUR NEXT THRILL</span>
            <h2>Choose your <span>adventure.</span></h2>
        </div>

        <a href="{{ route('activities.index') }}" class="text-link">
            VIEW ALL ACTIVITIES ↗
        </a>
    </div>

    <div class="adventure-grid">
        <article class="adventure-card adventure-one">
            <div class="card-content">
                <span>01 / THE THRILL</span>
                <h3>Feel the Rush</h3>
                <p>For those who live for the extraordinary.</p>
                <a href="{{ route('activities.index') }}">EXPLORE ↗</a>
            </div>
        </article>

        <article class="adventure-card adventure-two">
            <div class="card-content">
                <span>02 / THE MYSTERY</span>
                <h3>Embrace the Unknown</h3>
                <p>Discover experiences beyond imagination.</p>
                <a href="{{ route('activities.index') }}">EXPLORE ↗</a>
            </div>
        </article>

        <article class="adventure-card adventure-three">
            <div class="card-content">
                <span>03 / THE ESCAPE</span>
                <h3>Make Memories</h3>
                <p>Share unforgettable moments with your people.</p>
                <a href="{{ route('activities.index') }}">EXPLORE ↗</a>
            </div>
        </article>
    </div>
</section>

<section class="cta-section">
    <span class="eyebrow">YOUR NEXT CHAPTER STARTS HERE</span>
    <h2>THE NIGHT IS<br><span>YOUNG.</span></h2>
    <p>Gather your courage. Bring your friends. Make it a day to remember.</p>

    <a href="{{ route('booking.create') }}" class="btn-primary">
        Plan Your Visit <span>→</span>
    </a>
</section>

@endsection
