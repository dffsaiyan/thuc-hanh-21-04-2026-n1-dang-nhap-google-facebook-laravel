<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Thông tin sinh viên</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --secondary: #ec4899;
            --bg: #f3f4f6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: #1f2937;
            min-height: 100vh;
        }

        nav {
            background: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .logo {
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--primary);
        }

        .container {
            max-width: 800px;
            margin: 3rem auto;
            padding: 0 1rem;
        }

        .profile-card {
            background: white;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 3rem;
            position: relative;
        }

        .profile-header {
            width: 100%;
            height: 120px;
            background: linear-gradient(to right, #4f46e5, #ec4899);
            position: absolute;
            top: 0;
            left: 0;
        }

        .avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid white;
            object-fit: cover;
            position: relative;
            z-index: 1;
            margin-bottom: 1.5rem;
            background: #e5e7eb;
        }

        .info {
            text-align: center;
            z-index: 1;
        }

        h1 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .email {
            color: #6b7280;
            margin-bottom: 1.5rem;
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            width: 100%;
            margin-top: 1rem;
            border-top: 1px solid #f3f4f6;
            padding-top: 2rem;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .label {
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #9ca3af;
            font-weight: 600;
        }

        .value {
            font-size: 1.125rem;
            font-weight: 600;
            color: #374151;
        }

        .logout-btn {
            margin-top: 2.5rem;
            background: #ef4444;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 0.75rem;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .logout-btn:hover {
            background: #dc2626;
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo">SocialAuth</div>
        <div>
            <strong>{{ $user->name }}</strong>
        </div>
    </nav>

    <div class="container">
        <div class="profile-card">
            <div class="profile-header"></div>
            <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name) }}" alt="Avatar" class="avatar">
            
            <div class="info">
                <h1>{{ $user->name }}</h1>
                <p class="email">{{ $user->email }}</p>

                <div class="details-grid">
                    <div class="detail-item">
                        <span class="label">Họ tên sinh viên</span>
                        <span class="value">{{ $user->name }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="label">Mã sinh viên</span>
                        <span class="value">{{ $user->student_id ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="label">Lớp</span>
                        <span class="value">D18CNPM2</span>
                    </div>
                    <div class="detail-item">
                        <span class="label">Provider</span>
                        <span class="value">
                            @if(session('social_provider'))
                                {{ ucfirst(session('social_provider')) }}
                            @elseif($user->google_id && $user->facebook_id)
                                Google & Facebook
                            @elseif($user->google_id)
                                Google
                            @elseif($user->facebook_id)
                                Facebook
                            @else
                                Local
                            @endif
                        </span>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">Đăng xuất</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
