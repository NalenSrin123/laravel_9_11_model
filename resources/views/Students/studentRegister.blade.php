<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'navy': '#1e293b',
                        'navy-light': '#334155',
                        'accent': '#f59e0b',
                        'accent-light': '#fbbf24'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100 min-h-screen py-8 px-4">
 
    <div class="max-w-lg mx-auto">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200/50 overflow-hidden">
           
            <div class="bg-gradient-to-r from-navy to-navy-light px-8 py-8 text-center">
                <h1 class="text-3xl font-bold text-white mb-2">Create Account</h1>
            </div>
            <form class="px-8 py-8 space-y-6">
                <div class="space-y-1">
                    <label for="username" class="block text-sm font-semibold text-navy">
                        Username
                    </label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        required
                        class="w-full px-4 py-2 border-2 border-slate-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent transition-all duration-200 bg-slate-50/50 hover:bg-white"
                        placeholder="Choose a unique username"
                    >
                </div>
                <div class="space-y-1">
                    <label for="email" class="block text-sm font-semibold text-navy">
                        Email Address
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required
                        class="w-full px-4 py-2 border-2 border-slate-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent transition-all duration-200 bg-slate-50/50 hover:bg-white"
                        placeholder="your.email@example.com"
                    >
                </div>
                <div class="space-y-1">
                    <label for="dob" class="block text-sm font-semibold text-navy">
                        Date of Birth
                    </label>
                    <input 
                        type="date" 
                        id="dob" 
                        name="dob" 
                        required
                        class="w-full px-4 py-2 border-2 border-slate-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent transition-all duration-200 bg-slate-50/50 hover:bg-white"
                    >
                </div>
                <div class="space-y-1">
                    <label for="address" class="block text-sm font-semibold text-navy">
                        Address
                    </label>
                    <textarea 
                        id="address" 
                        name="address" 
                        rows="3"
                        required
                        class="w-full px-4 py-2 border-2 border-slate-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent transition-all duration-200 resize-none bg-slate-50/50 hover:bg-white"
                        placeholder="Enter your complete address"
                    ></textarea>
                </div>
                <div class="space-y-1">
                    <label for="major" class="block text-sm font-semibold text-navy">
                        Academic Major
                    </label>
                    <select 
                        id="major" 
                        name="major" 
                        required
                        class="w-full px-4 py-2 border-2 border-slate-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent transition-all duration-200 bg-slate-50/50 hover:bg-white"
                    >
                        <option value="">Select your field of study</option>
                        <option value="computer-science">Computer Science</option>
                        <option value="business">Business Administration</option>
                        <option value="engineering">Engineering</option>
                        <option value="psychology">Psychology</option>
                        <option value="biology">Biology</option>
                        <option value="mathematics">Mathematics</option>
                        <option value="english">English Literature</option>
                        <option value="history">History</option>
                        <option value="art">Fine Arts</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="pt-6">
                    <button 
                        type="submit"
                        class="w-full bg-gradient-to-r from-accent to-accent-light text-white py-4 px-6 rounded-xl hover:from-accent-light hover:to-accent focus:outline-none focus:ring-4 focus:ring-accent/30 transition-all duration-200 font-semibold text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
                    >
                        Create My Account
                    </button>
                </div>
                <div class="text-center pt-6 border-t border-slate-100">
                    <p class="text-slate-600">
                        Already have an account? 
                        <a href="#" class="text-accent hover:text-accent-light font-semibold transition-colors duration-200 hover:underline">Sign in here</a>
                    </p>
                </div>
            </form>
        </div>
        <div class="text-center mt-6">
            <p class="text-sm text-slate-500">By registering, you agree to our Terms of Service and Privacy Policy</p>
        </div>
    </div>
</body>
</html>
