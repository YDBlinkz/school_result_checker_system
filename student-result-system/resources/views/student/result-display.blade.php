<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Result - {{ $result->student->full_name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <div class="min-h-screen py-8 px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-6 text-center border-t-4 border-indigo-600">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Country Model School</h1>
                <p class="text-lg text-gray-600">Academic Result</p>
                <div class="mt-4 inline-block bg-green-50 text-green-700 px-4 py-2 rounded-full">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span class="font-semibold">Verified Result</span>
                </div>
            </div>

            <!-- Student Information -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Student Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Full Name</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $result->student->full_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Admission Number</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $result->student->admission_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Class</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $result->student->class }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Section</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $result->student->section }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Academic Year</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $result->academic_year }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Term</p>
                        <p class="text-lg font-semibold text-gray-900">Term {{ $result->term }}</p>
                    </div>
                </div>
            </div>

            <!-- Subjects & Grades -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Subject-wise Performance</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subject</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Max Marks</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Obtained</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Percentage</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Grade</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Points</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($result->subjectScores as $score)
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $score->subject_name }}
                                        @if($score->subject_code)
                                            <span class="text-xs text-gray-500">({{ $score->subject_code }})</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center text-sm text-gray-900">{{ $score->max_marks }}</td>
                                    <td class="px-4 py-3 text-center text-sm font-semibold text-gray-900">{{ $score->obtained_marks }}</td>
                                    <td class="px-4 py-3 text-center text-sm text-gray-900">{{ number_format($score->percentage, 2) }}%</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2 py-1 text-xs font-bold rounded
                                            @if($score->grade === 'A+' || $score->grade === 'A') bg-green-100 text-green-800
                                            @elseif($score->grade === 'B+' || $score->grade === 'B') bg-blue-100 text-blue-800
                                            @elseif($score->grade === 'C+' || $score->grade === 'C') bg-yellow-100 text-yellow-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ $score->grade }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center text-sm text-gray-900">{{ number_format($score->points, 1) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Summary -->
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg shadow-lg p-6 text-white mb-6">
                <h2 class="text-xl font-bold mb-4">Overall Performance</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center">
                        <p class="text-sm opacity-90">Total Marks</p>
                        <p class="text-3xl font-bold">{{ $summary['total_marks'] }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm opacity-90">Obtained Marks</p>
                        <p class="text-3xl font-bold">{{ $summary['total_obtained'] }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm opacity-90">Percentage</p>
                        <p class="text-3xl font-bold">{{ number_format($summary['percentage'], 2) }}%</p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm opacity-90">GPA</p>
                        <p class="text-3xl font-bold">{{ number_format($summary['gpa'], 2) }}</p>
                    </div>
                </div>
                <div class="mt-6 text-center">
                    <p class="text-sm opacity-90 mb-2">Overall Grade</p>
                    <div class="inline-block bg-white text-indigo-600 px-6 py-3 rounded-lg">
                        <span class="text-4xl font-bold">{{ $summary['grade'] }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-4 mb-6">
                <button onclick="window.print()" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                    <i class="fas fa-print mr-2"></i>Print Result
                </button>
                <a href="{{ route('home') }}" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-3 px-6 rounded-lg text-center transition">
                    <i class="fas fa-home mr-2"></i>Back to Portal
                </a>
            </div>

            <!-- Footer -->
            <div class="text-center text-sm text-gray-600">
                <p class="mb-2">Result ID: <span class="font-mono bg-gray-100 px-2 py-1 rounded">{{ $result->result_id }}</span></p>
                <p>Published on {{ $result->published_at?->format('F d, Y') }}</p>
                <p class="mt-4 text-xs">&copy; {{ date('Y') }} Country Model School. All rights reserved.</p>
            </div>
        </div>
    </div>

    <script src="https://kit.fontawesome.com/your-font-awesome-kit.js" crossorigin="anonymous"></script>
    
    <style>
        @media print {
            body { background: white; padding: 0; }
            button, a[href*="home"] { display: none; }
            .shadow-lg { box-shadow: none; }
        }
    </style>
</body>
</html>
