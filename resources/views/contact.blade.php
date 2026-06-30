@extends('layouts.app')
@section('title', 'Contact Us')
@section('content')
<div class="page-header">
    <div class="container"><h1>We’re Here to Help</h1></div>
</div>

<div class="container pb-5" style="max-width:700px">
    <div class="row">
        <div class="col-md-6">
            <p>Have questions about destinations, bookings, or need help planning your perfect Cambodia trip? Our team of travel experts is ready to assist you.</p>

            <div class="mt-4">
                <div><strong>Phone</strong><br> +855 23 123 456</div>
                <div class="mt-2"><strong>Email</strong><br> hello@cambodiatourism.test</div>
                <div class="mt-2"><strong>Office</strong><br> 123 Sihanouk Blvd, Phnom Penh</div>
            </div>
        </div>
        <div class="col-md-6 mt-4 mt-md-0">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

            <form method="POST" action="{{ route('contact.submit') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6"><input name="name" class="form-control" placeholder="Full Name" required></div>
                    <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email Address" required></div>
                    <div class="col-12"><input name="subject" class="form-control" placeholder="Subject"></div>
                    <div class="col-12"><textarea name="message" rows="5" class="form-control" placeholder="How can we help you?" required></textarea></div>
                </div>
                <button class="btn btn-gold mt-3 w-100">Send Message</button>
            </form>
        </div>
    </div>
</div>
@endsection
