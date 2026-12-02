@extends('layouts.app')

@section('title', 'Meetme')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lisbon</p>
        <h1>Meetme</h1>
        <p>Meetme is a person you will see, when, where, and what you need from them.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Meets</a>
        </div>
        <ul><li><strong>Person</strong> — stored on each Meeting Scheduler Personal record.</li><li><strong>When</strong> — stored on each Meeting Scheduler Personal record.</li><li><strong>Where</strong> — stored on each Meeting Scheduler Personal record.</li><li><strong>What you need</strong> — stored on each Meeting Scheduler Personal record.</li></ul>
    </div>
</section>
@endsection
