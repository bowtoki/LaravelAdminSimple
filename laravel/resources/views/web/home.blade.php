@extends('layouts.web')

@section('title','VPA Video Tool')

@section('content')

<section class="hero">
    <div>
        <h1 data-aos="fade-up">Welcome to VPA Video Tool</h1>
        <p data-aos="fade-up" data-aos-delay="100">The ultimate platform to manage, analyze, and optimize your video content.</p>
        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center" data-aos="fade-up" data-aos-delay="200">
            <a href="{{ route('auth.login.page') }}" class="btn-hero btn-primary-hero"><i class="bi bi-play-circle"></i> Sign In</a>
            <a href="{{ route('auth.register.page') }}" class="btn-hero btn-outline-hero"><i class="bi bi-info-circle"></i> Learn More</a>
        </div>
    </div>
</section>

<!-- Features -->
<section class="container py-5">
    <h2 class="section-title" data-aos="fade-up">Why Choose VPA?</h2>
    <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Discover the powerful features that make VPA the preferred choice for video professionals.</p>
    <div class="row g-4">
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="feature-card"><div class="feature-icon"><i class="bi bi-camera-video"></i></div><h5>Smart Video Management</h5><p>AI-powered tagging, categorization, and intelligent search.</p></div>
        </div>
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="feature-card"><div class="feature-icon"><i class="bi bi-graph-up-arrow"></i></div><h5>Advanced Analytics</h5><p>Insights on performance and engagement to optimize strategy.</p></div>
        </div>
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="feature-card"><div class="feature-icon"><i class="bi bi-people-fill"></i></div><h5>Team Collaboration</h5><p>Real-time collaboration with role-based permissions.</p></div>
        </div>
    </div>
</section>

<!-- Process -->
<section class="container py-5">
    <h2 class="section-title" data-aos="fade-up">How It Works</h2>
    <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Get started in three simple steps</p>
    <div class="row g-4 position-relative">
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="process-step position-relative"><div class="process-number">1</div><h5>Upload & Organize</h5><p>Drag & drop or import videos, AI organizes automatically.</p></div>
        </div>
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="process-step position-relative"><div class="process-number">2</div><h5>Analyze & Optimize</h5><p>Get detailed analytics and optimize your content strategy.</p></div>
        </div>
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="process-step position-relative"><div class="process-number">3</div><h5>Share & Collaborate</h5><p>Secure sharing, comments, and real-time collaboration.</p></div>
        </div>
    </div>
</section>

<section class="cta">
    <h2 class="section-title" data-aos="fade-up">Ready to Transform Your Video Workflow?</h2>
    <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Join thousands of professionals who trust VPA.</p>
    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center" data-aos="fade-up" data-aos-delay="200">
        <a href="{{ route('auth.login.page') }}" class="btn-hero btn-primary-hero"><i class="bi bi-person-plus"></i> Sign In</a>
        <a href="{{ route('auth.register.page') }}" class="btn-hero btn-outline-hero"><i class="bi bi-person-check"></i> Create Account</a>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-4"><h5>VPA Video Tool</h5><p class="text-secondary">Professional video management platform.</p></div>
            <div class="col-lg-2 col-md-6 mb-3"><h6>Product</h6><a href="#">Features</a><br><a href="#">Pricing</a></div>
            <div class="col-lg-2 col-md-6 mb-3"><h6>Company</h6><a href="#">About</a><br><a href="#">Careers</a></div>
            <div class="col-lg-2 col-md-6 mb-3"><h6>Support</h6><a href="#">Help Center</a><br><a href="#">Docs</a></div>
            <div class="col-lg-2 col-md-6 mb-3"><h6>Legal</h6><a href="#">Privacy</a><br><a href="#">Terms</a></div>
        </div>
        <div class="text-center text-secondary">&copy; 2024 VPA Video Tool. All rights reserved.</div>
    </div>
</footer>

@endsection
