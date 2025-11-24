<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel with Tailwind v4</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    <div class="min-h-screen p-4 flex items-center justify-center">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg overflow-hidden">

            <!-- Header dengan Logo -->
            <div class="bg-white p-6 ">
                <div class="container p-5 flex flex-col items-center bg-gray-300 rounded-2xl">
                    <div class="flex gap-4 mb-4">
                        <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center">
                            <span class="text-white text-2xl">🏛️</span>
                        </div>
                        <div class="w-16 h-16 bg-ygitellow-500 rounded-full flex items-center justify-center">
                            <span class="text-white text-2xl">👑</span>
                        </div>
                    </div>
                    <p class="text-gray-700 text-sm">Banner Kupon</p>

                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                <!-- Code Section -->
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-600 text-sm font-medium">Cek NIP</span>
                    <span class="text-2xl font-bold" id="counter">0/18</span>
                </div>

                <!-- NIP Input Form -->
                <div class="mb-6">
                    <input type="text" id="nipInput" maxlength="18" placeholder="Masukkan 18 digit NIP"
                        class="w-full border-2 border-gray-300 rounded-lg p-3 text-center text-lg font-semibold focus:border-blue-500 focus:outline-none transition-colors"
                        oninput="updateCounter(this)">
                </div>

                <!-- NIP Verification Status (Hidden by default) -->
                <div id="verificationStatus" class="mb-4 hidden">
                    <p class="text-green-600 font-semibold text-center">
                        NIP kamu terverifikasi sebagai penerima doorprize
                    </p>
                </div>

                <!-- Detail Data Section -->
                <div class="bg-blue-50 rounded-lg p-4 mb-4 hidden">
                    <h3 class="font-bold text-gray-800 mb-3">Detail Data</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600 text-sm">Nama</span>
                            <span class="text-gray-800 text-sm font-medium">nama lengkap</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 text-sm">NIP</span>
                            <span class="text-gray-800 text-sm font-medium">nomer nip</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 text-sm">Unit Kerja</span>
                            <span class="text-gray-800 text-sm font-medium">unit kerja</span>
                        </div>
                    </div>
                </div>

                <!-- Foto Section -->
                <div class="bg-blue-50 rounded-lg p-6 mb-4 flex flex-col items-center border-2 border-dashed">
                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mb-3">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <p class="text-gray-700 text-sm font-medium">Foto Selfie untuk Validasi</p>
                </div>

                <!-- Warning Text -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <p class="text-gray-600 text-xs text-center leading-relaxed">
                        Cara validasi data, harap siapkan kartu identitas anda dan masukkan nomer anda kaca!
                    </p>
                </div>

                <!-- Button -->
                <button
                    class="w-full bg-linear-to-r from-blue-500 to-purple-500 text-white font-semibold py-3 rounded-lg hover:opacity-90 transition-opacity">
                    Klaim Kupon
                </button>
            </div>
        </div>
    </div>

    <script>
        function updateCounter(input) {
            const length = input.value.length;
            const counter = document.getElementById('counter');
            const verificationStatus = document.getElementById('verificationStatus');

            // Update counter
            counter.textContent = length + '/18';

            // Only allow numbers
            input.value = input.value.replace(/[^0-9]/g, '');

            // Show verification status when 18 digits are entered
            if (length === 18) {
                verificationStatus.classList.remove('hidden');
            } else {
                verificationStatus.classList.add('hidden');
            }
        }
    </script>
</body>

</html>
