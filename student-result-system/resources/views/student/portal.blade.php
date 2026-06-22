<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Portal - Country Model School</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500">
    <!-- Background Pattern -->
    <div class="absolute inset-0 bg-grid-pattern opacity-10"></div>
    
    <!-- Navigation -->
    <nav class="relative bg-white/90 backdrop-blur-sm shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <i class="fas fa-graduation-cap text-indigo-600 text-2xl mr-3"></i>
                    <span class="text-xl font-bold text-gray-800">Country Model School</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="#" class="text-gray-600 hover:text-gray-900 text-sm">
                        <i class="fas fa-question-circle mr-1"></i>Help
                    </a>
                    <a href="{{ route('login') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                        <i class="fas fa-sign-in-alt mr-1"></i>Admin Login
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="relative py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <!-- Card -->
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden transform hover:scale-[1.02] transition duration-300">
                <!-- Header -->
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-8 py-6 text-center">
                    <div class="flex items-center justify-center mb-2">
                        <i class="fas fa-clipboard-check text-white text-4xl"></i>
                    </div>
                    <h1 class="text-3xl font-bold text-white mb-2">Result Checking Portal</h1>
                    <p class="text-indigo-100">Secure Academic Result Verification System</p>
                </div>

                <!-- Alert Container -->
                <div id="alertContainer" class="px-8 pt-6"></div>

                <!-- Form -->
                <form id="resultForm" class="px-8 py-8 space-y-6">
                    @csrf
                    
                    <!-- Student Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center border-b-2 border-indigo-100 pb-2">
                            <i class="fas fa-user-graduate text-indigo-600 mr-2"></i>
                            Student Information
                        </h3>
                        
                        <div>
                            <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-user text-gray-400 mr-2"></i>Full Name
                            </label>
                            <input type="text" id="full_name" name="full_name" required
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                                placeholder="Enter your full name">
                        </div>

                        <div>
                            <label for="admission_number" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-id-card text-gray-400 mr-2"></i>Admission Number
                            </label>
                            <input type="text" id="admission_number" name="admission_number" required
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                                placeholder="Enter admission number">
                        </div>
                    </div>

                    <!-- Academic Session -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center border-b-2 border-indigo-100 pb-2">
                            <i class="fas fa-calendar-alt text-indigo-600 mr-2"></i>
                            Academic Session
                        </h3>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="session" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-calendar text-gray-400 mr-2"></i>Session
                                </label>
                                <select id="session" name="session" required
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                    <option value="">Select Session</option>
                                    @foreach($sessions as $session)
                                        <option value="{{ $session->session_year }}">{{ $session->session_year }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label for="term" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-calendar-check text-gray-400 mr-2"></i>Term
                                </label>
                                <select id="term" name="term" required
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                    <option value="">Select Term</option>
                                    @foreach($terms as $term)
                                        <option value="{{ $term->term_name }}">{{ $term->term_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Result Access -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center border-b-2 border-indigo-100 pb-2">
                            <i class="fas fa-key text-indigo-600 mr-2"></i>
                            Result Access
                        </h3>
                        
                        <div>
                            <label for="result_code" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-barcode text-gray-400 mr-2"></i>Result Code
                            </label>
                            <input type="text" id="result_code" name="result_code" required
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                                placeholder="Enter result code">
                            <p class="mt-2 text-xs text-gray-500">The unique code provided for your result</p>
                        </div>
                    </div>

                    <!-- Security Notice -->
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded-r-lg">
                        <div class="flex">
                            <i class="fas fa-shield-alt text-blue-400 mr-3 mt-1"></i>
                            <div class="text-sm text-blue-700">
                                <strong class="font-semibold">Security Notice:</strong>
                                <p class="mt-1">All information is encrypted and verified against our secure database.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="submitBtn"
                        class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition duration-200 flex items-center justify-center">
                        <i class="fas fa-search mr-2"></i>
                        <span id="btnText">Verify & Check Result</span>
                        <svg id="btnLoader" class="hidden animate-spin ml-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>

                    <!-- Quick Actions -->
                    <div class="grid grid-cols-2 gap-4">
                        <button type="button" onclick="clearForm()"
                            class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 px-4 rounded-xl transition">
                            <i class="fas fa-eraser mr-2"></i>Clear Form
                        </button>
                        <button type="button" onclick="showHelp()"
                            class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 px-4 rounded-xl transition">
                            <i class="fas fa-question-circle mr-2"></i>Help
                        </button>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center text-white">
                <p class="flex items-center justify-center mb-2">
                    <i class="fas fa-lock mr-2"></i>
                    Secured with 256-bit SSL encryption
                </p>
                <p class="text-sm text-indigo-100">&copy; 2024 Country Model School. All rights reserved.</p>
            </div>
        </div>
    </div>

    <script src="https://kit.fontawesome.com/your-font-awesome-kit.js" crossorigin="anonymous"></script>
    <script>
        const form = document.getElementById('resultForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');
        const btnLoader = document.getElementById('btnLoader');
        const alertContainer = document.getElementById('alertContainer');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            // Show loading state
            submitBtn.disabled = true;
            btnText.classList.add('hidden');
            btnLoader.classList.remove('hidden');
            
            const formData = new FormData(form);
            
            try {
                const response = await fetch('{{ route("check.result") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Redirect to result display page
                    window.location.href = `/result/${data.data.result.result_id}`;
                } else {
                    showAlert(data.message, 'error');
                }
            } catch (error) {
                showAlert('An error occurred. Please try again.', 'error');
            } finally {
                // Reset button state
                submitBtn.disabled = false;
                btnText.classList.remove('hidden');
                btnLoader.classList.add('hidden');
            }
        });

        function showAlert(message, type) {
            const bgColor = type === 'error' ? 'bg-red-50 border-red-200 text-red-700' : 'bg-green-50 border-green-200 text-green-700';
            const icon = type === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle';
            
            alertContainer.innerHTML = `
                <div class="mb-4 border-l-4 ${bgColor} p-4 rounded-r-lg">
                    <div class="flex">
                        <i class="fas ${icon} mr-3 mt-1"></i>
                        <p class="text-sm">${message}</p>
                    </div>
                </div>
            `;
            
            setTimeout(() => {
                alertContainer.innerHTML = '';
            }, 5000);
        }

        function clearForm() {
            form.reset();
            alertContainer.innerHTML = '';
        }

        function showHelp() {
            alert('Required Information:\n\n✓ Full Name (as registered)\n✓ Admission Number\n✓ Academic Session\n✓ Term\n✓ Result Code\n\nPlease contact the admin if you face any issues.');
        }
    </script>
    
    <style>
        .bg-grid-pattern {
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
        }
    </style>
</body>
</html>
