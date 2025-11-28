<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - eClinic</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #d4b78258;
        }

        .navbar {
            background: white;
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: bold;
            color: #4F46E5;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: #92674eff;
        }

        .create-account-btn {
            background: #92674eff;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
        }

        .create-account-btn:hover {
            background: #925e40ff;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar">
        <a href="#" class="logo">
            <img class="h-8 w-auto" src="assets/images/swc2.png" alt="eClinic" style="width: 200px; height: auto;">
        </a>

        <div class="nav-links">
            <a href="index.php">HOME</a>
            <a href="about.php">ABOUT</a>
            <a href="contact.php">CONTACT</a>
        </div>
        <a href="login.php" class="create-account-btn">Login</a>
    </nav>

    <!-- Hero Section -->
    <div style="background-color: #d4b782; color: white; padding: 16px; box-shadow: inset 0 20px 80px rgba(151, 95, 62, 0.84);">
        <div style="max-width: 1280px; margin: 0 auto; padding-left: 1rem; padding-right: 1rem; padding-top: 4rem; padding-bottom: 4rem;">
            <h1 style="font-size: 2.25rem; font-weight: bold; margin-bottom: 1rem;">About Smileworks & Co.</h1>
            <p style="font-size: 1.25rem;">Where Every Smile Begins with Care — At Smileworks & Co. we believe that every smile is unique
                and deserves the highest level of attention. Our team combines compassionate expertise with modern dental technology to deliver personalized care in a warm, welcoming environment. Whether it’s a routine check-up
                or a complete smile makeover, we’re here to make your dental journey comfortable, confident, and truly special.</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

        <!-- Mission Section -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold mb-6" style="color: #74513eff;">Our Mission</h2>
            <p class="text-gray-600 text-lg mb-6" style="color: #92674eff;">
                At Smileworks, our mission is to deliver personalized dental care that celebrates every unique smile.

                We combine advanced technology with compassionate expertise to provide safe, effective, and comfortable treatments for patients of all ages.

                Our goal is to build lasting relationships and empower confident smiles because at Smileworks, every smile truly is special.
            </p>
        </div>

        <!-- Values Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            <div class="p-6 rounded-lg shadow" style="background-color: #92674eff; opacity: 1; box-shadow: 0 2px 20px #d4b782;">
                <h3 class="text-xl font-bold mb-4" style="color: #ffffffff;">Innovation</h3>
                <p class="text-gray-600" style="color: #ffffffff;">
                    We embrace cutting-edge dental technologies to deliver precise, efficient, and comfortable treatments.
                    From digital imaging to smart scheduling, innovation drives every aspect of our patient experience.
                </p>
            </div>
            <div class="p-6 rounded-lg shadow" style="background-color: #92674eff; opacity: 1; box-shadow: 0 2px 20px #d4b782;">
                <h3 class="text-xl font-bold mb-4" style="color: #ffffffff;">Accessibility</h3>
                <p class="text-gray-600" style="color: #ffffffff;">
                    Everyone deserves a healthy smile. We offer flexible appointment options, transparent pricing, and inclusive care
                    for patients of all ages and backgrounds making dental health easy to access and maintain.
                </p>
            </div>
            <div class="p-6 rounded-lg shadow" style="background-color: #92674eff; opacity: 1; box-shadow: 0 2px 20px #d4b782;">
                <h3 class="text-xl font-bold mb-4" style="color: #ffffffff;">Quality Care</h3>
                <p class="text-gray-600" style="color: #ffffffff;">
                    Our team is committed to excellence in every procedure. With personalized treatment plans,
                    gentle techniques, and a focus on long-term results, we ensure every patient receives the highest standard of care.
                </p>
            </div>
        </div>

        <!-- Features Section -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold mb-6" style="color: #74513eff;">What We Offer</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4" style="color: #74513eff;">Online Appointment Booking</h3>
                    <p class="text-gray-600 mb-4" style="color: #92674eff;">
                        Schedule appointments with qualified doctors at your convenience. Our intuitive booking system
                        allows you to choose the perfect time slot that fits your schedule.
                    </p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4" style="color: #74513eff;">Comprehensive Dental Services</h3>
                    <p class="text-gray-600 mb-4" style="color: #92674eff;">
                        From routine check-ups to advanced restorative treatments,
                        we provide full-spectrum care for patients of all ages ensuring healthy smiles that last a lifetime.
                    </p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4" style="color: #74513eff;">Comfort-Focused Experience</h3>
                    <p class="text-gray-600 mb-4" style="color: #92674eff;">
                        Our clinic is designed for patient comfort, with gentle techniques,
                        calming environments, and friendly professionals who prioritize your well-being.
                    </p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4" style="color: #74513eff;">Experienced & Caring Team</h3>
                    <p class="text-gray-600 mb-4" style="color: #92674eff;">
                        Our dental professionals bring years of expertise and a
                        compassionate touch to every procedure, ensuring patients feel safe, informed, and well cared for.
                    </p>
                </div>
            </div>
        </div>

        <!-- Health Tips Section -->
        <div class="bg-gray-50 p-8 rounded-lg" style="background-color: #d4b782; opacity: 1; box-shadow: 0 2px 20px #92674eff;">
            <h2 class="text-3xl font-bold mb-6">Dental Care Tips 💡</h2>
            <div class="space-y-4">
                <p class="text-gray-600">
                    • Schedule regular dental check-ups to detect issues early and maintain long-term oral health.
                </p>
                <p class="text-gray-600">
                    • Practice good oral hygiene — brush twice daily, floss regularly, and use mouthwash to prevent plaque and gum disease.
                </p>
                <p class="text-gray-600">
                    • Your smile reflects your well-being — don’t ignore dental discomfort, and seek professional care when needed.
                </p>
                <p class="text-gray-600">
                    • Follow your dentist’s advice — complete treatments as prescribed and keep track of follow-up appointments for optimal results.
                </p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-white py-12" style="background-color: #92674eff; opacity: 1; box-shadow: 0 2px 20px #d4b782;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-bold mb-4">Smileworks & Co.</h3>
                    <p class="text-gray-300">
                        Where Every Smile Begins with Care
                    </p>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Contact Us</h3>
                    <p class="text-gray-300">Email: smileworks.int@gmail.com</p>
                    <p class="text-gray-300">Phone: +6018 - 969 8297</p>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Follow Us</h3>
                    <div class="flex space-x-4">
                        <a href="https://www.facebook.com/smileworksco/" class="text-gray-300 hover:text-white">Facebook</a>
                        <a href="https://www.instagram.com/smileworksco/" class="text-gray-300 hover:text-white">Instagram</a>
                        
                    </div>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-gray-700 text-center">
                <p class="text-gray-300">&copy; 2025 Smileworks & Co. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>

</html>