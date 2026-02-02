<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document Tracking</title>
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

            <!-- Hidden Logout Form -->
<form id="logoutForm" action="{{ route('logout') }}" method="POST" class="hidden">
    @csrf
</form>

<!-- MAIN CONTENT -->
<main class="flex-1 flex justify-center overflow-y-auto p-10">

    <div class="w-full max-w-4xl">

        <!-- SEARCH BAR -->
        <div class="mb-8">
            <form action="{{ route('track.index') }}" method="GET" class="flex gap-3">
                <div class="relative flex-1">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search document number, subject, or sender..."
                        class="w-full pl-10 pr-4 py-3 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500"
                    >
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>

                <button type="submit"
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Search
                </button>
            </form>
        </div>

        <!-- TIMELINE -->
        <div class="relative">

            <!-- Vertical Line -->
            <div class="absolute left-1/2 top-0 -translate-x-1/2 h-full border-l-2 border-gray-300"></div>

            <!-- ITEM 1 -->
            <div class="relative flex items-center mb-24">
                <div class="w-1/2 pr-10 text-right">
                    <div class="bg-white p-5 rounded-lg shadow border">
                        <h3 class="font-bold text-blue-600">RECEIVED</h3>
                        <p class="text-sm text-gray-600">at ICT UNIT</p>
                        <p class="text-sm text-gray-500">by Admin A. Admin</p>
                    </div>
                </div>

                <div class="relative">
                    <div class="w-5 h-5 bg-blue-500 rounded-full border-4 border-white"></div>
                </div>

                <div class="w-1/2 pl-10 text-gray-500 text-sm">
                    2025-04-08 17:49:25
                </div>
            </div>

            <!-- ITEM 2 -->
            <div class="relative flex items-center mb-24">
                <div class="w-1/2 pr-10 text-gray-500 text-sm text-right">
                    2025-04-08 17:52:15
                </div>

                <div class="relative">
                    <div class="w-5 h-5 bg-blue-500 rounded-full border-4 border-white"></div>
                </div>

                <div class="w-1/2 pl-10">
                    <div class="bg-white p-5 rounded-lg shadow border">
                        <h3 class="font-bold text-blue-600">RECEIVED</h3>
                        <p class="text-sm text-gray-600">at RECORDS UNIT</p>
                        <p class="text-sm text-gray-500">by Juan A. Pedro</p>
                    </div>
                </div>
            </div>

            <!-- ITEM 3 -->
            <div class="relative flex items-center mb-24">
                <div class="w-1/2 pr-10 text-right">
                    <div class="bg-white p-5 rounded-lg shadow border">
                        <h3 class="font-bold text-green-600">COMPLETED</h3>
                        <p class="text-sm text-gray-600">Processing finished</p>
                        <p class="text-sm text-gray-500">by Officer Mark</p>
                    </div>
                </div>

                <div class="relative">
                    <div class="w-5 h-5 bg-green-500 rounded-full border-4 border-white"></div>
                </div>

                <div class="w-1/2 pl-10 text-gray-500 text-sm">
                    2025-04-08 17:53:44
                </div>
            </div>

        </div>
    </div>

<!-- Change Password Modal -->
<div id="passwordModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-lg w-96 p-6 relative max-h-screen overflow-y-auto">
        <h2 class="text-xl font-bold mb-4">@if(session('otp_sent')) Enter Verification Code @else Change Password @endif</h2>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Success/Fail messages handled via modals -->
        @if(session('otp_sent'))
            <!-- OTP Verification Form -->
            <form action="{{ route('password.verify-otp') }}" method="POST" id="otpForm">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Verification Code</label>
                    <div class="flex space-x-2 justify-center mb-4">
                        @for($i=0;$i<6;$i++)
                        <input type="text" class="otp-input w-12 h-12 text-center text-xl font-bold border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-100 focus:outline-none transition-all duration-200" maxlength="1" pattern="[0-9]*" autocomplete="one-time-code" required>
                        @endfor
                    </div>
                    <input type="hidden" name="otp" id="otp-complete" value="">
                    <p class="text-xs text-gray-500 mt-2 text-center">
                        Code expires in 10 minutes. <a href="#" onclick="resendOTP()" class="text-blue-600 hover:underline">Resend code</a>
                    </p>
                </div>
            </form>
        @else
            <!-- Password Change Form -->
            <form id="changePasswordForm" action="{{ route('password.update') }}" method="POST">
                @csrf
                <div class="mb-4 relative">
                    <label class="block text-gray-700 mb-1">Current Password</label>
                    <input type="password" name="current_password" id="currentPassword" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-blue-500" required>
                </div>
                <div class="mb-4 relative">
                    <label class="block text-gray-700 mb-1">New Password</label>
                    <input type="password" name="new_password" id="newPassword" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-blue-500" required>
                </div>
                <div class="mb-6 relative">
                    <label class="block text-gray-700 mb-1">Confirm New Password</label>
                    <input type="password" name="new_password_confirmation" id="confirmPassword" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-blue-500" required>
                </div>
                <button type="submit" class="w-full bg-blue-500 text-white py-3 rounded-lg hover:bg-blue-600 font-medium">Send Verification Code</button>
            </form>
        @endif

        <button onclick="closePasswordModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 text-xl font-bold">&times;</button>
    </div>
</div>

<!-- Success Modal -->
@if(session('password_updated'))
<div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg w-80 p-6 text-center">
        <h3 class="text-lg font-bold text-green-600 mb-4">Success!</h3>
        <p>Password updated successfully.<br>Redirecting to login...</p>
        <button id="successModalBtn" class="mt-4 px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
            OK
        </button>
    </div>
</div>
@endif


<!-- Fail Modal -->
@if(session('otp_failed'))
<div id="failModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg w-80 p-6 text-center">
        <h3 class="text-lg font-bold text-red-600 mb-4">Error!</h3>
        <p>Incorrect verification code. Please try again.</p>
        <button onclick="document.getElementById('failModal').classList.add('hidden')" class="mt-4 px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">OK</button>
    </div>
</div>
@endif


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
    function openPasswordModal() { document.getElementById('passwordModal').classList.remove('hidden'); }
    function closePasswordModal() { document.getElementById('passwordModal').classList.add('hidden'); }

    function openLogoutModal() { document.getElementById('logoutModal').classList.remove('hidden'); }
    function closeLogoutModal() { document.getElementById('logoutModal').classList.add('hidden'); }

    // Sidebar click highlight
    const moduleLinks = document.querySelectorAll('.module-link');
    moduleLinks.forEach(link => {
        link.addEventListener('click', function () {
            moduleLinks.forEach(l => l.classList.remove('bg-blue-100', 'text-blue-600'));
            this.classList.add('bg-blue-100', 'text-blue-600');
        });
    });

$(document).ready(function () {

    function fetchDocuments() {
        let search   = $('#liveSearch').val();
        let unit     = $('#unitFilter').val();
        let dateFrom = $('#dateFrom').val();
        let dateTo   = $('#dateTo').val();

        $.ajax({
            url: "{{ url()->current() }}",
            type: "GET",
            data: {
                search: search,
                unit: unit,
                date_from: dateFrom,
                date_to: dateTo
            },
            success: function (data) {
                $('#documentsTable').html(data);
            },
            error: function (xhr) {
                console.error('AJAX Error:', xhr.responseText);
            }
        });
    }

    // 🔍 Live search
    $('#liveSearch').on('keyup', fetchDocuments);

    // 🏢 Unit filter
    $('#unitFilter').on('change', fetchDocuments);

    // 📅 Manual date inputs
    $('#dateFrom, #dateTo').on('change', fetchDocuments);

    // 📅 Quick date dropdown
    $('#quickDateSelect').on('change', function () {
        let range = $(this).val();
        if (!range) return;

        let today = new Date();
        let from = '';
        let to   = today.toISOString().split('T')[0];

        switch (range) {
            case 'today':
                from = to;
                break;

            case 'last7':
                let last7 = new Date();
                last7.setDate(today.getDate() - 6);
                from = last7.toISOString().split('T')[0];
                break;

            case 'month':
                from = new Date(today.getFullYear(), today.getMonth(), 1)
                    .toISOString().split('T')[0];
                break;

            case 'year':
                from = new Date(today.getFullYear(), 0, 1)
                    .toISOString().split('T')[0];
                break;
        }

        $('#dateFrom').val(from);
        $('#dateTo').val(to);

        fetchDocuments();
    });

    // ❌ Clear filters
    $('#clearDates').on('click', function () {

    // Clear ALL filters
    $('#liveSearch').val('');
    $('#unitFilter').val('');
    $('#quickDateSelect').val('');
    $('#dateFrom').val('');
    $('#dateTo').val('');

    // Reload unfiltered data
    fetchDocuments();
});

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

// OTP Inputs Auto-Focus & Auto-Submit
const otpInputs = document.querySelectorAll('.otp-input');
if(otpInputs.length > 0){
    otpInputs.forEach((input, idx) => {
        input.addEventListener('input', () => {
            if(input.value.length === 1 && idx < otpInputs.length - 1){
                otpInputs[idx + 1].focus();
            }
            document.getElementById('otp-complete').value = Array.from(otpInputs).map(i => i.value).join('');
            // auto-submit if all 6 digits filled
            if(document.getElementById('otp-complete').value.length === 6){
                document.getElementById('otpForm').submit();
            }
        });
        input.addEventListener('keydown', (e) => {
            if(e.key === 'Backspace' && input.value === '' && idx > 0){
                otpInputs[idx - 1].focus();
            }
        });
    });
}

// Auto open OTP modal if OTP sent
@if(session('otp_sent'))
openPasswordModal();
@endif

function resendOTP(){
    alert('Resend OTP functionality goes here.');
}

// Show success modal and logout after clicking OK or after 3 seconds
@if(session('password_updated'))
const successModal = document.getElementById('successModal');
if(successModal){
    successModal.classList.remove('hidden');
    const btn = document.getElementById('successModalBtn');

    function logoutAfterSuccess() {
        successModal.classList.add('hidden');
        document.getElementById('logoutForm').submit();
    }

    // Click OK button
    btn.addEventListener('click', logoutAfterSuccess);

    // Auto-logout after 3 seconds
    setTimeout(logoutAfterSuccess, 3000);
}
@endif



// ✅ Show fail modal and keep OTP modal open
@if(session('otp_failed'))
const failModal = document.getElementById('failModal');
if(failModal){
    failModal.classList.remove('hidden');
    openPasswordModal(); // ensure OTP modal stays open
    const btn = failModal.querySelector('button');
    btn.addEventListener('click', () => {
        failModal.classList.add('hidden');
        // clear inputs for retyping
        otpInputs.forEach(i => i.value = '');
        otpInputs[0].focus();
        document.getElementById('otp-complete').value = '';
    });
}
@endif

});
</script>

</body>
</html>
