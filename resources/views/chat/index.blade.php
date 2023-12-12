<!-- resources/views/chat.blade.php -->
@extends('layouts.app')
@section('content')

<div class="container-fluid" id="chatapp" data-thread-id="{{ $threadId }}">
    <div class="row">
        <!-- Sidebar for other chats -->
        <div class="col-md-2">
            <div class="list-group">
                <h2>Previous Threads</h2>
                <ul>
                @foreach($otherChats as $chat)
                <li>
                <a href="{{ route('chat.thread', ['slug' => $chat->prompt->slug, 'thread' => $chat->id_thread]) }}" class="list-group-item list-group-item-action">
                    {{ $chat->prompt->name }}
                </a>

                @endforeach
</ul>
            </div>
        </div>

        <!-- Main chat window -->
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">Chats</div>
                <div class="card-body">
                    <chat-messages :messages="messages" :thread-id="'{{ $threadId }}'"></chat-messages>
                </div>
                <div class="card-footer">
                    <chat-form v-on:messagesent="addMessage" :thread-id="'{{ $threadId }}'" :user="{{ Auth::user() }}"></chat-form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
