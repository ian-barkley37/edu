{{-- resources/views/chat/show.blade.php --}}
@extends('layouts.app')

@section('content')
    {{-- AI Chat Interface --}}
    <section id="chat-background">
        <div class="container">
            {{-- ... Your chat interface HTML here ... --}}

            {{-- Example: AI details --}}
            <div class="ai-chat-top">
                <h4>{{ $AI->name }}</h4>
                {{-- ... other AI details ... --}}
            </div>

            {{-- Display AI suggestions if available --}}
            @if($AI->suggestions && $AI->display_suggestions)
                {{-- Suggestions Modal --}}
                {{-- ... --}}
            @endif

            {{-- Display AI description if available --}}
            @if($AI->display_description)
                {{-- Description Modal --}}
                {{-- ... --}}
            @endif

            {{-- Chat Section --}}
            {{-- ... Your chat logic and layout here ... --}}
        </div>
    </section>

    <script>
    window.Echo.channel('chat')
        .listen('MessageSent', (e) => {
            console.log(e.message);
            // You can update the DOM here to display the new message
        });
</script>
@endsection
