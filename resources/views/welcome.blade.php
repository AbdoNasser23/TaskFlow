
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TaskFlow - Manage Your Tasks</title>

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

<body class="bg-white text-slate-800 min-h-screen">

    <!-- Navbar -->
    <nav class="border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-20 flex items-center justify-between">

                <a href="{{ url('/') }}"
                    class="flex items-center gap-2">

                    <div class="w-10 h-10 bg-primary rounded-xl
                        flex items-center justify-center text-white">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-6 h-6" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>

                    <span class="text-xl font-bold text-dark">
                        TaskFlow
                    </span>
                </a>

                <div class="flex items-center gap-3">

                    <a href="{{ route('login') }}"
                        class="text-sm font-semibold text-slate-600
                        hover:text-primary transition">
                        Login
                    </a>

                    <a href="{{ route('signup') }}"
                        class="bg-primary hover:bg-blue-700
                        text-white px-4 sm:px-5 py-2.5
                        rounded-lg text-sm font-semibold transition">
                        Get Started
                    </a>

                </div>

            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <section class="min-h-[75vh] flex items-center py-16">

            <div class="grid grid-cols-1 lg:grid-cols-2
                gap-16 items-center w-full">

                <!-- Content -->
                <div>

                    <span class="inline-flex items-center gap-2
                        bg-blue-50 text-primary px-4 py-2
                        rounded-full text-sm font-semibold mb-6">

                        <span class="w-2 h-2 bg-primary rounded-full"></span>
                        Simple task management
                    </span>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl
                        font-extrabold text-dark leading-tight">

                        Organize Your Tasks.
                        <span class="text-primary">
                            Achieve More.
                        </span>

                    </h1>

                    <p class="text-slate-500 text-base sm:text-lg
                        leading-relaxed mt-6 max-w-xl">

                        Take control of your day with TaskFlow.
                        Organize your tasks, track your progress,
                        and focus on what really matters.

                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 mt-9">

                        <a href="{{ route('signup') }}"
                            class="bg-primary hover:bg-blue-700
                            text-white px-7 py-3.5 rounded-xl
                            font-semibold text-center transition shadow-lg
                            shadow-blue-100">

                            Start Managing Tasks
                        </a>

                        <a href="{{ route('login') }}"
                            class="border border-slate-200
                            hover:bg-slate-50 px-7 py-3.5
                            rounded-xl font-semibold text-center transition">

                            Sign In
                        </a>

                    </div>

                    <div class="flex flex-wrap gap-6 mt-10
                        text-sm text-slate-500">

                        <span class="flex items-center gap-2">
                            <span class="text-green-500">✓</span>
                            Easy to use
                        </span>

                        <span class="flex items-center gap-2">
                            <span class="text-green-500">✓</span>
                            Stay organized
                        </span>

                        <span class="flex items-center gap-2">
                            <span class="text-green-500">✓</span>
                            Track progress
                        </span>

                    </div>

                </div>

                <!-- Illustration -->
                <div class="relative">

                    <div class="absolute inset-0 bg-blue-100
                        rounded-full blur-3xl opacity-50">
                    </div>

                    <div class="relative bg-slate-50 border
                        border-slate-200 rounded-3xl p-5 sm:p-8
                        shadow-xl">

                        <div class="flex items-center justify-between mb-8">

                            <div>
                                <p class="text-sm text-slate-500">
                                    Welcome back
                                </p>

                                <h2 class="text-2xl font-bold text-dark mt-1">
                                    My Tasks
                                </h2>
                            </div>

                            <div class="w-11 h-11 bg-blue-100
                                rounded-full flex items-center
                                justify-center text-primary">
                                ✓
                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-6">

                            <div class="bg-white border border-slate-100
                                rounded-xl p-4">
                                <p class="text-sm text-slate-500">
                                    Total Tasks
                                </p>

                                <p class="text-3xl font-bold mt-2">12</p>
                            </div>

                            <div class="bg-white border border-slate-100
                                rounded-xl p-4">
                                <p class="text-sm text-slate-500">
                                    Completed
                                </p>

                                <p class="text-3xl font-bold
                                    text-green-600 mt-2">08</p>
                            </div>

                        </div>

                        <div class="bg-white border border-slate-100
                            rounded-xl p-5 space-y-5">

                            <div class="flex items-center justify-between">
                                <h3 class="font-bold text-dark">
                                    Today's Tasks
                                </h3>

                                <span class="text-xs text-primary font-semibold">
                                    View all
                                </span>
                            </div>

                            <div class="flex items-center gap-3">

                                <div class="w-5 h-5 border-2
                                    border-green-500 rounded-md
                                    flex items-center justify-center
                                    text-green-500 text-xs">
                                    ✓
                                </div>

                                <div class="flex-1">
                                    <p class="text-sm font-semibold
                                        line-through text-slate-400">
                                        Complete project design
                                    </p>

                                    <p class="text-xs text-slate-400 mt-1">
                                        Completed
                                    </p>
                                </div>

                                <span class="text-xs text-green-600">
                                    Done
                                </span>

                            </div>

                            <div class="flex items-center gap-3">

                                <div class="w-5 h-5 border-2
                                    border-primary rounded-md">
                                </div>

                                <div class="flex-1">
                                    <p class="text-sm font-semibold">
                                        Study Laravel
                                    </p>

                                    <p class="text-xs text-slate-400 mt-1">
                                        Development
                                    </p>
                                </div>

                                <span class="text-xs text-blue-600">
                                    Active
                                </span>

                            </div>

                            <div class="flex items-center gap-3">

                                <div class="w-5 h-5 border-2
                                    border-slate-300 rounded-md">
                                </div>

                                <div class="flex-1">
                                    <p class="text-sm font-semibold">
                                        Read a book
                                    </p>

                                    <p class="text-xs text-slate-400 mt-1">
                                        Personal
                                    </p>
                                </div>

                                <span class="text-xs text-slate-400">
                                    Pending
                                </span>

                            </div>

                        </div>

                        <div class="mt-5 bg-blue-50 rounded-xl p-4">
                            <div class="flex justify-between text-sm mb-3">
                                <span class="font-semibold text-dark">
                                    Daily Progress
                                </span>

                                <span class="text-primary font-bold">
                                    67%
                                </span>
                            </div>

                            <div class="h-2 bg-blue-100 rounded-full
                                overflow-hidden">
                                <div class="h-full bg-primary
                                    rounded-full w-2/3">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </section>

    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-100 py-6">
        <p class="text-center text-sm text-slate-400">
            © {{ date('Y') }} TaskFlow. All rights reserved.
        </p>
    </footer>

</body>
</html>
