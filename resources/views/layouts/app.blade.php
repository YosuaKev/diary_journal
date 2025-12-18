<!DOCTYPE html>
<html lang="en" class="{{ auth()->check() && auth()->user()->theme === 'dark' ? 'dark' : 'light' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Diary Journal')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Crimson+Pro:wght@400;500&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <style>
        :root {
            --primary-color: #7F9CF5;
            --primary-dark: #5A67D8;
            --secondary-color: #F6AD55;
            --background-light: #FFFFFF;
            --background-dark: #1A202C;
            --text-light: #2D3748;
            --text-dark: #F7FAFC;
            --card-light: #F7FAFC;
            --card-dark: #2D3748;
            --border-light: #E2E8F0;
            --border-dark: #4A5568;
        }

        .light {
            --bg-color: var(--background-light);
            --text-color: var(--text-light);
            --card-bg: var(--card-light);
            --border-color: var(--border-light);
            --hover-color: #EDF2F7;
        }

        .dark {
            --bg-color: var(--background-dark);
            --text-color: var(--text-dark);
            --card-bg: var(--card-dark);
            --border-color: var(--border-dark);
            --hover-color: #2D3748;
        }

        * {
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            min-height: 100vh;
            margin: 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .nav-link {
            color: var(--text-color);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            transition: background-color 0.2s;
        }

        .nav-link:hover {
            background-color: var(--hover-color);
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
        }

        .card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .diary-content {
            font-family: 'Crimson Pro', serif;
            font-size: 1.125rem;
            line-height: 1.7;
        }

        .mood-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            background-color: var(--hover-color);
            font-size: 0.875rem;
        }

        .tag {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background-color: var(--primary-color);
            color: white;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .theme-toggle {
            width: 3rem;
            height: 1.5rem;
            background-color: var(--border-color);
            border-radius: 9999px;
            position: relative;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .theme-toggle::after {
            content: '';
            position: absolute;
            top: 0.125rem;
            left: 0.125rem;
            width: 1.25rem;
            height: 1.25rem;
            background-color: white;
            border-radius: 50%;
            transition: transform 0.3s;
        }

        .dark .theme-toggle::after {
            transform: translateX(1.5rem);
        }

        .emoji-picker {
            display: flex;
            gap: 0.5rem;
            margin: 1rem 0;
        }

        .emoji-option {
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.375rem;
            transition: background-color 0.2s;
        }

        .emoji-option:hover, .emoji-option.selected {
            background-color: var(--hover-color);
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <nav style="border-bottom: 1px solid var(--border-color); padding: 1rem 0;">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 2rem;">
                <a href="{{ route('home') }}" style="font-size: 1.5rem; font-weight: bold; text-decoration: none; color: var(--primary-color);">
                    📔 Diary Journal
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                    <a href="{{ route('diaries.index') }}" class="nav-link">My Diaries</a>
                    <a href="{{ route('diaries.create') }}" class="nav-link">New Entry</a>
                @endauth
            </div>
            
            <div style="display: flex; align-items: center; gap: 1rem;">
                @auth
                    <div class="theme-toggle" onclick="toggleTheme()"></div>
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <img src="{{ Auth::user()->avatar_url }}" 
                             alt="Avatar" 
                             style="width: 2rem; height: 2rem; border-radius: 50%;">
                        <span>{{ Auth::user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="nav-link" style="background: none; border: none; cursor: pointer;">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Login</a>
                    <a href="{{ route('register') }}" class="btn-primary">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main style="padding: 2rem 0;">
        <div class="container">
            @if(session('success'))
                <div style="background-color: #48BB78; color: white; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1rem;">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div style="background-color: #F56565; color: white; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1rem;">
                    <ul style="margin: 0; padding-left: 1rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer style="border-top: 1px solid var(--border-color); padding: 2rem 0; text-align: center; color: var(--text-color); opacity: 0.7;">
        <div class="container">
            <p>© {{ date('Y') }} Diary Journal. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function toggleTheme() {
            fetch('{{ route("theme.toggle") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                document.documentElement.classList.toggle('dark');
                document.documentElement.classList.toggle('light');
            });
        }

        function selectEmoji(emoji, inputId) {
            document.getElementById(inputId).value = emoji;
            document.querySelectorAll('.emoji-option').forEach(option => {
                option.classList.remove('selected');
            });
            event.target.classList.add('selected');
        }
    </script>
    
    @stack('scripts')
</body>
</html>