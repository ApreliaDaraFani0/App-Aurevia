<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Aurevia</title>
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

            <!-- FORM REGISTER -->
            <div class="bg-[#d9cbb8] p-8 rounded-2xl w-[400px] border-2 border-[#5a4a3f] relative shadow-xl">

                <h2 class="text-3xl font-extrabold text-center">Register</h2>

                <p class="text-center text-sm mb-6 text-gray-700">
                    Create your account
                </p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- NAME -->
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Full Name"
                        class="w-full mb-2 px-5 py-2 rounded-full border border-gray-500 bg-[#f2e7d8]">

                    @error('name')
                        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                    @enderror

                    <!-- EMAIL -->
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email"
                        class="w-full mb-2 px-5 py-2 rounded-full border border-gray-500 bg-[#f2e7d8]">

                    @error('email')
                        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                    @enderror

                    <!-- PASSWORD -->
                    <input type="password" name="password" placeholder="Password"
                        class="w-full mb-2 px-5 py-2 rounded-full border border-gray-500 bg-[#f2e7d8]">

                    @error('password')
                        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                    @enderror

                    <!-- CONFIRM PASSWORD -->
                    <input type="password" name="password_confirmation" placeholder="Confirm Password"
                        class="w-full mb-4 px-5 py-2 rounded-full border border-gray-500 bg-[#f2e7d8]">

                    @error('password_confirmation')
                        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                    @enderror

                    <!-- BUTTON -->
                    <button class="w-full bg-[#8b6b52] text-white py-2 rounded-full font-bold border-2 border-black shadow-md hover:opacity-90">
                        Register
                    </button>

                    <!-- LOGIN LINK -->
                    <p class="text-center text-sm mt-4">
                        Already have an account?
                        <a href="{{ route('login') }}" class="font-bold">Login</a>
                    </p>

                </form>

            </div>

        </div>

    </div>

</body>
</html>