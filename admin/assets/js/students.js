// Open Add Student Modal
function openAddStudentModal() {
    const modal = document.getElementById('addStudentModal');
    modal.classList.add('active');
}

// Close Add Student Modal
function closeAddStudentModal() {
    const modal = document.getElementById('addStudentModal');
    modal.classList.remove('active');
    document.getElementById('addStudentForm').reset();
}

// Submit Student
async function submitStudent(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    const data = Object.fromEntries(formData);
    
    try {
        const response = await fetch('api/students.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Student added successfully!', 'success');
            closeAddStudentModal();
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showNotification(result.message || 'Failed to add student', 'error');
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
}

// Edit Student
async function editStudent(id) {
    try {
        // Fetch student data
        const response = await fetch(`api/students.php?id=${id}`);
        const result = await response.json();
        
        if (result.success && result.data) {
            const student = result.data;
            
            // Populate form fields
            document.getElementById('edit_student_id').value = student.id;
            document.getElementById('edit_full_name').value = student.full_name;
            document.getElementById('edit_admission_number').value = student.admission_number;
            document.getElementById('edit_class').value = student.class;
            document.getElementById('edit_email').value = student.email || '';
            document.getElementById('edit_phone').value = student.phone || '';
            
            // Open modal
            document.getElementById('editStudentModal').classList.add('active');
        } else {
            showNotification('Failed to load student data', 'error');
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
}

// Close Edit Student Modal
function closeEditStudentModal() {
    const modal = document.getElementById('editStudentModal');
    modal.classList.remove('active');
    document.getElementById('editStudentForm').reset();
}

// Update Student
async function updateStudent(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    const data = Object.fromEntries(formData);
    
    try {
        const response = await fetch('api/students.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Student updated successfully!', 'success');
            closeEditStudentModal();
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showNotification(result.message || 'Failed to update student', 'error');
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
}

// Delete Student
async function deleteStudent(id) {
    if (!confirmDelete('Are you sure you want to delete this student?')) {
        return;
    }
    
    try {
        const response = await fetch(`api/students.php?id=${id}`, {
            method: 'DELETE'
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Student deleted successfully!', 'success');
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showNotification(result.message || 'Failed to delete student', 'error');
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
}
