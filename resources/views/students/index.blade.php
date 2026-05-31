<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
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
        .content { padding: 24px; }
        .alert { background: #eaf3de; color: #3b6d11; padding: 12px 16px; border-radius: 8px; border-left: 3px solid #639922; margin-bottom: 20px; font-size: 13px; display: flex; align-items: center; gap: 8px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .page-header h2 { font-size: 15px; font-weight: 500; color: #041F48; }
        .btn-add { background: #1670ee; color: white; padding: 8px 16px; border-radius: 8px; font-size: 13px; border: none; cursor: pointer; display: flex; align-items: center; gap: 6px; text-decoration: none; }
        .btn-add:hover { background: #1260cc; }
        .card { background: #FFFEFE; border: 1px solid #e8e8e8; border-radius: 12px; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { padding: 11px 16px; background: #F6F7F9; color: #999; font-size: 11px; font-weight: 500; text-align: left; }
        td { padding: 12px 16px; font-size: 13px; color: #333; border-bottom: 1px solid #f5f5f5; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafbff; }
        .id-badge { background: #e8f0fe; color: #185fa5; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
        .course-badge { background: #f0f4f8; color: #041F48; padding: 3px 10px; border-radius: 20px; font-size: 11px; }
        .year-badge { background: #eaf3de; color: #3b6d11; padding: 3px 10px; border-radius: 20px; font-size: 11px; }
        .actions { display: flex; gap: 6px; align-items: center; }
        .btn-icon { width: 30px; height: 30px; border-radius: 8px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; }
        .btn-icon i { font-size: 16px; }
        .btn-edit { background: #e8f0fe; color: #1670ee; }
        .btn-edit:hover { background: #bbdefb; }
        .btn-del { background: #fdecea; color: #c62828; }
        .btn-del:hover { background: #ffcdd2; }
        .empty { text-align: center; padding: 50px; color: #aaa; font-size: 14px; }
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
            <h1>Students</h1>
            <p>Manage all student records</p>
        </div>
        <div class="topbar-right">
            <div class="avatar"><i class="ti ti-user"></i></div>
            <span class="admin-name">Admin</span>
        </div>
    </div>
    <div class="content">
        @if(session('success'))
            <div class="alert"><i class="ti ti-circle-check"></i> {{ session('success') }}</div>
        @endif
        <div class="page-header">
            <h2>All Students</h2>
            <a href="{{ route('students.create') }}" class="btn-add"><i class="ti ti-plus"></i> Add Student</a>
        </div>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Name</th><th>Email</th><th>Age</th><th>Course</th><th>Year Level</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td><span class="id-badge">{{ $student->id }}</span></td>
                        <td><strong>{{ $student->name }}</strong></td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->age }}</td>
                        <td><span class="course-badge">{{ $student->course }}</span></td>
                        <td><span class="year-badge">{{ $student->year_level }}</span></td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('students.edit', $student) }}" class="btn-icon btn-edit" title="Edit"><i class="ti ti-edit"></i></a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this student?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon btn-del" title="Delete"><i class="ti ti-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="empty">📭 No students found. Add your first student!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>