@extends('layout')

@section('content')

<h2>Admin Dashboard</h2>

<div style="text-align:right; margin-bottom:20px;">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
                style="background:red;color:white;padding:10px 20px;border:none;border-radius:5px;cursor:pointer;">
            Logout
        </button>
    </form>
</div>

<!-- 🔍 FILTER FORM (PUT HERE) -->
<form method="GET" class="mb-3">
    <select name="status">
        <option value="">All</option>
        <option value="Pending" @selected(request('status') == 'Pending')>Pending</option>
        <option value="In Progress" @selected(request('status') == 'In Progress')>In Progress</option>
        <option value="Resolved" @selected(request('status') == 'Resolved')>Resolved</option>
    </select>

    <button type="submit">Filter</button>
</form>

<!-- 📋 COMPLAINT LIST -->
@foreach($complaints as $complaint)
    <div class="card mb-2 p-3">
        <h5>{{ $complaint->subject }}</h5>
        <p>{{ $complaint->description }}</p>

        <span>#{{ $complaint->id }} - {{ $complaint->student_name }} ({{ $complaint->roll_no }})</span>
        <span class="badge bg-warning">{{ $complaint->status }}</span>
        <a href="{{ route('complaints.show', $complaint) }}">View / update status</a>
    </div>
@endforeach

@endsection