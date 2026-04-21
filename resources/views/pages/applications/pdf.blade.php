<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h3 style="text-align:center;">Student Applications</h3>

<table>
    <thead>
        <tr>
            <th>Application No</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Course</th>
            <th>Batch</th>
            <th>Status</th>
            <th>Applied Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($applications as $item)
        <tr>
            <td>{{ $item->application_number }}</td>
            <td>{{ $item->first_name }} {{ $item->last_name }}</td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->phone_number }}</td>
            <td>{{ optional($item->course)->name }}</td>
            <td>{{ optional($item->batch)->name }}</td>
            <td>{{ ucfirst($item->status) }}</td>
            <td>{{ $item->created_at->format('d-m-Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
