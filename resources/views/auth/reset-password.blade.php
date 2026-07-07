<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password Aurevia</title>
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

            <!-- FORM RESET -->
            <div class="bg-[#d9cbb8] p-8 rounded-2xl w-[400px] border-2 border-[#5a4a3f] shadow-xl">

                <h2 class="text-3xl font-extrabold text-center">Reset Password</h2>

                <p class="text-center text-sm mb-6 text-gray-700">
                    Enter your new password
                </p>

                <form method="POST" action="{{ route('password.store') }}">
                    @csrf

                    <!-- TOKEN (WAJIB, JANGAN DIHAPUS) -->
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <!-- EMAIL -->
                    <input type="email" name="email" value="{{ old('email', $request->email) }}" placeholder="Email"
                        class="w-full mb-2 px-5 py-2 rounded-full border border-gray-500 bg-[#f2e7d8]">

                    @error('email')
                        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                    @enderror

                    <!-- PASSWORD BARU -->
                    <input type="password" name="password" placeholder="New Password"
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
                        Reset Password
                    </button>

                    <!-- BACK LOGIN -->
                    <p class="text-center text-sm mt-4">
                        Back to
                        <a href="{{ route('login') }}" class="font-bold">Login</a>
                    </p>

                </form>

            </div>

        </div>

    </div>

</body>
</html>