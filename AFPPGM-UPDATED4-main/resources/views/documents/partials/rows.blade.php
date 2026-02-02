@forelse($documents as $document)
<tr class="hover:bg-gray-50">
    <td class="py-2 px-4 border-b text-center">{{ $loop->iteration }}</td>
    <td class="py-2 px-4 border-b">{{ $document->document_number }}</td>
    <td class="py-2 px-4 border-b">{{ $document->user->name }}</td>
    <td class="py-2 px-4 border-b">{{ $document->title }}</td>
    <td class="py-2 px-4 border-b">{{ $document->content }}</td>
    <td class="py-2 px-4 border-b">{{ $document->unit }}</td>
    <td class="py-2 px-4 border-b text-center">
    <span class="inline-flex items-center justify-center
        w-24 h-7
        rounded-full text-xs font-semibold
        @if($document->type === 'Outgoing') bg-purple-100 text-purple-700
        @elseif($document->type === 'Received') bg-blue-100 text-blue-700
        @elseif($document->type === 'Hold') bg-red-100 text-red-700
        @elseif($document->type === 'Complete') bg-green-100 text-green-700
        @else bg-gray-100 text-gray-700
        @endif">
        {{ $document->type }}
    </span>
</td>

    <td class="py-2 px-4 border-b">
        {{ $document->created_at->format('M d, Y h:i A') }}
    </td>
    <td class="py-2 px-4 border-b text-center space-x-2">
        @if($document->file_path)
            <a href="{{ route('document.view', $document->id) }}"
               class="text-blue-600 hover:underline"
               target="_blank">
                View
            </a>
        @else
            <span class="text-gray-400">No File</span>
        @endif

        <button
            onclick="openEditDocumentModal(
                {{ $document->id }},
                '{{ addslashes($document->document_number) }}',
                '{{ addslashes($document->title) }}',
                '{{ addslashes($document->content) }}',
                '{{ $document->type }}',
                '{{ $document->unit }}'
            )"
            class="text-green-600 hover:underline">
            Edit
        </button>

        <button
            onclick="openDeleteModal(
                {{ $document->id }},
                '{{ addslashes($document->title) }}'
            )"
            class="text-red-600 hover:underline">
            Delete
        </button>
    </td>
</tr>
@empty
<tr>
    <td colspan="9" class="py-4 text-center text-gray-500">
        No documents found.
    </td>
</tr>
@endforelse
