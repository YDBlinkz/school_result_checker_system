<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Result | Country Model School</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Professional Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .result-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: none;
            overflow: hidden;
        }
        
        .result-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .student-info-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: none;
            margin-bottom: 2rem;
        }
        
        .result-file-card {
            background: linear-gradient(135deg, #f8f9ff 0%, #e8f2ff 100%);
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            border: 2px dashed #667eea;
            margin-bottom: 2rem;
        }
        
        .file-icon {
            font-size: 4rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
        
        .btn-modern {
            border-radius: 12px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            text-decoration: none;
        }
        
        .btn-primary-modern {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        
        .btn-success-modern {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }
        
        .btn-secondary-modern {
            background: #6c757d;
            color: white;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border: none;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #6b7280;
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .access-info {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 1rem;
            margin-top: 1rem;
            backdrop-filter: blur(10px);
        }
        
        .no-result-message {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
        }
        
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .result-card { box-shadow: none !important; }
        }
        
        @media (max-width: 768px) {
            .result-card {
                margin: 1rem;
            }
            
            .result-header {
                padding: 1.5rem;
            }
            
            .student-info-card {
                padding: 1.5rem;
            }
            
            .result-file-card {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="container-fluid py-4 no-print">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="text-white mb-3">
                    <i class="fas fa-certificate me-2"></i>Country Model School Student Portal
                </h1>
                <div class="btn-group" role="group">
                    <button onclick="window.print()" class="btn btn-light btn-lg btn-modern">
                        <i class="fas fa-print me-2"></i>Print Page
                    </button>
                    <a href="student_portal.php" class="btn btn-outline-light btn-lg btn-modern">
                        <i class="fas fa-arrow-left me-2"></i>Check Another Result
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="result-card">
                    <!-- School Header -->
                    <div class="result-header">
                        <h2 class="mb-2">
                            <i class="fas fa-university me-2"></i>COUNTRY MODEL SCHOOL
                        </h2>
                        <p class="mb-0 opacity-75">Official Academic Result Portal</p>
                    </div>

                    <div class="p-4 p-md-5" id="resultContent">
                        <!-- Content will be loaded here by JavaScript -->
                        <div class="text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-3 text-muted">Loading your result...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Professional Footer -->
    <div class="text-center py-4 no-print">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-md-start text-center">
                    <p class="text-white-50 mb-2">
                        <i class="fas fa-lock me-2"></i>
                        Secured with 256-bit SSL encryption
                    </p>
                </div>
                <div class="col-md-6 text-md-end text-center">
                    <a href="#" class="text-white-50 text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-white-50 text-decoration-none me-3">Terms of Service</a>
                    <a href="#" class="text-white-50 text-decoration-none">Support</a>
                </div>
            </div>
            <div class="text-center mt-3 pt-3 border-top border-light border-opacity-25">
                <small class="text-white-50">&copy; 2024 Country Model School. All rights reserved.</small>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        class StudentResultDisplay {
            constructor() {
                this.resultData = null;
                this.init();
            }

            init() {
                this.loadResultData();
            }

            loadResultData() {
                // Get result data from sessionStorage
                const storedData = sessionStorage.getItem('studentResultData');
                
                if (!storedData) {
                    this.showNoResultMessage();
                    return;
                }

                try {
                    this.resultData = JSON.parse(storedData);
                    this.displayResult();
                } catch (error) {
                    console.error('Error parsing result data:', error);
                    this.showErrorMessage();
                }
            }

            displayResult() {
                const { student, result, subjects, summary, session, term } = this.resultData;
                
                const content = `
                    <!-- Student Information -->
                    <div class="student-info-card">
                        <h4 class="text-primary mb-4">
                            <i class="fas fa-user-graduate me-2"></i>Student Information
                        </h4>
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold text-muted">Full Name:</td>
                                        <td class="fw-semibold">${this.escapeHtml(student.full_name)}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">Admission Number:</td>
                                        <td class="fw-semibold">${this.escapeHtml(student.admission_number)}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">Class:</td>
                                        <td class="fw-semibold">${this.escapeHtml(student.class || 'N/A')}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold text-muted">Academic Session:</td>
                                        <td class="fw-semibold">${this.escapeHtml(session)}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">Term:</td>
                                        <td class="fw-semibold">${this.escapeHtml(term)}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">Result Date:</td>
                                        <td class="fw-semibold">${this.formatDate(result.created_at)}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Result File -->
                    <div class="result-file-card">
                        <div class="file-icon">
                            <i class="${this.getFileIcon(result.file_type)}"></i>
                        </div>
                        <h4 class="mb-3">Your Academic Result</h4>
                        <p class="text-muted mb-4">
                            <strong>File:</strong> Academic Result<br>
                            <strong>Result Code:</strong> ${this.escapeHtml(result.result_id)}
                        </p>
                        
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            <button class="btn btn-primary-modern btn-lg" onclick="window.print()">
                                <i class="fas fa-print me-2"></i>Print Result
                            </button>
                            <button class="btn btn-success-modern btn-lg" onclick="studentResultDisplay.downloadResult()">
                                <i class="fas fa-download me-2"></i>Download PDF
                            </button>
                        </div>

                        <div class="access-info">
                            <small class="text-white-75">
                                <i class="fas fa-info-circle me-1"></i>
                                Generated on ${this.formatDate(result.created_at)}.
                            </small>
                        </div>
                    </div>

                    <!-- Subject Scores -->
                    <div class="student-info-card">
                        <h4 class="text-primary mb-4">
                            <i class="fas fa-chart-bar me-2"></i>Subject Scores
                        </h4>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Subject</th>
                                        <th>Max Marks</th>
                                        <th>Obtained</th>
                                        <th>Grade</th>
                                        <th>Percentage</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${subjects.map(subject => {
                                        const percentage = subject.max_marks > 0 ? Math.round((subject.obtained_marks / subject.max_marks) * 100) : 0;
                                        const grade = this.calculateGrade(percentage);
                                        return `
                                        <tr>
                                            <td class="fw-semibold">${this.escapeHtml(subject.subject_name)}</td>
                                            <td>${subject.max_marks}</td>
                                            <td class="fw-bold text-primary">${subject.obtained_marks}</td>
                                            <td><span class="badge bg-${this.getGradeBadgeColor(grade)}">${grade}</span></td>
                                            <td>${percentage}%</td>
                                            <td>${this.escapeHtml(subject.remarks || 'Good')}</td>
                                        </tr>`;
                                    }).join('')}
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Summary -->
                    <div class="student-info-card">
                        <h4 class="text-primary mb-4">
                            <i class="fas fa-trophy me-2"></i>Result Summary
                        </h4>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="text-center p-3 bg-light rounded">
                                    <h5 class="text-primary mb-1">${summary.total_obtained}</h5>
                                    <small class="text-muted">Total Marks</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center p-3 bg-light rounded">
                                    <h5 class="text-success mb-1">${summary.percentage}%</h5>
                                    <small class="text-muted">Percentage</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center p-3 bg-light rounded">
                                    <h5 class="text-info mb-1">${this.calculateGPA(subjects)}</h5>
                                    <small class="text-muted">GPA</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center p-3 bg-light rounded">
                                    <h5 class="text-warning mb-1">${summary.grade}</h5>
                                    <small class="text-muted">Overall Grade</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-value">
                                <i class="fas fa-file-alt text-primary"></i>
                            </div>
                            <div class="stat-label">Result Available</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value">${summary.subject_count}</div>
                            <div class="stat-label">Subjects</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value">
                                <i class="fas fa-shield-check text-success"></i>
                            </div>
                            <div class="stat-label">Verified Result</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value">
                                <i class="fas fa-lock text-warning"></i>
                            </div>
                            <div class="stat-label">Secure Access</div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="text-center mt-4 pt-4 border-top">
                        <p class="text-muted mb-1">
                            <i class="fas fa-calendar me-2"></i>
                            Generated on: ${this.formatDate(new Date())}
                        </p>
                        <p class="text-muted mb-0">
                            <i class="fas fa-shield-alt me-2"></i>
                            This is an official computer-generated result from Country Model School
                        </p>
                    </div>
                `;

                document.getElementById('resultContent').innerHTML = content;
                
                // Update page title
                document.title = `Academic Result - ${student.name} | Country Model School`;
            }

            showNoResultMessage() {
                const content = `
                    <div class="no-result-message">
                        <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                        <h4>No Result Data Found</h4>
                        <p class="mb-4">We couldn't find your result data. This might happen if:</p>
                        <ul class="list-unstyled text-start" style="max-width: 400px; margin: 0 auto;">
                            <li><i class="fas fa-circle fa-xs me-2"></i>You accessed this page directly</li>
                            <li><i class="fas fa-circle fa-xs me-2"></i>Your session has expired</li>
                            <li><i class="fas fa-circle fa-xs me-2"></i>The result data was cleared</li>
                        </ul>
                        <div class="mt-4">
                            <a href="student_portal.php" class="btn btn-primary-modern btn-lg">
                                <i class="fas fa-search me-2"></i>Check Your Result
                            </a>
                        </div>
                    </div>
                `;

                document.getElementById('resultContent').innerHTML = content;
            }

            showErrorMessage() {
                const content = `
                    <div class="no-result-message">
                        <i class="fas fa-exclamation-circle fa-3x text-danger mb-3"></i>
                        <h4>Error Loading Result</h4>
                        <p class="mb-4">There was an error loading your result data. Please try again.</p>
                        <div class="mt-4">
                            <a href="student_portal.php" class="btn btn-primary-modern btn-lg">
                                <i class="fas fa-redo me-2"></i>Try Again
                            </a>
                        </div>
                    </div>
                `;

                document.getElementById('resultContent').innerHTML = content;
            }

            getFileIcon(fileType) {
                const icons = {
                    'pdf': 'fas fa-file-pdf text-danger',
                    'doc': 'fas fa-file-word text-primary',
                    'docx': 'fas fa-file-word text-primary',
                    'xls': 'fas fa-file-excel text-success',
                    'xlsx': 'fas fa-file-excel text-success',
                    'default': 'fas fa-file-alt text-secondary'
                };

                return icons[fileType?.toLowerCase()] || icons.default;
            }

            formatDate(dateString) {
                try {
                    const date = new Date(dateString);
                    return date.toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                } catch (error) {
                    return 'N/A';
                }
            }

            escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }

            getGradeBadgeColor(grade) {
                switch(grade) {
                    case 'A+':
                    case 'A': return 'success';
                    case 'B+':
                    case 'B': return 'primary';
                    case 'C+':
                    case 'C': return 'info';
                    case 'D': return 'warning';
                    case 'F': return 'danger';
                    default: return 'secondary';
                }
            }

            calculateGrade(percentage) {
                if (percentage >= 90) return 'A+';
                if (percentage >= 80) return 'A';
                if (percentage >= 70) return 'B+';
                if (percentage >= 60) return 'B';
                if (percentage >= 50) return 'C+';
                if (percentage >= 40) return 'C';
                if (percentage >= 30) return 'D';
                return 'F';
            }

            calculateGPA(subjects) {
                if (!subjects || subjects.length === 0) return 0;
                
                let totalPoints = 0;
                subjects.forEach(subject => {
                    const percentage = subject.max_marks > 0 ? (subject.obtained_marks / subject.max_marks) * 100 : 0;
                    let points = 0;
                    
                    if (percentage >= 90) points = 4.0;
                    else if (percentage >= 80) points = 3.7;
                    else if (percentage >= 70) points = 3.3;
                    else if (percentage >= 60) points = 3.0;
                    else if (percentage >= 50) points = 2.7;
                    else if (percentage >= 40) points = 2.3;
                    else if (percentage >= 30) points = 2.0;
                    else points = 0.0;
                    
                    totalPoints += points;
                });
                
                return (totalPoints / subjects.length).toFixed(2);
            }

            downloadResult() {
                // Create a printable version and trigger download
                const printWindow = window.open('', '_blank');
                const printContent = this.generatePrintableResult();
                
                printWindow.document.write(printContent);
                printWindow.document.close();
                
                // Wait for content to load then print
                printWindow.onload = function() {
                    printWindow.print();
                    // Close the window after printing
                    setTimeout(() => {
                        printWindow.close();
                    }, 1000);
                };
            }

            generatePrintableResult() {
                const { student, result, subjects, summary, session, term } = this.resultData;
                
                return `
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Academic Result - ${student.full_name}</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
                        .info-table { width: 100%; margin-bottom: 20px; }
                        .info-table td { padding: 8px; border: 1px solid #ddd; }
                        .subjects-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                        .subjects-table th, .subjects-table td { padding: 10px; border: 1px solid #333; text-align: center; }
                        .subjects-table th { background-color: #f5f5f5; }
                        .summary { display: flex; justify-content: space-around; margin-top: 20px; }
                        .summary-item { text-align: center; }
                        @media print { body { margin: 0; } }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h1>COUNTRY MODEL SCHOOL</h1>
                        <h2>Official Academic Result</h2>
                    </div>
                    
                    <table class="info-table">
                        <tr>
                            <td><strong>Full Name:</strong></td>
                            <td>${this.escapeHtml(student.full_name)}</td>
                            <td><strong>Admission Number:</strong></td>
                            <td>${this.escapeHtml(student.admission_number)}</td>
                        </tr>
                        <tr>
                            <td><strong>Class:</strong></td>
                            <td>${this.escapeHtml(student.class || 'N/A')}</td>
                            <td><strong>Section:</strong></td>
                            <td>${this.escapeHtml(student.section || 'N/A')}</td>
                        </tr>
                        <tr>
                            <td><strong>Academic Session:</strong></td>
                            <td>${this.escapeHtml(session)}</td>
                            <td><strong>Term:</strong></td>
                            <td>${this.escapeHtml(term)}</td>
                        </tr>
                    </table>
                    
                    <table class="subjects-table">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Max Marks</th>
                                <th>Obtained</th>
                                <th>Percentage</th>
                                <th>Grade</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${subjects.map(subject => {
                                const percentage = subject.max_marks > 0 ? Math.round((subject.obtained_marks / subject.max_marks) * 100) : 0;
                                const grade = this.calculateGrade(percentage);
                                return `
                                <tr>
                                    <td>${this.escapeHtml(subject.subject_name)}</td>
                                    <td>${subject.max_marks}</td>
                                    <td>${subject.obtained_marks}</td>
                                    <td>${percentage}%</td>
                                    <td>${grade}</td>
                                    <td>${this.escapeHtml(subject.remarks || 'Good')}</td>
                                </tr>`;
                            }).join('')}
                        </tbody>
                    </table>
                    
                    <div class="summary">
                        <div class="summary-item">
                            <h3>${summary.total_obtained}</h3>
                            <p>Total Marks</p>
                        </div>
                        <div class="summary-item">
                            <h3>${summary.percentage}%</h3>
                            <p>Percentage</p>
                        </div>
                        <div class="summary-item">
                            <h3>${this.calculateGPA(subjects)}</h3>
                            <p>GPA</p>
                        </div>
                        <div class="summary-item">
                            <h3>${summary.grade}</h3>
                            <p>Overall Grade</p>
                        </div>
                    </div>
                    
                    <div style="margin-top: 40px; text-align: center; font-size: 12px;">
                        <p>Generated on: ${this.formatDate(new Date())}</p>
                        <p>This is an official computer-generated result from Country Model School</p>
                    </div>
                </body>
                </html>
                `;
            }

            logDownload() {
                // Log download action (could be sent to backend)
                console.log('Result downloaded:', this.resultData?.result?.result_id);
            }
        }

        // Initialize when DOM is loaded
        let studentResultDisplay;
        document.addEventListener('DOMContentLoaded', () => {
            studentResultDisplay = new StudentResultDisplay();
        });
    </script>
</body>
</html>