<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Management System</title>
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
        .topbar { background: #FFFEFE; border-bottom: 1px solid #e8e8e8; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 10; }
        .topbar-left h1 { font-size: 15px; font-weight: 500; color: #041F48; }
        .topbar-left p { font-size: 11px; color: #999; margin-top: 1px; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .avatar { width: 32px; height: 32px; background: #1670ee; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .avatar i { color: white; font-size: 16px; }
        .admin-name { font-size: 13px; color: #041F48; font-weight: 500; }
        .content { padding: 20px 24px; display: flex; flex-direction: column; gap: 16px; }

        /* WELCOME */
        .welcome { background: linear-gradient(135deg, #041F48, #1670ee); border-radius: 12px; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; }
        .welcome h2 { color: white; font-size: 16px; font-weight: 500; margin: 0 0 4px; }
        .welcome p { color: rgba(255,255,255,0.65); font-size: 12px; margin: 0; }
        .welcome i { font-size: 40px; opacity: 0.2; color: white; }

        /* STAT CARDS - horizontal like PSU */
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
        .stat { background: #FFFEFE; border: 1px solid #e8e8e8; border-radius: 12px; padding: 14px 16px; display: flex; align-items: center; gap: 14px; }
        .stat-icon { width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .stat-icon i { font-size: 22px; }
        .stat-icon.blue { background: #e8f0fe; } .stat-icon.blue i { color: #1670ee; }
        .stat-icon.green { background: #eaf3de; } .stat-icon.green i { color: #43a047; }
        .stat-icon.orange { background: #fff3e0; } .stat-icon.orange i { color: #e65100; }
        .stat-icon.purple { background: #f3e5f5; } .stat-icon.purple i { color: #7b1fa2; }
        .stat-value { font-size: 22px; font-weight: 700; color: #041F48; line-height: 1; margin-bottom: 3px; }
        .stat-label { font-size: 11px; color: #999; margin-bottom: 1px; }
        .stat-sub { font-size: 10px; color: #bbb; }

        /* CHART CARDS */
        .charts { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .card { background: #FFFEFE; border: 1px solid #e8e8e8; border-radius: 12px; padding: 18px; }
        .card-title { font-size: 14px; font-weight: 500; color: #041F48; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
        .card-title i { color: #1670ee; font-size: 18px; }
        .bar-row { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
        .bar-label { font-size: 12px; color: #555; width: 70px; flex-shrink: 0; }
        .bar-wrap { flex: 1; height: 8px; background: #f0f0f0; border-radius: 4px; overflow: hidden; }
        .bar-fill { height: 100%; border-radius: 4px; }
        .bar-fill.blue { background: #1670ee; }
        .bar-fill.green { background: #43a047; }
        .bar-count { font-size: 12px; font-weight: 500; color: #041F48; width: 20px; text-align: right; }

        /* RECENT TABLE */
        .full-card { background: #FFFEFE; border: 1px solid #e8e8e8; border-radius: 12px; overflow: hidden; }
        .full-card-header { padding: 14px 18px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; }
        .full-card-header span { font-size: 14px; font-weight: 500; color: #041F48; display: flex; align-items: center; gap: 8px; }
        .full-card-header span i { color: #1670ee; font-size: 18px; }
        .view-all { font-size: 12px; color: #1670ee; background: #e8f0fe; padding: 4px 12px; border-radius: 20px; text-decoration: none; }
        table { width: 100%; border-collapse: collapse; }
        th { padding: 10px 16px; background: #F6F7F9; color: #999; font-size: 11px; font-weight: 500; text-align: left; }
        td { padding: 12px 16px; font-size: 13px; color: #333; border-bottom: 1px solid #f5f5f5; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafbff; }
        .cb { padding: 3px 10px; border-radius: 20px; font-size: 11px; }
        .cb-blue { background: #e8f0fe; color: #1670ee; }
        .cb-green { background: #eaf3de; color: #3b6d11; }
        .num-badge { background: #f0f4f8; color: #041F48; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <img src="{{ asset('a7d49b32-bdbe-4709-a83e-3d2a9b84ecf1.jpg') }}" alt="Logo">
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
    <a href="{{ route('dashboard') }}" class="nav-item active"><i class="ti ti-layout-dashboard"></i> Dashboard</a>
    <a href="{{ route('students.index') }}" class="nav-item"><i class="ti ti-users"></i> Students</a>
    <a href="{{ route('students.create') }}" class="nav-item"><i class="ti ti-user-plus"></i> Add Student</a>
    <div class="sidebar-spacer"></div>
    <div class="nav-bottom">
        <a href="#" class="nav-item"><i class="ti ti-logout"></i> Logout</a>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <div class="topbar-left">
            <h1>Dashboard</h1>
            <p>Welcome back, Admin! Here's an overview.</p>
        </div>
        <div class="topbar-right">
            <div class="avatar"><i class="ti ti-user"></i></div>
            <span class="admin-name">Admin</span>
        </div>
    </div>

    <div class="content">

        <div class="welcome">
            <div>
                <h2>Welcome back, Admin! 👋</h2>
                <p>Northern Coast State University — Student Management System</p>
            </div>
            <i class="ti ti-school"></i>
        </div>

        <div class="stats">
            <div class="stat">
                <div class="stat-icon blue"><i class="ti ti-users"></i></div>
                <div>
                    <div class="stat-value">{{ $totalStudents }}</div>
                    <div class="stat-label">Total Students</div>
                    <div class="stat-sub">All enrolled</div>
                </div>
            </div>
            <div class="stat">
                <div class="stat-icon green"><i class="ti ti-book"></i></div>
                <div>
                    <div class="stat-value">{{ $totalCourses }}</div>
                    <div class="stat-label">Total Courses</div>
                    <div class="stat-sub">Active programs</div>
                </div>
            </div>
            <div class="stat">
                <div class="stat-icon orange"><i class="ti ti-calendar"></i></div>
                <div>
                    <div class="stat-value">{{ $byYear->count() }}</div>
                    <div class="stat-label">Year Levels</div>
                    <div class="stat-sub">Active levels</div>
                </div>
            </div>
            <div class="stat">
                <div class="stat-icon purple"><i class="ti ti-chart-bar"></i></div>
                <div>
                    <div class="stat-value">{{ $averageAge }}</div>
                    <div class="stat-label">Average Age</div>
                    <div class="stat-sub">Years old</div>
                </div>
            </div>
        </div>

        <div class="charts">
            <div class="card">
                <div class="card-title"><i class="ti ti-book"></i> Students by Course</div>
                @forelse($byCourse as $item)
                <div class="bar-row">
                    <span class="bar-label">{{ $item->course }}</span>
                    <div class="bar-wrap">
                        <div class="bar-fill blue" style="width: {{ $totalStudents > 0 ? ($item->total / $totalStudents) * 100 : 0 }}%"></div>
                    </div>
                    <span class="bar-count">{{ $item->total }}</span>
                </div>
                @empty
                <p style="color:#aaa;font-size:13px;">No data yet.</p>
                @endforelse
            </div>
            <div class="card">
                <div class="card-title"><i class="ti ti-calendar"></i> Students by Year Level</div>
                @forelse($byYear as $item)
                <div class="bar-row">
                    <span class="bar-label">{{ $item->year_level }}</span>
                    <div class="bar-wrap">
                        <div class="bar-fill green" style="width: {{ $totalStudents > 0 ? ($item->total / $totalStudents) * 100 : 0 }}%"></div>
                    </div>
                    <span class="bar-count">{{ $item->total }}</span>
                </div>
                @empty
                <p style="color:#aaa;font-size:13px;">No data yet.</p>
                @endforelse
            </div>
        </div>

        <div class="full-card">
            <div class="full-card-header">
                <span><i class="ti ti-clock"></i> Recent Students</span>
                <a href="{{ route('students.index') }}" class="view-all">View all →</a>
            </div>
            <table>
                <thead>
                    <tr><th>#</th><th>Name</th><th>Email</th><th>Course</th><th>Year Level</th><th>Age</th></tr>
                </thead>
                <tbody>
                    @foreach(App\Models\Student::latest()->take(5)->get() as $student)
                    <tr>
                        <td><span class="num-badge">{{ $student->id }}</span></td>
                        <td><strong>{{ $student->name }}</strong></td>
                        <td>{{ $student->email }}</td>
                        <td><span class="cb cb-blue">{{ $student->course }}</span></td>
                        <td><span class="cb cb-green">{{ $student->year_level }}</span></td>
                        <td>{{ $student->age }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>
</body>
</html>