<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Country Model School Student Portal - Check your academic results securely">
    <meta name="keywords" content="student results, academic portal, country model school">
    <meta name="author" content="Country Model School">
    <meta name="theme-color" content="#4f46e5">
    
    <title>Student Portal | Country Model School</title>
    
    <!-- Preconnect to external domains -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Professional Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Custom Professional CSS -->
    <style>
        :root {
            --primary-blue: #4f46e5;
            --secondary-blue: #6366f1;
            --light-blue: #8b5cf6;
            --dark-blue: #3730a3;
            --accent-blue: #5b21b6;
            --bg-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --border-radius: 12px;
            --border-radius-lg: 16px;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-weight: 400;
            line-height: 1.5;
            color: var(--gray-900);
            background: var(--bg-gradient);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .professional-bg {
            background: var(--bg-gradient);
            min-height: 100vh;
            position: relative;
        }

        .professional-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpolygon points='50 0 60 40 100 50 60 60 50 100 40 60 0 50 40 40'/%3E%3C/g%3E%3C/svg%3E") repeat;
            opacity: 0.5;
        }

        .professional-card {
            background: var(--white);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-xl);
            border: 1px solid var(--gray-200);
            position: relative;
            overflow: hidden;
        }

        .professional-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-blue), var(--secondary-blue), var(--light-blue));
        }

        .card-header-professional {
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
            padding: 2rem;
            text-align: center;
        }

        .card-header-professional h2 {
            color: var(--gray-800);
            font-weight: 700;
            font-size: 1.875rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .form-section {
            margin-bottom: 2.5rem;
        }

        .form-section-title {
            color: var(--gray-700);
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--gray-100);
        }

        .form-section-title i {
            color: var(--primary-blue);
            font-size: 1.125rem;
        }

        .form-group-professional {
            margin-bottom: 1.5rem;
        }

        .form-label-professional {
            display: block;
            color: var(--gray-700);
            font-weight: 600;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .form-label-professional i {
            color: var(--gray-500);
            margin-right: 0.5rem;
            width: 16px;
            text-align: center;
        }

        .form-control-professional {
            width: 100%;
            padding: 0.875rem 1rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: var(--gray-900);
            background-color: var(--white);
            border: 2px solid var(--gray-300);
            border-radius: var(--border-radius);
            transition: all 0.15s ease-in-out;
            box-shadow: var(--shadow-sm);
        }

        .form-control-professional:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            background-color: var(--white);
        }

        .form-select-professional {
            width: 100%;
            padding: 0.875rem 1rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: var(--gray-900);
            background-color: var(--white);
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.75rem center;
            background-repeat: no-repeat;
            background-size: 16px 12px;
            border: 2px solid var(--gray-300);
            border-radius: var(--border-radius);
            transition: all 0.15s ease-in-out;
            box-shadow: var(--shadow-sm);
            appearance: none;
        }

        .form-select-professional:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .form-row-professional {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-help-text {
            font-size: 0.75rem;
            color: var(--gray-500);
            margin-top: 0.25rem;
            font-weight: 400;
        }

        .btn-professional {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            line-height: 1.5;
            text-align: center;
            text-decoration: none;
            vertical-align: middle;
            cursor: pointer;
            user-select: none;
            border: 2px solid transparent;
            border-radius: var(--border-radius);
            transition: all 0.15s ease-in-out;
            box-shadow: var(--shadow);
        }

        .btn-primary-professional {
            color: var(--white);
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-color: var(--primary-blue);
        }

        .btn-primary-professional:hover {
            background: linear-gradient(135deg, var(--dark-blue), var(--primary-blue));
            border-color: var(--dark-blue);
            box-shadow: var(--shadow-lg);
            transform: translateY(-1px);
            color: var(--white);
        }

        .btn-secondary-professional {
            color: var(--gray-700);
            background-color: var(--white);
            border-color: var(--gray-300);
        }

        .btn-secondary-professional:hover {
            background-color: var(--gray-50);
            border-color: var(--gray-400);
            color: var(--gray-700);
        }

        .alert-professional {
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            border: 1px solid transparent;
            border-radius: var(--border-radius);
            background-color: var(--gray-50);
            border-left: 4px solid var(--primary-blue);
        }

        .alert-professional-info {
            color: var(--gray-700);
            background-color: #eff6ff;
            border-left-color: var(--primary-blue);
        }

        .alert-professional-danger {
            color: #991b1b;
            background-color: #fef2f2;
            border-left-color: #ef4444;
        }

        .alert-professional-success {
            color: #065f46;
            background-color: #ecfdf5;
            border-left-color: #10b981;
        }

        .navbar-professional {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--gray-200);
            padding: 1rem 0;
        }

        .navbar-brand-professional {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--gray-800);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-professional {
            text-align: center;
            padding: 2rem 0;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.875rem;
        }

        .footer-professional a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            margin: 0 1rem;
        }

        .footer-professional a:hover {
            color: var(--white);
            text-decoration: underline;
        }

        .btn-professional.loading {
            pointer-events: none;
            opacity: 0.7;
        }

        .btn-professional.loading::after {
            content: '';
            width: 16px;
            height: 16px;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-left: 0.5rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .form-control-professional.is-valid {
            border-color: #10b981;
        }

        .form-control-professional.is-invalid {
            border-color: #ef4444;
        }

        .error-message-professional {
            color: #ef4444;
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        @media (max-width: 768px) {
            .professional-card {
                margin: 1rem;
                border-radius: var(--border-radius);
            }
            
            .card-header-professional {
                padding: 1.5rem;
            }
            
            .card-header-professional h2 {
                font-size: 1.5rem;
            }
            
            .btn-professional {
                width: 100%;
                padding: 0.875rem 1.5rem;
            }
            
            .form-row-professional {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
        }

        @media print {
            .professional-bg {
                background: var(--white) !important;
            }
            
            .professional-card {
                box-shadow: none !important;
                border: 1px solid var(--gray-300) !important;
            }
            
            .btn-professional,
            .navbar-professional {
                display: none !important;
            }
        }
    </style>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎓</text></svg>">
</head>
<body class="professional-bg">
    <!-- Professional Navigation -->
    <nav class="navbar-professional">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center w-100">
                <a class="navbar-brand-professional" href="#">
                    <i class="fas fa-graduation-cap"></i>
                    Country Model School
                </a>
                <div class="d-flex align-items-center gap-3">
                    <a href="#" class="text-decoration-none text-muted">
                        <i class="fas fa-question-circle me-1"></i>Help
                    </a>
                    <a href="#" class="text-decoration-none text-muted">
                        <i class="fas fa-headset me-1"></i>Support
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-7 col-md-8">
                <!-- Professional Card -->
                <div class="professional-card">
                    <!-- Card Header -->
                    <div class="card-header-professional">
                        <h2>
                            <i class="fas fa-clipboard-check"></i>
                            RESULT CHECKING
                        </h2>
                        <p>Secure Academic Result Verification System</p>
                    </div>

                    <!-- Card Body -->
                    <div class="p-4 p-md-5">
                        <!-- Alert Container -->
                        <div id="alertContainer"></div>

                        <form id="resultForm" novalidate>
                            <!-- Student Information Section -->
                            <div class="form-section">
                                <div class="form-section-title">
                                    <i class="fas fa-user-graduate"></i>
                                    Student Information
                                </div>
                                
                                <div class="form-group-professional">
                                    <label class="form-label-professional" for="full_name">
                                        <i class="fas fa-user"></i>
                                        Full Name
                                    </label>
                                    <input type="text" 
                                           class="form-control-professional" 
                                           id="full_name" 
                                           name="full_name" 
                                           placeholder="Enter your full name"
                                           autocomplete="name"
                                           required>
                                    <div class="form-help-text">Enter your full name as registered in the system</div>
                                </div>

                                <div class="form-group-professional">
                                    <label class="form-label-professional" for="admission_number">
                                        <i class="fas fa-id-card"></i>
                                        Admission Number
                                    </label>
                                    <input type="text" 
                                           class="form-control-professional" 
                                           id="admission_number" 
                                           name="admission_number" 
                                           placeholder="Enter admission number"
                                           autocomplete="username"
                                           required>
                                    <div class="form-help-text">Your unique student admission number</div>
                                </div>
                            </div>

                            <!-- Academic Session Section -->
                            <div class="form-section">
                                <div class="form-section-title">
                                    <i class="fas fa-calendar-alt"></i>
                                    Academic Session
                                </div>
                                
                                <div class="form-row-professional">
                                    <div class="form-group-professional">
                                        <label class="form-label-professional" for="session">
                                            <i class="fas fa-calendar"></i>
                                            Session
                                        </label>
                                        <select class="form-select-professional" id="session" name="session" required>
                                            <option value="">-- Select Session --</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group-professional">
                                        <label class="form-label-professional" for="term">
                                            <i class="fas fa-calendar-check"></i>
                                            Term
                                        </label>
                                        <select class="form-select-professional" id="term" name="term" required>
                                            <option value="">-- Select Term --</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Result Access Section -->
                            <div class="form-section">
                                <div class="form-section-title">
                                    <i class="fas fa-key"></i>
                                    Result Access
                                </div>
                                
                                <div class="form-group-professional">
                                    <label class="form-label-professional" for="result_code">
                                        <i class="fas fa-barcode"></i>
                                        Result Code
                                    </label>
                                    <input type="text" 
                                           class="form-control-professional" 
                                           id="result_code" 
                                           name="result_code" 
                                           placeholder="Enter result code"
                                           autocomplete="off"
                                           required>
                                    <div class="form-help-text">The unique code provided for your result</div>
                                </div>
                            </div>

                            <!-- Security Notice -->
                            <div class="alert-professional alert-professional-info">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-shield-alt me-3 mt-1"></i>
                                    <div>
                                        <strong>Security Notice</strong><br>
                                        <small>All information is encrypted and verified against our secure database. Your privacy and data security are our top priorities.</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid mb-4">
                                <button type="submit" class="btn-professional btn-primary-professional">
                                    <i class="fas fa-search"></i>
                                    Verify & Check Result
                                </button>
                            </div>

                            <!-- Quick Actions -->
                            <div class="row g-3">
                                <div class="col-6">
                                    <button type="button" class="btn-professional btn-secondary-professional w-100" onclick="clearForm()">
                                        <i class="fas fa-eraser"></i>
                                        Clear Form
                                    </button>
                                </div>
                                <div class="col-6">
                                    <button type="button" class="btn-professional btn-secondary-professional w-100" data-bs-toggle="modal" data-bs-target="#helpModal">
                                        <i class="fas fa-question-circle"></i>
                                        Help
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Professional Footer -->
    <div class="footer-professional">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-md-start text-center">
                    <p class="mb-2">
                        <i class="fas fa-lock me-2"></i>
                        Secured with 256-bit SSL encryption
                    </p>
                </div>
                <div class="col-md-6 text-md-end text-center">
                    <a href="#" class="me-3">Privacy Policy</a>
                    <a href="#" class="me-3">Terms of Service</a>
                    <a href="#">Support</a>
                </div>
            </div>
            <div class="text-center mt-3 pt-3 border-top border-light border-opacity-25">
                <small>&copy; 2024 Country Model School. All rights reserved.</small>
            </div>
        </div>
    </div>

    <!-- Help Modal -->
    <div class="modal fade" id="helpModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-question-circle me-2"></i>How to Check Your Result
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-primary">
                                        <i class="fas fa-info-circle me-2"></i>Required Information
                                    </h6>
                                    <ul class="list-unstyled mb-0">
                                        <li><i class="fas fa-check text-success me-2"></i>Full Name (as registered)</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Admission Number</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Academic Session</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Term</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Result Code</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-primary">
                                        <i class="fas fa-lightbulb me-2"></i>Tips
                                    </h6>
                                    <ul class="list-unstyled mb-0">
                                        <li><i class="fas fa-arrow-right text-muted me-2"></i>Double-check spelling</li>
                                        <li><i class="fas fa-arrow-right text-muted me-2"></i>Use exact format shown</li>
                                        <li><i class="fas fa-arrow-right text-muted me-2"></i>Contact admin if issues</li>
                                        <li><i class="fas fa-arrow-right text-muted me-2"></i>Results are downloadable</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="student_portal.js"></script>
</body>
</html>