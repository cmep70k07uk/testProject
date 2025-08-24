<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lead List</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
<nav>
    <a href="{{ route('lead.form') }}">Form</a> |
    <a href="{{ route('lead.list') }}">Lead List</a>
</nav>

<h1>Lead List</h1>

<div>
    <label>From:</label>
    <input type="date" id="filter-from">
    <label>To:</label>
    <input type="date" id="filter-to">
    <button id="filterBtn">Filter</button>
</div>

<table border="1">
    <thead>
    <tr>
        <th>ID</th>
        <th>Email</th>
        <th>Status</th>
        <th>FTD</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($leads as $lead)
        <tr>
            <td>{{ $lead['id'] }}</td>
            <td>{{ $lead['email'] }}</td>
            <td>
                @if(empty($lead['status']))
                    <span style="color:red;">None</span>
                @else
                    {{ $lead['status'] }}
                @endif
            </td>
            <td>{{ $lead['ftd'] }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<script>
    document.getElementById('filterBtn').addEventListener('click', function(){
        const from = document.getElementById('filter-from').value;
        const to = document.getElementById('filter-to').value;

        window.location.href = `{{ route('lead.filter') }}?from=${from}&to=${to}`;
    });
</script>
</body>
</html>
