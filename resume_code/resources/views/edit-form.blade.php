<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resume</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 30%, #ffdde1 70%, #d4fc79 100%);
            background-size: 400% 400%;
            animation: gradientShift 20s ease infinite;
            padding: 20px;
            min-height: 100vh;
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            padding: 0;
            border-radius: 24px;
            box-shadow: 0 25px 70px rgba(0,0,0,0.12);
            animation: fadeIn 0.6s ease-out;
            overflow: hidden;
        }
        
        /* Fixed Header with Profile */
        .editor-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            padding: 20px 30px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }
        
        .profile-area {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .profile-photo-mini {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 8px 20px rgba(255, 154, 158, 0.3);
            transition: transform 0.15s ease;
            cursor: pointer;
        }
        
        .profile-photo-mini:hover {
            transform: scale(1.08);
        }
        
        .photo-edit-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: rgba(255, 179, 186, 0.15);
            border: 1.5px solid rgba(255, 154, 158, 0.3);
            border-radius: 22px;
            color: #ff6b81;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        
        .photo-edit-pill:hover {
            background: rgba(255, 154, 158, 0.25);
            border-color: #ff9a9e;
            transform: translateY(-2px);
        }
        
        .hint-text {
            color: #999;
            font-size: 11px;
            font-style: italic;
            margin-top: 4px;
        }
        
        input[type="file"] {
            display: none;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .theme-toggle {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #666;
            font-weight: 500;
        }
        
        .toggle-switch {
            position: relative;
            width: 54px;
            height: 28px;
            background: linear-gradient(135deg, #ffd89b 0%, #19547b 100%);
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .toggle-switch::before {
            content: '☀️';
            position: absolute;
            top: 50%;
            left: 6px;
            transform: translateY(-50%);
            font-size: 12px;
            opacity: 1;
            transition: opacity 0.2s ease;
        }
        
        .toggle-switch::after {
            content: '';
            position: absolute;
            top: 3px;
            left: 3px;
            width: 22px;
            height: 22px;
            background: white;
            border-radius: 50%;
            transition: transform 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        
        .toggle-switch.dark {
            background: linear-gradient(135deg, #2c3e50 0%, #4a5568 100%);
        }
        
        .toggle-switch.dark::before {
            content: '🌙';
            left: auto;
            right: 6px;
        }
        
        .toggle-switch.dark::after {
            transform: translateX(26px);
        }
        
        .top-btn {
            padding: 10px 20px;
            background: white;
            color: #ff9a9e;
            text-decoration: none;
            border-radius: 20px;
            font-weight: 600;
            font-size: 13px;
            border: 1.5px solid rgba(255, 154, 158, 0.3);
            cursor: pointer;
            transition: all 0.15s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .top-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 154, 158, 0.25);
            background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
            color: white;
            border-color: transparent;
        }
        
        .top-btn.logout {
            color: #ff6b81;
            border-color: rgba(255, 107, 129, 0.3);
        }
        
        .top-btn.logout:hover {
            background: linear-gradient(135deg, #ff6b81 0%, #ff8b9d 100%);
        }
        
        /* Content Area */
        .content-area {
            padding: 30px;
        }
        
        /* Card Sections */
        .section-card {
            background: white;
            padding: 28px 32px;
            border-radius: 16px;
            margin-bottom: 24px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            transition: all 0.15s ease;
        }
        
        .section-card:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 2px solid #f9f9f9;
        }
        
        .section-header h2 {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-header h2::before {
            content: '';
            width: 4px;
            height: 24px;
            background: linear-gradient(180deg, #ff9a9e, #fad0c4);
            border-radius: 10px;
        }
        
        .add-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: rgba(255, 154, 158, 0.1);
            color: #ff6b81;
            border: 1.5px dashed rgba(255, 154, 158, 0.4);
            border-radius: 12px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.15s ease;
            position: relative;
        }
        
        .add-btn:hover {
            transform: translateY(-2px);
            background: rgba(255, 154, 158, 0.2);
            border-style: solid;
            border-color: #ff9a9e;
        }
        
        .add-btn::before {
            content: '+';
            font-size: 16px;
            font-weight: 700;
        }
        
        /* Form Layout */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .form-group {
            margin-bottom: 0;
        }
        
        .form-group.full {
            grid-column: 1 / -1;
        }
        
        label {
            display: block;
            color: #555;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 13px;
            letter-spacing: 0.01em;
        }
        
        label span {
            color: #ff6b81;
        }
        
        label small {
            color: #999;
            font-weight: 400;
            font-size: 11px;
        }
        
        /* Tall, Comfortable Inputs */
        input, textarea, select {
            width: 100%;
            padding: 14px 16px;
            min-height: 48px;
            border: 1.5px solid #e8e8e8;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            background: #fafafa;
            transition: all 0.12s ease;
            color: #333;
        }
        
        input:hover, textarea:hover, select:hover {
            border-color: #d0d0d0;
        }
        
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #ffb3ba;
            background: white;
            box-shadow: 0 0 0 3px rgba(255, 179, 186, 0.1);
        }
        
        input::placeholder, textarea::placeholder {
            color: #bbb;
        }
        
        /* Date Picker Styling */
        input[type="date"] {
            cursor: pointer;
            position: relative;
        }
        
        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            border-radius: 6px;
            padding: 6px;
            margin-left: 8px;
            background: rgba(255, 154, 158, 0.1);
            transition: all 0.15s ease;
        }
        
        input[type="date"]::-webkit-calendar-picker-indicator:hover {
            background: rgba(255, 154, 158, 0.2);
        }
        
        /* Dropdown with Chevron */
        select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23ff9a9e' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 18px;
            padding-right: 42px;
            cursor: pointer;
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
            line-height: 1.7;
            padding: 14px 16px;
        }
        
        .error {
            color: #ff6b81;
            font-size: 12px;
            margin-top: 6px;
            display: block;
        }
        
        /* Save Bar at Bottom */
        .save-bar {
            position: sticky;
            bottom: 0;
            background: white;
            padding: 20px 30px;
            border-top: 1px solid #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
        }
        
        .save-btn {
            padding: 14px 40px;
            background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
            box-shadow: 0 8px 20px rgba(255, 154, 158, 0.3);
        }
        
        .save-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(255, 154, 158, 0.4);
        }
        
        .save-btn:active {
            transform: translateY(0);
        }
        
        /* Toast Notification */
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%);
            color: #155724;
            padding: 16px 24px;
            border-radius: 16px;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 10px 30px rgba(150, 230, 161, 0.4);
            animation: slideDown 0.3s ease-out;
            z-index: 1000;
            display: none;
            align-items: center;
            gap: 12px;
        }
        
        .toast.show {
            display: flex;
        }
        
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .editor-header {
                flex-direction: column;
                align-items: flex-start;
                padding: 16px 20px;
            }
            .header-actions {
                width: 100%;
                flex-wrap: wrap;
            }
            .content-area {
                padding: 20px;
            }
            .section-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Fixed Header with Profile Photo Always Visible -->
        <div class="editor-header">
            <div class="profile-area">
                <img src="{{ $user->photo ? asset('storage/'.$user->photo) : asset('images/picture.jpg') }}" alt="Profile Photo" class="profile-photo-mini" id="photoPreviewMini">
                <div>
                    <label for="photo" class="photo-edit-pill">
                        📷 Edit Photo
                    </label>
                    <input type="file" name="photo" id="photo" accept="image/*" onchange="previewPhoto(event)">
                    <p class="hint-text">click to upload photo</p>
                </div>
            </div>
            
            <div class="header-actions">
                <div class="theme-toggle" title="Toggle Light/Dark Mode">
                    <span>Theme</span>
                    <div class="toggle-switch" onclick="toggleTheme(this)"></div>
                </div>
                <a href="{{ route('resume.public') }}" class="top-btn" target="_blank">🌐 View</a>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="top-btn logout">🚪 Logout</button>
                </form>
            </div>
        </div>
        
        <!-- Main Content Area -->
        <div class="content-area">
            <form id="resume-form" method="POST" action="{{ route('resume.update') }}" enctype="multipart/form-data">
                @csrf

                <!-- Personal Information Card -->
                <div class="section-card">
                    <div class="section-header">
                        <h2>Personal Information</h2>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Full Name <span>*</span></label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" placeholder="Enter your full name" required autofocus>
                            @error('name')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Email Address <span>*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" placeholder="your@email.com" required>
                            @error('email')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Phone Number <span>*</span></label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+63 123 456 7890" required>
                            @error('phone')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Birthday <span>*</span></label>
                            <input type="date" name="birthday" value="{{ old('birthday', $user->birthday) }}" required>
                            @error('birthday')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Age <span>*</span></label>
                            <input type="number" name="age" value="{{ old('age', $user->age) }}" placeholder="20" required>
                            @error('age')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>GitHub Profile <span>*</span></label>
                            <input type="url" name="github" value="{{ old('github', $user->github) }}" placeholder="https://github.com/username" required>
                            @error('github')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full">
                            <label>Address / Location <span>*</span></label>
                            <select name="address" required>
                                <option value="">📍 Select your location</option>
                                <option value="Batangas City" {{ old('address', $user->address) == 'Batangas City' ? 'selected' : '' }}>Batangas City</option>
                                <option value="Lipa City" {{ old('address', $user->address) == 'Lipa City' ? 'selected' : '' }}>Lipa City</option>
                                <option value="Tanauan City" {{ old('address', $user->address) == 'Tanauan City' ? 'selected' : '' }}>Tanauan City</option>
                                <option value="Santo Tomas" {{ old('address', $user->address) == 'Santo Tomas' ? 'selected' : '' }}>Santo Tomas</option>
                                <option value="Manila" {{ old('address', $user->address) == 'Manila' ? 'selected' : '' }}>Manila</option>
                                <option value="Quezon City" {{ old('address', $user->address) == 'Quezon City' ? 'selected' : '' }}>Quezon City</option>
                                <option value="Makati" {{ old('address', $user->address) == 'Makati' ? 'selected' : '' }}>Makati</option>
                                <option value="Other" {{ old('address', $user->address) == 'Other' || !in_array(old('address', $user->address), ['Batangas City', 'Lipa City', 'Tanauan City', 'Santo Tomas', 'Manila', 'Quezon City', 'Makati']) ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('address')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full">
                            <label>Course / Program <span>*</span></label>
                            <input type="text" name="course" value="{{ old('course', $user->course) }}" placeholder="Bachelor of Science in Computer Science" required>
                            @error('course')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Career Objective Card -->
                <div class="section-card">
                    <div class="section-header">
                        <h2>🎯 Career Objective</h2>
                    </div>
                    
                    <div class="form-group">
                        <label>Your Career Goal <span>*</span></label>
                        <textarea name="objective" placeholder="e.g., To secure a challenging position as a Software Developer where I can utilize my technical skills and contribute to innovative projects..." required>{{ old('objective', $user->objective) }}</textarea>
                        @error('objective')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Skills Card -->
                <div class="section-card">
                    <div class="section-header">
                        <h2>💡 Skills</h2>
                    </div>
                    
                    <div class="form-group">
                        <label>Your Skills <span>*</span> <small>(one per line)</small></label>
                        <textarea name="skills" placeholder="e.g.,
JavaScript - Advanced web development
Python - Data analysis and automation
React.js - Building interactive UIs
Laravel - Backend development
Git & GitHub - Version control
MySQL - Database management" required>{{ old('skills', $user->skills) }}</textarea>
                        <span class="hint-text">💡 Tip: Add your proficiency level for each skill</span>
                        @error('skills')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Education Card -->
                <div class="section-card">
                    <div class="section-header">
                        <h2>🎓 Education</h2>
                    </div>
                    
                    <div class="form-group">
                        <label>Educational Background <span>*</span> <small>(one per line)</small></label>
                        <textarea name="education" placeholder="e.g.,
Batangas State University (2021-2025)
Bachelor of Science in Computer Science
GPA: 3.8/4.0

Senior High School - STEM (2019-2021)
San Juan National High School" required>{{ old('education', $user->education) }}</textarea>
                        <span class="hint-text">🎓 Include school name, degree, and years attended</span>
                        @error('education')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Achievements Card -->
                <div class="section-card">
                    <div class="section-header">
                        <h2>🏆 Achievements & Activities</h2>
                    </div>
                    
                    <div class="form-group">
                        <label>Your Achievements <span>*</span> <small>(one per line)</small></label>
                        <textarea name="achievements" placeholder="e.g.,
Dean's Lister - 1st Semester AY 2023-2024
1st Place - University Hackathon 2024
Member - Computer Science Society (2022-Present)
Volunteer - Coding Bootcamp for Kids
Google Cloud Study Jam Graduate" required>{{ old('achievements', $user->achievements) }}</textarea>
                        <span class="hint-text">🏆 Highlight awards, leadership roles, and volunteer work</span>
                        @error('achievements')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Projects Card -->
                <div class="section-card">
                    <div class="section-header">
                        <h2>🚀 Projects</h2>
                    </div>
                    
                    <div class="form-group">
                        <label>Your Projects <span>*</span> <small>(one per line)</small></label>
                        <textarea name="projects" placeholder="e.g.,
E-Commerce Platform (Laravel, Vue.js, MySQL)
- Full-stack online shopping system with payment integration
- 500+ active users, responsive design

Task Management App (React Native, Firebase)
- Mobile app for team collaboration and productivity
- Real-time updates and push notifications" required>{{ old('projects', $user->projects) }}</textarea>
                        <span class="hint-text">🚀 Include project name, technologies used, and key features</span>
                        @error('projects')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Certifications Card -->
                <div class="section-card">
                    <div class="section-header">
                        <h2>📜 Certifications</h2>
                    </div>
                    
                    <div class="form-group">
                        <label>Your Certifications <span>*</span> <small>(one per line)</small></label>
                        <textarea name="certifications" placeholder="e.g.,
AWS Certified Developer - Associate (2024)
Google IT Automation with Python (Coursera, 2023)
Meta Front-End Developer Professional Certificate (2023)
Oracle Cloud Infrastructure Foundations (2024)" required>{{ old('certifications', $user->certifications) }}</textarea>
                        <span class="hint-text">📜 Add certification name, provider, and year</span>
                        @error('certifications')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Hobbies Card -->
                <div class="section-card">
                    <div class="section-header">
                        <h2>🎨 Hobbies & Interests</h2>
                    </div>
                    
                    <div class="form-group">
                        <label>Your Hobbies <span>*</span> <small>(one per line)</small></label>
                        <textarea name="hobbies" placeholder="e.g.,
Reading tech blogs and books
Open-source contributions on GitHub
Photography and photo editing
Playing chess and strategy games
Traveling and exploring new places" required>{{ old('hobbies', $user->hobbies) }}</textarea>
                        <span class="hint-text">🎨 Share your interests outside of work</span>
                        @error('hobbies')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

            </form>
        </div>
        
        <!-- Sticky Save Bar -->
        <div class="save-bar">
            <button type="submit" form="resume-form" class="save-btn">💾 Save Resume</button>
            <span class="hint-text">Press Ctrl+S to save</span>
        </div>
    </div>

    <!-- Toast Notification -->
    @if(session('success'))
    <div class="toast show">
        <span>✓ {{ session('success') }}</span>
    </div>
    @endif

    <script>
        function previewPhoto(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('photoPreviewMini').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        }
        
        function toggleTheme(element) {
            element.classList.toggle('dark');
            const isDark = element.classList.contains('dark');
            
            // Toggle body background
            if (isDark) {
                document.body.style.background = 'linear-gradient(135deg, #1a1a2e 0%, #16213e 30%, #0f3460 70%, #1a1a2e 100%)';
                document.querySelector('.container').style.background = 'rgba(30, 30, 46, 0.95)';
                document.querySelector('.editor-header').style.background = 'rgba(25, 25, 40, 0.98)';
                document.querySelector('.save-bar').style.background = 'rgba(25, 25, 40, 1)';
                
                // Update all cards
                document.querySelectorAll('.section-card').forEach(card => {
                    card.style.background = 'rgba(40, 40, 60, 0.8)';
                    card.style.color = '#e0e0e0';
                });
                
                // Update all inputs
                document.querySelectorAll('input, textarea, select').forEach(input => {
                    input.style.background = 'rgba(50, 50, 70, 0.9)';
                    input.style.color = '#e0e0e0';
                    input.style.borderColor = 'rgba(100, 100, 120, 0.5)';
                });
                
                // Update labels
                document.querySelectorAll('label').forEach(label => {
                    label.style.color = '#b0b0c0';
                });
                
                // Update section headers
                document.querySelectorAll('.section-header h2').forEach(h2 => {
                    h2.style.color = '#ffd89b';
                });
            } else {
                document.body.style.background = 'linear-gradient(135deg, #ffecd2 0%, #fcb69f 30%, #ffdde1 70%, #d4fc79 100%)';
                document.querySelector('.container').style.background = 'rgba(255, 255, 255, 0.95)';
                document.querySelector('.editor-header').style.background = 'rgba(255, 255, 255, 0.98)';
                document.querySelector('.save-bar').style.background = 'white';
                
                // Restore cards
                document.querySelectorAll('.section-card').forEach(card => {
                    card.style.background = 'white';
                    card.style.color = '';
                });
                
                // Restore inputs
                document.querySelectorAll('input, textarea, select').forEach(input => {
                    input.style.background = '#fafafa';
                    input.style.color = '#333';
                    input.style.borderColor = '#e8e8e8';
                });
                
                // Restore labels
                document.querySelectorAll('label').forEach(label => {
                    label.style.color = '#555';
                });
                
                // Restore section headers
                document.querySelectorAll('.section-header h2').forEach(h2 => {
                    h2.style.color = '#333';
                });
            }
            
            // Save preference
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        }
        
        // Load saved theme on page load
        window.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme');
            const toggle = document.querySelector('.toggle-switch');
            if (savedTheme === 'dark' && toggle) {
                toggleTheme(toggle);
            }
        });
        
        // Keyboard shortcut for save
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                document.getElementById('resume-form').submit();
            }
        });
        
        // Auto-hide toast after 5 seconds
        const toast = document.querySelector('.toast');
        if (toast) {
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(10px)';
                setTimeout(() => toast.remove(), 300);
            }, 5000);
        }
    </script>
</body>
</html>
