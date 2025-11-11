<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->name }} - Resume</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 30%, #ffdde1 70%, #d4fc79 100%);
            background-size: 400% 400%;
            animation: gradientShift 20s ease infinite;
            padding: 40px 20px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }
        
        /* Dark Mode Styles */
        body.dark-mode {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 30%, #0f3460 70%, #1a1a2e 100%);
        }
        
        body.dark-mode .container {
            background: rgba(31, 31, 50, 0.95);
        }
        
        body.dark-mode .header-section {
            background: linear-gradient(135deg, #2d2d44 0%, #3d3d5c 50%, #4a4a6a 100%);
        }
        
        body.dark-mode .header-section h1 {
            color: #ffdde1;
        }
        
        body.dark-mode .header-section .course {
            color: #d4d4e8;
        }
        
        body.dark-mode .left-panel {
            background: linear-gradient(180deg, #252538 0%, #2a2a40 100%);
            border-right: 1px solid #3d3d5c;
        }
        
        body.dark-mode .right-panel {
            background: #1f1f32;
        }
        
        body.dark-mode .section h2 {
            color: #ffb3ba;
        }
        
        body.dark-mode .section h2::before {
            background: linear-gradient(180deg, #ffb3ba, #ffd4d8);
        }
        
        body.dark-mode .info-item {
            color: #d4d4e8;
        }
        
        body.dark-mode .info-item b {
            color: #ffdde1;
        }
        
        body.dark-mode .info-item a {
            color: #ffb3ba;
        }
        
        body.dark-mode .info-item a:hover {
            color: #ffd4d8;
        }
        
        body.dark-mode ul li {
            color: #d4d4e8;
        }
        
        body.dark-mode ul li:hover {
            color: #ffdde1;
        }
        
        body.dark-mode .right-panel .section p {
            color: #c8c8dc;
        }
        
        body.dark-mode .top-btn {
            background: rgba(61, 61, 92, 0.95);
            color: #ffb3ba;
        }
        
        body.dark-mode .top-btn:hover {
            background: linear-gradient(135deg, #ffb3ba 0%, #ffd4d8 100%);
            color: #1a1a2e;
        }
        
        body.dark-mode .top-btn.logout {
            background: rgba(255, 107, 129, 0.25);
            color: #ffb3ba;
        }
        
        body.dark-mode .top-btn.logout:hover {
            background: linear-gradient(135deg, #ff6b81 0%, #ff8b9d 100%);
            color: white;
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .top-buttons {
            position: fixed;
            top: 25px;
            right: 25px;
            display: flex;
            gap: 12px;
            z-index: 1000;
            animation: fadeIn 0.6s ease-out;
        }
        
        .top-btn {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            color: #ff9a9e;
            padding: 12px 28px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 8px 25px rgba(255, 154, 158, 0.25);
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .top-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(255, 154, 158, 0.35);
            background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
            color: white;
        }
        
        .top-btn.logout {
            background: rgba(255, 107, 129, 0.15);
            color: #ff6b81;
        }
        
        .top-btn.logout:hover {
            background: linear-gradient(135deg, #ff6b81 0%, #ff8b9d 100%);
            color: white;
        }
        
        .container {
            max-width: 1100px;
            margin: 80px auto 40px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 35px;
            box-shadow: 0 25px 70px rgba(0,0,0,0.12);
            overflow: hidden;
            animation: fadeIn 0.8s ease-out;
        }
        
        .header-section {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 50%, #ffdde1 100%);
            padding: 50px;
            text-align: center;
            position: relative;
        }
        
        .profile-photo {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid white;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }
        
        .profile-photo:hover {
            transform: scale(1.05);
        }
        
        .header-section h1 {
            font-size: 42px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }
        
        .header-section .course {
            font-size: 18px;
            color: #666;
            font-weight: 400;
        }
        
        .content-grid {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 0;
        }
        
        .left-panel {
            background: linear-gradient(180deg, #fff5f7 0%, #fffef9 100%);
            padding: 40px 35px;
            border-right: 1px solid #ffe6ea;
        }
        
        .right-panel {
            padding: 40px 45px;
            background: white;
        }
        
        .section {
            margin-bottom: 35px;
            animation: fadeIn 1s ease-out;
        }
        
        .section h2 {
            font-size: 20px;
            font-weight: 600;
            color: #ff9a9e;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section h2::before {
            content: '';
            width: 4px;
            height: 22px;
            background: linear-gradient(180deg, #ff9a9e, #fad0c4);
            border-radius: 10px;
        }
        
        .info-item {
            margin-bottom: 14px;
            font-size: 14px;
            color: #555;
            line-height: 1.6;
        }
        
        .info-item b {
            color: #333;
            font-weight: 600;
            display: inline-block;
            min-width: 90px;
        }
        
        .info-item a {
            color: #ff9a9e;
            text-decoration: none;
            transition: color 0.2s;
        }
        
        .info-item a:hover {
            color: #ff6b81;
            text-decoration: underline;
        }
        
        ul {
            list-style: none;
            padding: 0;
        }
        
        ul li {
            padding: 10px 0 10px 28px;
            position: relative;
            color: #555;
            font-size: 14px;
            line-height: 1.7;
            transition: all 0.2s ease;
        }
        
        ul li:hover {
            color: #333;
            transform: translateX(5px);
        }
        
        ul li::before {
            content: '🌸';
            position: absolute;
            left: 0;
            font-size: 14px;
        }
        
        .right-panel .section p {
            color: #666;
            line-height: 1.8;
            font-size: 15px;
            text-align: justify;
        }
        
        .right-panel ul li::before {
            content: '✨';
        }
        
        @media (max-width: 968px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
            .left-panel {
                border-right: none;
                border-bottom: 1px solid #ffe6ea;
            }
        }
        
        @media (max-width: 600px) {
            .top-buttons {
                top: 15px;
                right: 15px;
                flex-direction: column;
            }
            .header-section {
                padding: 35px 25px;
            }
            .header-section h1 {
                font-size: 32px;
            }
            .left-panel, .right-panel {
                padding: 30px 25px;
            }
        }
    </style>
    <script>
        // Apply theme on page load based on localStorage
        document.addEventListener('DOMContentLoaded', function() {
            const theme = localStorage.getItem('theme') || 'light';
            if (theme === 'dark') {
                document.body.classList.add('dark-mode');
            }
        });
    </script>
</head>
<body>
    <div class="container">
        <div class="header-section">
            <img src="{{ $user->photo ? asset('storage/'.$user->photo) : asset('images/picture.jpg') }}" alt="Profile Photo" class="profile-photo">
            <h1>{{ $user->name }}</h1>
            <p class="course">{{ $user->course }}</p>
        </div>
        
        <div class="content-grid">
            <div class="left-panel">
                <div class="section">
                    <h2>Personal Info</h2>
                    <div class="info-item"><b>Birthday:</b> {{ $user->birthday }}</div>
                    <div class="info-item"><b>Age:</b> {{ $user->age }} years old</div>
                    <div class="info-item"><b>Email:</b> {{ $user->email }}</div>
                    <div class="info-item"><b>Phone:</b> {{ $user->phone }}</div>
                    <div class="info-item"><b>Address:</b> {{ $user->address }}</div>
                    <div class="info-item"><b>GitHub:</b> <a href="{{ $user->github }}" target="_blank">{{ $user->github }}</a></div>
                </div>
                
                <div class="section">
                    <h2>Skills</h2>
                    <ul>
                        @foreach(explode("\n", $user->skills) as $skill)
                            @if(trim($skill))
                                <li>{{ trim($skill) }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                
                <div class="section">
                    <h2>Hobbies</h2>
                    <ul>
                        @foreach(explode("\n", $user->hobbies) as $hobby)
                            @if(trim($hobby))
                                <li>{{ trim($hobby) }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>
            
            <div class="right-panel">
                <div class="section">
                    <h2>Career Objective</h2>
                    <p>{{ $user->objective }}</p>
                </div>

                <div class="section">
                    <h2>Education</h2>
                    <ul>
                        @foreach(explode("\n", $user->education) as $edu)
                            @if(trim($edu))
                                <li>{{ trim($edu) }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                
                <div class="section">
                    <h2>Achievements & Activities</h2>
                    <ul>
                        @foreach(explode("\n", $user->achievements) as $achievement)
                            @if(trim($achievement))
                                <li>{{ trim($achievement) }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                
                <div class="section">
                    <h2>Projects</h2>
                    <ul>
                        @foreach(explode("\n", $user->projects) as $project)
                            @if(trim($project))
                                <li>{{ trim($project) }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                
                <div class="section">
                    <h2>Certifications</h2>
                    <ul>
                        @foreach(explode("\n", $user->certifications) as $cert)
                            @if(trim($cert))
                                <li>{{ trim($cert) }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
