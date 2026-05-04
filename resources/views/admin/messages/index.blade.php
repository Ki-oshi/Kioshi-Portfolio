@extends('layouts.admin')

@section('title', 'Messages')
@section('page-title', 'Messages')

@section('content')

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Messages</h2>
    </div>

    <div class="card-body">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Received</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $msg)
                <tr>
                    <td>{{ $msg->name }}</td>
                    <td>{{ $msg->email }}</td>
                    <td>
                        <span class="status-badge badge-{{ $msg->status }}">
                            {{ ucfirst($msg->status) }}
                        </span>
                    </td>
                    <td>{{ $msg->created_at }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">No messages found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection