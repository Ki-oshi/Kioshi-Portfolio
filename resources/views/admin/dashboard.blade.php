@extends('layouts.admin')

@section('content')

<div class="container">
    <h1>Dashboard</h1>

    <h3>Stats</h3>
    <ul>
        <li>Total Projects: {{ $stats['projects_total'] ?? 0 }}</li>
        <li>Active Projects: {{ $stats['projects_active'] ?? 0 }}</li>
        <li>Total Skills: {{ $stats['skills_total'] ?? 0 }}</li>
        <li>Total Services: {{ $stats['services_total'] ?? 0 }}</li>
        <li>Unread Messages: {{ $stats['messages_unread'] ?? 0 }}</li>
    </ul>

    <h3>Recent Messages</h3>
    <ul>
        @foreach($recentMessages as $msg)
        <li>{{ $msg->name }} - {{ $msg->email }}</li>
        @endforeach
    </ul>

</div>

@endsection