<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Bayes Vai School Management System') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        
        <style>
            body {
                margin: 0;
                padding: 0;
                font-family: 'Figtree', sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                position: relative;
                overflow-x: hidden;
            }
            
            body::before {
                content: '';
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800"><defs><pattern id="school-pattern" x="0" y="0" width="300" height="300" patternUnits="userSpaceOnUse"><g fill="rgba(255,255,255,0.08)"><path d="M150 50 L250 100 L150 150 L50 100 Z"/><circle cx="150" cy="100" r="20"/><path d="M50 200 L150 250 L250 200 L150 150 Z"/><path d="M250 200 L350 250 L450 200 L350 150 Z"/><path d="M50 350 L150 400 L250 350 L150 300 Z"/><path d="M250 350 L350 400 L450 350 L350 300 Z"/></g><g stroke="rgba(255,255,255,0.05)" stroke-width="1" fill="none"><rect x="0" y="0" width="300" height="300"/><line x1="150" y1="0" x2="150" y2="300"/><line x1="0" y1="150" x2="300" y2="150"/></g></pattern></defs><rect width="100%" height="100%" fill="url(%23school-pattern)"/></svg>');
                background-size: cover;
                background-position: center;
                opacity: 0.4;
                z-index: -1;
            }
            
            .login-container {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }
            
            .login-card {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                border-radius: 20px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
                padding: 40px;
                width: 100%;
                max-width: 450px;
                border: 1px solid rgba(255, 255, 255, 0.2);
                position: relative;
                overflow: hidden;
                animation: slideInUp 0.8s ease-out;
            }
            
            @keyframes slideInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .login-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #f5576c);
                border-radius: 20px 20px 0 0;
            }
            
            .school-logo {
                text-align: center;
                margin-bottom: 30px;
            }
            
            .school-logo i {
                font-size: 4rem;
                background: linear-gradient(135deg, #667eea, #764ba2);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                margin-bottom: 15px;
                filter: drop-shadow(0 0 20px rgba(102, 126, 234, 0.3));
                animation: pulse 2s ease-in-out infinite;
            }
            
            @keyframes pulse {
                0%, 100% {
                    transform: scale(1);
                }
                50% {
                    transform: scale(1.05);
                }
            }
            
            .school-title {
                font-size: 1.8rem;
                font-weight: 700;
                color: #333;
                margin-bottom: 5px;
                text-align: center;
            }
            
            .school-subtitle {
                color: #666;
                text-align: center;
                font-size: 0.9rem;
                margin-bottom: 30px;
            }
            
            .form-group {
                margin-bottom: 20px;
            }
            
            .form-label {
                font-weight: 600;
                color: #333;
                margin-bottom: 8px;
                display: block;
            }
            
            .form-control {
                border: 2px solid #e1e5e9;
                border-radius: 10px;
                padding: 12px 15px;
                font-size: 1rem;
                transition: all 0.3s ease;
                background: rgba(255, 255, 255, 0.9);
            }
            
            .form-control:focus {
                border-color: #667eea;
                box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
                outline: none;
            }
            
            .btn-login {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border: none;
                border-radius: 10px;
                padding: 12px 30px;
                font-size: 1rem;
                font-weight: 600;
                color: white;
                width: 100%;
                transition: all 0.3s ease;
                margin-top: 10px;
            }
            
            .btn-login:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
                color: white;
            }
            
            .form-check {
                margin: 20px 0;
            }
            
            .form-check-input:checked {
                background-color: #667eea;
                border-color: #667eea;
            }
            
            .forgot-password {
                color: #667eea;
                text-decoration: none;
                font-size: 0.9rem;
                transition: color 0.3s ease;
            }
            
            .forgot-password:hover {
                color: #764ba2;
                text-decoration: underline;
            }
            
            .signup-link {
                color: #667eea;
                text-decoration: none;
                font-size: 0.9rem;
                font-weight: 600;
                transition: color 0.3s ease;
                padding: 8px 16px;
                border: 2px solid #667eea;
                border-radius: 8px;
                background: rgba(102, 126, 234, 0.1);
            }
            
            .signup-link:hover {
                color: white;
                background: #667eea;
                text-decoration: none;
                transform: translateY(-1px);
                box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
            }
            
            .floating-shapes {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                overflow: hidden;
                z-index: -1;
            }
            
            .shape {
                position: absolute;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 50%;
                animation: float 6s ease-in-out infinite;
            }
            
            .shape:nth-child(1) {
                width: 80px;
                height: 80px;
                top: 20%;
                left: 10%;
                animation-delay: 0s;
            }
            
            .shape:nth-child(2) {
                width: 120px;
                height: 120px;
                top: 60%;
                right: 10%;
                animation-delay: 2s;
            }
            
            .shape:nth-child(3) {
                width: 60px;
                height: 60px;
                bottom: 20%;
                left: 20%;
                animation-delay: 4s;
            }
            
            @keyframes float {
                0%, 100% {
                    transform: translateY(0px) rotate(0deg);
                }
                50% {
                    transform: translateY(-20px) rotate(180deg);
                }
            }
            
            .error-message {
                color: #dc3545;
                font-size: 0.875rem;
                margin-top: 5px;
            }
            
            .success-message {
                color: #198754;
                font-size: 0.875rem;
                margin-top: 5px;
            }
            
            @media (max-width: 768px) {
                .login-card {
                    margin: 20px;
                    padding: 30px 20px;
                }
                
                .school-title {
                    font-size: 1.5rem;
                }
            }
        </style>
    </head>
    <body>
        <!-- Floating Background Shapes -->
        <div class="floating-shapes">
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="floating-icon" style="position: absolute; top: 15%; right: 15%; font-size: 2rem; color: rgba(255,255,255,0.1); animation: float 8s ease-in-out infinite; animation-delay: 1s;">
                <i class="fas fa-book"></i>
            </div>
            <div class="floating-icon" style="position: absolute; top: 75%; left: 5%; font-size: 1.5rem; color: rgba(255,255,255,0.1); animation: float 7s ease-in-out infinite; animation-delay: 3s;">
                <i class="fas fa-pencil-alt"></i>
            </div>
            <div class="floating-icon" style="position: absolute; top: 25%; left: 80%; font-size: 1.8rem; color: rgba(255,255,255,0.1); animation: float 9s ease-in-out infinite; animation-delay: 5s;">
                <i class="fas fa-calculator"></i>
            </div>
            <div class="floating-icon" style="position: absolute; top: 85%; right: 25%; font-size: 1.3rem; color: rgba(255,255,255,0.1); animation: float 6s ease-in-out infinite; animation-delay: 2s;">
                <i class="fas fa-microscope"></i>
            </div>
        </div>
        
        <div class="login-container">
            <div class="login-card">
                <!-- School Logo and Title -->
                <div class="school-logo">
                    <i class="fas fa-graduation-cap"></i>
                    <h1 class="school-title">Bayes Vai School</h1>
                    <p class="school-subtitle">
                        @if(request()->routeIs('login'))
                            Management System
                        @elseif(request()->routeIs('register'))
                            Join Our Community
                        @else
                            Management System
                        @endif
                    </p>
                </div>
                
                {{ $slot }}
            </div>
        </div>
        
        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
