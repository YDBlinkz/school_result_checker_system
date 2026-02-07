<?php
session_start();

if (!isset($_SESSION['result_data'])) {
    header("Location: index.php");
    exit();
}

$student = $_SESSION['result_data']['student'];
$subjects = $_SESSION['result_data']['subjects'];
$metadata = $_SESSION['result_data']['metadata'] ?? [];

// Calculate total and average
$total_marks = 0;
$total_subjects = count($subjects);
foreach ($subjects as $subject) {
    $total_marks += $subject['score'];
}
$average = $total_subjects > 0 ? round($total_marks / $total_subjects, 2) : 0;

// Determine grade - matching the current system
function getGrade($average) {
    if ($average >= 80) return ['A+', 'Excellent', 'success'];
    if ($average >= 70) return ['A', 'Very Good', 'success'];
    if ($average >= 60) return ['B+', 'Good', 'info'];
    if ($average >= 50) return ['B', 'Fair', 'info'];
    if ($average >= 40) return ['C', 'Pass', 'warning'];
    if ($average >= 30) return ['D', 'Weak', 'warning'];
    return ['F', 'Fail', 'danger'];
}

$grade_info = getGrade($average);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Result - <?php echo htmlspecialchars($student['full_name']); ?></title>
    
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
        
        .grade-display {
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            backdrop-filter: blur(10px);
        }
        
        .grade-letter {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }
        
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: none;
            transition: transform 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            border: none;
            padding: 1rem;
        }
        
        .table td {
            padding: 1rem;
            vertical-align: middle;
        }
        
        .subject-table {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .btn-modern {
            border-radius: 12px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .result-card { box-shadow: none !important; }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="container-fluid py-4 no-print">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="text-white mb-3">
                    <i class="fas fa-certificate me-2"></i>Academic Result Portal
                </h1>
                <div class="btn-group" role="group">
                    <button onclick="window.print()" class="btn btn-light btn-lg btn-modern">
                        <i class="fas fa-print me-2"></i>Print Result
                    </button>
                    <button onclick="downloadPDF()" class="btn btn-success btn-lg btn-modern">
                        <i class="fas fa-download me-2"></i>Download PDF
                    </button>
                    <a href="index.php" class="btn btn-outline-light btn-lg btn-modern">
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
                            <i class="fas fa-university me-2"></i>ACADEMIC EXCELLENCE SCHOOL
                        </h2>
                        <p class="mb-0 opacity-75">Official Academic Result Report</p>
                    </div>

                    <div class="p-5">
                        <!-- Student Information & Grade -->
                        <div class="row mb-5">
                            <div class="col-lg-8">
                                <h4 class="text-primary mb-4">
                                    <i class="fas fa-user-graduate me-2"></i>Student Information
                                </h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td class="fw-bold text-muted">Full Name:</td>
                                                <td class="fw-semibold"><?php echo htmlspecialchars($student['full_name']); ?></td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold text-muted">Admission Number:</td>
                                                <td class="fw-semibold"><?php echo htmlspecialchars($student['admission_number']); ?></td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold text-muted">Class:</td>
                                                <td class="fw-semibold"><?php echo htmlspecialchars($student['class'] ?? 'Grade 10'); ?></td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold text-muted">Section:</td>
                                                <td class="fw-semibold"><?php echo htmlspecialchars($student['section']); ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td class="fw-bold text-muted">Academic Term:</td>
                                                <td class="fw-semibold">Term <?php echo htmlspecialchars($student['term']); ?></td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold text-muted">Academic Year:</td>
                                                <td class="fw-semibold"><?php echo htmlspecialchars($metadata['academic_year'] ?? '2023-2024'); ?></td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold text-muted">Result Date:</td>
                                                <td class="fw-semibold"><?php echo date('F d, Y', strtotime($metadata['result_date'] ?? 'now')); ?></td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold text-muted">Status:</td>
                                                <td>
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check-circle me-1"></i>Published
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="grade-display">
                                    <div class="grade-letter"><?php echo $grade_info[0]; ?></div>
                                    <h4 class="mb-2"><?php echo $grade_info[1]; ?></h4>
                                    <div class="h2 mb-2"><?php echo $average; ?>%</div>
                                    <div class="small opacity-75">Overall Performance</div>
                                </div>
                            </div>
                        </div>

                        <!-- Statistics Cards -->
                        <div class="row mb-5">
                            <div class="col-md-3 mb-3">
                                <div class="stats-card">
                                    <div class="h3 text-primary mb-2"><?php echo $total_marks; ?></div>
                                    <div class="text-muted">Total Marks</div>
                                    <div class="small text-muted">out of <?php echo $metadata['max_possible'] ?? array_sum(array_column($subjects, 'max_marks')); ?></div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="stats-card">
                                    <div class="h3 text-success mb-2"><?php echo count(array_filter($subjects, function($s) { return ($s['score'] / $s['max_marks']) * 100 >= 40; })); ?></div>
                                    <div class="text-muted">Subjects Passed</div>
                                    <div class="small text-muted">out of <?php echo $total_subjects; ?></div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="stats-card">
                                    <div class="h3 text-info mb-2"><?php echo $average; ?>%</div>
                                    <div class="text-muted">Average Score</div>
                                    <div class="small text-muted">overall performance</div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="stats-card">
                                    <div class="h3 text-warning mb-2"><?php echo count(array_filter($subjects, function($s) { return ($s['score'] / $s['max_marks']) * 100 >= 80; })); ?></div>
                                    <div class="text-muted">Distinctions</div>
                                    <div class="small text-muted">80% and above</div>
                                </div>
                            </div>
                        </div>

                        <!-- Subject Results Table -->
                        <div class="mb-5">
                            <h4 class="text-primary mb-4">
                                <i class="fas fa-book me-2"></i>Subject-wise Results
                            </h4>
                            <div class="subject-table">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th>S.No</th>
                                                <th>Subject</th>
                                                <th class="text-center">Max Marks</th>
                                                <th class="text-center">Obtained</th>
                                                <th class="text-center">Percentage</th>
                                                <th class="text-center">Grade</th>
                                                <th>Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($subjects as $index => $subject): 
                                                $percentage = ($subject['score'] / $subject['max_marks']) * 100;
                                                $subjectGrade = getGrade($percentage);
                                            ?>
                                            <tr>
                                                <td class="fw-bold"><?php echo $index + 1; ?></td>
                                                <td>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($subject['subject_name']); ?></div>
                                                    <?php if (isset($subject['subject_code'])): ?>
                                                        <small class="text-muted"><?php echo htmlspecialchars($subject['subject_code']); ?></small>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center fw-semibold"><?php echo $subject['max_marks']; ?></td>
                                                <td class="text-center fw-bold"><?php echo $subject['score']; ?></td>
                                                <td class="text-center">
                                                    <div class="fw-bold"><?php echo round($percentage, 1); ?>%</div>
                                                    <div class="progress mt-1" style="height: 4px;">
                                                        <div class="progress-bar bg-primary" style="width: <?php echo min($percentage, 100); ?>%"></div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-<?php echo $subjectGrade[2]; ?>">
                                                        <?php echo $subjectGrade[0]; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="text-<?php echo $subjectGrade[2]; ?> fw-semibold">
                                                        <?php echo $subjectGrade[1]; ?>
                                                    </span>
                                                    <?php if (isset($subject['teacher_name'])): ?>
                                                        <br><small class="text-muted">by <?php echo htmlspecialchars($subject['teacher_name']); ?></small>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="text-center mt-5 pt-4 border-top">
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="text-muted mb-1">
                                        <i class="fas fa-calendar me-2"></i>
                                        Generated on: <?php echo date('F d, Y \a\t g:i A'); ?>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p class="text-muted mb-1">
                                        <i class="fas fa-shield-alt me-2"></i>
                                        This is a computer-generated result sheet
                                    </p>
                                </div>
                            </div>
                            <div class="mt-3">
                                <small class="text-muted">
                                    Academic Excellence Portal | Secure • Reliable • Accurate
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    
    <script>
        // PDF Download
        function downloadPDF() {
            const { jsPDF } = window.jspdf;
            const element = document.querySelector('.result-card');
            
            html2canvas(element, {
                scale: 2,
                useCORS: true,
                allowTaint: true,
                backgroundColor: '#ffffff'
            }).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const pdf = new jsPDF('p', 'mm', 'a4');
                const imgWidth = 210;
                const pageHeight = 295;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;
                let heightLeft = imgHeight;
                let position = 0;

                pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
                heightLeft -= pageHeight;

                while (heightLeft >= 0) {
                    position = heightLeft - imgHeight;
                    pdf.addPage();
                    pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
                    heightLeft -= pageHeight;
                }

                pdf.save('<?php echo htmlspecialchars($student['full_name']); ?>_Academic_Result.pdf');
            });
        }
    </script>
</body>
</html>

<?php
// Clear session data after displaying
unset($_SESSION['result_data']);
?>