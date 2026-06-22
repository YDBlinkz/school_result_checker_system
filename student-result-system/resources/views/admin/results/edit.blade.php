@extends('layouts.admin')

@section('title', 'Edit Result')
@section('page-title', 'Edit Result')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white shadow-lg rounded-xl p-8">
        <form action="{{ route('admin.results.update', $result) }}" method="POST" id="resultForm">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- Student Selection -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">Student *</label>
                        <select name="student_id" id="student_id" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Select Student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id', $result->student_id) == $student->id ? 'selected' : '' }}>
                                    {{ $student->full_name }} ({{ $student->admission_number }})
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="academic_year" class="block text-sm font-medium text-gray-700 mb-2">Academic Year *</label>
                        <select name="academic_year" id="academic_year" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Select Session</option>
                            @foreach($sessions as $session)
                                <option value="{{ $session->session_year }}" {{ old('academic_year', $result->academic_year) == $session->session_year ? 'selected' : '' }}>
                                    {{ $session->session_year }}
                                </option>
                            @endforeach
                        </select>
                        @error('academic_year')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="term" class="block text-sm font-medium text-gray-700 mb-2">Term *</label>
                        <select name="term" id="term" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Select Term</option>
                            @foreach($terms as $term)
                                <option value="{{ $term->term_number }}" {{ old('term', $result->term) == $term->term_number ? 'selected' : '' }}>
                                    {{ $term->term_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('term')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                        <select name="status" id="status" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="draft" {{ old('status', $result->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $result->status) === 'published' ? 'selected' : '' }}>Published</option>
                            <option value="archived" {{ old('status', $result->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Result ID</label>
                        <input type="text" value="{{ $result->result_id }}" readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100">
                    </div>
                </div>

                <!-- Subjects Section -->
                <div class="border-t pt-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Subject Scores</h3>
                        <button type="button" onclick="addSubject()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                            <i class="fas fa-plus mr-2"></i>Add Subject
                        </button>
                    </div>

                    <div id="subjectsContainer">
                        @foreach($result->subjectScores as $index => $score)
                            <div class="grid grid-cols-1 md:grid-cols-6 gap-4 mb-4 p-4 bg-gray-50 rounded-lg" id="subject-{{ $index }}">
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Subject *</label>
                                    <select name="subjects[{{ $index }}][subject_name]" required class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" onchange="updateSubjectCode(this, {{ $index }})">
                                        <option value="">Select Subject</option>
                                        @foreach($subjects as $subject)
                                            <option value="{{ $subject->subject_name }}" data-code="{{ $subject->subject_code }}" {{ $score->subject_name == $subject->subject_name ? 'selected' : '' }}>
                                                {{ $subject->subject_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Code</label>
                                    <input type="text" name="subjects[{{ $index }}][subject_code]" id="code-{{ $index }}" value="{{ $score->subject_code }}" readonly class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-gray-100">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Max Marks *</label>
                                    <input type="number" name="subjects[{{ $index }}][max_marks]" value="{{ $score->max_marks }}" required min="1" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Obtained *</label>
                                    <input type="number" name="subjects[{{ $index }}][obtained_marks]" value="{{ $score->obtained_marks }}" required min="0" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                </div>
                                <div class="flex items-end">
                                    <button type="button" onclick="removeSubject({{ $index }})" class="w-full bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm transition">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-6 flex space-x-4">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-medium transition">
                    <i class="fas fa-save mr-2"></i>Update Result
                </button>
                <a href="{{ route('admin.results.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg font-medium transition">
                    <i class="fas fa-times mr-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
let subjectIndex = {{ $result->subjectScores->count() }};
const subjects = @json($subjects);

function addSubject() {
    const container = document.getElementById('subjectsContainer');
    const subjectRow = document.createElement('div');
    subjectRow.className = 'grid grid-cols-1 md:grid-cols-6 gap-4 mb-4 p-4 bg-gray-50 rounded-lg';
    subjectRow.id = `subject-${subjectIndex}`;
    
    subjectRow.innerHTML = `
        <div class="md:col-span-2">
            <label class="block text-xs font-medium text-gray-700 mb-1">Subject *</label>
            <select name="subjects[${subjectIndex}][subject_name]" required class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" onchange="updateSubjectCode(this, ${subjectIndex})">
                <option value="">Select Subject</option>
                ${subjects.map(s => `<option value="${s.subject_name}" data-code="${s.subject_code}">${s.subject_name}</option>`).join('')}
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Code</label>
            <input type="text" name="subjects[${subjectIndex}][subject_code]" id="code-${subjectIndex}" readonly class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-gray-100">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Max Marks *</label>
            <input type="number" name="subjects[${subjectIndex}][max_marks]" value="100" required min="1" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Obtained *</label>
            <input type="number" name="subjects[${subjectIndex}][obtained_marks]" required min="0" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
        </div>
        <div class="flex items-end">
            <button type="button" onclick="removeSubject(${subjectIndex})" class="w-full bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm transition">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
    
    container.appendChild(subjectRow);
    subjectIndex++;
}

function updateSubjectCode(select, index) {
    const selectedOption = select.options[select.selectedIndex];
    const code = selectedOption.getAttribute('data-code');
    document.getElementById(`code-${index}`).value = code || '';
}

function removeSubject(index) {
    const element = document.getElementById(`subject-${index}`);
    if (element) {
        element.remove();
    }
}
</script>
@endpush
@endsection
