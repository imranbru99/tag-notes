@extends('layouts.app')

@section('title', 'Tagpage')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Chattogram</p>
        <h1>Tagpage</h1>
        <p>Tagpage files a note under two tags you type, plus a body and a favorite flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Tags</a>
        </div>
        <ul><li><strong>Title</strong> — stored on each Tag Notes record.</li><li><strong>Tag</strong> — stored on each Tag Notes record.</li><li><strong>Second tag</strong> — stored on each Tag Notes record.</li><li><strong>Body</strong> — stored on each Tag Notes record.</li><li><strong>Favorite</strong> — stored on each Tag Notes record.</li></ul>
    </div>
</section>
@endsection
