// Subject counter for unique IDs
let subjectCounter = 0;

// Add initial subject row on page load
document.addEventListener('DOMContentLoaded', function() {
    addSubjectRow();
});

// Add Subject Row
function addSubjectRow() {
    const subjectsList = document.getElementById('subjectsList');
    const rowId = `subject_${subjectCounter++}`;
    
    const subjectRow = document.createElement('div');
    subjectRow.className = 'subject-row';
    subjectRow.id = rowId;
    subjectRow.innerHTML = `
        <div class="form-row">
            <div class="form-group">
                <label>Subject Name *</label>
                <select class="subject-select" onchange="fillSubjectCode(this, '${rowId}')" required>
                    <option value="">Select Subject</option>
                    ${commonSubjects.map(s => `<option value="${s.name}" data-code="${s.code}">${s.name}</option>`).join('')}
                    <option value="custom">Custom Subject...</option>
                </select>
                <input type="text" class="subject-name-input" name="subjects[${rowId}][name]" placeholder="Enter subject name" style="display:none;" required>
            </div>
            <div class="form-group">
                <label>Subject Code *</label>
                <input type="text" name="subjects[${rowId}][code]" class="subject-code" placeholder="e.g., MATH101" required>
            </div>
            <div class="form-group">
                <label>Max Marks *</label>
                <input type="number" name="subjects[${rowId}][max_marks]" value="100" min="1" required>
            </div>
            <div class="form-group">
                <label>Obtained Marks *</label>
                <input type="number" name="subjects[${rowId}][obtained_marks]" placeholder="0" min="0" required>
            </div>
            <div class="form-group">
                <label>Remarks</label>
                <input type="text" name="subjects[${rowId}][remarks]" placeholder="Enter remarks">
            </div>
            <div class="form-group" style="display: flex; align-items: flex-end;">
                <button type="button" class="btn-icon btn-delete" onclick="removeSubjectRow('${rowId}')" title="Remove Subject">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    subjectsList.appendChild(subjectRow);
}

// Fill subject code when subject is selected
function fillSubjectCode(selectElement, rowId) {
    const row = document.getElementById(rowId);
    const codeInput = row.querySelector('.subject-code');
    const nameInput = row.querySelector('.subject-name-input');
    const selectInput = row.querySelector('.subject-select');
    
    if (selectElement.value === 'custom') {
        // Show custom input
        selectInput.style.display = 'none';
        nameInput.style.display = 'block';
        nameInput.required = true;
        codeInput.value = '';
        codeInput.focus();
    } else if (selectElement.value) {
        // Fill from common subjects
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const code = selectedOption.getAttribute('data-code');
        codeInput.value = code || '';
        nameInput.style.display = 'none';
        nameInput.required = false;
        nameInput.value = selectElement.value;
    } else {
        codeInput.value = '';
    }
}

// Remove Subject Row
function removeSubjectRow(rowId) {
    const row = document.getElementById(rowId);
    if (row) {
        row.remove();
    }
    
    // Ensure at least one subject row exists
    const subjectsList = document.getElementById('subjectsList');
    if (subjectsList.children.length === 0) {
        addSubjectRow();
    }
}

// Add Result
async function addResult(event) {
    event.preventDefault();
    
    const form = event.target;
    const editId = form.dataset.editId;
    
    // Validate at least one subject
    const subjectsList = document.getElementById('subjectsList');
    if (subjectsList.children.length === 0) {
        showNotification('Please add at least one subject', 'error');
        return;
    }
    
    // Collect form data
    const formData = {
        student_id: document.getElementById('student_id').value,
        academic_year: document.getElementById('academic_year').value,
        term: document.getElementById('term').value,
        result_id: document.getElementById('result_id').value,
        subjects: []
    };
    
    // Collect subjects data
    const subjectRows = subjectsList.querySelectorAll('.subject-row');
    subjectRows.forEach(row => {
        const nameInput = row.querySelector('.subject-name-input');
        const selectInput = row.querySelector('.subject-select');
        const subjectName = nameInput.style.display !== 'none' ? nameInput.value : selectInput.value;
        
        const subject = {
            name: subjectName,
            code: row.querySelector('.subject-code').value,
            max_marks: row.querySelector('input[name*="[max_marks]"]').value,
            obtained_marks: row.querySelector('input[name*="[obtained_marks]"]').value,
            remarks: row.querySelector('input[name*="[remarks]"]').value
        };
        
        if (subject.name && subject.code) {
            formData.subjects.push(subject);
        }
    });
    
    try {
        let response;
        
        if (editId) {
            // Update existing result
            formData.id = editId;
            response = await fetch('api/results.php', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            });
        } else {
            // Add new result - convert to FormData for POST
            const postData = new FormData();
            postData.append('student_id', formData.student_id);
            postData.append('academic_year', formData.academic_year);
            postData.append('term', formData.term);
            postData.append('result_id', formData.result_id);
            
            formData.subjects.forEach((subject, index) => {
                postData.append(`subjects[subject_${index}][name]`, subject.name);
                postData.append(`subjects[subject_${index}][code]`, subject.code);
                postData.append(`subjects[subject_${index}][max_marks]`, subject.max_marks);
                postData.append(`subjects[subject_${index}][obtained_marks]`, subject.obtained_marks);
                postData.append(`subjects[subject_${index}][remarks]`, subject.remarks);
            });
            
            response = await fetch('api/results.php', {
                method: 'POST',
                body: postData
            });
        }
        
        const result = await response.json();
        
        if (result.success) {
            showNotification(editId ? 'Result updated successfully!' : 'Result added successfully!', 'success');
            resetResultForm();
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showNotification(result.message || 'Failed to save result', 'error');
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
}

// Reset result form
function resetResultForm() {
    const form = document.getElementById('addResultForm');
    form.reset();
    delete form.dataset.editId;
    form.querySelector('button[type="submit"]').innerHTML = '<i class="fas fa-save"></i> Save Result';
    
    // Hide cancel button
    const cancelBtn = document.getElementById('cancelEditBtn');
    if (cancelBtn) cancelBtn.style.display = 'none';
    
    // Clear subjects list and add one empty row
    const subjectsList = document.getElementById('subjectsList');
    subjectsList.innerHTML = '';
    subjectCounter = 0;
    addSubjectRow();
}

// Cancel edit mode
function cancelEdit() {
    resetResultForm();
    showNotification('Edit cancelled', 'info');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// View Result
async function viewResult(id) {
    try {
        const response = await fetch(`api/results.php?action=view&id=${id}`);
        const result = await response.json();
        
        if (result.success && result.data) {
            displayResultModal(result.data);
        } else {
            showNotification(result.message || 'Failed to load result', 'error');
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
}

// Display Result Modal
function displayResultModal(data) {
    // Calculate totals
    let totalMax = 0;
    let totalObtained = 0;
    
    if (data.subjects && data.subjects.length > 0) {
        data.subjects.forEach(subject => {
            totalMax += parseInt(subject.max_marks) || 0;
            totalObtained += parseInt(subject.obtained_marks) || 0;
        });
    }
    
    const percentage = totalMax > 0 ? ((totalObtained / totalMax) * 100).toFixed(2) : 0;
    const grade = calculateOverallGrade(percentage);
    
    // Create modal HTML
    const modalHTML = `
        <div id="viewResultModal" class="modal active">
            <div class="modal-content" style="max-width: 900px;">
                <div class="modal-header">
                    <h3><i class="fas fa-file-alt"></i> Result Details</h3>
                    <button class="modal-close" onclick="closeViewResultModal()">&times;</button>
                </div>
                <div class="modal-body">
                    <!-- Student & Result Info -->
                    <div class="info-grid">
                        <div>
                            <strong>Student Name</strong>
                            <p>${escapeHtml(data.full_name || 'N/A')}</p>
                        </div>
                        <div>
                            <strong>Admission Number</strong>
                            <p>${escapeHtml(data.admission_number || 'N/A')}</p>
                        </div>
                        <div>
                            <strong>Academic Year</strong>
                            <p>${escapeHtml(data.academic_year)}</p>
                        </div>
                        <div>
                            <strong>Term</strong>
                            <p>Term ${escapeHtml(data.term)}</p>
                        </div>
                        <div>
                            <strong>Result ID</strong>
                            <p>${escapeHtml(data.result_id)}</p>
                        </div>
                        <div>
                            <strong>Status</strong>
                            <p><span class="status-badge status-${data.status}">${capitalizeFirst(data.status)}</span></p>
                        </div>
                    </div>
                    
                    <!-- Subject Scores -->
                    <h4 style="margin-top: 2rem; margin-bottom: 1rem;">
                        <i class="fas fa-book"></i> Subject Scores
                    </h4>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Code</th>
                                    <th>Max Marks</th>
                                    <th>Obtained</th>
                                    <th>Percentage</th>
                                    <th>Grade</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${data.subjects && data.subjects.length > 0 ? data.subjects.map(subject => {
                                    const subjectPercentage = subject.max_marks > 0 ? ((subject.obtained_marks / subject.max_marks) * 100).toFixed(2) : 0;
                                    const subjectGrade = calculateGrade(subjectPercentage);
                                    return `
                                    <tr>
                                        <td><strong>${escapeHtml(subject.subject_name)}</strong></td>
                                        <td>${escapeHtml(subject.subject_code)}</td>
                                        <td>${subject.max_marks}</td>
                                        <td><strong>${subject.obtained_marks}</strong></td>
                                        <td>${subjectPercentage}%</td>
                                        <td><span class="badge badge-${getGradeBadgeClass(subjectGrade)}">${subjectGrade}</span></td>
                                        <td>${escapeHtml(subject.remarks || 'Good')}</td>
                                    </tr>
                                    `;
                                }).join('') : '<tr><td colspan="7" class="text-center">No subjects found</td></tr>'}
                            </tbody>
                            ${data.subjects && data.subjects.length > 0 ? `
                            <tfoot style="background: #f8f9fa; font-weight: bold;">
                                <tr>
                                    <td colspan="2">TOTAL</td>
                                    <td>${totalMax}</td>
                                    <td>${totalObtained}</td>
                                    <td>${percentage}%</td>
                                    <td><span class="badge badge-${getGradeBadgeClass(grade)}">${grade}</span></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                            ` : ''}
                        </table>
                    </div>
                    
                    <!-- Summary Stats -->
                    ${data.subjects && data.subjects.length > 0 ? `
                    <div class="stats-grid" style="margin-top: 2rem;">
                        <div class="stat-card">
                            <div class="stat-value">${data.subjects.length}</div>
                            <div class="stat-label">Total Subjects</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value">${totalObtained}/${totalMax}</div>
                            <div class="stat-label">Total Marks</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value">${percentage}%</div>
                            <div class="stat-label">Percentage</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value">${grade}</div>
                            <div class="stat-label">Overall Grade</div>
                        </div>
                    </div>
                    ` : ''}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeViewResultModal()">Close</button>
                    <button type="button" class="btn btn-primary" onclick="editResult(${data.id})">
                        <i class="fas fa-edit"></i> Edit Result
                    </button>
                </div>
            </div>
        </div>
    `;
    
    // Remove existing modal if any
    const existingModal = document.getElementById('viewResultModal');
    if (existingModal) {
        existingModal.remove();
    }
    
    // Add modal to body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
}

// Close View Result Modal
function closeViewResultModal() {
    const modal = document.getElementById('viewResultModal');
    if (modal) {
        modal.classList.remove('active');
        setTimeout(() => modal.remove(), 300);
    }
}

// Helper function to escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Helper function to capitalize first letter
function capitalizeFirst(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

// Calculate grade based on percentage
function calculateGrade(percentage) {
    const p = parseFloat(percentage);
    if (p >= 90) return 'A+';
    if (p >= 80) return 'A';
    if (p >= 70) return 'B+';
    if (p >= 60) return 'B';
    if (p >= 50) return 'C+';
    if (p >= 40) return 'C';
    if (p >= 30) return 'D';
    return 'F';
}

// Calculate overall grade
function calculateOverallGrade(percentage) {
    return calculateGrade(percentage);
}

// Get badge class for grade
function getGradeBadgeClass(grade) {
    switch(grade) {
        case 'A+':
        case 'A': return 'success';
        case 'B+':
        case 'B': return 'primary';
        case 'C+':
        case 'C': return 'secondary';
        case 'D': return 'warning';
        case 'F': return 'danger';
        default: return 'secondary';
    }
}

// Edit Result
async function editResult(id) {
    try {
        // Fetch result data
        const response = await fetch(`api/results.php?action=view&id=${id}`);
        const result = await response.json();
        
        if (result.success && result.data) {
            const data = result.data;
            
            // Populate form fields
            document.getElementById('student_id').value = data.student_id;
            document.getElementById('academic_year').value = data.academic_year;
            document.getElementById('term').value = data.term;
            document.getElementById('result_id').value = data.result_id;
            
            // Clear existing subject rows
            const subjectsList = document.getElementById('subjectsList');
            subjectsList.innerHTML = '';
            subjectCounter = 0;
            
            // Add subject rows with data
            if (data.subjects && data.subjects.length > 0) {
                data.subjects.forEach(subject => {
                    addSubjectRowWithData(subject);
                });
            } else {
                addSubjectRow();
            }
            
            // Scroll to form
            document.getElementById('addResultForm').scrollIntoView({ behavior: 'smooth' });
            
            // Change form to edit mode
            const form = document.getElementById('addResultForm');
            form.dataset.editId = id;
            form.querySelector('button[type="submit"]').innerHTML = '<i class="fas fa-save"></i> Update Result';
            
            // Show cancel button
            const cancelBtn = document.getElementById('cancelEditBtn');
            if (cancelBtn) cancelBtn.style.display = 'inline-block';
            
            showNotification('Result loaded for editing', 'success');
        } else {
            showNotification('Failed to load result data', 'error');
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
}

// Add subject row with existing data
function addSubjectRowWithData(subject) {
    const subjectsList = document.getElementById('subjectsList');
    const rowId = `subject_${subjectCounter++}`;
    
    const subjectRow = document.createElement('div');
    subjectRow.className = 'subject-row';
    subjectRow.id = rowId;
    subjectRow.innerHTML = `
        <div class="form-row">
            <div class="form-group">
                <label>Subject Name *</label>
                <select class="subject-select" onchange="fillSubjectCode(this, '${rowId}')" required>
                    <option value="">Select Subject</option>
                    ${commonSubjects.map(s => `<option value="${s.name}" data-code="${s.code}" ${s.name === subject.subject_name ? 'selected' : ''}>${s.name}</option>`).join('')}
                    <option value="custom" ${!commonSubjects.find(s => s.name === subject.subject_name) ? 'selected' : ''}>Custom Subject...</option>
                </select>
                <input type="text" class="subject-name-input" name="subjects[${rowId}][name]" placeholder="Enter subject name" value="${subject.subject_name}" style="display:${!commonSubjects.find(s => s.name === subject.subject_name) ? 'block' : 'none'};" required>
            </div>
            <div class="form-group">
                <label>Subject Code *</label>
                <input type="text" name="subjects[${rowId}][code]" class="subject-code" placeholder="e.g., MATH101" value="${subject.subject_code}" required>
            </div>
            <div class="form-group">
                <label>Max Marks *</label>
                <input type="number" name="subjects[${rowId}][max_marks]" value="${subject.max_marks}" min="1" required>
            </div>
            <div class="form-group">
                <label>Obtained Marks *</label>
                <input type="number" name="subjects[${rowId}][obtained_marks]" placeholder="0" value="${subject.obtained_marks}" min="0" required>
            </div>
            <div class="form-group">
                <label>Remarks</label>
                <input type="text" name="subjects[${rowId}][remarks]" placeholder="Enter remarks" value="${subject.remarks || ''}">
            </div>
            <div class="form-group" style="display: flex; align-items: flex-end;">
                <button type="button" class="btn-icon btn-delete" onclick="removeSubjectRow('${rowId}')" title="Remove Subject">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    subjectsList.appendChild(subjectRow);
}

// Delete Result
async function deleteResult(id) {
    if (!confirmDelete('Are you sure you want to delete this result? This will also delete all subject scores.')) {
        return;
    }
    
    try {
        const response = await fetch(`api/results.php?id=${id}`, {
            method: 'DELETE'
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Result deleted successfully!', 'success');
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showNotification(result.message || 'Failed to delete result', 'error');
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        console.error('Error:', error);
    }
}

// Search Results
function searchResults() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toUpperCase();
    const table = document.getElementById('resultsTableBody');
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 0; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        let found = false;
        
        for (let j = 0; j < cells.length; j++) {
            const cell = cells[j];
            if (cell) {
                const textValue = cell.textContent || cell.innerText;
                if (textValue.toUpperCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
        }
        
        rows[i].style.display = found ? '' : 'none';
    }
}
