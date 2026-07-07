<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password Aurevia</title>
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

            <!-- FORM -->
            <div class="bg-[#d9cbb8] p-8 rounded-2xl w-[400px] border-2 border-[#5a4a3f] shadow-xl">

                <h2 class="text-3xl font-extrabold text-center">Forgot Password</h2>

                <p class="text-center text-sm mb-6 text-gray-700">
                    Enter your email to receive a reset link
                </p>

                <!-- STATUS SUCCESS -->
                @if (session('status'))
                    <div class="mb-4 text-green-600 text-sm text-center">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <!-- EMAIL -->
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email"
                        class="w-full mb-2 px-5 py-2 rounded-full border border-gray-500 bg-[#f2e7d8]">

                    @error('email')
                        <p class="text-red-500 text-sm mb-4">{{ $message }}</p>
                    @enderror

                    <!-- BUTTON -->
                    <button class="w-full bg-[#8b6b52] text-white py-2 rounded-full font-bold border-2 border-black shadow-md hover:opacity-90">
                        Send Reset Link
                    </button>

                    <!-- BACK TO LOGIN -->
                    <p class="text-center text-sm mt-4">
                        Remember your password?
                        <a href="{{ route('login') }}" class="font-bold">Login</a>
                    </p>

                </form>

            </div>

        </div>

    </div>

</body>
</html>