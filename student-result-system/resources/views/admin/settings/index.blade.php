@extends('layouts.admin')

@section('title', 'Settings')
@section('page-title', 'Settings')

@section('content')
<div class="space-y-6">
    <!-- Tab Navigation -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="border-b border-gray-200">
            <nav class="flex -mb-px">
                <button onclick="switchTab('sessions')" id="tab-sessions" class="tab-button active w-1/2 py-4 px-6 text-center border-b-2 font-medium text-sm transition-colors">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    Academic Sessions
                </button>
                <button onclick="switchTab('terms')" id="tab-terms" class="tab-button w-1/2 py-4 px-6 text-center border-b-2 font-medium text-sm transition-colors">
                    <i class="fas fa-calendar-check mr-2"></i>
                    Terms
                </button>
            </nav>
        </div>

        <!-- Academic Sessions Tab -->
        <div id="content-sessions" class="tab-content p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-900">Academic Sessions</h3>
                <button onclick="openSessionModal()" class="bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-700 hover:to-cyan-600 text-white px-6 py-2.5 rounded-lg font-medium transition-all shadow-lg hover:shadow-xl">
                    <i class="fas fa-plus mr-2"></i>Add Session
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($sessions as $session)
                    <div class="bg-gradient-to-br from-gray-50 to-white border-2 @if($session->is_active) border-green-500 @else border-gray-200 @endif rounded-xl p-6 hover:shadow-lg transition-all">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h4 class="text-lg font-bold text-gray-900">{{ $session->session_year }}</h4>
                                @if($session->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-1">
                                        <i class="fas fa-check-circle mr-1"></i>Active
                                    </span>
                                @endif
                            </div>
                            <div class="flex space-x-2">
                                <button onclick="editSession({{ $session->id }}, '{{ $session->session_year }}', '{{ $session->start_date }}', '{{ $session->end_date }}', {{ $session->is_active ? 'true' : 'false' }})" 
                                    class="text-blue-600 hover:text-blue-800 transition">
                                    <i class="fas fa-edit text-lg"></i>
                                </button>
                                <form action="{{ route('admin.settings.sessions.destroy', $session) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this session?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 transition">
                                        <i class="fas fa-trash text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="space-y-2 text-sm text-gray-600">
                            @if($session->start_date)
                                <p><i class="fas fa-calendar-day mr-2 text-gray-400"></i>Start: {{ \Carbon\Carbon::parse($session->start_date)->format('M d, Y') }}</p>
                            @endif
                            @if($session->end_date)
                                <p><i class="fas fa-calendar-day mr-2 text-gray-400"></i>End: {{ \Carbon\Carbon::parse($session->end_date)->format('M d, Y') }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <i class="fas fa-calendar-times text-gray-300 text-5xl mb-4"></i>
                        <p class="text-gray-500">No academic sessions found. Add one to get started.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Terms Tab -->
        <div id="content-terms" class="tab-content hidden p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-900">Academic Terms</h3>
                <button onclick="openTermModal()" class="bg-gradient-to-r from-purple-600 to-pink-500 hover:from-purple-700 hover:to-pink-600 text-white px-6 py-2.5 rounded-lg font-medium transition-all shadow-lg hover:shadow-xl">
                    <i class="fas fa-plus mr-2"></i>Add Term
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($terms as $term)
                    <div class="bg-gradient-to-br from-purple-50 to-white border-2 @if($term->is_active) border-purple-500 @else border-gray-200 @endif rounded-xl p-6 hover:shadow-lg transition-all">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <div class="bg-purple-100 text-purple-600 w-12 h-12 rounded-full flex items-center justify-center font-bold text-xl mb-2">
                                    {{ $term->term_number }}
                                </div>
                                <h4 class="text-base font-bold text-gray-900">{{ $term->term_name }}</h4>
                                @if($term->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-1">
                                        <i class="fas fa-check-circle mr-1"></i>Active
                                    </span>
                                @endif
                            </div>
                            <div class="flex flex-col space-y-2">
                                <button onclick="editTerm({{ $term->id }}, {{ $term->term_number }}, '{{ $term->term_name }}', {{ $term->is_active ? 'true' : 'false' }})" 
                                    class="text-blue-600 hover:text-blue-800 transition">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.settings.terms.destroy', $term) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this term?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 transition">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-12">
                        <i class="fas fa-calendar-times text-gray-300 text-5xl mb-4"></i>
                        <p class="text-gray-500">No terms found. Add one to get started.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Session Modal -->
<div id="sessionModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-xl bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900" id="sessionModalTitle">Add Academic Session</h3>
            <button onclick="closeSessionModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="sessionForm" method="POST">
            @csrf
            <input type="hidden" name="_method" id="sessionMethod" value="POST">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Session Year *</label>
                    <input type="text" name="session_year" id="session_year" required
                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="e.g., 2023/2024">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                    <input type="date" name="start_date" id="start_date"
                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                    <input type="date" name="end_date" id="end_date"
                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                        class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <label for="is_active" class="ml-2 text-sm text-gray-700">Set as active session</label>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeSessionModal()"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                    Cancel
                </button>
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i>Save
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Term Modal -->
<div id="termModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-xl bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900" id="termModalTitle">Add Term</h3>
            <button onclick="closeTermModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="termForm" method="POST">
            @csrf
            <input type="hidden" name="_method" id="termMethod" value="POST">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Term Number *</label>
                    <input type="number" name="term_number" id="term_number" required min="1"
                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                        placeholder="e.g., 1">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Term Name *</label>
                    <input type="text" name="term_name" id="term_name" required
                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                        placeholder="e.g., First Term">
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="term_is_active" value="1"
                        class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                    <label for="term_is_active" class="ml-2 text-sm text-gray-700">Set as active term</label>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeTermModal()"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                    Cancel
                </button>
                <button type="submit"
                    class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                    <i class="fas fa-save mr-2"></i>Save
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Tab switching
function switchTab(tab) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('active', 'border-blue-500', 'text-blue-600', 'border-purple-500', 'text-purple-600');
        button.classList.add('border-transparent', 'text-gray-500');
    });
    
    // Show selected tab
    document.getElementById('content-' + tab).classList.remove('hidden');
    
    // Add active class to selected button
    const activeButton = document.getElementById('tab-' + tab);
    activeButton.classList.add('active');
    activeButton.classList.remove('border-transparent', 'text-gray-500');
    
    if (tab === 'sessions') {
        activeButton.classList.add('border-blue-500', 'text-blue-600');
    } else {
        activeButton.classList.add('border-purple-500', 'text-purple-600');
    }
}

// Session Modal Functions
function openSessionModal() {
    document.getElementById('sessionModalTitle').textContent = 'Add Academic Session';
    document.getElementById('sessionForm').action = '{{ route("admin.settings.sessions.store") }}';
    document.getElementById('sessionMethod').value = 'POST';
    document.getElementById('sessionForm').reset();
    document.getElementById('sessionModal').classList.remove('hidden');
}

function closeSessionModal() {
    document.getElementById('sessionModal').classList.add('hidden');
}

function editSession(id, year, start, end, active) {
    document.getElementById('sessionModalTitle').textContent = 'Edit Academic Session';
    document.getElementById('sessionForm').action = `/admin/settings/sessions/${id}`;
    document.getElementById('sessionMethod').value = 'PUT';
    document.getElementById('session_year').value = year;
    document.getElementById('start_date').value = start;
    document.getElementById('end_date').value = end;
    document.getElementById('is_active').checked = active;
    document.getElementById('sessionModal').classList.remove('hidden');
}

// Term Modal Functions
function openTermModal() {
    document.getElementById('termModalTitle').textContent = 'Add Term';
    document.getElementById('termForm').action = '{{ route("admin.settings.terms.store") }}';
    document.getElementById('termMethod').value = 'POST';
    document.getElementById('termForm').reset();
    document.getElementById('termModal').classList.add('hidden');
}

function closeTermModal() {
    document.getElementById('termModal').classList.add('hidden');
}

function editTerm(id, number, name, active) {
    document.getElementById('termModalTitle').textContent = 'Edit Term';
    document.getElementById('termForm').action = `/admin/settings/terms/${id}`;
    document.getElementById('termMethod').value = 'PUT';
    document.getElementById('term_number').value = number;
    document.getElementById('term_name').value = name;
    document.getElementById('term_is_active').checked = active;
    document.getElementById('termModal').classList.remove('hidden');
}

// Initialize first tab
switchTab('sessions');
</script>
@endpush
@endsection
