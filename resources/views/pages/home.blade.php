@extends('layouts.app')

@section('title', 'Locknote')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lisbon</p>
        <h1>Locknote</h1>
        <p>Locknote is a note marked locked, with a topic and the date you last opened it.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Locked</a>
        </div>
        <ul><li><strong>Topic</strong> — stored on each Secure Notes record.</li><li><strong>Body</strong> — stored on each Secure Notes record.</li><li><strong>Locked</strong> — stored on each Secure Notes record.</li><li><strong>Last opened</strong> — stored on each Secure Notes record.</li></ul>
    </div>
</section>
@endsection
