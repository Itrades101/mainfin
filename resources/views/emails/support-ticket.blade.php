@extends('emails.email-template')

@section('title', 'New Support Ticket')
@section('subtitle', 'A user submitted a new support request')
@section('company_name', config('app.name'))
@section('greeting', 'Hello Admin')

@section('content')
<p><strong>Ticket Title:</strong> {{ $ticket->subject }}</p>
<p><strong>Priority Level:</strong> {{ ucfirst($ticket->priority) }}</p>
<p><strong>Describe Your Issue:</strong></p>
<p>{!! nl2br(e($ticket->message)) !!}</p>
<p><strong>Account Email:</strong> {{ $ticket->email ?: 'Not provided' }}</p>
<p><strong>Alternative Email:</strong> {{ $ticket->alternative_email ?: 'Not provided' }}</p>
<p><strong>Submitted By:</strong> {{ $ticket->name ?: 'Not provided' }}</p>
@endsection

@section('footer')
This support ticket was submitted from the user dashboard.
@endsection
