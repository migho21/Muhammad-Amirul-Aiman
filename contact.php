<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - eClinic</title>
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

        .contact-info-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(238, 6, 6, 0.1);
            margin-bottom: 20px;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
    </style>
</head>

<!-- Modal Popup -->
<div id="popupModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg shadow-lg p-6 max-w-md w-full text-center">
        <h2 id="popupTitle" class="text-xl font-bold mb-4 text-gray-800"></h2>
        <p id="popupMessage" class="text-gray-600 mb-6"></p>
        <div class="flex justify-center gap-4">
            <button onclick="closePopup()" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                OK
            </button>
            <a href="create-account.php" id="registerBtn" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 hidden">
                Register
            </a>
        </div>
    </div>
</div>

<script>
    function closePopup() {
        document.getElementById('popupModal').classList.add('hidden');
        const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
        window.history.replaceState({}, document.title, cleanUrl);
    }

    window.addEventListener('DOMContentLoaded', function() {
        const params = new URLSearchParams(window.location.search);
        const modal = document.getElementById('popupModal');
        const title = document.getElementById('popupTitle');
        const message = document.getElementById('popupMessage');
        const registerBtn = document.getElementById('registerBtn');

        if (params.get('success') === 'sent') {
            title.textContent = "Message Sent";
            message.textContent = "Your message has been sent successfully and delivered to our team.";
            registerBtn.classList.add('hidden');
            modal.classList.remove('hidden');
        }

        if (params.get('error') === 'unregistered') {
            title.textContent = "Access Denied";
            message.textContent = "You need to register first before sending a message.";
            registerBtn.classList.remove('hidden');
            modal.classList.remove('hidden');
        }
    });
</script>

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
            <h1 style="font-size: 2.25rem; font-weight: bold; margin-bottom: 1rem;">Contact Us</h1>
            <p style="font-size: 1.25rem;">We're here to help and answer any questions you might have</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12 justify-center">



            <!-- General Inquiries -->
            <div class="p-6 rounded-lg shadow" style="background-color: #92674eff; box-shadow: 0 2px 20px #d4b782;">
                <h3 class="text-xl font-bold mb-4 text-white">General Inquiries</h3>
                <p class="text-white mb-2">Email: smileworks.int@gmail.com</p>
                <p class="text-white mb-2">Phone: +6018 - 969 8297</p>
                <p class="text-white">Everyday: 10:00 AM - 9:00 PM</p>
            </div>

            <!-- Technical Support -->
            <div class="p-6 rounded-lg shadow" style="background-color: #92674eff; box-shadow: 0 2px 20px #d4b782;">
                <h3 class="text-xl font-bold mb-4 text-white">Technical Support</h3>
                <p class="text-white mb-2">Email: smileworks.int@gmail.com</p>
                <p class="text-white mb-2">Phone: +6018 - 969 8297</p>
                <p class="text-white">24/7 Technical Assistance</p>
            </div>
        </div>

        <!-- Contact Form Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-12">
            <div class="p-6 rounded-lg shadow" style="background-color: #ffffff10; box-shadow: 0 2px 20px #d4b782;">
                <h2 class="text-3xl font-bold mb-6" style="color: #7a543d;">Send us a Message</h2>
                <p class="mb-8" style="color: #92674eff;">
                    Have a question about our services? Fill out the form below and we'll get back to you as soon as possible.
                </p>
                <form action="process_contact.php" method="POST" class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-medium" style="color: #92674eff;">Full Name</label>
                        <input type="text" id="name" name="name" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium" style="color: #92674eff;">Email Address</label>
                        <input type="email" id="email" name="email" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-medium" style="color: #92674eff;">Subject</label>
                        <input type="text" id="subject" name="subject" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium" style="color: #92674eff;">Message</label>
                        <textarea id="message" name="message" rows="4" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>

                    <button type="submit"
                        style="width: 100%; padding: 12px 24px; border-radius: 6px; font-size: 16px; font-weight: 500; color: #ffffff; background-color: #92674e; border: none; cursor: pointer; box-shadow: 0 2px 10px rgba(0,0,0,0.2); transition: all 0.3s ease;"
                        onmouseover="this.style.backgroundColor='#7a543d';"
                        onmouseout="this.style.backgroundColor='#92674e';">
                        Send Message
                    </button>

                </form>
            </div>


            <!-- Location Information -->
            <div>
                <h2 class="text-3xl font-bold mb-6" style="color: #7a543d;">Visit Us</h2>
                <div class="p-6 rounded-lg shadow" style="background-color: #ffffff10; box-shadow: 0 2px 20px #d4b782;">
                    <h3 class="text-xl font-bold mb-4" style="color: #7a543d;">Main Office</h3>

                    <p class="text-gray-600 mb-2" style="color: #92674eff;">Smileworks Dental Clinic</p>
                    <p class="text-gray-600 mb-2" style="color: #92674eff;">Lot 2-35, Level 2, Sunway Velocity Mall</p>
                    <p class="text-gray-600 mb-2" style="color: #92674eff;">Lingkaran SV, Maluri</p>
                    <p class="text-gray-600 mb-4" style="color: #92674eff;">55100 Kuala Lumpur, Malaysia</p>
                    <h4 class="font-bold text-gray-700 mt-6 mb-2" style="color: #7a543d;">Hours of Operation</h4>
                    <p class="text-gray-600" style="color: #92674eff;">Monday - Sunday: 10:00 AM - 9:00 PM</p>


                    <div class="mt-6">
                        <h4 class="font-bold text-gray-700 mb-2" style="color: #7a543d;">Public Transportation</h4>
                        <p class="text-gray-600" style="color: #92674eff;">Bus Routes: T400, T401, T402</p>
                        <p class="text-gray-600" style="color: #92674eff;">Nearest MRT/LRT Station: Maluri and Cochrane </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="mt-16">
            <h2 class="text-3xl font-bold mb-6">Frequently Asked Questions</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="font-bold text-lg mb-2">How do I schedule an appointment?</h3>
                    <p class="text-gray-600">You can schedule an appointment through our online booking system, or by calling our office during business hours.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="font-bold text-lg mb-2">What insurance plans do you accept?</h3>
                    <p class="text-gray-600">We accept most major insurance plans. Please contact our office for specific insurance-related questions.</p>
                </div>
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