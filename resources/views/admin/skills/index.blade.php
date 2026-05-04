@extends('layouts.admin')

@section('title', 'Skills')
@section('page-title', 'Skills')

@section('content')

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Skills</h2>
        <a href="#" class="btn btn-primary">+ Add Skill</a>
    </div>

    <div class="card-body">
        <table>
            <thead>
                <tr>
                    <th>Skill</th>
                    <th>Level</th>
                    <th>Category</th>
                </tr>
            </thead>
            <tbody>
                @forelse($skills as $skill)
                <tr>
                    <td>{{ $skill->skill_name }}</td>
                    <td>{{ $skill->skill_level }}</td>
                    <td>{{ $skill->category }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3">No skills found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection