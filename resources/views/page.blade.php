@extends('layouts.app')

@section('content')

    <section id="inner-page">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-12"><h1 class="mb-0">{{ $page->name }}</h1></div>
            </div>
        </div>
    </section>
    <section class="section-spacing">
        <div class="container">
            <div class="col-12">
                {!! $page->content !!}
            </div>
        </div>
    </section>
@endsection
