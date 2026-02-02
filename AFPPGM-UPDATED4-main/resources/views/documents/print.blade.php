<!DOCTYPE html>
<html>
<head>
    <title>Document List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
        }

        th {
            background: #f2f2f2;
        }

        @media print {
            button {
                display: none;
            }
        }
    </style>
</head>
<body>

<button onclick="window.print()">🖨 Print</button>

<h2>Document List</h2>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Document No.</th>
            <th>Title</th>
            <th>Unit</th>
            <th>Type</th>
            <th>Created By</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @forelse($documents as $doc)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $doc->document_number }}</td>
                <td>{{ $doc->title }}</td>
                <td>{{ $doc->unit }}</td>
                <td>{{ $doc->type }}</td>
                <td>{{ $doc->user->name ?? '-' }}</td>
                <td>{{ $doc->created_at->format('Y-m-d') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" style="text-align:center;">
                    No documents found
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
