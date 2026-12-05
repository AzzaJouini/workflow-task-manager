@extends('layouts.app')

@section('title', 'Contact — WorkFlow')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold mb-1"><i class="bi bi-envelope-fill text-primary me-2"></i>Contact Us</h3>
    <p class="text-muted mb-0">Have a question or need support? We'd love to hear from you.</p>
</div>

<div class="row g-4">

    {{-- Contact form --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-semibold mb-4">Send a Message</h5>
                <form>
                    @csrf

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="contact_name" class="form-label fw-semibold">Name</label>
                            <input
                                type="text"
                                id="contact_name"
                                name="name"
                                class="form-control"
                                placeholder="John Doe"
                            >
                        </div>
                        <div class="col-sm-6">
                            <label for="contact_email" class="form-label fw-semibold">Email</label>
                            <input
                                type="email"
                                id="contact_email"
                                name="email"
                                class="form-control"
                                placeholder="you@example.com"
                            >
                        </div>
                    </div>

                    <div class="mt-3">
                        <label for="contact_subject" class="form-label fw-semibold">Subject</label>
                        <input
                            type="text"
                            id="contact_subject"
                            name="subject"
                            class="form-control"
                            placeholder="How can we help?"
                        >
                    </div>

                    <div class="mt-3">
                        <label for="contact_message" class="form-label fw-semibold">Message</label>
                        <textarea
                            id="contact_message"
                            name="message"
                            class="form-control"
                            rows="5"
                            placeholder="Write your message here…"
                        ></textarea>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary fw-semibold px-4">
                            <i class="bi bi-send me-2"></i>Send Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Contact info --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-semibold mb-4">Get in Touch</h5>

                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="bg-primary bg-opacity-10 rounded-3 p-3 flex-shrink-0">
                        <i class="bi bi-envelope-fill text-primary fs-5"></i>
                    </div>
                    <div>
                        <div class="fw-semibold">Email</div>
                        <a href="mailto:workflow@esprit.tn" class="text-muted text-decoration-none">
                            workflow@esprit.tn
                        </a>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="bg-success bg-opacity-10 rounded-3 p-3 flex-shrink-0">
                        <i class="bi bi-telephone-fill text-success fs-5"></i>
                    </div>
                    <div>
                        <div class="fw-semibold">Phone</div>
                        <a href="tel:+21671234567" class="text-muted text-decoration-none">
                            +216 71 234 567
                        </a>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3">
                    <div class="bg-warning bg-opacity-10 rounded-3 p-3 flex-shrink-0">
                        <i class="bi bi-clock-fill text-warning fs-5"></i>
                    </div>
                    <div>
                        <div class="fw-semibold">Support Hours</div>
                        <span class="text-muted">Mon – Fri, 9:00 AM – 6:00 PM</span>
                    </div>
                </div>

                <hr class="my-4">

                <p class="text-muted small mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    We typically respond within one business day.
                </p>
            </div>
        </div>
    </div>

</div>

@endsection
