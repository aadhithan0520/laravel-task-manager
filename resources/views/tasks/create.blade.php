@extends('layouts.app')

@section('title', 'Create Task')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">Create Task</h4>
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
            @include('tasks._form', ['buttonText' => 'Save Task'])
        </form>
    </div>
</div>
@endsection
