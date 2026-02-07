// Open Add Subject Modal
function openAddSubjectModal() {
    const modal = document.getElementById('addSubjectModal');
    modal.classList.add('active');
}

// Close Add Subject Modal
function closeAddSubjectModal() {
    const modal = document.getElementById('addSubjectModal');
    modal.classList.remove('active');
    document.getElementById('addSubjectForm').reset();
}

// Submit Subject
async function submitSubject(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    const data = {
        subject_name: formData.get('subject_name'),
        subject_code: formData.get('subject_code'),
        description: formData.get('description'),
        is_active: formData.get('is_active') ? 1 : 0
    };
    
    try {
        const response = await fetch('api/subjects.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Subject added successfully!', 'success');
            closeAddSubjectModal();
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showNotification(result.message || 'Failed to add subject', 'error');
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
}

// Edit Subject
async function editSubject(id) {
    try {
        // Fetch subject data
        const response = await fetch(`api/subjects.php?id=${id}`);
        const result = await response.json();
        
        if (result.success && result.data) {
            const subject = result.data;
            
            // Populate form fields
            document.getElementById('edit_subject_id').value = subject.id;
            document.getElementById('edit_subject_name').value = subject.subject_name;
            document.getElementById('edit_subject_code').value = subject.subject_code;
            document.getElementById('edit_description').value = subject.description || '';
            document.getElementById('edit_is_active').checked = subject.is_active == 1;
            
            // Open modal
            document.getElementById('editSubjectModal').classList.add('active');
        } else {
            showNotification('Failed to load subject data', 'error');
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
}

// Close Edit Subject Modal
function closeEditSubjectModal() {
    const modal = document.getElementById('editSubjectModal');
    modal.classList.remove('active');
    document.getElementById('editSubjectForm').reset();
}

// Update Subject
async function updateSubject(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    const data = {
        id: formData.get('id'),
        subject_name: formData.get('subject_name'),
        subject_code: formData.get('subject_code'),
        description: formData.get('description'),
        is_active: formData.get('is_active') ? 1 : 0
    };
    
    try {
        const response = await fetch('api/subjects.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Subject updated successfully!', 'success');
            closeEditSubjectModal();
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showNotification(result.message || 'Failed to update subject', 'error');
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
}

// Delete Subject
async function deleteSubject(id) {
    if (!confirmDelete('Are you sure you want to delete this subject?')) {
        return;
    }
    
    try {
        const response = await fetch(`api/subjects.php?id=${id}`, {
            method: 'DELETE'
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Subject deleted successfully!', 'success');
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showNotification(result.message || 'Failed to delete subject', 'error');
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
}
