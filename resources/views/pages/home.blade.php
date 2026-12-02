@extends('layouts.app')

@section('title', 'Bizpulse')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lagos</p>
        <h1>Bizpulse</h1>
        <p>Bizpulse is a week for the owner: revenue, costs, and the decision waiting.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Business</a>
        </div>
        <ul><li><strong>Week</strong> — stored on each Business Dashboard record.</li><li><strong>Revenue</strong> — stored on each Business Dashboard record.</li><li><strong>Costs</strong> — stored on each Business Dashboard record.</li><li><strong>Decision waiting</strong> — stored on each Business Dashboard record.</li></ul>
    </div>
</section>
@endsection
