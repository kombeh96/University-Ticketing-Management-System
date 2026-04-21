@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Tickets</h1>
    
    <div class="bg-white shadow rounded-lg">
        <div class="p-4">
            <p class="text-gray-600">Debug: Testing tickets page</p>
            <p class="text-gray-600">Tickets count: {{ $tickets->count() }}</p>
            
            @if($tickets->count() > 0)
                <ul class="mt-4 space-y-2">
                    @foreach($tickets as $ticket)
                        <li class="border p-3 rounded">
                            <strong>{{ $ticket->ticket_number }}</strong> - {{ $ticket->title }}
                            <br>
                            <small>Status: {{ $ticket->status }} | Priority: {{ $ticket->priority }}</small>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500 mt-4">No tickets found.</p>
            @endif
        </div>
    </div>
</div>
@endsection
