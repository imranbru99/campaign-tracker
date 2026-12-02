@extends('layouts.app')

@section('title', 'Campaignlog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Busan</p>
        <h1>Campaignlog</h1>
        <p>Campaignlog names a campaign, the channel, the spend, and the result you can point at.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Campaigns</a>
        </div>
        <ul><li><strong>Campaign</strong> — stored on each Campaign Tracker record.</li><li><strong>Channel</strong> — stored on each Campaign Tracker record.</li><li><strong>Spend</strong> — stored on each Campaign Tracker record.</li><li><strong>Result</strong> — stored on each Campaign Tracker record.</li></ul>
    </div>
</section>
@endsection
