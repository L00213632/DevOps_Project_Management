
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', "Wednesday's Wicked Adventures")</title>

    <meta name="description" content="Discover Wednesday's Wicked Adventures — thrilling experiences, unforgettable attractions and the legendary Risky Rollercoaster.">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <header class="site-header">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-symbol">W</span>
            <span class="brand-name">
                WEDNESDAY'S
                <small>WICKED ADVENTURES</small>
            </span>
        </a>

        <nav class="main-nav" id="mainNav">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('activities.index') }}">Activities</a>
            <a href="{{ route('pricing') }}">Pricing</a>
            <a href="{{ route('gallery') }}">Gallery</a>
            <a href="{{ route('contact') }}">Contact</a>
        </nav>

        <div class="header-actions">
            <button class="btn-login" type="button" data-open-modal="loginModal">
                Sign In
            </button>
            <button class="btn-primary header-signup" type="button" data-open-modal="signupModal">
                Sign Up
            </button>
        </div>

        <button class="mobile-menu" id="mobileMenu" type="button" aria-label="Toggle navigation">
            ☰
        </button>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-main">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-symbol">W</span>
                    <span class="brand-name">
                        WEDNESDAY'S
                        <small>WICKED ADVENTURES</small>
                    </span>
                </a>
                <p>Where ordinary days become extraordinary adventures.</p>
            </div>

            <div class="footer-links">
                <h4>Explore</h4>
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('activities.index') }}">Activities</a>
                <a href="{{ route('pricing') }}">Pricing</a>
                <a href="{{ route('gallery') }}">Gallery</a>
            </div>

            <div class="footer-links">
                <h4>Information</h4>
                <a href="{{ route('contact') }}">Contact Us</a>
                <a href="{{ route('booking.create') }}">Book Now</a>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Wednesday's Wicked Adventures. All rights reserved.</p>
            <span>Enter if you dare.</span>
        </div>
    </footer>

    <!-- SIGN IN MODAL -->
    <div class="modal-overlay" id="loginModal" aria-hidden="true">
        <div class="auth-modal" role="dialog" aria-modal="true" aria-labelledby="loginTitle">
            <button class="modal-close" type="button" aria-label="Close">&times;</button>

            <div class="modal-heading">
                <span class="modal-eyebrow">WELCOME BACK</span>
                <h2 id="loginTitle">Enter the Darkness</h2>
                <p>Sign in to continue your adventure.</p>
            </div>

            <form id="loginForm">
                <label for="loginIdentity">Email address or username</label>
                <input id="loginIdentity" name="identity" type="text"
                       placeholder="Enter your email or username" required>

                <label for="loginPassword">Password</label>
                <input id="loginPassword" name="password" type="password"
                       placeholder="Enter your password" required>

                <button class="btn-primary modal-submit" type="submit">Sign In</button>
            </form>

            <p class="modal-switch">
                New to our world?
                <button type="button" data-switch-modal="signupModal">Create an account</button>
            </p>
            <p class="form-message" aria-live="polite"></p>
        </div>
    </div>

    <!-- SIGN UP MODAL -->
    <div class="modal-overlay" id="signupModal" aria-hidden="true">
        <div class="auth-modal signup-modal" role="dialog" aria-modal="true" aria-labelledby="signupTitle">
            <button class="modal-close" type="button" aria-label="Close">&times;</button>

            <div class="modal-heading">
                <span class="modal-eyebrow">YOUR ADVENTURE STARTS HERE</span>
                <h2 id="signupTitle">Join the Wicked</h2>
                <p>Create your account and prepare for the unexpected.</p>
            </div>

            <form id="signupForm">
                <div class="form-grid">
                    <div class="form-field full-width">
                        <label for="fullName">Full name</label>
                        <input id="fullName" name="full_name" type="text"
                               placeholder="Your full name" required>
                    </div>

                    <div class="form-field">
                        <label for="signupEmail">Email address</label>
                        <input id="signupEmail" name="email" type="email"
                               placeholder="you@example.com" required>
                    </div>

                    <div class="form-field">
                        <label for="signupUsername">Username</label>
                        <input id="signupUsername" name="username" type="text"
                               placeholder="Choose a username" required>
                    </div>

                    <div class="form-field">
                        <label for="phoneNumber">Phone number</label>
                        <input id="phoneNumber" name="phone" type="tel"
                               placeholder="Your phone number" required>
                    </div>

                    <div class="form-field">
                        <label for="dateOfBirth">Date of birth</label>
                        <input id="dateOfBirth" name="date_of_birth" type="date" required>
                    </div>

                    <div class="form-field">
                        <label for="signupPassword">Password</label>
                        <input id="signupPassword" name="password" type="password"
                               placeholder="Create a password" required minlength="8">
                    </div>

                    <div class="form-field">
                        <label for="confirmPassword">Confirm password</label>
                        <input id="confirmPassword" name="password_confirmation" type="password"
                               placeholder="Repeat your password" required minlength="8">
                    </div>
                </div>

                <button class="btn-primary modal-submit" type="submit">Create Account</button>
            </form>

            <p class="modal-switch">
                Already have an account?
                <button type="button" data-switch-modal="loginModal">Sign in</button>
            </p>
            <p class="form-message" aria-live="polite"></p>
        </div>
    </div>

</body>
</html>
