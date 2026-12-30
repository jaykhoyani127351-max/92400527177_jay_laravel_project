@extends('layouts.app')

@section('title', 'Schedule New Class · Admin Panel')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Schedule New Yoga Class</h1>
            <p class="page-subtitle">Record the class name, yoga style, instructor, schedule, duration, capacity, fee, and venue.</p>
        </div>
        <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">&larr; Back to Admin Classes</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.classes.store') }}">
                @csrf

                @include('yoga_classes._form', ['styles' => $styles])

                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:24px; padding-top:18px; border-top:1px solid var(--border);">
                    <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create Yoga Class</button>
                </div>
            </form>
        </div>
    </div>
@endsection
