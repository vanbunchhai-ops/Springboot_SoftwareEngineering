@extends('layouts.app')
@section('title', 'About Cambodia')
@section('content')
<div class="page-header">
    <div class="container">
        <h1>About Cambodia</h1>
        <p class="mb-0">The Kingdom of Wonder — where ancient temples meet vibrant culture and warm hospitality</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row">
        <div class="col-lg-8">
            <p class="lead">Cambodia is one of Southeast Asia’s most captivating destinations. Home to the world-famous Angkor Archaeological Park, stunning tropical islands, and a resilient, welcoming people, it offers travelers an unforgettable mix of history, spirituality, nature, and adventure.</p>

            <div class="row g-4 my-4">
                <div class="col-md-6"><div class="info-card"><h6>History &amp; Heritage</h6><p class="mb-0 small">The magnificent Khmer Empire built some of the world’s most impressive monuments between the 9th and 15th centuries. Today these temples stand as living testaments to a glorious past.</p></div></div>
                <div class="col-md-6"><div class="info-card"><h6>People &amp; Culture</h6><p class="mb-0 small">Cambodians are famous for their warmth and resilience. Buddhism shapes daily life, while traditional arts such as Apsara dance, silk weaving, and shadow puppetry continue to thrive.</p></div></div>
            </div>

            <h4 class="mt-4">Must-Try Experiences</h4>
            <ul class="amenity-list">
                <li>Watch the sunrise over Angkor Wat</li>
                <li>Float on a Tonle Sap floating village</li>
                <li>Learn to cook authentic Khmer amok</li>
                <li>Relax on the untouched beaches of Koh Rong</li>
                <li>Join the colorful Water Festival celebrations</li>
            </ul>

            <p class="mt-4">This platform was built as a complete demonstration for academic thesis documentation covering User Management, Destination, Tour Package, Hotel, Restaurant, Booking, Review, Payment, Reporting, and Recommendation System modules.</p>
        </div>
        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="info-card bg-light">
                <h6>Quick Facts</h6>
                <ul class="small mb-0">
                    <li><strong>Capital:</strong> Phnom Penh</li>
                    <li><strong>Language:</strong> Khmer (English widely spoken in tourism)</li>
                    <li><strong>Currency:</strong> Cambodian Riel (USD widely accepted)</li>
                    <li><strong>Best time:</strong> Nov – Mar (cool &amp; dry)</li>
                    <li><strong>Visa:</strong> 30-day tourist visa on arrival ($30)</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
