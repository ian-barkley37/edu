{{-- resources/views/panel/index.blade.php --}}
@extends('layouts.app')

@section('content')
<section id="inner-page">
  <div class="container">
    <div class="row">
      <div class="col">
        <h3>{{ __('welcome_title') . " " . Auth::user()->name }}</h3>
      </div>
    </div>
  </div>
</section>

<section id="panel-area">
  <div class="container">
    <div class="row">
      <div class="col-12 col-sm-12 col-md-3 col-lg-3">
        @include('panel._customer-sidebar')
      </div>
      <div class="col">
        <div class="white-card content-panel">
          @if (session('action'))
              @php
                  $alertClass = session('action') === 'error' ? 'danger' : session('action');
              @endphp
              <div class='alert alert-{{ $alertClass }}'>{{ session('action_message') }}</div>
          @endif

          {{-- Display Section --}}
          {{-- The content here will depend on the action or page being viewed. --}}
          {{-- You can use @if or @switch statements to render different content based on the action or page. --}}
          {{-- Example: --}}
          @if (request('action') == "get-chats")
            {{-- Content for "get-chats" --}}
          @else
            {{-- Default content for the panel index page --}}
          @endif

        </div>
      </div>
    </div>
  </div>
</section>
@endsection
