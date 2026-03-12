@php
    use App\Models\Teacher;
    use App\Models\Announcement;
    use App\Models\Student;
    use App\Models\Section;
    
    $announcements = Announcement::latest()->take(6)->get();
    $teachers = Teacher::all();
    $students = Student::whereHas('enrollments', function($q) {
        $q->where('status', 'enrolled');
    })->get();
    $sections = Section::whereHas('schoolYear', function($q) {
        $q->where('is_active', true);
    })->get();
    
    $principal = $teachers->where('position', 'Principal')->first();
    $vicePrincipals = $teachers->whereIn('position', ['Vice Principal', 'Assistant Principal']);
    $teachingStaff = $teachers->whereNotIn('position', ['Principal', 'Vice Principal', 'Assistant Principal']);
@endphp

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugawe Elementary School | Official Website</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Modern Color Palette - Teal & Coral Theme */
        :root {
            --primary: #0d9488;      /* Teal 600 */
            --primary-dark: #0f766e; /* Teal 700 */
            --primary-light: #14b8a6; /* Teal 500 */
            --accent: #f97316;       /* Orange 500 */
            --accent-light: #fb923c; /* Orange 400 */
            --bg-warm: #fdf8f6;      /* Warm off-white */
            --text-dark: #1e293b;    /* Slate 800 */
            --text-muted: #64748b;   /* Slate 500 */
        }

        .grain {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 50;
            opacity: 0.02;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
        }

        /* Animated Background */
        .hero-bg {
            background: linear-gradient(135deg, #f0fdfa 0%, #fdf8f6 50%, #fff7ed 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-bg::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(20, 184, 166, 0.15) 0%, transparent 70%);
            animation: float 20s infinite ease-in-out;
        }

        .hero-bg::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.1) 0%, transparent 70%);
            animation: float 25s infinite ease-in-out reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(30px, -30px) scale(1.1); }
        }

        /* Glassmorphism */
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .glass-dark {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Text Balance */
        .text-balance { text-wrap: balance; }
        
        /* Card Hover Effects */
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px -15px rgba(13, 148, 136, 0.15);
        }

        /* Primary Button */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        .btn-primary:hover::before {
            left: 100%;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px -10px rgba(13, 148, 136, 0.4);
        }

        /* Accent Button */
        .btn-accent {
            background: linear-gradient(135deg, var(--accent) 0%, #ea580c 100%);
            transition: all 0.3s ease;
        }
        .btn-accent:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px -10px rgba(249, 115, 22, 0.4);
        }

        /* Navigation Link Animation */
        .nav-link {
            position: relative;
            color: var(--text-muted);
            transition: color 0.3s;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
            border-radius: 2px;
        }
        .nav-link:hover {
            color: var(--primary-dark);
        }
        .nav-link:hover::after {
            width: 100%;
        }

        /* Side Panel Animation */
        .side-panel {
            position: fixed;
            top: 0;
            right: -100%;
            width: 100%;
            max-width: 480px;
            height: 100vh;
            background: white;
            z-index: 100;
            transition: right 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: -10px 0 40px rgba(0,0,0,0.1);
            overflow-y: auto;
        }

        .side-panel.active {
            right: 0;
        }

        .side-panel-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 99;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .side-panel-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* Form Slide Animation */
        .form-container {
            position: relative;
            overflow: hidden;
            min-height: 400px;
        }

        .form-slide {
            position: absolute;
            width: 100%;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0;
            transform: translateX(50px);
            pointer-events: none;
        }

        .form-slide.active {
            opacity: 1;
            transform: translateX(0);
            pointer-events: all;
            position: relative;
        }

        .form-slide.exit-left {
            opacity: 0;
            transform: translateX(-50px);
        }

        /* Decorative Elements */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(40px);
            opacity: 0.4;
            animation: blob-float 10s infinite ease-in-out;
        }

        @keyframes blob-float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }

        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Stats Counter Animation */
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            border: 1px solid rgba(13, 148, 136, 0.1);
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            border-color: rgba(13, 148, 136, 0.3);
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Input Focus Effects */
        .input-field {
            transition: all 0.3s ease;
            border: 2px solid #e2e8f0;
        }
        .input-field:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
        }

        /* Toggle Switch */
        .toggle-switch {
            position: relative;
            width: 200px;
            height: 44px;
            background: #f1f5f9;
            border-radius: 22px;
            padding: 4px;
            cursor: pointer;
        }
        .toggle-slider {
            position: absolute;
            width: 96px;
            height: 36px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            left: 4px;
        }
        .toggle-switch.signup .toggle-slider {
            transform: translateX(96px);
        }
        .toggle-text {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 14px;
            font-weight: 600;
            transition: color 0.3s;
            z-index: 1;
        }
        .toggle-text.signin {
            left: 24px;
            color: var(--primary);
        }
        .toggle-text.signup {
            right: 24px;
            color: var(--text-muted);
        }
        .toggle-switch.signup .toggle-text.signin {
            color: var(--text-muted);
        }
        .toggle-switch.signup .toggle-text.signup {
            color: var(--primary);
        }
    </style>
</head>

<body class="antialiased text-slate-800 bg-white">

    <div class="grain"></div>

    <!-- Navigation -->
    <nav class="fixed w-full z-40 glass border-b border-slate-200/60">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center h-20">
                <a href="#" class="flex items-center gap-3 group">
                    <div class="relative">
                        <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="h-12 w-12 rounded-xl object-cover shadow-lg group-hover:scale-105 transition-transform">
                        <div class="absolute inset-0 bg-teal-500/20 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    <div class="hidden sm:block">
                        <p class="text-base font-bold text-slate-900 leading-tight">Tugawe Elementary School</p>
                        <p class="text-xs text-teal-600 font-medium">DepEd Negros Oriental</p>
                    </div>
                </a>

                <div class="hidden md:flex items-center gap-8">
                    <a href="#about" class="nav-link text-sm font-medium">About</a>
                    <a href="#announcements" class="nav-link text-sm font-medium">Announcements</a>
                    <a href="#faculty" class="nav-link text-sm font-medium">Faculty</a>
                    <button onclick="openAuthPanel('login')" class="btn-primary text-white text-sm font-semibold px-6 py-2.5 rounded-full shadow-lg shadow-teal-500/30">
                        Sign In
                    </button>
                </div>

                <button onclick="toggleMobileMenu()" class="md:hidden p-2 text-slate-600 hover:text-teal-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden glass border-t border-slate-200">
            <div class="px-6 py-4 space-y-3">
                <a href="#about" class="block text-sm font-medium text-slate-600 py-2 hover:text-teal-600">About</a>
                <a href="#announcements" class="block text-sm font-medium text-slate-600 py-2 hover:text-teal-600">Announcements</a>
                <a href="#faculty" class="block text-sm font-medium text-slate-600 py-2 hover:text-teal-600">Faculty</a>
                <button onclick="openAuthPanel('login')" class="w-full btn-primary text-white text-sm font-semibold px-5 py-3 rounded-full mt-2 shadow-lg shadow-teal-500/30">
                    Sign In to Portal
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-bg min-h-screen flex items-center pt-20 relative">
        <!-- Decorative Blobs -->
        <div class="blob bg-teal-300 w-96 h-96 top-20 -left-20"></div>
        <div class="blob bg-orange-300 w-80 h-80 bottom-20 right-10 animation-delay-2000"></div>
        
        <div class="max-w-7xl mx-auto px-6 py-20 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-teal-50 border border-teal-100 mb-6">
                        <span class="w-2 h-2 rounded-full bg-teal-500 animate-pulse"></span>
                        <span class="text-sm font-semibold text-teal-700">Department of Education • Region VII</span>
                    </div>
                    
                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold text-slate-900 leading-[1.1] mb-6 text-balance">
                        Building <span class="gradient-text">foundations</span> for lifelong learning
                    </h1>
                    
                    <p class="text-lg md:text-xl text-slate-600 mb-8 leading-relaxed text-balance max-w-xl">
                        Tugawe Elementary School provides quality basic education to the children of 
                        Dauin, Negros Oriental. Committed to academic excellence and holistic development.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button onclick="openAuthPanel('login')" class="btn-primary text-white px-8 py-4 rounded-full font-semibold inline-flex items-center justify-center gap-2 shadow-xl shadow-teal-500/30 text-base">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            Student Portal
                        </button>
                        <a href="#announcements" class="px-8 py-4 rounded-full font-semibold text-slate-700 bg-white border-2 border-slate-200 hover:border-teal-500 hover:text-teal-600 inline-flex items-center justify-center gap-2 transition-all shadow-lg hover:shadow-xl">
                            Latest Updates
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                    </div>

                    <!-- Quick Stats -->
                    <div class="grid grid-cols-3 gap-4 mt-12 pt-8 border-t border-slate-200/60">
                        <div>
                            <p class="text-3xl font-bold text-teal-600">{{ $students->count() }}+</p>
                            <p class="text-sm text-slate-500 font-medium">Students</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-orange-500">{{ $teachers->count() }}+</p>
                            <p class="text-sm text-slate-500 font-medium">Teachers</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-teal-600">{{ $sections->count() }}</p>
                            <p class="text-sm text-slate-500 font-medium">Sections</p>
                        </div>
                    </div>
                </div>

                <!-- Hero Image/Illustration Area -->
                <div class="relative hidden lg:block">
                    <div class="relative z-10 bg-white p-4 rounded-3xl shadow-2xl rotate-2 hover:rotate-0 transition-transform duration-500">
                        <div class="aspect-[4/3] bg-gradient-to-br from-teal-50 to-orange-50 rounded-2xl overflow-hidden relative">
                            <img src="{{ asset('images/logo.jpg') }}" alt="School Campus" class="w-full h-full object-cover opacity-90">
                            <div class="absolute inset-0 bg-gradient-to-t from-teal-900/20 to-transparent"></div>
                        </div>
                    </div>
                    <!-- Floating Card -->
                    <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-2xl shadow-xl border border-slate-100 z-20 max-w-xs animate-bounce" style="animation-duration: 3s;">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-900">DepEd Certified</p>
                                <p class="text-xs text-slate-500">Excellence in Education</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-24 bg-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-teal-50/50 to-transparent"></div>
        
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="order-2 lg:order-1 relative">
                    <div class="aspect-[4/3] bg-gradient-to-br from-teal-100 to-orange-100 rounded-3xl overflow-hidden shadow-2xl relative group">
                        <img src="{{ asset('images/logo.jpg') }}" alt="School Campus" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-teal-900/30 to-transparent"></div>
                    </div>
                    
                    <!-- Mission Card -->
                    <div class="absolute -bottom-8 -right-8 bg-white p-8 rounded-2xl shadow-2xl border border-slate-100 max-w-sm z-10">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-teal-500 to-teal-600 flex items-center justify-center mb-4 shadow-lg shadow-teal-500/30">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <p class="text-lg font-bold text-slate-900 mb-2">Our Mission</p>
                        <p class="text-slate-600 leading-relaxed">
                            To provide quality basic education that is accessible to all learners in our community.
                        </p>
                    </div>
                </div>

                <div class="order-1 lg:order-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-50 border border-orange-100 mb-4">
                        <span class="text-xs font-bold text-orange-600 uppercase tracking-wider">About Our School</span>
                    </div>
                    
                    <h2 class="text-4xl md:text-5xl font-bold text-slate-900 mb-6 text-balance leading-tight">
                        Dedicated to nurturing <span class="text-teal-600">young minds</span> in the heart of Dauin
                    </h2>
                    
                    <div class="prose prose-slate text-slate-600 text-lg leading-relaxed space-y-4">
                        <p>
                            Tugawe Elementary School is a public educational institution under the Department of Education, 
                            serving the elementary education needs of Barangay Tugawe and neighboring communities in Dauin, Negros Oriental.
                        </p>
                        <p>
                            Our school is committed to providing accessible, quality basic education that develops 
                            academically competent, socially responsible, and morally upright individuals.
                        </p>
                    </div>
                    
                    <div class="mt-10 grid grid-cols-2 gap-6">
                        <div class="stat-card">
                            <p class="text-sm text-slate-500 mb-1 font-medium">School ID</p>
                            <p class="text-xl font-bold text-slate-900">120231</p>
                        </div>
                        <div class="stat-card">
                            <p class="text-sm text-slate-500 mb-1 font-medium">District</p>
                            <p class="text-xl font-bold text-slate-900">Dauin District</p>
                        </div>
                        <div class="stat-card">
                            <p class="text-sm text-slate-500 mb-1 font-medium">Division</p>
                            <p class="text-xl font-bold text-slate-900">Negros Oriental</p>
                        </div>
                        <div class="stat-card">
                            <p class="text-sm text-slate-500 mb-1 font-medium">Region</p>
                            <p class="text-xl font-bold text-slate-900">VII - Central Visayas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Announcements Section -->
    <section id="announcements" class="py-24 bg-slate-50 relative">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-teal-50 border border-teal-100 mb-4">
                        <span class="text-xs font-bold text-teal-600 uppercase tracking-wider">School Updates</span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-bold text-slate-900">Announcements</h2>
                </div>
                @if($announcements->count() > 3)
                <button onclick="openModal('allAnnouncementsModal')" class="group flex items-center gap-2 text-sm font-semibold text-teal-600 hover:text-teal-700 transition-colors bg-white px-4 py-2 rounded-full shadow-md hover:shadow-lg">
                    View all updates
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </button>
                @endif
            </div>

            @if($announcements->count())
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($announcements->take(3) as $announcement)
                <article class="bg-white rounded-2xl p-6 card-hover border border-slate-100 relative overflow-hidden group">
                    <div class="absolute top-0 left-0 w-1 h-full bg-gradient-to-b from-teal-500 to-teal-600 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-2 h-2 rounded-full bg-orange-400"></div>
                        <time class="text-sm font-semibold text-slate-400">
                            {{ $announcement->created_at->format('F d, Y') }}
                        </time>
                    </div>
                    
                    <h3 class="text-xl font-bold text-slate-900 mb-3 line-clamp-2 group-hover:text-teal-600 transition-colors">
                        {{ $announcement->title }}
                    </h3>
                    
                    <p class="text-slate-600 line-clamp-3 mb-6 leading-relaxed">
                        {{ $announcement->content }}
                    </p>
                    
                    <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-teal-100 to-teal-200 flex items-center justify-center text-sm font-bold text-teal-700">
                            {{ substr($announcement->user->name, 0, 1) }}
                        </div>
                        <div>
                            <span class="text-sm font-semibold text-slate-900 block">{{ $announcement->user->name }}</span>
                            <span class="text-xs text-slate-500">Administrator</span>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
            @else
            <div class="text-center py-16 bg-white rounded-2xl border border-slate-100 shadow-sm">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-slate-100 flex items-center justify-center">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
                <p class="text-slate-500 font-medium">No announcements posted at this time.</p>
            </div>
            @endif
        </div>
    </section>

    <!-- Faculty Section -->
    <section id="faculty" class="py-24 bg-white relative overflow-hidden">
        <div class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-teal-50/30 to-transparent"></div>
        
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-50 border border-orange-100 mb-4">
                    <span class="text-xs font-bold text-orange-600 uppercase tracking-wider">Our People</span>
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-slate-900 mb-6">School Faculty & Staff</h2>
                <p class="text-lg text-slate-600 leading-relaxed">
                    Meet the dedicated educators and administrators committed to providing 
                    quality education to our learners.
                </p>
            </div>

            @if($teachers->count())
            <!-- Principal -->
            @if($principal)
            <div class="flex justify-center mb-16">
                <div class="text-center group">
                    <div class="relative inline-block mb-6">
                        <div class="absolute inset-0 bg-gradient-to-br from-teal-400 to-orange-400 rounded-3xl rotate-6 opacity-20 group-hover:rotate-12 transition-transform"></div>
                        <div class="relative w-40 h-40 mx-auto rounded-3xl overflow-hidden bg-slate-100 shadow-2xl border-4 border-white">
                            <img src="{{ $principal->photo ? asset('storage/'.$principal->photo) : asset('images/photo-placeholder.png') }}" 
                                 alt="{{ $principal->first_name }} {{ $principal->last_name }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute -bottom-3 -right-3 w-12 h-12 bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-1">{{ $principal->first_name }} {{ $principal->last_name }}</h3>
                    <p class="text-teal-600 font-semibold">School Principal</p>
                </div>
            </div>
            @endif

            <!-- Teaching Staff Preview -->
            @if($teachingStaff->count())
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6">
                @foreach($teachingStaff->take(6) as $teacher)
                <div class="text-center group">
                    <div class="relative mb-4 mx-auto w-24 h-24">
                        <div class="absolute inset-0 bg-gradient-to-br from-teal-200 to-orange-200 rounded-2xl rotate-3 opacity-0 group-hover:opacity-100 group-hover:rotate-6 transition-all duration-300"></div>
                        <div class="relative w-24 h-24 mx-auto rounded-2xl overflow-hidden bg-slate-100 shadow-lg border-2 border-white">
                            <img src="{{ $teacher->photo ? asset('storage/'.$teacher->photo) : asset('images/photo-placeholder.png') }}"
                                 alt="{{ $teacher->first_name }} {{ $teacher->last_name }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                        </div>
                    </div>
                    <h4 class="text-sm font-bold text-slate-900 truncate px-2 mb-1">
                        {{ $teacher->first_name }} {{ $teacher->last_name }}
                    </h4>
                    <p class="text-xs text-slate-500 font-medium bg-slate-100 px-2 py-1 rounded-full inline-block">
                        {{ $teacher->position ?? 'Teacher' }}
                    </p>
                </div>
                @endforeach
            </div>
            @endif

            @if($teachers->count() > 7)
            <div class="text-center mt-12">
                <button onclick="openModal('facultyModal')" class="group inline-flex items-center gap-2 px-8 py-4 rounded-full border-2 border-slate-200 text-sm font-semibold text-slate-700 hover:border-teal-500 hover:text-teal-600 hover:bg-teal-50 transition-all shadow-md hover:shadow-lg">
                    View complete faculty list
                    <svg class="w-4 h-4 group-hover:translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
            </div>
            @endif
            @else
            <div class="text-center py-16 bg-slate-50 rounded-2xl">
                <p class="text-slate-500 font-medium">Faculty information currently unavailable.</p>
            </div>
            @endif
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-24 bg-slate-900 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-teal-900/20 to-slate-900"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-orange-500/10 rounded-full blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-4xl md:text-5xl font-bold mb-6">Get in touch</h2>
                    <p class="text-slate-400 text-lg mb-10 leading-relaxed">
                        For inquiries regarding enrollment, student records, or other school matters, 
                        please contact us or visit the school administration office.
                    </p>
                    
                    <div class="space-y-6">
                        <div class="flex items-start gap-4 group">
                            <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center flex-shrink-0 group-hover:bg-teal-500/20 transition-colors">
                                <svg class="w-6 h-6 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-lg mb-1">Address</p>
                                <p class="text-slate-400">Tugawe, Dauin, Negros Oriental, Philippines</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4 group">
                            <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center flex-shrink-0 group-hover:bg-orange-500/20 transition-colors">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-lg mb-1">Email</p>
                                <p class="text-slate-400">tugawe.es@deped.gov.ph</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="glass-dark rounded-3xl p-8 border border-white/10">
                    <h3 class="text-2xl font-bold mb-6 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-teal-400 animate-pulse"></span>
                        School Hours
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center py-4 border-b border-white/10">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-teal-500/20 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <span class="text-slate-300">Monday - Friday</span>
                            </div>
                            <span class="font-semibold text-lg">7:00 AM - 4:00 PM</span>
                        </div>
                        <div class="flex justify-between items-center py-4 border-b border-white/10 opacity-60">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-slate-700 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                                    </svg>
                                </div>
                                <span class="text-slate-400">Saturday & Sunday</span>
                            </div>
                            <span class="font-medium">Closed</span>
                        </div>
                    </div>
                    <div class="mt-8 pt-6 border-t border-white/10">
                        <div class="flex items-start gap-3 text-sm text-slate-400">
                            <svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p>For urgent matters, please contact the school directly during operating hours.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400 py-12 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/logo.jpg') }}" class="h-10 w-10 rounded-lg object-cover opacity-80 ring-2 ring-teal-500/30">
                    <div>
                        <span class="text-white font-bold block">Tugawe Elementary School</span>
                        <span class="text-xs">Excellence in Education</span>
                    </div>
                </div>
                <div class="flex items-center gap-6 text-sm">
                    <a href="#" class="hover:text-teal-400 transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-teal-400 transition-colors">Terms of Use</a>
                    <a href="#" class="hover:text-teal-400 transition-colors">Contact</a>
                </div>
                <p class="text-xs text-slate-600">
                    © {{ date('Y') }} Department of Education. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Side Panel Auth Container -->
    <div id="sidePanelOverlay" class="side-panel-overlay" onclick="closeAuthPanel()"></div>
    
    <div id="authSidePanel" class="side-panel">
        <div class="min-h-full flex flex-col">
            <!-- Header -->
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-white sticky top-0 z-10">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.jpg') }}" class="h-10 w-10 rounded-xl object-cover shadow-md">
                    <div>
                        <h2 class="font-bold text-slate-900">Tugawe ES Portal</h2>
                        <p class="text-xs text-slate-500">Student Management System</p>
                    </div>
                </div>
                <button onclick="closeAuthPanel()" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 hover:text-slate-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Toggle Switch -->
            <div class="p-6 pb-2">
                <div class="toggle-switch" id="authToggle" onclick="toggleAuthMode()">
                    <div class="toggle-slider"></div>
                    <span class="toggle-text signin">Sign In</span>
                    <span class="toggle-text signup">Sign Up</span>
                </div>
            </div>

            <!-- Forms Container -->
            <div class="flex-1 p-6 relative">
                <!-- Login Form -->
                <div id="loginForm" class="form-slide active">
                    <form method="POST" action="{{ route('login') }}" class="space-y-5" onsubmit="handleAuthSubmit(event, 'login')">
                        @csrf
                        
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Username</label>
                            <input type="text" name="username" required
                                   class="input-field w-full px-4 py-3 rounded-xl outline-none bg-slate-50"
                                   placeholder="Enter your username">
                            @error('username')
                                <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                            <div class="relative">
                                <input type="password" name="password" id="loginPassword" required
                                       class="input-field w-full px-4 py-3 rounded-xl outline-none bg-slate-50 pr-12"
                                       placeholder="Enter your password">
                                <button type="button" onclick="togglePassword('loginPassword')" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-sm">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                                <span class="text-slate-600">Remember me</span>
                            </label>
                            <a href="#" class="text-teal-600 hover:text-teal-700 font-medium">Forgot password?</a>
                        </div>

                        <button type="submit" id="loginSubmitBtn" class="w-full btn-primary text-white py-3.5 rounded-xl font-semibold flex items-center justify-center gap-2 shadow-lg shadow-teal-500/30">
                            <span id="loginBtnText">Sign In</span>
                            <svg id="loginSpinner" class="hidden w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                    </form>

                    <div class="mt-8 pt-6 border-t border-slate-100">
                        <p class="text-sm text-slate-500 text-center mb-4">Or continue with</p>
                        <div class="grid grid-cols-2 gap-3">
                            <button class="flex items-center justify-center gap-2 px-4 py-2.5 border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors text-sm font-medium text-slate-700">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                                </svg>
                                Google
                            </button>
                            <button class="flex items-center justify-center gap-2 px-4 py-2.5 border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors text-sm font-medium text-slate-700">
                                <svg class="w-5 h-5 text-[#1877F2]" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                                Facebook
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Register Form -->
                <div id="registerForm" class="form-slide">
                    <form method="POST" action="{{ route('register') }}" class="space-y-4" onsubmit="handleAuthSubmit(event, 'register')">
                        @csrf
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">First Name</label>
                                <input type="text" name="first_name" required
                                       class="input-field w-full px-4 py-3 rounded-xl outline-none bg-slate-50"
                                       placeholder="First">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Last Name</label>
                                <input type="text" name="last_name" required
                                       class="input-field w-full px-4 py-3 rounded-xl outline-none bg-slate-50"
                                       placeholder="Last">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                            <input type="email" name="email" required
                                   class="input-field w-full px-4 py-3 rounded-xl outline-none bg-slate-50"
                                   placeholder="your@email.com">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Username</label>
                            <input type="text" name="username" required
                                   class="input-field w-full px-4 py-3 rounded-xl outline-none bg-slate-50"
                                   placeholder="Choose username">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                            <div class="relative">
                                <input type="password" name="password" id="regPassword" required
                                       class="input-field w-full px-4 py-3 rounded-xl outline-none bg-slate-50 pr-12"
                                       placeholder="Create password">
                                <button type="button" onclick="togglePassword('regPassword')" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Confirm Password</label>
                            <input type="password" name="password_confirmation" required
                                   class="input-field w-full px-4 py-3 rounded-xl outline-none bg-slate-50"
                                   placeholder="Confirm password">
                        </div>

                        <div class="flex items-start gap-2">
                            <input type="checkbox" required class="w-4 h-4 mt-1 rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                            <span class="text-sm text-slate-600">I agree to the <a href="#" class="text-teal-600 hover:underline font-medium">Terms of Service</a> and <a href="#" class="text-teal-600 hover:underline font-medium">Privacy Policy</a></span>
                        </div>

                        <button type="submit" id="regSubmitBtn" class="w-full btn-accent text-white py-3.5 rounded-xl font-semibold flex items-center justify-center gap-2 shadow-lg shadow-orange-500/30">
                            <span id="regBtnText">Create Account</span>
                            <svg id="regSpinner" class="hidden w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Footer -->
            <div class="p-6 border-t border-slate-100 bg-slate-50">
                <p class="text-xs text-center text-slate-500">
                    Protected by reCAPTCHA and subject to the Google Privacy Policy and Terms of Service.
                </p>
            </div>
        </div>
    </div>

    <!-- All Announcements Modal -->
    <div id="allAnnouncementsModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeModal('allAnnouncementsModal')"></div>
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div class="bg-white w-full max-w-3xl max-h-[85vh] overflow-y-auto rounded-3xl shadow-2xl">
                <div class="sticky top-0 bg-white border-b border-slate-100 p-6 flex items-center justify-between z-10">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">All Announcements</h2>
                        <p class="text-sm text-slate-500">Stay updated with school news</p>
                    </div>
                    <button onclick="closeModal('allAnnouncementsModal')" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 hover:text-slate-700 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                
                <div class="p-6 space-y-6">
                    @foreach($announcements as $announcement)
                    <article class="pb-6 border-b border-slate-100 last:border-0 hover:bg-slate-50 p-4 rounded-xl transition-colors">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="px-3 py-1 rounded-full bg-teal-50 text-teal-700 text-xs font-bold">News</span>
                            <time class="text-sm text-slate-400">
                                {{ $announcement->created_at->format('F d, Y') }}
                            </time>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">{{ $announcement->title }}</h3>
                        <p class="text-slate-600 leading-relaxed">{{ $announcement->content }}</p>
                        <div class="mt-4 flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-teal-100 to-teal-200 flex items-center justify-center text-xs font-bold text-teal-700">
                                {{ substr($announcement->user->name, 0, 1) }}
                            </div>
                            <span class="text-sm text-slate-500">Posted by <span class="font-semibold text-slate-700">{{ $announcement->user->name }}</span></span>
                        </div>
                    </article>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Faculty Modal -->
    <div id="facultyModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeModal('facultyModal')"></div>
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div class="bg-white w-full max-w-5xl max-h-[90vh] overflow-y-auto rounded-3xl shadow-2xl">
                <div class="sticky top-0 bg-white border-b border-slate-100 p-6 flex items-center justify-between z-10">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">Faculty & Staff</h2>
                        <p class="text-sm text-slate-500">Tugawe Elementary School</p>
                    </div>
                    <button onclick="closeModal('facultyModal')" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 hover:text-slate-700 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                @if($teachers->count())
                <div class="p-8 space-y-12">
                    @if($principal)
                    <div class="text-center pb-12 border-b border-slate-100">
                        <div class="relative inline-block mb-6">
                            <div class="absolute inset-0 bg-gradient-to-br from-teal-400 to-orange-400 rounded-3xl rotate-3 opacity-20"></div>
                            <div class="relative w-32 h-32 mx-auto rounded-3xl overflow-hidden bg-slate-100 shadow-xl border-4 border-white">
                                <img src="{{ $principal->photo ? asset('storage/'.$principal->photo) : asset('images/photo-placeholder.png') }}" 
                                     class="w-full h-full object-cover">
                            </div>
                            <div class="absolute -bottom-2 -right-2 bg-teal-500 text-white p-2 rounded-xl shadow-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900">{{ $principal->first_name }} {{ $principal->last_name }}</h3>
                        <p class="text-teal-600 font-semibold">School Principal</p>
                    </div>
                    @endif

                    @if($teachingStaff->count())
                    <div>
                        <h4 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-8 text-center">Teaching Staff</h4>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
                            @foreach($teachingStaff as $teacher)
                            <div class="text-center group">
                                <div class="relative mb-4 mx-auto w-20 h-20">
                                    <div class="absolute inset-0 bg-gradient-to-br from-teal-200 to-orange-200 rounded-2xl rotate-3 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                    <div class="relative w-20 h-20 mx-auto rounded-2xl overflow-hidden bg-slate-100 shadow-md border-2 border-white">
                                        <img src="{{ $teacher->photo ? asset('storage/'.$teacher->photo) : asset('images/photo-placeholder.png') }}"
                                             class="w-full h-full object-cover">
                                    </div>
                                </div>
                                <h5 class="text-sm font-bold text-slate-900 mb-1">{{ $teacher->first_name }} {{ $teacher->last_name }}</h5>
                                <p class="text-xs text-slate-500 bg-slate-100 px-2 py-1 rounded-full inline-block">{{ $teacher->position ?? 'Teacher' }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }

        // Side Panel Auth Functions
        function openAuthPanel(mode = 'login') {
            const panel = document.getElementById('authSidePanel');
            const overlay = document.getElementById('sidePanelOverlay');
            
            panel.classList.add('active');
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
            
            if (mode === 'register') {
                document.getElementById('authToggle').classList.add('signup');
                showRegisterForm();
            } else {
                document.getElementById('authToggle').classList.remove('signup');
                showLoginForm();
            }
        }

        function closeAuthPanel() {
            const panel = document.getElementById('authSidePanel');
            const overlay = document.getElementById('sidePanelOverlay');
            
            panel.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        function toggleAuthMode() {
            const toggle = document.getElementById('authToggle');
            toggle.classList.toggle('signup');
            
            if (toggle.classList.contains('signup')) {
                showRegisterForm();
            } else {
                showLoginForm();
            }
        }

        function showLoginForm() {
            document.getElementById('loginForm').classList.add('active');
            document.getElementById('loginForm').classList.remove('exit-left');
            document.getElementById('registerForm').classList.remove('active');
            document.getElementById('registerForm').classList.add('exit-left');
        }

        function showRegisterForm() {
            document.getElementById('registerForm').classList.add('active');
            document.getElementById('registerForm').classList.remove('exit-left');
            document.getElementById('loginForm').classList.remove('active');
            document.getElementById('loginForm').classList.add('exit-left');
        }

        // Password Toggle
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        // Form Submit Handler
        function handleAuthSubmit(event, type) {
            event.preventDefault();
            const btn = type === 'login' ? document.getElementById('loginSubmitBtn') : document.getElementById('regSubmitBtn');
            const text = type === 'login' ? document.getElementById('loginBtnText') : document.getElementById('regBtnText');
            const spinner = type === 'login' ? document.getElementById('loginSpinner') : document.getElementById('regSpinner');
            
            btn.disabled = true;
            btn.classList.add('opacity-75');
            text.textContent = type === 'login' ? 'Signing in...' : 'Creating account...';
            spinner.classList.remove('hidden');
            
            // Submit the form after a brief delay to show loading state
            setTimeout(() => {
                event.target.submit();
            }, 500);
        }

        // Modal Functions
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Close on Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAuthPanel();
                ['allAnnouncementsModal', 'facultyModal'].forEach(id => closeModal(id));
            }
        });

        // Smooth scroll for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    // Close mobile menu if open
                    document.getElementById('mobileMenu').classList.add('hidden');
                }
            });
        });

        // Intersection Observer for fade-in animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('section').forEach(section => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(20px)';
            section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(section);
        });
    </script>

    @if(session('success'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: "{{ session('success') }}",
            confirmButtonColor: '#0d9488',
            background: '#ffffff',
            color: '#1e293b',
            iconColor: '#0d9488'
        });
    </script>
    @endif
</body>
</html>