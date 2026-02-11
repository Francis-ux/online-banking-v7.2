@extends('frontend.layouts.app')
@section('content')
    <!-- Breadcrumbs -->
    <section class="section section-bredcrumbs">
        <div class="container context-dark breadcrumb-wrapper">
            <h1>{{ $title }}</h1>
        </div>
    </section>
    <!-- Services-->
    <section class="section section-lg bg-gray-100">

        <section class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Get in Touch</h2>
                    <p class="text-muted">
                        Our team is ready to assist you with any inquiries, feedback, or partnership opportunities.
                    </p>
                </div>

                <div class="row g-5 align-items-start">
                    <!-- Left Side: Contact Info -->
                    <div class="col-lg-5">
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3">Contact Information</h5>
                                <p class="text-muted mb-4">
                                    Reach out to us through any of the following channels and we’ll respond promptly.
                                </p>

                                @if (config('app.phone'))
                                    <div class="d-flex mb-3">
                                        <div class="icon-box bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                            style="width:45px; height:45px;">
                                            <i class="fa-solid fa-phone"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-semibold mb-1">Phone</h6>
                                            <p class="mb-0">{{ config('app.phone') }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if (config('app.email'))
                                    <div class="d-flex mb-3">
                                        <div class="icon-box bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                            style="width:45px; height:45px;">
                                            <i class="fa-solid fa-envelope"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-semibold mb-1">Email</h6>
                                            <p class="mb-0">{{ config('app.email') }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if (config('app.address'))
                                    <div class="d-flex mb-3">
                                        <div class="icon-box bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                            style="width:45px; height:45px;">
                                            <i class="fa-solid fa-location-dot"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-semibold mb-1">Address</h6>
                                            <p class="mb-0">{{ config('app.address') }}</p>
                                        </div>
                                    </div>
                                @endif

                                <div class="d-flex">
                                    <div class="icon-box bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width:45px; height:45px;">
                                        <i class="fa-solid fa-clock"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-semibold mb-1">Working Hours</h6>
                                        <p class="mb-0">Mon - Fri: 9AM - 5PM</p>
                                        <p class="mb-0">Sat: 9AM - 1PM</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side: Contact Form -->
                    <div class="col-lg-7">
                        @include('partials.sweet_alert')
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-4">Send Us a Message</h5>
                                <form action="{{ route('contact') }}" method="POST">
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-md-6 mb-3">
                                            <label for="name">Full Name</label>
                                            <input type="text" name="name" id="name"
                                                class="form-control @error('name') is-invalid @enderror" required>

                                            @error('name')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="email">Email Address</label>
                                            <input type="email" name="email" id="email"
                                                class="form-control @error('email') is-invalid @enderror" required>

                                            @error('email')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label for="subject">Subject</label>
                                            <input type="text" name="subject" id="subject"
                                                class="form-control @error('subject') is-invalid @enderror" required>

                                            @error('subject')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label for="message">Message</label>
                                            <textarea name="message" id="message" rows="5" class="form-control @error('message') is-invalid @enderror"
                                                required></textarea>

                                            @error('message')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">
                                            <i class="fa-solid fa-paper-plane me-3"></i>Send Message
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </section>
@endsection
