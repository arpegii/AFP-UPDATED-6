<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile | Document Tracking System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="flex h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white shadow-lg flex flex-col">

        <!-- Logo -->
        <div class="p-6 border-b flex justify-center">
            <a href="{{ route('dashboard') }}">
                <img src="{{ asset('images/logo.png') }}"
                     class="h-24 object-contain hover:opacity-80 transition">
            </a>
        </div>


        <!-- Modules -->
        <nav class="flex-1 p-4 space-y-2">
            <h3 class="text-gray-500 uppercase text-xs mb-2">Modules</h3>

            <a href="{{ route('document.index') }}" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 8H7a2 2 0 01-2-2V6a2 2 0 012-2h5l5 5v9a2 2 0 01-2 2z"/>
                </svg>
            Documents
            </a>

            <a href="{{ route('document.index') }}"  class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0l-3 3m0 0l-3-3m3 3V7"/>
                </svg>
                Incoming
            </a>

            <a href="{{ route('received.index') }}" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 13l4 4L19 7"/>
                </svg>
                Received
            </a>

            <a href="{{ route('outgoing.index') }}" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
                Outgoing
            </a>

            <a href="#" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10 9v6m4-6v6"/>
                </svg>
                Hold
            </a>

            <a href="#" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2l4-4M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                </svg>
                Complete
            </a>

            <a href="#" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-3-3v6m5 4H7a2 2 0 01-2-2V6a2 2 0 012-2h4l2 2h4a2 2 0 012 2v10a2 2 0 01-2 2z"/>
                </svg>
                Logs
            </a>

            <a href="#" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7"/>
                </svg>
                Track
            </a>
        </nav>

        <!-- Settings -->
        <div class="p-4 border-t">
            <h3 class="text-gray-500 uppercase text-xs mb-2">Settings</h3>

            <a href="#" onclick="openPasswordModal()" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 11c0-1.105-.895-2-2-2s-2 .895-2 2 .895 2 2 2 2-.895 2-2zM8 11V7a4 4 0 018 0v4"/>
                </svg>
                Change Password
            </a>

            <a href="#" onclick="openLogoutModal()" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/>
                </svg>
                Logout
            </a>
        </div>
    </aside>
    
    <!-- MAIN -->
    <main class="flex-1 p-8 overflow-auto">

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">My Profile</h1>
            <p class="text-gray-500">Manage your personal information</p>
        </div>

        <!-- PROFILE FORM -->
        <div class="max-w-3xl mx-auto bg-white rounded-xl shadow p-8">

            <form id="profileForm"
                  action="{{ route('profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @csrf
                @method('PUT')

                <!-- Hidden File Input (inside form now!) -->
                <input type="file" name="profile_picture" id="profileImageInput" accept="image/*" class="hidden">

                <!-- PROFILE CARD -->
                <div class="md:col-span-2 text-center mb-6">
                    <div class="relative w-32 h-32 mx-auto mb-4">
                        <img id="profileImagePreview"
                             src="{{ $user->profile_picture ? asset('storage/'.$user->profile_picture.'?'.time()) : asset('images/default-avatar.png') }}"
                             class="w-full h-full rounded-full object-cover border-4 border-gray-200 shadow cursor-pointer"
                             title="Click to change picture">

                        <!-- Pencil Icon -->
                        <button type="button" id="editProfileBtn"
                                class="absolute bottom-1 right-1 bg-blue-600 text-white
                                       p-2 rounded-full shadow hover:bg-blue-700 transition">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-4 w-4" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M15.232 5.232l3.536 3.536M9 11l6-6
                                         3 3-6 6H9v-3z" />
                            </svg>
                        </button>
                    </div>

                    <h2 class="text-lg font-semibold mt-2">{{ $user->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $user->email }}</p>
                </div>

                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium mb-1">Full Name</label>
                    <input type="text" name="name"
                           value="{{ $user->name }}"
                           class="w-full p-2 border rounded focus:ring-2 focus:ring-blue-300"
                           readonly>
                </div>

                <!-- Unit -->
<div>
    <label class="block text-sm font-medium mb-1">Unit</label>
    <input type="text" name="unit"
           value="{{ $user->unit }}"
           class="w-full p-2 border rounded focus:ring-2 focus:ring-blue-300"
           readonly>
</div>


                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email"
                           value="{{ $user->email }}"
                           class="w-full p-2 border rounded bg-gray-100 cursor-not-allowed"
                           readonly>
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-medium mb-1">Phone Number</label>
                    <input type="text" name="phone_number"
                           value="{{ $user->phone_number }}"
                           class="w-full p-2 border rounded focus:ring-2 focus:ring-blue-300"
                           readonly>
                </div>

                <!-- Birthdate -->
                <div>
                    <label class="block text-sm font-medium mb-1">Birthdate</label>
                    <input type="date" name="birthdate"
                           value="{{ $user->birthdate ? $user->birthdate->format('Y-m-d') : '' }}"
                           class="w-full p-2 border rounded focus:ring-2 focus:ring-blue-300"
                           readonly>
                </div>

                <!-- Address -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Address</label>
                    <textarea name="address"
                              class="w-full p-2 border rounded focus:ring-2 focus:ring-blue-300"
                              readonly>{{ $user->address }}</textarea>
                </div>

                <!-- City -->
                <div>
                    <label class="block text-sm font-medium mb-1">City</label>
                    <input type="text" name="city"
                           value="{{ $user->city }}"
                           class="w-full p-2 border rounded focus:ring-2 focus:ring-blue-300"
                           readonly>
                </div>

                <!-- Save Changes Button -->
                <button id="updateProfileBtn"
                        class="md:col-span-2 hidden bg-blue-600 text-white
                               px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                    Save Changes
                </button>
            </form>
        </div>
    </main>
</div>
<!-- Password Modal -->
<div id="passwordModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-lg w-96 p-6 relative">
        <h2 class="text-xl font-bold mb-4">Change Password</h2>
        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="password" name="current_password" id="currentPassword" placeholder="Current Password" class="w-full p-2 border rounded mb-2" required>
            <input type="password" name="new_password" id="newPassword" placeholder="New Password" class="w-full p-2 border rounded mb-2" required>
            <input type="password" name="new_password_confirmation" id="confirmPassword" placeholder="Confirm Password" class="w-full p-2 border rounded mb-4" required>
            <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600">Update Password</button>
        </form>
        <button onclick="closePasswordModal()" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800 font-bold">&times;</button>
    </div>
</div>

<!-- Logout Modal -->
<div id="logoutModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-lg w-96 p-6 relative text-center">
        <h2 class="text-xl font-bold mb-4">Confirm Logout</h2>
        <p class="mb-6">Are you sure you want to log out?</p>
        <div class="flex justify-center space-x-4">
            <button onclick="closeLogoutModal()" class="px-4 py-2 border rounded hover:bg-gray-100">Cancel</button>
            <form id="logoutForm" action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Logout</button>
            </form>
        </div>
    </div>
</div>

<!-- JS -->
<script>
    const editBtn = document.getElementById('editProfileBtn');
    const form = document.getElementById('profileForm');
    const saveBtn = document.getElementById('updateProfileBtn');

    const profileInput = document.getElementById('profileImageInput');
    const profilePreview = document.getElementById('profileImagePreview');

function openPasswordModal() { document.getElementById('passwordModal').classList.remove('hidden'); }
function closePasswordModal() { document.getElementById('passwordModal').classList.add('hidden'); }

function openLogoutModal() {
    const modal = document.getElementById('logoutModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeLogoutModal() {
    const modal = document.getElementById('logoutModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

    // 1️⃣ Pencil unlocks text fields only
    editBtn.onclick = () => {
        form.querySelectorAll('input, textarea').forEach(el => {
            if (el.hasAttribute('readonly')) el.removeAttribute('readonly');
        });
        saveBtn.classList.remove('hidden');
    };

    // 2️⃣ Click avatar to select new image
    profilePreview.onclick = () => profileInput.click();

    // 3️⃣ Preview selected image immediately
    profileInput.onchange = e => {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => profilePreview.src = e.target.result;
            reader.readAsDataURL(file);
        }
    };
</script>

</body>
</html>
