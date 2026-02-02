<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hold Documents | Document Tracking System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg flex flex-col">

        <!-- Company Logo -->
        <div class="p-6 border-b flex items-center justify-center">
            <a href="{{ route('dashboard') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Company Logo" 
                     class="h-24 w-auto object-contain hover:opacity-80 transition-opacity duration-200">
            </a>
        </div>

        <!-- Modules -->
        <nav class="flex-1 p-4 space-y-2">
            <h3 class="text-gray-500 uppercase text-xs mb-2">Modules</h3>

            <a href="{{ route('document.index') }}" 
               class="flex items-center px-2 py-1 rounded {{ request()->routeIs('document.*') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 8H7a2 2 0 01-2-2V6a2 2 0 012-2h5l5 5v9a2 2 0 01-2 2z"/>
                </svg>
                Documents
            </a>

            <a href="{{ route('received.index') }}" 
               class="flex items-center px-2 py-1 rounded {{ request()->routeIs('received.*') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Received
            </a>

            <a href="{{ route('outgoing.index') }}" 
               class="flex items-center px-2 py-1 rounded {{ request()->routeIs('outgoing.*') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
                Outgoing
            </a>

            <a href="{{ route('hold.index') }}" 
               class="flex items-center px-2 py-1 rounded {{ request()->routeIs('hold.*') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6"/>
                </svg>
                Hold
            </a>

            <a href="{{ route('complete.index') }}" 
               class="flex items-center px-2 py-1 rounded {{ request()->routeIs('complete.*') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2l4-4M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                </svg>
                Complete
            </a>

            <a href="{{ route('track.index') }}" 
               class="flex items-center px-2 py-1 rounded {{ request()->routeIs('track.*') ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7"/>
                </svg>
                Track
            </a>
        </nav>

        <!-- Settings -->
        <div class="p-4 border-t">
            <h3 class="text-gray-500 uppercase text-xs mb-2">Settings</h3>

            <a href="#" onclick="openPasswordModal()" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 11c0-1.105-.895-2-2-2s-2 .895-2 2 .895 2 2 2 2-.895 2-2zM8 11V7a4 4 0 018 0v4"/>
                </svg>
                Change Password
            </a>

            <a href="#" onclick="openLogoutModal()" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/>
                </svg>
                Logout
            </a>
        </div>

    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 overflow-auto relative">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Hold Documents</h1>

            <!-- Profile -->
            <a href="{{ route('profile.show') }}" class="flex items-center space-x-3">
                <img 
                    src="{{ Auth::user()->profile_picture ? asset('storage/' . Auth::user()->profile_picture) : asset('images/default-avatar.png') }}"
                    alt="Profile Picture"
                    class="h-10 w-10 rounded-full object-cover border-2 border-gray-300 hover:border-blue-500 transition"
                >
                <span class="text-gray-700 font-medium uppercase hover:text-blue-600">
                    {{ Auth::user()->name }}
                </span>
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- Documents Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white shadow rounded">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-2 px-4 border-b">#</th>
                        <th class="py-2 px-4 border-b text-left">Document No.</th>
                        <th class="py-2 px-4 border-b text-left">Requisitioner</th>
                        <th class="py-2 px-4 border-b text-left">Title</th>
                        <th class="py-2 px-4 border-b text-left">Content</th>
                        <th class="py-2 px-4 border-b text-left">Unit</th>
                        <th class="py-2 px-4 border-b text-left">Type</th>
                        <th class="py-2 px-4 border-b text-left">Created At</th>
                        <th class="py-2 px-4 border-b text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $document)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2 px-4 border-b text-center">{{ $loop->iteration }}</td>
                            <td class="py-2 px-4 border-b">{{ $document->document_number }}</td>
                            <td class="py-2 px-4 border-b">{{ $document->user->name ?? 'N/A' }}</td>
                            <td class="py-2 px-4 border-b">{{ $document->title }}</td>
                            <td class="py-2 px-4 border-b">{{ $document->content }}</td>
                            <td class="py-2 px-4 border-b">{{ $document->unit }}</td>
                            <td class="py-2 px-4 border-b">{{ $document->type }}</td>
                            <td class="py-2 px-4 border-b">{{ $document->created_at->format('M d, Y h:i A') }}</td>
                            <td class="py-2 px-4 border-b text-center space-x-2">
                                @if($document->file_path)
                                    <a href="{{ route('document.view', $document->id) }}" class="text-blue-600 hover:underline" target="_blank">View</a>
                                @else
                                    <span class="text-gray-400">No File</span>
                                @endif

                                <button onclick="openEditDocumentModal(
                                    {{ $document->id }},
                                    '{{ addslashes($document->document_number) }}',
                                    '{{ addslashes($document->title) }}',
                                    '{{ addslashes($document->content) }}',
                                    '{{ $document->type }}',
                                    '{{ $document->unit }}'
                                )" class="text-green-600 hover:underline">Edit</button>

                                <button onclick="openDeleteModal({{ $document->id }}, '{{ addslashes($document->title) }}')" class="text-red-600 hover:underline">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-4 px-4 text-center text-gray-500">No documents found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>
</div>

<!-- ================== MODALS ================== -->

<!-- Edit Document Modal -->
<div id="editDocumentModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-lg w-96 p-6 relative">
        <h2 class="text-xl font-bold mb-4 text-blue-600">Edit Document</h2>
        <!-- ✅ Corrected Form Action: will be set dynamically -->
        <form id="editDocumentForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="text" id="edit_document_number" name="document_number" class="w-full p-2 border rounded mb-2" readonly>
            <input type="text" id="edit_title" name="title" class="w-full p-2 border rounded mb-2" required>
            <textarea id="edit_content" name="content" class="w-full p-2 border rounded mb-2" rows="3" required></textarea>
            <select id="edit_unit" name="unit" class="w-full p-2 border rounded mb-2" required>
                <option value="" selected disabled hidden>-- Select Unit --</option>
                <option value="BGCU">BGCU</option> 
                <option value="CIU">CIU</option> 
                <option value="COMMAND">COMMAND</option> 
                <option value="ISU">ISU</option> 
                <option value="LSO">LSO</option> 
                <option value="PAU">PAU</option> 
                <option value="PG1">PG1</option> 
                <option value="PG3">PG3</option> 
                <option value="PG4">PG4</option> 
                <option value="PG10">PG10</option> 
                <option value="PPBU">PPBU</option>
            </select>
            <select id="edit_type" name="type" class="w-full p-2 border rounded mb-4" required>
                <option value="" selected disabled hidden>-- Select Type --</option>
                <option value="Received">Received</option>
                <option value="Outgoing">Outgoing</option>
                <option value="Hold">Hold</option>
                <option value="Complete">Complete</option>
            </select>
            <input type="file" name="file" class="w-full border p-2 rounded mb-4">
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeEditDocumentModal()" class="px-4 py-2 border rounded hover:bg-gray-100">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Save Changes</button>
            </div>
        </form>
        <button onclick="closeEditDocumentModal()" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800 font-bold">&times;</button>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteDocumentModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-lg w-96 p-6 relative text-center">
        <h2 class="text-xl font-bold text-red-600 mb-4">Confirm Delete</h2>
        <p class="text-gray-700 mb-6">Are you sure you want to delete <span id="deleteDocumentTitle" class="font-semibold"></span>?</p>
        <div class="flex justify-center space-x-4">
            <button onclick="closeDeleteModal()" class="px-4 py-2 border rounded hover:bg-gray-100">Cancel</button>
            <form id="deleteDocumentForm" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Yes, Delete</button>
            </form>
        </div>
        <button onclick="closeDeleteModal()" class="absolute top-2 right-3 text-gray-500 hover:text-gray-800 text-xl font-bold">&times;</button>
    </div>
</div>

<!-- Password Modal -->
<div id="passwordModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-lg w-96 p-6 relative">
        <h2 class="text-xl font-bold mb-4">Change Password</h2>
        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="password" name="current_password" id="currentPassword" placeholder="Current Password" class="w-full p-2 border rounded mb-2" required>
            <input type="password" name="new_password" id="newPassword" placeholder="New Password" class="w-full p-2 border rounded mb-2" required>
            <input type="password" name="new_password_confirmation" id="confirmPassword" placeholder="Confirm New Password" class="w-full p-2 border rounded mb-4" required>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closePasswordModal()" class="px-4 py-2 border rounded hover:bg-gray-100">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Change Password</button>
            </div>
        </form>
        <button onclick="closePasswordModal()" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800 font-bold">&times;</button>
    </div>
</div>

<!-- Logout Modal -->
<div id="logoutModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-lg w-96 p-6 relative text-center">
        <h2 class="text-xl font-bold mb-4">Confirm Logout</h2>
        <p class="text-gray-700 mb-6">Are you sure you want to logout?</p>
        <div class="flex justify-center space-x-4">
            <button onclick="closeLogoutModal()" class="px-4 py-2 border rounded hover:bg-gray-100">Cancel</button>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Yes, Logout</button>
            </form>
        </div>
        <button onclick="closeLogoutModal()" class="absolute top-2 right-3 text-gray-500 hover:text-gray-800 text-xl font-bold">&times;</button>
    </div>
</div>

<script>
    // ✅ JS for Edit Modal
    function openEditDocumentModal(id, number, title, content, type, unit) {
        document.getElementById('editDocumentModal').classList.remove('hidden');
        document.getElementById('edit_document_number').value = number;
        document.getElementById('edit_title').value = title;
        document.getElementById('edit_content').value = content;
        document.getElementById('edit_unit').value = unit;
        document.getElementById('edit_type').value = type;

        // ✅ Dynamically set form action correctly
        document.getElementById('editDocumentForm').action = '/documents/' + id;
    }
    function closeEditDocumentModal() { document.getElementById('editDocumentModal').classList.add('hidden'); }

    function openDeleteModal(id, title) {
        document.getElementById('deleteDocumentModal').classList.remove('hidden');
        document.getElementById('deleteDocumentTitle').innerText = title;
        document.getElementById('deleteDocumentForm').action = '/documents/' + id;
    }
    function closeDeleteModal() { document.getElementById('deleteDocumentModal').classList.add('hidden'); }

    function openPasswordModal() { document.getElementById('passwordModal').classList.remove('hidden'); }
    function closePasswordModal() { document.getElementById('passwordModal').classList.add('hidden'); }

    function openLogoutModal() { document.getElementById('logoutModal').classList.remove('hidden'); }
    function closeLogoutModal() { document.getElementById('logoutModal').classList.add('hidden'); }
</script>

</body>
</html>
