<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

    <h1 class="text-2xl font-bold mb-6">Edit Document</h1>

    <form action="{{ route('document.update', $document->id) }}" method="POST" class="max-w-lg bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block mb-1">Title</label>
            <input type="text" name="title" value="{{ $document->title }}" class="w-full p-2 border rounded" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1">Content</label>
            <textarea name="content" class="w-full p-2 border rounded" required>{{ $document->content }}</textarea>
        </div>
        <div class="mb-4">
            <label class="block mb-1">Type</label>
            <input type="text" name="type" value="{{ $document->type }}" class="w-full p-2 border rounded" required>
        </div>
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Update Document</button>
    </form>

</body>
</html>
