@extends('layouts.app')

@section('title', 'Pipelane')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Colombo</p>
        <h1>Pipelane</h1>
        <p>Pipelane moves a deal across stages and records the amount and the blocker.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Pipeline</a>
        </div>
        <ul><li><strong>Deal</strong> — stored on each Sales Pipeline record.</li><li><strong>Stage</strong> — stored on each Sales Pipeline record.</li><li><strong>Amount</strong> — stored on each Sales Pipeline record.</li><li><strong>Blocker</strong> — stored on each Sales Pipeline record.</li></ul>
    </div>
</section>
@endsection
