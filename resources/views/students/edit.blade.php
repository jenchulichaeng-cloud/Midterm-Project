<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #F6F7F9; display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: #041F48; display: flex; flex-direction: column; min-height: 100vh; position: fixed; top: 0; left: 0; }
        .sidebar-header { padding: 16px; border-bottom: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center; gap: 12px; }
        .sidebar-header img { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; flex-shrink: 0; }
        .sidebar-header h2 { color: white; font-size: 12px; font-weight: 600; line-height: 1.4; margin: 0; }
        .sidebar-header p { color: rgba(255,255,255,0.4); font-size: 11px; margin: 2px 0 0; }
        .profile-box { padding: 12px 16px; border-bottom: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center; gap: 10px; }
        .profile-avatar { width: 36px; height: 36px; background: #1670ee; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .profile-avatar i { color: white; font-size: 19px; }
        .profile-name { color: white; font-size: 12px; font-weight: 500; margin: 0; }
        .profile-role { color: rgba(255,255,255,0.45); font-size: 11px; margin: 1px 0 0; }
        .online { display: flex; align-items: center; gap: 4px; margin-top: 3px; }
        .online-dot { width: 7px; height: 7px; background: #43a047; border-radius: 50%; }
        .online-text { color: #43a047; font-size: 10px; }
        .nav-section { color: rgba(255,255,255,0.35); font-size: 10px; padding: 16px 16px 4px; letter-spacing: 0.8px; text-transform: uppercase; }
        .nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 16px; color: rgba(255,255,255,0.6); font-size: 13px; text-decoration: none; margin: 2px 8px; border-radius: 8px; }
        .nav-item:hover { background: rgba(255,255,255,0.07); color: white; }
        .nav-item.active { background: #1670ee; color: white; }
        .nav-item i { font-size: 18px; }
        .sidebar-spacer { flex: 1; }
        .nav-bottom { padding: 12px 8px; border-top: 1px solid rgba(255,255,255,0.08); }
        .main { margin-left: 260px; flex: 1; display: flex; flex-direction: column; }
        .topbar { background: #FFFEFE; border-bottom: 1px solid #e8e8e8; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; }
        .topbar-left h1 { font-size: 15px; font-weight: 500; color: #041F48; }
        .topbar-left p { font-size: 11px; color: #999; margin-top: 1px; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .avatar { width: 32px; height: 32px; background: #1670ee; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .avatar i { color: white; font-size: 16px; }
        .admin-name { font-size: 13px; color: #041F48; font-weight: 500; }
        .content { padding: 24px; }
        .form-card { background: #FFFEFE; border: 1px solid #e8e8e8; border-radius: 12px; padding: 28px; max-width: 600px; }
        .form-card h3 { font-size: 15px; font-weight: 500; color: #041F48; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid #f0f0f0; }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 13px; font-weight: 500; color: #041F48; margin-bottom: 6px; }
        input, select { width: 100%; padding: 10px 14px; border: 1px solid #ddd; border-radius: 8px; font-size: 13px; color: #333; background: #fafafa; outline: none; }
        input:focus, select:focus { border-color: #1670ee; background: white; box-shadow: 0 0 0 3px rgba(22,112,238,0.1); }
        .error { color: #c62828; font-size: 12px; margin-top: 5px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .btn-group { display: flex; gap: 10px; margin-top: 24px; }
        .btn-save { background: #1670ee; color: white; padding: 10px 24px; border-radius: 8px; border: none; font-size: 13px; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 6px; }
        .btn-save:hover { background: #1260cc; }
        .btn-cancel { background: #f0f4f8; color: #041F48; padding: 10px 24px; border-radius: 8px; border: none; font-size: 13px; font-weight: 500; cursor: pointer; text-decoration: none; display: flex; align-items: center; gap: 6px; }
        .btn-cancel:hover { background: #e0e8f0; }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-header">
        <img src="{{ asset('logo.jpg') }}" alt="Logo">
        <div>
            <h2>Northern Coast State University</h2>
            <p>Student Management System</p>
        </div>
    </div>
    <div class="profile-box">
        <div class="profile-avatar"><i class="ti ti-user"></i></div>
        <div>
            <p class="profile-name">Admin</p>
            <p class="profile-role">System Administrator</p>
            <div class="online"><div class="online-dot"></div><span class="online-text">Online</span></div>
        </div>
    </div>
    <div class="nav-section">Main Menu</div>
    <a href="{{ route('dashboard') }}" class="nav-item"><i class="ti ti-layout-dashboard"></i> Dashboard</a>
    <a href="{{ route('students.index') }}" class="nav-item active"><i class="ti ti-users"></i> Students</a>
    <a href="{{ route('students.create') }}" class="nav-item"><i class="ti ti-user-plus"></i> Add Student</a>
    <div class="sidebar-spacer"></div>
    <div class="nav-bottom">
        <a href="#" class="nav-item"><i class="ti ti-logout"></i> Logout</a>
    </div>
</div>
<div class="main">
    <div class="topbar">
        <div class="topbar-left">
            <h1>Edit Student</h1>
            <p>Update the details of {{ $student->name }}</p>
        </div>
        <div class="topbar-right">
            <div class="avatar"><i class="ti ti-user"></i></div>
            <span class="admin-name">Admin</span>
        </div>
    </div>
    <div class="content">
        <div class="form-card">
            <h3><i class="ti ti-edit"></i> Edit Student Information</h3>
            <form action="{{ route('students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $student->name) }}" placeholder="Enter full name">
                    @error('name') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $student->email) }}" placeholder="Enter email address">
                    @error('email') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Age</label>
                        <input type="number" name="age" value="{{ old('age', $student->age) }}" placeholder="Enter age">
                        @error('age') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Course</label>
                        <select name="course">
                            <option value="">Select course</option>
                            <option value="BSIT" {{ old('course', $student->course) == 'BSIT' ? 'selected' : '' }}>BSIT</option>
                            <option value="BSCS" {{ old('course', $student->course) == 'BSCS' ? 'selected' : '' }}>BSCS</option>
                            <option value="BSED" {{ old('course', $student->course) == 'BSED' ? 'selected' : '' }}>BSED</option>
                            <option value="BSBA" {{ old('course', $student->course) == 'BSBA' ? 'selected' : '' }}>BSBA</option>
                            <option value="BSHRM" {{ old('course', $student->course) == 'BSHRM' ? 'selected' : '' }}>BSHRM</option>
                        </select>
                        @error('course') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label>Year Level</label>
                    <select name="year_level">
                        <option value="">Select year level</option>
                        <option value="1st Year" {{ old('year_level', $student->year_level) == '1st Year' ? 'selected' : '' }}>1st Year</option>
                        <option value="2nd Year" {{ old('year_level', $student->year_level) == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                        <option value="3rd Year" {{ old('year_level', $student->year_level) == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                        <option value="4th Year" {{ old('year_level', $student->year_level) == '4th Year' ? 'selected' : '' }}>4th Year</option>
                    </select>
                    @error('year_level') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div class="btn-group">
                    <button type="submit" class="btn-save"><i class="ti ti-device-floppy"></i> Update Student</button>
                    <a href="{{ route('students.index') }}" class="btn-cancel"><i class="ti ti-x"></i> Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>