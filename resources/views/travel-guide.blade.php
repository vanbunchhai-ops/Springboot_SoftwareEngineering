@extends('layouts.app')
@section('title', 'Travel Guide')
@section('content')
<div class="page-header">
    <div class="container"><h1>Cambodia Travel Guide</h1></div>
</div>

<div class="container pb-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="info-card h-100">
                        <h5>Best Time to Visit</h5>
                        <p class="mb-0">Cool &amp; dry season (November–March) is perfect for temple exploration. April–May is hot but great for beaches. Rainy season (June–October) brings lush landscapes and significantly lower prices.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-card h-100">
                        <h5>Visa &amp; Entry</h5>
                        <p class="mb-0">Most visitors receive a 30-day tourist visa on arrival ($30 USD). E-visa available online for convenience. Passport must be valid for 6 months.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-card h-100">
                        <h5>Getting Around</h5>
                        <ul class="small mb-0">
                            <li>Domestic flights between Phnom Penh and Siem Reap</li>
                            <li>Air-conditioned tourist buses and private cars with driver</li>
                            <li>Tuk-tuks and Grab for city travel</li>
                            <li>Ferries to the islands</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-card h-100">
                        <h5>Local Customs &amp; Tips</h5>
                        <ul class="small mb-0">
                            <li>Cover shoulders and knees at religious sites</li>
                            <li>Remove shoes before entering homes and pagodas</li>
                            <li>Learn a few Khmer phrases — people appreciate it</li>
                            <li>Negotiate gently at markets</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-4 p-3 bg-light rounded">
                <strong>Pro Tip:</strong> Download offline maps and the Grab app before you arrive. Always carry small bills for tuk-tuks and markets.
            </div>
        </div>
    </div>
</div>
@endsection
