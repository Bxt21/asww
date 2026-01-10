<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Repair Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
            <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .login-card:hover {
            transform: translateY(-5px);
        }
        .btn-login {
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
        }
            </style>
    </head>
<body>
    <div class="hero-section">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-8 text-center text-white mb-5">
                    <h1 class="display-4 fw-bold mb-4">
                        <i class="bi bi-tools"></i> Repair Management System
                    </h1>
                    <p class="lead mb-5">
                        Streamline your repair requests and track their status efficiently. 
                        Submit complaints, track diagnosis, and manage repairs all in one place.
                    </p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-5 mb-4">
                    <div class="card login-card">
                        <div class="card-body text-center p-5">
                            <div class="mb-4">
                                <i class="bi bi-person-circle" style="font-size: 4rem; color: #667eea;"></i>
                            </div>
                            <h3 class="card-title mb-3">User Login</h3>
                            <p class="card-text text-muted mb-4">
                                Access your repair requests, submit new complaints, and track the status of your items.
                            </p>
                            <a href="{{ route('login') }}" class="btn btn-primary btn-login w-100">
                                <i class="bi bi-box-arrow-in-right"></i> User Login
                            </a>
                            <div class="mt-3">
                                <small class="text-muted">Don't have an account? 
                                    <a href="{{ route('register') }}" class="text-decoration-none">Register here</a>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-5 mb-4">
                    <div class="card login-card">
                        <div class="card-body text-center p-5">
                            <div class="mb-4">
                                <i class="bi bi-shield-check" style="font-size: 4rem; color: #764ba2;"></i>
                            </div>
                            <h3 class="card-title mb-3">Admin Login</h3>
                            <p class="card-text text-muted mb-4">
                                Manage all repair requests, write diagnoses, update status, and provide recommendations.
                            </p>
                            <a href="{{ route('login') }}" class="btn btn-dark btn-login w-100">
                                <i class="bi bi-shield-lock"></i> Admin Login
                            </a>
                            <div class="mt-3">
                                <small class="text-muted">Admin access requires proper credentials</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center mt-4">
                <div class="col-md-10">
                    <div class="card bg-white bg-opacity-10 text-white">
                        <div class="card-body">
                            <h5 class="card-title mb-3"><i class="bi bi-info-circle"></i> System Features</h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <h6><i class="bi bi-clipboard-check"></i> For Users</h6>
                                    <ul class="list-unstyled small">
                                        <li>✓ Submit repair complaints</li>
                                        <li>✓ Upload item photos</li>
                                        <li>✓ Track diagnosis status</li>
                                        <li>✓ View recommendations</li>
                                    </ul>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <h6><i class="bi bi-gear"></i> For Admins</h6>
                                    <ul class="list-unstyled small">
                                        <li>✓ View all repair requests</li>
                                        <li>✓ Write diagnosis</li>
                                        <li>✓ Update repair status</li>
                                        <li>✓ Provide recommendations</li>
                                    </ul>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <h6><i class="bi bi-clock-history"></i> Status Tracking</h6>
                                    <ul class="list-unstyled small">
                                        <li>✓ Pending</li>
                                        <li>✓ In Progress</li>
                                        <li>✓ Completed</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
