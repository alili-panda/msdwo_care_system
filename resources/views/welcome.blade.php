
@include('partials.header')

<header class="bg-white shadow-lg relative z-10">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

        <!-- Logo and System Name -->
        <div class="flex items-center gap-4">

			<img src="{{ asset('images/lgu-virac.png') }}"
     		alt="Virac LGU logo" 
			class="w-16 h-16 object-contain">

			<img src="{{ asset('images/mswdo-logo.jpg') }}"
     		alt="MSWDO Logo" 
			class="w-16 h-16 object-contain">


            <div>
                <h1 class="text-xl font-bold text-blue-900">
                    MSWDO CARE
                </h1>
                <p class="text-xs text-gray-500">
                    Municipal Social Welfare and Development Office
                </p>
            </div>

        </div>

        <!-- Navigation -->
        <nav class="flex items-center gap-8">
            <a href="#home" class="text-gray-700 hover:text-blue-700">
                Home
            </a>

            <a href="#about" class="text-gray-700 hover:text-blue-700">
                About
            </a>

            <a href="#features" class="text-gray-700 hover:text-blue-700">
                Features
            </a>

            <a href="#contact" class="text-gray-700 hover:text-blue-700">
                Contact
            </a>

            <a href="{{ url('/login') }}"
               class="bg-blue-900 text-white px-6 py-2 rounded-lg hover:bg-blue-800">
                Login
            </a>
        </nav>

    </div>
</header>

<main>

    <!-- Hero Section -->
    <section id="home" class="bg-blue-50">
        <div class="max-w-7xl mx-auto px-6 py-24">

            <div class="max-w-2xl">
                <p class="text-blue-700 font-serif mb-4">
                    MUNICIPALITY OF VIRAC, CATANDUANES
                </p>

                <h2 class="text-5xl font-bold text-blue-950 leading-tight mb-6">
                    Better Case Management.
                    Stronger Social Services.
                </h2>

                <p class="text-gray-600 text-lg leading-relaxed mb-8">
                    MSWDO CARE is a centralized Case tracking and
                    Referral management system designed to support
                    the Municipal Social Welfare and Development Office
                    in managing, monitoring, and documenting social
                    welfare cases.
                </p>

                <a href="{{ url('/login') }}"
                   class="inline-block bg-blue-900 text-white px-8 py-3
                          rounded-lg font-semibold hover:bg-blue-800">
                    Access the System
                </a>
            </div>

        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-emerald-50">
        <div class="max-w-5xl mx-auto px-6 text-center">

            <h2 class="text-3xl font-bold text-blue-950 mb-6">
                About MSWDO CARE
            </h2>

            <p class="text-gray-600 leading-relaxed text-lg">
                MSWDO CARE (Case Tracking, Assignment, Referral and
                Evaluation System) aims to provide a centralized
                platform for recording case information, monitoring
                case progress, managing referrals, and supporting
                social workers in delivering efficient social welfare
                services.
            </p>

        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="bg-gray-50 py-20">
        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-blue-950 mb-3">
                    System Features
                </h2>
                <p class="text-gray-600">
                    Tools designed to support social welfare operations.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div class="bg-blue-300 p-8 rounded-xl shadow-lg relative z-10">
                    <h3 class="text-xl font-bold text-blue-900 mb-3">
                        Case Management
                    </h3>
                    <p class="text-gray-600">
                        Register, organize, and maintain client case records.
                    </p>
                </div>

                <div class="bg-blue-300 p-8 rounded-xl shadow-lg relative z-10">
                    <h3 class="text-xl font-bold text-blue-900 mb-3">
                        Case Tracking
                    </h3>
                    <p class="text-gray-600">
                        Monitor case assignments, progress, and current status.
                    </p>
                </div>

                <div class="bg-blue-300 p-8 rounded-xl shadow-lg relative z-10">
                    <h3 class="text-xl font-bold text-blue-900 mb-3">
                        Referral Management
                    </h3>
                    <p class="text-gray-600">
                        Record referrals and monitor their progress.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- Contact Section -->
<section id="contact" class="bg-[#c9c9f5] py-16 px-6">

    <div class="max-w-6xl mx-auto">

        <!-- Section Heading -->
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-blue-950">
                Contact Us
            </h2>
            <p class="text-sm text-gray-700 mt-3">
                Get in touch with the Municipal Social Welfare and
                Development Office of Virac, Catanduanes.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            <!-- Contact Information -->
            <div>
                <h3 class="text-xl font-bold text-blue-950 mb-6">
                    Get in Touch
                </h3>

                <!-- Address -->
                <div class="flex gap-4 mb-6">
                    <div class="bg-blue-900 text-white p-3 rounded-lg h-fit">
                        <span>📍</span>
                    </div>
                    <div>
                        <h4 class="font-semibold text-blue-950">Office Address</h4>
                        <p class="text-sm text-gray-700">
                           MSWDO San Isidro Village
                            Virac, Catanduanes, Philippines
                        </p>
                    </div>
                </div>

                <!-- Phone -->
                <div class="flex gap-4 mb-6">
                    <div class="bg-blue-900 text-white p-3 rounded-lg h-fit">
                        <span>📞</span>
                    </div>
                    <div>
                        <h4 class="font-semibold text-blue-950">Contact Number</h4>
                        <p class="text-sm text-gray-700">
                            09********* <br>
                            Please contact the MSWDO office for inquiries.
                        </p>
                    </div>
                </div>

                <!-- Email -->
                <div class="flex gap-4 mb-6">
                    <div class="bg-blue-900 text-white p-3 rounded-lg h-fit">
                        <span>✉️</span>
                    </div>
                    <div>
                        <h4 class="font-semibold text-blue-950">Email Address</h4>
                        <p class="text-sm text-gray-700">
                            mswdo@gmail.com <br>
                            Official MSWDO email address
                        </p>
                    </div>
                </div>

                <!-- Office Hours -->
                <div class="flex gap-4">
                    <div class="bg-blue-900 text-white p-3 rounded-lg h-fit">
                        <span>🕒</span>
                    </div>
                    <div>
                        <h4 class="font-semibold text-blue-950">Office Hours</h4>
                        <p class="text-sm text-gray-700">
                            Monday – Friday
                        </p>
                        <p class="text-sm text-gray-700">
                            8:00 AM – 5:00 PM
                        </p>
                    </div>
                </div>
            </div>

            <!-- Contact Message Card -->
            <div class="bg-white rounded-xl shadow-lg p-8">

                <h3 class="text-xl font-bold text-blue-950 mb-3">
                    Need Assistance?
                </h3>

                <p class="text-sm text-gray-600 leading-relaxed mb-6">
                    If you have questions regarding social welfare
                    services, case assistance, or referrals, you may
                    visit the MSWDO office during office hours.
                </p>

                <div class="bg-blue-50 border-l-4 border-blue-900
                            p-5 rounded-md mb-6">

                    <h4 class="font-semibold text-blue-950 mb-2">
                        MSWDO CARE
                    </h4>

                    <p class="text-sm text-gray-600">
                        Case Tracking, Referral and
                        Evaluation System
                    </p>
                </div>

                <a href="{{ route('login') }}"
                   class="inline-block bg-blue-950 text-white
                          px-6 py-3 rounded-md text-sm font-semibold
                          hover:bg-blue-800 transition">
                    Access the System
                </a>

            </div>

        </div>
    </div>
</section>


<!-- FOOTER -->
<footer class="bg-[#0a192f] text-white pt-12 pb-6 px-6">

    <div class="max-w-6xl mx-auto">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 pb-10">

            <!-- System Information -->
            <div>
                <h2 class="text-xl font-bold mb-4">
                    MSWDO CARE
                </h2>

                <p class="text-sm text-gray-300 leading-relaxed">
                    Case Tracking, Referral and Evaluation
                    System. A centralized platform designed to support
                    case management and referral monitoring for the
                    Municipal Social Welfare and Development Office
                    of Virac, Catanduanes.
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-lg font-semibold mb-4">
                    Quick Links
                </h3>

                <ul class="space-y-3 text-sm text-gray-300">
                    <li>
                        <a href="#home" class="hover:text-sky-400 transition">
                            Home
                        </a>
                    </li>

                    <li>
                        <a href="#about" class="hover:text-sky-400 transition">
                            About Us
                        </a>
                    </li>

                    <li>
                        <a href="#features" class="hover:text-sky-400 transition">
                            System Features
                        </a>
                    </li>

                    <li>
                        <a href="#contact" class="hover:text-sky-400 transition">
                            Contact
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Office Information -->
            <div>
                <h3 class="text-lg font-semibold mb-4">
                    Office Information
                </h3>

                <ul class="space-y-3 text-sm text-gray-300">
                    <li>📍 San Isidro Village, Virac Catanduanes, Philippines</li>
                    <li>🏢 Municipal Social Welfare and Development Office</li>
                    <li>🕒 Monday – Friday, 8:00 AM – 5:00 PM</li>
                </ul>
            </div>

        </div>

        <!-- Copyright -->
        <div class="border-t border-gray-600 pt-6 text-center">

            <p class="text-xs text-gray-400">
                © {{ date('Y') }} MSWDO CARE System.
                All Rights Reserved.
            </p>

            <p class="text-xs text-gray-500 mt-2">
                Municipal Social Welfare and Development Office
            </p>

        </div>

    </div>

</main>


@include('partials.footer')