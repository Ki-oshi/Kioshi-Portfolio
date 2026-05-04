@extends('layouts.admin')

@section('title', 'Services')
@section('page-title', 'Services')

@section('content')

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Services</h2>
        <a href="#" class="btn btn-primary">+ Add Service</a>
    </div>

    <div class="card-body">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                <tr>
                    <td>{{ $service->name }}</td>
                    <td>
                        <span class="status-badge {{ $service->status ? 'badge-active' : 'badge-inactive' }}">
                            {{ $service->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2">No services found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection