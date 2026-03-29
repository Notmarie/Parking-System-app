<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login | V&C Parking Specialists</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-slate-100 font-sans">
    <div class="absolute top-6 left-6">
        <a href="index.html" class="text-slate-500 hover:text-blue-600 flex items-center gap-2 transition font-medium">
            <i class="fas fa-arrow-left"></i>
            Back to Website
        </a>
    </div>

    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-200">
            <div class="bg-blue-600 p-8 text-center text-white">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 rounded-2xl backdrop-blur-md mb-4">
                    <i class="fas fa-parking text-3xl"></i>
                </div>
                <h2 class="text-2xl font-bold uppercase tracking-tight">Staff Portal</h2>
                <p class="text-blue-100 text-sm mt-1">V&C Parking Specialists</p>
            </div>

            <div class="p-8">
                <form action="dashboard.php" method="POST" class="space-y-6">

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Username / Clerk ID</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text" name="username" required 
                                class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition placeholder:text-slate-400" 
                                placeholder="Enter your ID">
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="text-sm font-semibold text-slate-700">Password</label>
                            <a href="#" class="text-xs text-blue-600 hover:underline">Forgot?</a>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="password" required 
                                class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition placeholder:text-slate-400" 
                                placeholder="••••••••">
                        </div>
                    </div>

                    <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-blue-200 transition transform active:scale-[0.98]">Sign In
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-xs text-slate-400 flex items-center justify-center gap-2">
                        <i class="fas fa-shield-alt"></i>
                        Authorized Personnel Only
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>