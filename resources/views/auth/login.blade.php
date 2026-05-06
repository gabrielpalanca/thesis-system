<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sacred Heart College - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: #0f172a;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Animated background elements */
        .bg-circle-1 {
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: linear-gradient(180deg, rgba(220, 38, 38, 0.05) 0%, rgba(220, 38, 38, 0.02) 100%);
            top: -200px;
            right: -200px;
            animation: float 20s infinite;
        }
        
        .bg-circle-2 {
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: linear-gradient(180deg, rgba(37, 99, 235, 0.05) 0%, rgba(37, 99, 235, 0.02) 100%);
            bottom: -150px;
            left: -150px;
            animation: float 15s infinite reverse;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }
        
        /* Main card styles */
        .glass-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 32px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            transition: transform 0.3s ease;
        }
        
        .glass-card:hover {
            transform: translateY(-5px);
        }
        
        /* Logo styles */
        .logo-wrapper {
            background: white;
            border-radius: 24px;
            padding: 16px;
            box-shadow: 0 20px 40px -15px rgba(220, 38, 38, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(220, 38, 38, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .logo-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(220, 38, 38, 0.1), transparent);
            transition: left 0.5s ease;
        }
        
        .logo-wrapper:hover::before {
            left: 100%;
        }
        
        .logo-wrapper:hover {
            transform: scale(1.05) rotate(2deg);
            box-shadow: 0 30px 50px -20px rgba(220, 38, 38, 0.4);
        }
        
        .logo-image {
            width: 100px;
            height: 100px;
            object-fit: contain;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
        }
        
        /* Input styles */
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }
        
        .input-group input {
            width: 100%;
            padding: 16px 20px 16px 50px;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            font-size: 0.95rem;
            transition: all 0.3s;
            background: #f8fafc;
        }
        
        .input-group input:hover {
            border-color: #cbd5e1;
            background: white;
        }
        
        .input-group input:focus {
            outline: none;
            border-color: #dc2626;
            background: white;
            box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.1);
            transform: translateY(-2px);
        }
        
        .input-group i.input-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.1rem;
            transition: all 0.3s;
            z-index: 10;
        }
        
        .input-group input:focus + i.input-icon {
            color: #dc2626;
            transform: translateY(-50%) scale(1.1);
        }
        
        /* Password toggle button */
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            transition: all 0.3s;
            z-index: 10;
        }
        
        .password-toggle:hover {
            color: #dc2626;
            background: rgba(220, 38, 38, 0.1);
            transform: translateY(-50%) scale(1.1);
        }
        
        /* Button styles */
        .login-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: white;
            border: none;
            border-radius: 16px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(220, 38, 38, 0.2);
        }
        
        .login-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .login-btn:hover::before {
            width: 300px;
            height: 300px;
        }
        
        .login-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 30px -10px #dc2626;
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        /* Feature badges */
        .feature-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 40px;
            font-size: 0.85rem;
            color: white;
            transition: all 0.3s;
            cursor: default;
        }
        
        .feature-badge:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
            border-color: #dc2626;
        }
        
        .feature-badge i {
            color: #dc2626;
            transition: all 0.3s;
        }
        
        .feature-badge:hover i {
            transform: scale(1.2);
        }
        
        /* Year marker */
        .year-marker {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 1px;
        }
        
        .year-marker .line {
            width: 40px;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        }
        
        /* Error message */
        .error-message {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 16px;
            padding: 12px 16px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #dc2626;
            font-size: 0.9rem;
            animation: shake 0.5s ease;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .error-message i {
            font-size: 1.1rem;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-5 relative">
    <!-- Animated background circles -->
    <div class="bg-circle-1"></div>
    <div class="bg-circle-2"></div>
    
    <!-- Main container -->
    <div class="relative w-full max-w-6xl mx-auto">
        <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
            <!-- Left side - Branding -->
            <div class="flex-1 text-center lg:text-left space-y-8">
                <!-- Animated Logo -->
                <div class="flex justify-center lg:justify-start">
                    <div class="logo-wrapper">
                        <img src="{{ asset('shclogo.png') }}" 
                             alt="Sacred Heart College" 
                             class="logo-image"
                             onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'100\' height=\'100\' viewBox=\'0 0 100 100\'%3E%3Crect width=\'100\' height=\'100\' fill=\'%23dc2626\'/%3E%3Ctext x=\'50\' y=\'55\' font-size=\'14\' text-anchor=\'middle\' fill=\'white\' font-family=\'Arial\'%3ESHC%3C/text%3E%3C/svg%3E'">
                    </div>
                </div>
                
                <!-- Welcome text -->
                <div class="space-y-4">
                    <h1 class="text-4xl lg:text-5xl font-bold text-white">
                        Welcome
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-400 to-red-600 block text-3xl lg:text-4xl mt-2">
                            to Sacred Heart College
                        </span>
                    </h1>
                    
                    <p class="text-lg text-white/70 max-w-md mx-auto lg:mx-0 leading-relaxed">
                        Access your academic journey with our secure evaluation system
                    </p>
                </div>
                
                <!-- Feature badges -->
                <div class="flex flex-wrap gap-3 justify-center lg:justify-start pt-4">
                    <div class="feature-badge">
                        <i class="fas fa-shield-alt"></i>
                        <span>Secure Access</span>
                    </div>
                    <div class="feature-badge">
                        <i class="fas fa-chart-line"></i>
                        <span>Real-time Results</span>
                    </div>
                    <div class="feature-badge">
                        <i class="fas fa-graduation-cap"></i>
                        <span>Academic Progress</span>
                    </div>
                </div>
                
                <!-- Year marker -->
                <div class="year-marker justify-center lg:justify-start pt-8">
                    <span class="line"></span>
                    <span>EST. 1884</span>
                    <span class="line"></span>
                </div>
            </div>
            
            <!-- Right side - Login Form -->
            <div class="w-full max-w-md">
                <div class="glass-card p-8 lg:p-10">
                    <!-- Form header -->
                    <div class="text-center mb-8">
                        <h2 class="text-2xl font-bold text-gray-800">Sign In</h2>
                        <p class="text-gray-500 text-sm mt-2">Enter your credentials to continue</p>
                    </div>
                    
                    <!-- Error Message -->
                    @if($errors->any())
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif
                    
                    <!-- Login Form -->
                    <form method="POST" action="{{ route('unified.login') }}">
                        @csrf
                        
                        <!-- Email/Username Field -->
                        <div class="input-group">
                            <input type="text" 
                                   name="username" 
                                   placeholder="Email or Student Number"
                                   value="{{ old('username') }}"
                                   required>
                            <i class="fas fa-user input-icon"></i>
                        </div>
                        
                        <!-- Password Field -->
                        <div class="input-group">
                            <input type="password" 
                                   name="password" 
                                   id="password"
                                   placeholder="Password"
                                   required>
                            <i class="fas fa-lock input-icon"></i>
                            <button type="button" class="password-toggle toggle-password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="login-btn">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Sign In
                        </button>
                        
                        <!-- Footer text -->
                        <p class="text-center text-xs text-gray-400 mt-6">
                            Sacred Heart College of Lucena © {{ date('Y') }}
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // Password toggle functionality
        document.querySelector('.toggle-password')?.addEventListener('click', function() {
            const input = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    </script>
</body>
</html>