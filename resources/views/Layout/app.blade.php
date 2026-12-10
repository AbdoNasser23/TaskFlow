
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'TaskFlow')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563EB',
                        dark: '#111827',
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 flex items-center justify-between">

                <!-- Left Side -->
                <div>
                    @auth
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit"
                                class="text-sm font-semibold text-red-600
                                hover:text-red-700 transition">
                                Logout
                            </button>
                        </form>
                    @endauth
                </div>

                <!-- Right Side -->
                <div class="flex items-center gap-3">

                    <div class="text-right">
                        <p class="text-sm font-semibold text-slate-800">
                            @auth
                                {{ auth()->user()->name }}
                            @else
                                Guest
                            @endauth
                        </p>

                        <p class="text-xs text-slate-500">
                            Welcome back
                        </p>
                    </div>

                    <div class="w-10 h-10 rounded-full bg-blue-100
                        flex items-center justify-center
                        text-primary font-bold">
                        @auth
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        @else
                            G
                        @endauth
                    </div>

                </div>

            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        @if(session('success'))
            <div class="mb-6 p-4 rounded-lg bg-green-50
                border border-green-200 text-green-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 rounded-lg bg-red-50
                border border-red-200 text-red-700 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>

    <!-- Footer -->
    <footer class="text-center py-6 text-sm text-slate-400">
        © {{ date('Y') }} TaskFlow. All rights reserved.
    </footer>

</body>
</html>
