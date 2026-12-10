
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign Up - TaskFlow</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-20 flex items-center justify-between">

                <a href="{{ url('/') }}"
                    class="flex items-center gap-2">

                    <div class="w-10 h-10 bg-blue-600 rounded-xl
                        flex items-center justify-center text-white
                        font-bold text-xl">
                        ✓
                    </div>

                    <span class="text-xl font-bold text-slate-900">
                        TaskFlow
                    </span>
                </a>

                <a href="{{ route('login') }}"
                    class="text-sm font-semibold text-slate-600
                    hover:text-blue-600 transition">
                    Login
                </a>

            </div>
        </div>
    </nav>

    <!-- Signup Form -->
    <main class="flex-1 flex items-center justify-center
        px-4 py-12">

        <div class="w-full max-w-md">

            <div class="bg-white border border-slate-200
                rounded-2xl shadow-sm p-6 sm:p-8">

                <!-- Heading -->
                <div class="text-center mb-8">

                    <div class="w-14 h-14 bg-blue-50
                        rounded-2xl flex items-center
                        justify-center text-blue-600
                        text-2xl font-bold mx-auto mb-4">
                        ✓
                    </div>

                    <h1 class="text-2xl font-bold text-slate-900">
                        Create Your Account
                    </h1>

                    <p class="text-sm text-slate-500 mt-2">
                        Start organizing your tasks today.
                    </p>

                </div>

                <!-- General Errors -->
                @if($errors->any())
                    <div class="mb-5 p-4 bg-red-50 border
                        border-red-200 rounded-lg">

                        <ul class="text-sm text-red-600 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>
                @endif

                <!-- Form -->
                <form action="{{ route('signup.store') }}"
                    method="POST" class="space-y-5">

                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name"
                            class="block text-sm font-semibold
                            text-slate-700 mb-2">
                            Full Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name') }}"
                            placeholder="Enter your full name"
                            required
                            autocomplete="name"
                            class="w-full px-4 py-3 border
                            border-slate-300 rounded-lg outline-none
                            focus:ring-2 focus:ring-blue-500
                            focus:border-blue-500 transition
                            @error('name') border-red-500 @enderror"
                        >

                        @error('name')
                            <p class="text-xs text-red-600 mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email"
                            class="block text-sm font-semibold
                            text-slate-700 mb-2">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            placeholder="example@email.com"
                            required
                            autocomplete="email"
                            class="w-full px-4 py-3 border
                            border-slate-300 rounded-lg outline-none
                            focus:ring-2 focus:ring-blue-500
                            focus:border-blue-500 transition
                            @error('email') border-red-500 @enderror"
                        >

                        @error('email')
                            <p class="text-xs text-red-600 mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password"
                            class="block text-sm font-semibold
                            text-slate-700 mb-2">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Create a password"
                            required
                            autocomplete="new-password"
                            class="w-full px-4 py-3 border
                            border-slate-300 rounded-lg outline-none
                            focus:ring-2 focus:ring-blue-500
                            focus:border-blue-500 transition
                            @error('password') border-red-500 @enderror"
                        >

                        @error('password')
                            <p class="text-xs text-red-600 mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation"
                            class="block text-sm font-semibold
                            text-slate-700 mb-2">
                            Confirm Password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            placeholder="Confirm your password"
                            required
                            autocomplete="new-password"
                            class="w-full px-4 py-3 border
                            border-slate-300 rounded-lg outline-none
                            focus:ring-2 focus:ring-blue-500
                            focus:border-blue-500 transition"
                        >
                    </div>

                    <!-- Submit -->
                    <button type="submit"
                        class="w-full bg-blue-600
                        hover:bg-blue-700 text-white
                        font-semibold py-3 rounded-lg
                        transition shadow-sm">

                        Create Account
                    </button>

                </form>

                <!-- Login Link -->
                <div class="text-center mt-7">
                    <p class="text-sm text-slate-500">
                        Already have an account?

                        <a href="{{ route('login') }}"
                            class="text-blue-600 font-semibold
                            hover:text-blue-700">
                            Login
                        </a>
                    </p>
                </div>

            </div>

            <p class="text-center text-xs text-slate-400 mt-6">
                © {{ date('Y') }} TaskFlow. All rights reserved.
            </p>

        </div>

    </main>

</body>
</html>
