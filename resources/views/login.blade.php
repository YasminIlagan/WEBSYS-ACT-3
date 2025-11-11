<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Resume Builder</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 50%, #ffeaa7 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        @keyframes fadeIn {
            from { 
                opacity: 0; 
                transform: translateY(20px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 50px 40px;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 420px;
            animation: fadeIn 0.6s ease-out;
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo h2 {
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 50%, #ffdde1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }
        .logo p {
            color: #a8a8a8;
            font-size: 14px;
            font-weight: 300;
        }
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        label {
            display: block;
            margin-bottom: 10px;
            color: #6b6b6b;
            font-weight: 500;
            font-size: 14px;
        }
        .input-wrapper {
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #c4c4c4;
            font-size: 18px;
        }
        input {
            width: 100%;
            padding: 16px 20px 16px 50px;
            border: 2px solid #f0f0f0;
            border-radius: 20px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            background: #fafafa;
            transition: all 0.3s ease;
        }
        input:focus {
            outline: none;
            border-color: #ffb3ba;
            background: white;
            box-shadow: 0 5px 15px rgba(255, 179, 186, 0.2);
        }
        .error, .alert {
            color: #ff6b81;
            font-size: 13px;
            margin-top: 8px;
            padding: 12px 16px;
            background: #fff5f7;
            border-radius: 12px;
            border-left: 3px solid #ff6b81;
            margin-bottom: 20px;
        }
        
        .success-toast {
            color: #5a9fa8;
            font-size: 14px;
            padding: 16px 20px;
            background: linear-gradient(135deg, #e6f7f9 0%, #d4f1f4 100%);
            border-radius: 15px;
            border-left: 4px solid #5a9fa8;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
            animation: slideDown 0.5s ease-out;
            box-shadow: 0 10px 25px rgba(90, 159, 168, 0.15);
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        button {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
            color: white;
            border: none;
            border-radius: 20px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(255, 154, 158, 0.3);
            font-family: 'Poppins', sans-serif;
        }
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(255, 154, 158, 0.4);
        }
        button:active {
            transform: translateY(-1px);
        }
        .footer-text {
            text-align: center;
            margin-top: 25px;
            color: #b8a3c4;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            font-weight: 300;
            animation: fadeIn 1.2s ease-out 0.5s backwards;
        }
        
        .footer-text span {
            color: #ffc4dc;
            font-size: 16px;
            display: inline-block;
            animation: heartbeat 1.5s ease-in-out infinite;
        }
        
        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            25% { transform: scale(1.1); }
            50% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <h2>✨ Welcome Back</h2>
            <p>Login to manage your resume</p>
        </div>
        
        @if(session('success'))
            <div class="success-toast">✨ {{ session('success') }}</div>
        @endif
        
        @if(session('error'))
            <div class="alert">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert">
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            
            <div class="form-group">
                <label>Username</label>
                <div class="input-wrapper">
                    <span class="input-icon">👤</span>
                    <input type="text" name="username" value="{{ old('username') }}" placeholder="Enter your username" required>
                </div>
                @error('username')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <span class="input-icon">🔒</span>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Login to Resume</button>
        </form>

        <div class="footer-text">
            Made with <span>💖</span> for beautiful resumes
        </div>
    </div>
</body>
</html>
