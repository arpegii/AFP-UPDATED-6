<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

    <h1 class="text-2xl font-bold mb-6">Document Details</h1>

    <div class="max-w-lg bg-white p-6 rounded shadow space-y-3">
        <p><strong>Document No.:</strong> {{ $document->document_number }}</p>
        <p><strong>Requisitioner:</strong> {{ $document->user->name }}</p>
        <p><strong>Title:</strong> {{ $document->title }}</p>
        <p><strong>Content:</strong> {{ $document->content }}</p>
        <p><strong>Type:</strong> {{ $document->type }}</p>
    </div>

    <div class="mt-6">
        <a href="{{ route('document.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Back to List</a>
    </div>

</body>
</html>
