@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">Edit Task</h4>
        <form action="{{ route('tasks.update', $task) }}" method="POST">
            @csrf
            @method('PUT')
            @include('tasks._form', ['buttonText' => 'Update Task'])
        </form>
    </div>
</div>
@endsection
