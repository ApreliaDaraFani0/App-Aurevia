<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Aurevia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="h-screen bg-cover bg-center relative"
      style="background-image: url('{{ asset('images/bg.jpg') }}')">

    <!-- CONTENT -->
    <div class="absolute inset-0 flex items-center justify-center">

        <div class="flex items-center gap-20">

            <!-- LOGO -->
            <div>
                <img src="{{ asset('images/logo.png') }}" class="w-[510px] h-[510px]">
            </div>

            <!-- FORM LOGIN -->
            <div class="bg-[#d9cbb8] p-8 rounded-2xl w-[400px] h-[410px] border-2 border-[#5a4a3f] relative shadow-xl">

                <h2 class="text-3xl font-extrabold text-center">Welcome</h2>

                <p class="text-center text-sm mb-6 text-gray-700">
                    Enter your email and password to login
                </p>

                <!-- SESSION STATUS -->
                @if (session('status'))
                    <div class="mb-4 text-green-600 text-sm">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- EMAIL -->
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email"
                        class="w-full mb-2 px-5 py-2 rounded-full border border-gray-500 bg-[#f2e7d8] focus:outline-none">

                    @error('email')
                        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                    @enderror

                    <!-- PASSWORD -->
                    <input type="password" name="password" placeholder="Password"
                        class="w-full mb-2 px-5 py-2 rounded-full border border-gray-500 bg-[#f2e7d8] focus:outline-none">

                    @error('password')
                        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                    @enderror

                    <!-- OPTIONS -->
                    <div class="flex justify-between text-sm mb-5">
                        <label class="flex items-center gap-1">
                            <input type="checkbox" name="remember">
                            Remember Me
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="hover:underline">
                                Forget Password?
                            </a>
                        @endif
                    </div>

                    <!-- BUTTON -->
                    <button class="w-full bg-[#8b6b52] text-white py-2 rounded-full font-bold border-2 border-black shadow-md hover:opacity-90">
                        Login
                    </button>

                    <!-- REGISTER -->
                    <p class="text-center text-sm mt-4">
                        Don’t have an account?
                        <a href="{{ route('register') }}" class="font-bold">Register</a>
                    </p>

                </form>

            </div>

        </div>

    </div>

</body>
</html>