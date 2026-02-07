// Load sessions when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadSessions();
});

// Load Sessions
async function loadSessions() {
    const container = document.getElementById('sessionsContainer');
    container.innerHTML = `
        <div class="loading-state">
            <i class="fas fa-spinner fa-spin"></i>
            <p>Loading sessions...</p>
        </div>
    `;
    
    try {
        const response = await fetch('api/sessions.php');
        
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        
        const result = await response.json();
        
        if (result.success) {
            displaySessions(result.data);
        } else {
            throw new Error(result.message || 'Failed to load sessions');
        }
    } catch (error) {
        console.error('Error loading sessions:', error);
        container.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-exclamation-triangle" style="color: #ef4444;"></i>
                <p>Failed to load sessions: ${error.message}</p>
                <button class="btn btn-primary" onclick="loadSessions()">
                    <i class="fas fa-refresh"></i> Retry
                </button>
            </div>
        `;
    }
}

// Display Sessions
function displaySessions(sessions) {
    const container = document.getElementById('sessionsContainer');
    
    if (sessions.length === 0) {
        showEmptyState('sessions');
        return;
    }
    
    const tableHTML = `
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Session Year</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    ${sessions.map(session => `
                        <tr>
                            <td><strong>${session.session_year}</strong></td>
                            <td>${session.start_date || 'Not set'}</td>
                            <td>${session.end_date || 'Not set'}</td>
                            <td>
                                <span class="badge ${session.is_active ? 'badge-success' : 'badge-secondary'}">
                                    ${session.is_active ? 'Active' : 'Inactive'}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-primary" onclick="editSession(${session.id})" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteSession(${session.id})" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                                ${!session.is_active ? `
                                    <button class="btn btn-sm btn-success" onclick="activateSession(${session.id})" title="Activate">
                                        <i class="fas fa-check"></i>
                                    </button>
                                ` : ''}
                            </td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        </div>
    `;
    
    container.innerHTML = tableHTML;
}

// Show Empty State
function showEmptyState(type) {
    const container = document.getElementById(type + 'Container');
    container.innerHTML = `
        <div class="empty-state">
            <i class="fas fa-calendar-alt"></i>
            <p>No ${type} yet. Create one to get started.</p>
        </div>
    `;
}

// Switch Tabs
function switchTab(tabName) {
    // Remove active class from all tabs
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.remove('active');
    });
    
    // Add active class to selected tab
    event.target.classList.add('active');
    document.getElementById(tabName + 'Tab').classList.add('active');
}

// Open Add Session Modal
function openAddSessionModal() {
    const modal = document.getElementById('addSessionModal');
    modal.classList.add('active');
}

// Close Add Session Modal
function closeAddSessionModal() {
    const modal = document.getElementById('addSessionModal');
    modal.classList.remove('active');
    
    // Reset form
    const form = document.getElementById('addSessionForm');
    form.reset();
    delete form.dataset.editId;
    
    // Reset modal title and button text
    document.querySelector('#addSessionModal .modal-header h3').innerHTML = '<i class="fas fa-calendar-plus"></i> Add New Session';
    document.querySelector('#addSessionForm button[type="submit"]').innerHTML = '<i class="fas fa-save"></i> Save Session';
}

// Submit Session
async function submitSession(event) {
    event.preventDefault();
    
    const form = event.target;
    const editId = form.dataset.editId;
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Convert checkbox to boolean
    data.is_active = data.is_active === '1';
    
    try {
        let response;
        
        if (editId) {
            // Update existing session
            data.id = editId;
            response = await fetch('api/sessions.php', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });
        } else {
            // Add new session
            response = await fetch('api/sessions.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });
        }
        
        const result = await response.json();
        
        if (result.success) {
            showNotification(editId ? 'Session updated successfully!' : 'Session added successfully!', 'success');
            closeAddSessionModal();
            loadSessions(); // Reload sessions
        } else {
            showNotification(result.message || 'Failed to save session', 'error');
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
}

// Delete Session
async function deleteSession(id) {
    if (!confirm('Are you sure you want to delete this session?')) {
        return;
    }
    
    try {
        const response = await fetch(`api/sessions.php?id=${id}`, {
            method: 'DELETE'
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Session deleted successfully!', 'success');
            loadSessions(); // Reload sessions
        } else {
            showNotification(result.message || 'Failed to delete session', 'error');
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
}

// Activate Session
async function activateSession(id) {
    try {
        const response = await fetch(`api/sessions.php?id=${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ is_active: true })
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Session activated successfully!', 'success');
            loadSessions(); // Reload sessions
        } else {
            showNotification(result.message || 'Failed to activate session', 'error');
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
}

// Edit Session
async function editSession(id) {
    try {
        // Fetch session data
        const response = await fetch(`api/sessions.php?id=${id}`);
        const result = await response.json();
        
        if (result.success && result.data) {
            const session = result.data;
            
            // Populate form fields
            document.getElementById('session_year').value = session.session_year;
            document.getElementById('start_date').value = session.start_date || '';
            document.getElementById('end_date').value = session.end_date || '';
            document.getElementById('is_active').checked = session.is_active == 1;
            
            // Change form to edit mode
            const form = document.getElementById('addSessionForm');
            form.dataset.editId = id;
            
            // Change modal title and button text
            document.querySelector('#addSessionModal .modal-header h3').innerHTML = '<i class="fas fa-calendar-edit"></i> Edit Session';
            document.querySelector('#addSessionForm button[type="submit"]').innerHTML = '<i class="fas fa-save"></i> Update Session';
            
            // Open modal
            document.getElementById('addSessionModal').classList.add('active');
        } else {
            showNotification('Failed to load session data', 'error');
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
}
