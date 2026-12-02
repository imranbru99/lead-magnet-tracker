@extends('layouts.app')

@section('title', 'Magnetlog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Medellin</p>
        <h1>Magnetlog</h1>
        <p>Magnetlog tracks a lead magnet, the downloads, and the list it feeds.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Magnets</a>
        </div>
        <ul><li><strong>Magnet</strong> — stored on each Lead Magnet Tracker record.</li><li><strong>Downloads</strong> — stored on each Lead Magnet Tracker record.</li><li><strong>Feeds list</strong> — stored on each Lead Magnet Tracker record.</li><li><strong>Live</strong> — stored on each Lead Magnet Tracker record.</li></ul>
    </div>
</section>
@endsection
