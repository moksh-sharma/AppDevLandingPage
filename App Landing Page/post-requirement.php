<?php
// Step 1: Get the client's IP address
$ip = $_SERVER['REMOTE_ADDR']; // Get the IP address of the user

// Step 2: Fetch the geo-location data
$apiKey = "c89816501a299c"; // Your API key
$url = "https://ipinfo.io/{$ip}/json?token={$apiKey}";

// Step 3: Use file_get_contents or cURL to call the API
$response = file_get_contents($url);
$data = json_decode($response, true);

// print_r($data);

// Step 4: Extract the country
$country = $data['country'] ?? 'Unknown';

// Step 5: Set the variable based on the country
$countryValue = ($country === 'IN') ? 1 : 0;

function getDeviceType()
{
    $userAgent = $_SERVER['HTTP_USER_AGENT'];

    // List of common mobile devices or user agents
    $mobileDevices = [
        'Android',
        'iPhone',
        'iPad',
        'iPod',
        'BlackBerry',
        'Windows Phone',
        'webOS',
        'Mobile',
        'Tablet'
    ];

    foreach ($mobileDevices as $device) {
        if (stripos($userAgent, $device) !== false) {
            return 'mobile';
        }
    }

    return 'pc';
}

// Store the result in a variable
$deviceType = getDeviceType();

?>

<script>
    const c = '<?php echo $country; ?> ';
    const ip = "<?php echo $data['ip']; ?> ";
    const city = "<?php echo $data['city']; ?> ";
    console.log(city);

    const country = "<?php echo $data['country']; ?> ";
    const deviceType = '<?php echo $deviceType; ?> ';
    console.log(ip, city, country, deviceType);
    let cat_id = 0;
    let cont_code = null;
</script>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />

    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">

    <!-- Font Awesome (for arrows) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">


    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <title>Sooprs</title>
    <link rel="icon" href="<?php echo $SITE_URL; ?>/assets/img/images/sooprs-fav.png" />

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Inter", sans-serif;

        }

        @keyframes carouselAnim {
            from {
                transform: translate(0, 0);
            }

            to {
                transform: translate(calc(-100% + (6*300px)));
            }
        }

        @media only screen and (max-width: 768px) {
            .container .carousel-items {
                animation: carouselAnim 60s infinite alternate linear;
            }

            @keyframes carouselAnim {
                from {
                    transform: translate(0, 0);
                }

                to {
                    transform: translate(calc(-100% + (5*300px)));
                }
            }
        }

        .carousel-focus:hover {
            transition: all 0.8s;
            transform: scale(1.1);
        }
    </style>


    <!-- Animations -->
    <style>
        .animate-fadeInLeft {
            animation: fadeInLeft 1s ease-in-out;
        }

        .animate-fadeInRight {
            animation: fadeInRight 1s ease-in-out;
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes scroll-vert {
            0% {
                transform: translateY(0);
            }

            100% {
                transform: translateY(-100%);
            }
        }

        .animate-scroll-vert {
            animation: scroll-vert 10s linear infinite;
        }

        @keyframes scroll-vert {
            0% {
                transform: translateY(0);
            }

            100% {
                transform: translateY(-100%);
            }
        }

        .animate-scroll-vert {
            animation: scroll-vert 10s linear infinite;
        }

        /* Smooth scrolling for navigation */
        html {
            scroll-behavior: smooth;
        }

        /* Active navigation link styling */
        .nav-link-active {
            color: #2563eb !important;
        }

        .nav-link-active span {
            width: 100% !important;
        }


        .accordion-body {
            overflow: hidden;
            transition: max-height 0.3s ease-in-out, opacity 0.3s ease-in-out;
        }

        .faq-item {
            display: flex;
            flex-direction: column;
            opacity: 0;
            max-height: 0;
            transition: opacity 0.5s ease-out, max-height 0.5s ease-out;
        }

        .faq-item.show {
            opacity: 1;
            max-height: 1000px;
            /* Adjust this if needed */
        }

        .faq-item:not(.show) {
            display: none;
        }

        /* Hero Section Animations */
        @keyframes tilt {
            0%, 50%, 100% {
                transform: rotate(0deg);
            }
            25% {
                transform: rotate(0.5deg);
            }
            75% {
                transform: rotate(-0.5deg);
            }
        }

        .animate-tilt {
            animation: tilt 10s infinite linear;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        /* Glassmorphism effect */
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

               footer {
            background-image: url("https://6amtech.com/wp-content/uploads/2023/09/6amtech-footer-background-shape.webp");
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-position: center;
            background-color: rgb(9, 9, 30);
            color: white;
            font-family: 'Inter', sans-serif;
        }
    </style>





    <!-- Google Tag Manager -->
    <script>
        (function (w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-W33MWPG8');
    </script>
    <!-- End Google Tag Manager -->




    <!-- Facebook Pixel Code -->
    <script>
        ! function (f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function () {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '1201020521054943');
        fbq('track', 'PageView');
    </script>
    <noscript>
        <img height="1" width="1" src="https://www.facebook.com/tr?id=1201020521054943&ev=PageView
&noscript=1" />
    </noscript>
    <!-- End Facebook Pixel Code -->

</head>

<body class="smooth-scroll">
    <script src="https://accounts.google.com/gsi/client" async defer></script>

    <!-- Consultation Form Modal -->
    <div id="consultation-modal" class="modal-overlay backdrop-blur active" style="display:flex; position:fixed; top:0; left:0; width:100vw; height:100vh; z-index:9999; background:rgba(30,32,38,0.75); align-items:center; justify-content:center;">
        <div class="modal bg-white rounded-2xl shadow-2xl max-w-5xl w-[95vw] mx-auto p-0 relative flex animate-modal-in" style="opacity:1; height:auto; min-height:500px;">
            <button class="modal-close absolute top-3 right-3 text-2xl font-bold text-gray-400 hover:text-blue-600 transition-colors duration-200 z-10" id="close-modal" style="background:none; border:none;">&times;</button>
            
            <!-- Left side - Image -->
            <div class="hidden md:flex md:w-1/2 bg-gradient-to-br from-blue-600 to-purple-600 rounded-l-2xl p-6 items-center justify-center">
                <img src="https://dipanshutech.com/mobile-app-development/images/features/App-Development-Process.png" 
                     alt="App Development Process" 
                     class="max-w-full max-h-full object-contain">
            </div>
            
            <!-- Right side - Form -->
            <div class="w-full md:w-1/2 p-6 flex flex-col">
                <h3 class="text-2xl font-extrabold text-blue-700 mb-1 text-center">Get Your Free Consultation</h3>
                <p class="text-gray-500 text-center mb-4 text-sm">Share your details and our experts will reach out to you soon.</p>
                <form id="consultation-form" class="space-y-3 w-full flex-1">
                <div>
                    <label for="modal-name" class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                    <input type="text" id="modal-name" name="name" required
                        class="w-full p-2 border-2 border-blue-100 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-400 transition-all duration-200 bg-blue-50 placeholder-gray-400"
                        placeholder="Enter your full name">
                </div>
                <div>
                    <label for="modal-email" class="block text-sm font-semibold text-gray-700 mb-1">Email Address</label>
                    <input type="email" id="modal-email" name="email" required
                        class="w-full p-2 border-2 border-blue-100 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-400 transition-all duration-200 bg-blue-50 placeholder-gray-400"
                        placeholder="Enter your email">
                </div>
                <div>
                    <label for="modal-phone" class="block text-sm font-semibold text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" id="modal-phone" name="phone" required
                        class="w-full p-2 border-2 border-blue-100 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-400 transition-all duration-200 bg-blue-50 placeholder-gray-400"
                        placeholder="Enter your phone number">
                </div>
                <div>
                    <label for="modal-businessType" class="block text-sm font-semibold text-gray-700 mb-1">Business Type</label>
                    <select id="modal-businessType" name="businessType"
                        class="w-full p-2 border-2 border-blue-100 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-400 transition-all duration-200 bg-blue-50 text-gray-700">
                        <option value="">Select your business type</option>
                        <option value="ecommerce">E-commerce</option>
                        <option value="electronics">Electronics</option>
                        <option value="food">Food & Grocery</option>
                        <option value="health">Health & Beauty</option>
                        <option value="home">Home & Garden</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label for="modal-message" class="block text-sm font-semibold text-gray-700 mb-1">Describe Your Idea</label>
                    <textarea id="modal-message" name="message" rows="3" required
                        class="w-full p-2 border-2 border-blue-100 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-400 transition-all duration-200 bg-blue-50 placeholder-gray-400"
                        placeholder="Tell us about your business goals and requirements..."></textarea>
                </div>
                <button type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white py-3 text-base font-bold rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 mt-2">
                    Get My Free Consultation
                </button>
                </form>
                <div id="consultation-notification" class="mt-3 text-center text-sm font-semibold" style="display:none;"></div>
            </div>
        </div>
    </div>
    <style>
        .modal-overlay { display: flex; }
        .modal-overlay.active { display: flex !important; }
        .modal { opacity: 1 !important; transform: scale(1) !important; }
        @media (max-width: 768px) {
            .modal { 
                padding: 1rem !important; 
                flex-direction: column !important;
                max-width: 95vw !important;
            }
            .modal .hidden.md\\:flex {
                display: none !important;
            }
        }
        @media (min-width: 769px) {
            .modal {
                min-height: 500px;
                max-height: 90vh;
            }
        }
        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        .animate-modal-in { animation: modalIn 0.3s; }
        .backdrop-blur { backdrop-filter: blur(2px); }
    </style>
    
    <script>
    // Consultation Form Modal Functionality
    (function() {
        const modal = document.getElementById('consultation-modal');
        const modalContent = modal.querySelector('.modal');
        const closeBtn = document.getElementById('close-modal');
        const consultationForm = document.getElementById('consultation-form');
        const notification = document.getElementById('consultation-notification');

        // Modal is hidden by default. Will be shown when subscribe button is clicked.
        modal.style.display = 'none';
        // setTimeout(() => { modal.classList.add('active'); }, 1500);

        // Close modal when clicking close button
        if (closeBtn) {
            closeBtn.addEventListener('click', closeModal);
        }

        // Close modal when clicking outside
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                closeModal();
            }
        });

        // Handle escape key to close modal
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('active')) {
                closeModal();
            }
        });

        // Handle form submission
        if (consultationForm) {
            consultationForm.addEventListener('submit', function (e) {
                e.preventDefault();
                // Get form data
                const formData = new FormData(consultationForm);
                const data = Object.fromEntries(formData);
                // Basic validation
                if (!data.name || !data.email || !data.message) {
                    showNotification('Please fill in all required fields.', 'error');
                    return;
                }
                // Email validation
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(data.email)) {
                    showNotification('Please enter a valid email address.', 'error');
                    return;
                }
                // Simulate form submission
                showNotification('Thank you for your message! We\'ll get back to you soon.', 'success');
                consultationForm.reset();
                // Close modal after successful submission with slight delay
                setTimeout(closeModal, 1500);
                // In a real application, you would send the data to your server here
                console.log('Form submitted:', data);
            });
        }

        function closeModal() {
            modalContent.classList.remove('animate-modal-in');
            modal.classList.remove('active');
            setTimeout(() => {
                modal.style.display = 'none';
                document.body.style.overflow = '';
            }, 300);
        }

        function openModal() {
            modal.style.display = 'flex';
            modal.classList.add('active');
            modalContent.classList.add('animate-modal-in');
            document.body.style.overflow = 'hidden';
        }

        // Make openModal function globally accessible
        window.openConsultationModal = openModal;

        function showNotification(message, type) {
            if (!notification) return;
            notification.textContent = message;
            notification.style.display = 'block';
            notification.style.color = type === 'error' ? '#e53e3e' : '#22c55e';
            setTimeout(() => { notification.style.display = 'none'; }, 2000);
        }
    })();
    </script>

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W33MWPG8" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->


        <!-- Bundle Banner Section -->
    <section
        class="elementor-section elementor-top-section elementor-element elementor-element-f85cd7c bundle_banne elementor-section-boxed elementor-section-height-default elementor-section-height-default"
        data-id="f85cd7c" data-element_type="section"
        data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">

        <div class="elementor-container elementor-column-gap-default"
            style="align-items: center; justify-content: center;">
            <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-86958fa"
                data-id="86958fa" data-element_type="column">

                <div class="elementor-widget-wrap elementor-element-populated">
                    <div class="elementor-element elementor-element-c0e7f77 elementor-widget__width-auto elementor-hidden-tablet elementor-hidden-mobile elementor-widget elementor-widget-image"
                        data-id="c0e7f77" data-element_type="widget" data-widget_type="image.default">
                        <div class="elementor-widget-container">
                            <img width="470" height="154"
                                src="https://6amtech.com/wp-content/uploads/2024/07/save-big-campaign-banner-sticker.webp"
                                class="attachment-full size-full wp-image-31853" alt="Bundle Banner Save Big Sticker"
                                srcset="https://6amtech.com/wp-content/uploads/2024/07/save-big-campaign-banner-sticker.webp 470w, https://6amtech.com/wp-content/uploads/2024/07/save-big-campaign-banner-sticker-300x98.webp 300w"
                                sizes="(max-width: 470px) 100vw, 470px">
                        </div>
                    </div>

                    <div class="elementor-element elementor-element-13c47ca elementor-widget__width-auto elementor-hidden-desktop elementor-hidden-laptop elementor-widget elementor-widget-image"
                        data-id="13c47ca" data-element_type="widget" data-widget_type="image.default">
                        <div class="elementor-widget-container">
                            <img width="127" height="96"
                                src="https://6amtech.com/wp-content/uploads/2024/07/save-big-campaign-sticker-for-small-device.png"
                                class="attachment-full size-full wp-image-31854"
                                alt="Bundle Banner Save Big Sticker Mobile">
                        </div>
                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-bundle-text elementor-widget__width-auto elementor-widget elementor-widget-heading"
                data-id="bundle-text" data-element_type="widget" data-widget_type="heading.default">
                <div class="elementor-widget-container">
                    <p class="elementor-heading-title elementor-size-default bundle-text">Sooprs's 24 Scripts
                        in One Bundle!</p>
                </div>
            </div>
            <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-a9b892a"
                data-id="a9b892a" data-element_type="column">
                <div class="elementor-widget-wrap elementor-element-populated">
                    <div class="elementor-element elementor-element-7ad2347 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon"
                        data-id="7ad2347" data-element_type="widget" data-widget_type="icon.default">
                        <div class="elementor-widget-container">
                            <div class="elementor-icon-wrapper">
                                <div class="elementor-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="177" height="47" viewBox="0 0 177 47"
                                        fill="none">
                                        <g clip-path="url(#clip0_3_2518)">
                                            <path d="M0.783203 39.418C0.783203 39.418 96.4776 29.8305 145.026 45.3532"
                                                stroke="#FCD238" stroke-width="2.01419" stroke-miterlimit="10">
                                            </path>
                                        </g>
                                        <path
                                            d="M2.96464 27.6195V5.53905H10.1964C12.4884 5.53905 14.4741 6.00339 16.1536 6.93205C17.8529 7.84095 19.1669 9.12528 20.0955 10.785C21.0242 12.4448 21.4885 14.3712 21.4885 16.5645C21.4885 18.7379 21.0242 20.6644 20.0955 22.3439C19.1669 24.0036 17.8529 25.2978 16.1536 26.2265C14.4741 27.1552 12.4884 27.6195 10.1964 27.6195H2.96464ZM6.46195 24.5075H10.2556C11.8166 24.5075 13.1701 24.1815 14.3161 23.5294C15.4818 22.8774 16.3809 21.9586 17.0131 20.7731C17.6454 19.5876 17.9616 18.1847 17.9616 16.5645C17.9616 14.9442 17.6355 13.5512 16.9835 12.3855C16.3512 11.1999 15.4621 10.2812 14.3161 9.62912C13.1701 8.97708 11.8166 8.65106 10.2556 8.65106H6.46195V24.5075ZM32.3423 27.9752C30.8012 27.9752 29.3884 27.6096 28.1041 26.8786C26.8395 26.1475 25.8318 25.1497 25.081 23.8851C24.3301 22.6205 23.9547 21.188 23.9547 19.5876C23.9547 17.9673 24.3301 16.5348 25.081 15.29C25.8318 14.0255 26.8395 13.0375 28.1041 12.3262C29.3686 11.5951 30.7814 11.2296 32.3423 11.2296C33.923 11.2296 35.3358 11.5951 36.5806 12.3262C37.8452 13.0375 38.843 14.0255 39.5741 15.29C40.3249 16.5348 40.7003 17.9673 40.7003 19.5876C40.7003 21.2078 40.3249 22.6502 39.5741 23.9147C38.8232 25.1793 37.8155 26.1771 36.551 26.9082C35.2864 27.6195 33.8835 27.9752 32.3423 27.9752ZM32.3423 24.8632C33.2908 24.8632 34.1305 24.6359 34.8616 24.1815C35.5927 23.727 36.1657 23.1046 36.5806 22.3143C37.0153 21.5042 37.2326 20.5953 37.2326 19.5876C37.2326 18.5799 37.0153 17.6808 36.5806 16.8905C36.1657 16.1001 35.5927 15.4777 34.8616 15.0233C34.1305 14.5688 33.2908 14.3416 32.3423 14.3416C31.4137 14.3416 30.5739 14.5688 29.8231 15.0233C29.092 15.4777 28.5091 16.1001 28.0744 16.8905C27.6595 17.6808 27.452 18.5799 27.452 19.5876C27.452 20.5953 27.6595 21.5042 28.0744 22.3143C28.5091 23.1046 29.092 23.727 29.8231 24.1815C30.5739 24.6359 31.4137 24.8632 32.3423 24.8632ZM43.97 27.6195V11.5852H47.1709V14.7269L46.7856 14.312C47.1808 13.3043 47.8131 12.5435 48.6825 12.0298C49.5519 11.4963 50.5596 11.2296 51.7056 11.2296C52.8911 11.2296 53.9383 11.4865 54.8472 12.0002C55.7561 12.5139 56.4674 13.2252 56.9812 14.1341C57.4949 15.043 57.7518 16.0903 57.7518 17.2758V27.6195H54.4323V18.1649C54.4323 17.3548 54.2841 16.6731 53.9877 16.1199C53.6913 15.5469 53.2665 15.1122 52.7133 14.8158C52.1798 14.4997 51.5673 14.3416 50.8757 14.3416C50.1841 14.3416 49.5617 14.4997 49.0085 14.8158C48.475 15.1122 48.0601 15.5469 47.7637 16.1199C47.4673 16.6929 47.3191 17.3746 47.3191 18.1649V27.6195H43.97ZM62.5513 13.2746L62.1067 5.53905H65.2187L64.7742 13.2746H62.5513ZM76.8388 27.7973C75.1593 27.7973 73.8552 27.3231 72.9265 26.3747C71.9979 25.4263 71.5335 24.0926 71.5335 22.3735V14.6083H68.7179V11.5852H69.1625C69.9133 11.5852 70.4962 11.3679 70.9111 10.9332C71.3261 10.4985 71.5335 9.90575 71.5335 9.15491V7.91011H74.8826V11.5852H78.5281V14.6083H74.8826V22.2254C74.8826 22.7786 74.9716 23.2528 75.1494 23.648C75.3272 24.0234 75.6137 24.3198 76.0089 24.5371C76.4041 24.7347 76.9178 24.8335 77.5501 24.8335C77.7081 24.8335 77.886 24.8236 78.0836 24.8039C78.2811 24.7841 78.4689 24.7644 78.6467 24.7446V27.6195C78.3701 27.659 78.0638 27.6985 77.7279 27.7381C77.392 27.7776 77.0956 27.7973 76.8388 27.7973ZM87.4219 27.6195V5.53905H94.6536C96.9456 5.53905 98.9314 6.00339 100.611 6.93205C102.31 7.84095 103.624 9.12528 104.553 10.785C105.481 12.4448 105.946 14.3712 105.946 16.5645C105.946 18.7379 105.481 20.6644 104.553 22.3439C103.624 24.0036 102.31 25.2978 100.611 26.2265C98.9314 27.1552 96.9456 27.6195 94.6536 27.6195H87.4219ZM90.9192 24.5075H94.7129C96.2738 24.5075 97.6273 24.1815 98.7733 23.5294C99.9391 22.8774 100.838 21.9586 101.47 20.7731C102.103 19.5876 102.419 18.1847 102.419 16.5645C102.419 14.9442 102.093 13.5512 101.441 12.3855C100.808 11.1999 99.9193 10.2812 98.7733 9.62912C97.6273 8.97708 96.2738 8.65106 94.7129 8.65106H90.9192V24.5075ZM116.592 27.9752C114.992 27.9752 113.569 27.6096 112.324 26.8786C111.099 26.1277 110.141 25.12 109.449 23.8555C108.758 22.5711 108.412 21.1386 108.412 19.5579C108.412 17.9377 108.758 16.5052 109.449 15.2604C110.161 14.0156 111.109 13.0375 112.295 12.3262C113.48 11.5951 114.824 11.2296 116.325 11.2296C117.531 11.2296 118.608 11.4371 119.556 11.852C120.504 12.2669 121.305 12.8399 121.957 13.571C122.609 14.2823 123.103 15.1023 123.439 16.031C123.794 16.9596 123.972 17.9476 123.972 18.9948C123.972 19.2517 123.962 19.5184 123.942 19.795C123.923 20.0716 123.883 20.3285 123.824 20.5656H111.05V17.8982H121.927L120.327 19.1133C120.524 18.1452 120.455 17.2857 120.119 16.5348C119.803 15.7642 119.309 15.1616 118.637 14.7269C117.985 14.2724 117.215 14.0452 116.325 14.0452C115.436 14.0452 114.646 14.2724 113.954 14.7269C113.263 15.1616 112.729 15.7939 112.354 16.6237C111.978 17.4338 111.83 18.4218 111.909 19.5876C111.811 20.6743 111.959 21.6227 112.354 22.4328C112.769 23.2429 113.342 23.8752 114.073 24.3297C114.824 24.7841 115.673 25.0113 116.622 25.0113C117.59 25.0113 118.41 24.794 119.082 24.3593C119.773 23.9246 120.317 23.3615 120.712 22.6699L123.439 24.0036C123.122 24.7545 122.628 25.4362 121.957 26.0487C121.305 26.6414 120.514 27.1157 119.586 27.4713C118.677 27.8072 117.679 27.9752 116.592 27.9752ZM127.241 27.6195V5.1834H130.59V27.6195H127.241ZM139.307 27.9752C138.22 27.9752 137.262 27.7875 136.432 27.412C135.622 27.0169 134.99 26.4834 134.535 25.8116C134.081 25.12 133.853 24.3099 133.853 23.3812C133.853 22.5119 134.041 21.7314 134.416 21.0398C134.812 20.3483 135.414 19.7654 136.224 19.2912C137.035 18.817 138.052 18.4811 139.277 18.2835L144.849 17.3647V20.0025L139.929 20.862C139.04 21.0201 138.388 21.3066 137.973 21.7215C137.558 22.1167 137.351 22.6304 137.351 23.2627C137.351 23.8752 137.578 24.3791 138.032 24.7742C138.507 25.1497 139.109 25.3374 139.84 25.3374C140.749 25.3374 141.54 25.1398 142.211 24.7446C142.903 24.3494 143.436 23.8258 143.812 23.1738C144.187 22.502 144.375 21.761 144.375 20.9509V16.8312C144.375 16.0409 144.079 15.3987 143.486 14.9047C142.913 14.391 142.142 14.1341 141.174 14.1341C140.285 14.1341 139.504 14.3712 138.833 14.8454C138.181 15.2999 137.696 15.8927 137.38 16.6237L134.594 15.2307C134.891 14.4404 135.375 13.7488 136.047 13.1561C136.718 12.5435 137.499 12.0693 138.388 11.7334C139.297 11.3975 140.255 11.2296 141.263 11.2296C142.527 11.2296 143.644 11.4667 144.612 11.9409C145.6 12.4151 146.361 13.077 146.894 13.9267C147.447 14.7565 147.724 15.7247 147.724 16.8312V27.6195H144.523V24.715L145.205 24.8039C144.829 25.4559 144.345 26.019 143.753 26.4933C143.18 26.9675 142.518 27.333 141.767 27.5899C141.036 27.8467 140.216 27.9752 139.307 27.9752ZM153.063 34.1399C152.667 34.1399 152.272 34.1004 151.877 34.0214C151.502 33.9621 151.156 33.8633 150.84 33.725V30.8501C151.077 30.9093 151.363 30.9587 151.699 30.9983C152.035 31.0575 152.361 31.0872 152.677 31.0872C153.606 31.0872 154.288 30.8797 154.722 30.4648C155.177 30.0696 155.582 29.4571 155.938 28.6272L157.005 26.1969L156.945 29.0125L150.01 11.5852H153.596L158.724 24.9521H157.508L162.606 11.5852H166.222L159.138 29.3682C158.763 30.3166 158.289 31.1465 157.716 31.8578C157.163 32.5888 156.501 33.152 155.73 33.5471C154.979 33.9423 154.09 34.1399 153.063 34.1399ZM170.144 21.0398L169.907 5.53905H173.315L173.108 21.0398H170.144ZM169.907 27.6195V23.7665H173.315V27.6195H169.907Z"
                                            fill="white"></path>
                                        <defs>
                                            <clipPath id="clip0_3_2518">
                                                <rect width="144.653" height="10.8297" fill="white"
                                                    transform="translate(0.682495 35.4835)"></rect>
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-ebe9827 elementor-align-center elementor-widget__width-auto elementor-widget-mobile__width-auto elementor-widget elementor-widget-button"
                data-id="ebe9827" data-element_type="widget" data-widget_type="button.default">
                <div class="elementor-widget-container">
                    <div class="elementor-button-wrapper">
                        <a class="elementor-button elementor-button-link elementor-size-sm" href="#pricing"
                            style="margin-top: 10px;">
                            <span class="elementor-button-content-wrapper" style="width: max-content;">
                                <span class="elementor-button-text" onclick="openConsultationModal()">Buy Now</span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
                /* Bundle Banner Styles */
        .bundle_banne {
            background: linear-gradient(135deg, #8b5cf6 0%, #a855f7 100%);
            padding: 1rem 0;
            position: relative;
            overflow: hidden;
        }

        .bundle_banne::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            z-index: 1;
        }

        .bundle_banne .elementor-container {
            position: relative;
            z-index: 2;
        }

        /* Elementor Basic Styles */
        .elementor-section {
            position: relative;
        }

        .elementor-container {
            display: flex;
            margin-right: auto;
            margin-left: auto;
            position: relative;
            max-width: 1200px;
            padding: 0 1rem;
        }

        .elementor-column {
            position: relative;
            min-height: 1px;
            display: flex;
            flex-direction: column;
        }

        .elementor-col-50 {
            width: 50%;
        }

        .elementor-widget-wrap {
            position: relative;
            width: 100%;
            display: flex;
        }

        .elementor-element-populated {
            display: flex;
            flex-direction: column;
        }

        .elementor-widget {
            position: relative;
        }

        .elementor-widget-container {
            transition: background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;
        }

        .elementor-widget__width-auto {
            width: auto;
            max-width: 100%;
            align-self: flex-start;
        }

        /* Bundle Banner Images */
        .bundle_banne .elementor-widget-image img {
            max-width: 100%;
            height: auto;
            vertical-align: middle;
            border-style: none;
        }

        /* Bundle Banner Text */
        .bundle_banne .elementor-heading-title {
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
            line-height: 1.3;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        /* Bundle Banner Icon */
        .bundle_banne .elementor-icon-wrapper {
            text-align: center;
        }

        .bundle_banne .elementor-icon {
            display: inline-flex;
            justify-content: center;
            align-items: center;
        }

        .bundle_banne .elementor-icon svg {
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
        }

        /* Bundle Banner Text */
        .bundle_banne .bundle-text {
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 1.25rem;
            line-height: 1.4;
            margin: 1rem 0;
            text-align: center;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            white-space: nowrap;
        }

        /* Bundle Banner Button */
        .bundle_banne .elementor-button-wrapper {
            text-align: center;
        }

        .bundle_banne .elementor-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            background: #ffffff;
            color: #FF6B00;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border: 2px solid transparent;
        }

        .bundle_banne .elementor-button:hover {
            background: transparent;
            color: #ffffff;
            border-color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .bundle_banne .elementor-button-content-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .bundle_banne .elementor-button-text {
            flex-grow: 0;
            margin: 0;
        }

        /* Hidden Elements on Specific Devices */
        @media (max-width: 1024px) {
            .elementor-hidden-laptop {
                display: none !important;
            }
        }

        @media (max-width: 767px) {

            .elementor-hidden-tablet,
            .elementor-hidden-mobile {
                display: none !important;
            }

            /* Hide bundle banner on mobile */
            .bundle_banne {
                display: none !important;
            }

            .bundle_banne .elementor-heading-title {
                font-size: 1.25rem;
                text-align: center;
            }

            .bundle_banne .elementor-container {
                flex-direction: column;
                text-align: center;
            }

            .bundle_banne .elementor-col-50 {
                width: 100%;
                margin-bottom: 1rem;
            }
        }

        @media (min-width: 768px) {
            .elementor-hidden-desktop {
                display: none !important;
            }
        }

        @media (min-width: 1025px) {
            .bundle_banne .elementor-heading-title {
                font-size: 1.75rem;
            }
        }

        /* Alignment Classes */
        .elementor-align-center {
            text-align: center;
        }

        /* Widget Width Classes */
        .elementor-widget-mobile__width-auto {
            width: auto;
        }
    </style>

    <!-- <div class="g_id_signin" data-type="standard"></div> -->
    <header class="bg-white border-b shadow-lg relative z-40">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <img src="https://sooprs.com/images/sooprs_logo.png" alt="sooprs" class="w-32 sm:w-36 md:w-40 h-auto">
                </div>
                
                <!-- Navigation Menu -->
                <nav class="hidden lg:flex items-center space-x-8 text-black">
                    <a href="#hero" class="relative  hover:text-blue-600 font-medium transition-colors duration-300 group">
                        Home
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="#services" class="relative  hover:text-blue-600 font-medium transition-colors duration-300 group">
                        Why Choose Us
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="#app-features" class="relative  hover:text-blue-600 font-medium transition-colors duration-300 group">
                        Features
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="#portfolio" class="relative  hover:text-blue-600 font-medium transition-colors duration-300 group">
                        Portfolio
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="#faq" class="relative  hover:text-blue-600 font-medium transition-colors duration-300 group">
                        FAQs
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="#contactus" class="relative  hover:text-blue-600 font-medium transition-colors duration-300 group">
                        Contact
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
                    </a>
                </nav>
                
                <!-- Right Section -->
                <div class="flex flex-col sm:flex-row items-end sm:items-center gap-2 sm:gap-4">
                    <!-- Mobile Menu Toggle -->
                    <button id="mobile-menu-toggle" class="lg:hidden order-3 sm:order-3 p-2 rounded-md hover:bg-gray-100 transition-colors duration-200">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    
                    <!-- Free Consultation Button (Hidden on mobile) -->
                    <a href="https://wa.me/+919289839496" target="_blank" rel="noreferrer noopener" class="hidden sm:block order-1 sm:order-1">
                        <button class="text-xs sm:text-sm bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-2 px-4 sm:px-6 rounded-full shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 animate-pulse whitespace-nowrap"
                                style="animation-duration: 2s;">
                            <span class="hidden sm:inline">Free Consultation</span>
                            <span class="sm:hidden">Free Call</span>
                        </button>
                    </a>
                    
                    <!-- GST Number (Hidden on mobile) -->
                    <div class="hidden sm:flex order-2 sm:order-2 items-center">
                        <div class="bg-gradient-to-r from-gray-50 to-gray-100 border border-gray-200 rounded-lg px-3 py-1.5 shadow-sm">
                            <div class="flex items-center space-x-2">
                                <!-- GST Text -->
                                <div class="text-xs sm:text-sm">
                                    <span class="text-gray-600 font-medium hidden sm:inline">GST NO:</span>
                                    <span class="text-gray-600 font-medium sm:hidden">GST:</span>
                                    <span class="text-gray-800 font-mono font-semibold ml-1">06AAKCV5021D1ZM</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="lg:hidden fixed top-0 left-0 right-0 bg-white border-b shadow-lg z-50 transform -translate-y-full transition-transform duration-300">
        <div class="px-4 py-6">
            <div class="flex justify-between items-center mb-6">
                <img src="https://sooprs.com/images/sooprs_logo.png" alt="sooprs" class="w-32 h-auto">
                <button id="mobile-menu-close" class="p-2 rounded-md hover:bg-gray-100 transition-colors duration-200">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <nav class="space-y-4">
                <a href="#hero" class="block text-gray-700 hover:text-blue-600 font-medium py-2 px-4 rounded-md hover:bg-gray-50 transition-colors duration-200 mobile-menu-link">Home</a>
                <a href="#about" class="block text-gray-700 hover:text-blue-600 font-medium py-2 px-4 rounded-md hover:bg-gray-50 transition-colors duration-200 mobile-menu-link">About</a>
                <a href="#services" class="block text-gray-700 hover:text-blue-600 font-medium py-2 px-4 rounded-md hover:bg-gray-50 transition-colors duration-200 mobile-menu-link">Services</a>
                <a href="#portfolio" class="block text-gray-700 hover:text-blue-600 font-medium py-2 px-4 rounded-md hover:bg-gray-50 transition-colors duration-200 mobile-menu-link">Portfolio</a>
                <a href="#testimonials" class="block text-gray-700 hover:text-blue-600 font-medium py-2 px-4 rounded-md hover:bg-gray-50 transition-colors duration-200 mobile-menu-link">Testimonials</a>
                <a href="#contact" class="block text-gray-700 hover:text-blue-600 font-medium py-2 px-4 rounded-md hover:bg-gray-50 transition-colors duration-200 mobile-menu-link">Contact</a>
                
                <!-- Divider -->
                <hr class="my-4 border-gray-200">
                
                <!-- Free Consultation Button -->
                <div class="px-4 py-2">
                    <a href="https://wa.me/+919289839496" target="_blank" rel="noreferrer noopener" class="block">
                        <button class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-6 rounded-full shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 text-center">
                            Free Consultation
                        </button>
                    </a>
                </div>
                
                <!-- GST Number -->
                <div class="px-4 py-2">
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 border border-gray-200 rounded-lg px-4 py-3 shadow-sm">
                        <div class="text-center">
                            <span class="text-gray-600 font-medium text-sm">GST NO:</span>
                            <span class="text-gray-800 font-mono font-semibold ml-1 text-sm">06AAKCV5021D1ZM</span>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    
    <a href="https://wa.me/+919289839496" target="_blank" rel="noreferrer noopener"
        class="fixed bottom-10 right-8 z-50 inline-flex items-center justify-center w-14 h-14 rounded-full bg-[#25d366]">
        <div class="absolute z-10 top-0 left-0 w-full h-full rounded-full bg-[#25d366] animate-ping"></div>
        <div class="relative z-20">
            <svg fill="#fff" height="24px" width="24px" version="1.1" xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 308.00 308.00" xml:space="preserve"
                stroke="#fff" transform="matrix(1, 0, 0, 1, 0, 0)">
                <path
                    d="M227.904,176.981c-0.6-0.288-23.054-11.345-27.044-12.781c-1.629-0.585-3.374-1.156-5.23-1.156 c-3.032,0-5.579,1.511-7.563,4.479c-2.243,3.334-9.033,11.271-11.131,13.642c-0.274,0.313-0.648,0.687-0.872,0.687 c-0.201,0-3.676-1.431-4.728-1.888c-24.087-10.463-42.37-35.624-44.877-39.867c-0.358-0.61-0.373-0.887-0.376-0.887 c0.088-0.323,0.898-1.135,1.316-1.554c1.223-1.21,2.548-2.805,3.83-4.348c0.607-0.731,1.215-1.463,1.812-2.153 c1.86-2.164,2.688-3.844,3.648-5.79l0.503-1.011c2.344-4.657,0.342-8.587-0.305-9.856c-0.531-1.062-10.012-23.944-11.02-26.348 c-2.424-5.801-5.627-8.502-10.078-8.502c-0.413,0,0,0-1.732,0.073c-2.109,0.089-13.594,1.601-18.672,4.802 c-5.385,3.395-14.495,14.217-14.495,33.249c0,17.129,10.87,33.302,15.537,39.453c0.116,0.155,0.329,0.47,0.638,0.922 c17.873,26.102,40.154,45.446,62.741,54.469c21.745,8.686,32.042,9.69,37.896,9.69c0.001,0,0.001,0,0.001,0 c2.46,0,4.429-0.193,6.166-0.364l1.102-0.105c7.512-0.666,24.02-9.22,27.775-19.655c2.958-8.219,3.738-17.199,1.77-20.458 C233.168,179.508,230.845,178.393,227.904,176.981z" />
                <path
                    d="M156.734,0C73.318,0,5.454,67.354,5.454,150.143c0,26.777,7.166,52.988,20.741,75.928L0.212,302.716 c-0.484,1.429-0.124,3.009,0.933,4.085C1.908,307.58,2.943,308,4,308c0.405,0,0.813-0.061,1.211-0.188l79.92-25.396 c21.87,11.685,46.588,17.853,71.604,17.853C240.143,300.27,308,232.923,308,150.143C308,67.354,240.143,0,156.734,0z M156.734,268.994c-23.539,0-46.338-6.797-65.936-19.657c-0.659-0.433-1.424-0.655-2.194-0.655c-0.407,0-0.815,0.062-1.212,0.188 l-40.035,12.726l12.924-38.129c0.418-1.234,0.209-2.595-0.561-3.647c-14.924-20.392-22.813-44.485-22.813-69.677 c0-65.543,53.754-118.867,119.826-118.867c66.064,0,119.812,53.324,119.812,118.867 C276.546,215.678,222.799,268.994,156.734,268.994z" />
            </svg>
        </div>
    </a>
    <!-- Hero Section -->
    <section id="hero" class="relative min-h-screen overflow-hidden bg-gradient-to-br from-slate-900 via-blue-900 to-purple-900">
        <!-- Animated Background -->
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.03"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-20"></div>
            <!-- Floating Elements -->
            <div class="absolute top-20 left-10 w-20 h-20 bg-blue-500/20 rounded-full blur-xl animate-pulse"></div>
            <div class="absolute top-40 right-20 w-32 h-32 bg-purple-500/20 rounded-full blur-2xl animate-pulse delay-700"></div>
            <div class="absolute bottom-20 left-20 w-16 h-16 bg-cyan-500/20 rounded-full blur-lg animate-pulse delay-1000"></div>
            <div class="absolute bottom-40 right-10 w-24 h-24 bg-pink-500/20 rounded-full blur-xl animate-pulse delay-500"></div>
        </div>

        <div class="relative z-10 container mx-auto px-4 py-20 min-h-screen flex items-center">
            <div class="grid lg:grid-cols-2 gap-16 items-center w-full">
                <!-- Left Content -->
                <div class="space-y-8 text-white">
                    <!-- Badge -->
                    <div class="inline-flex items-center space-x-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-2 border border-white/20">
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-ping"></div>

                    </div>

                    <!-- Main Heading -->
                    <div class="space-y-4">
                        <h1 class="text-5xl lg:text-7xl font-black leading-tight">
                            Build Your
                            <span class="bg-gradient-to-r from-cyan-400 via-blue-400 to-purple-400 bg-clip-text text-transparent">
                                Dream App
                            </span>
                        </h1>
                        <p class="text-xl lg:text-2xl text-gray-300 leading-relaxed max-w-2xl">
                            Transform your business idea into a powerful mobile application with our cutting-edge development solutions.
                        </p>
                    </div>

                    <!-- Features Grid -->
                    <div class="grid grid-cols-2 gap-4 pt-6">
                        <div class="flex items-center space-x-3 group">
                            <div class="w-10 h-10 bg-gradient-to-r from-green-400 to-green-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">Fast Development</span>
                        </div>
                        <div class="flex items-center space-x-3 group">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-400 to-blue-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">Mobile First</span>
                        </div>
                        <div class="flex items-center space-x-3 group">
                            <div class="w-10 h-10 bg-gradient-to-r from-purple-400 to-purple-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">99.9% Uptime</span>
                        </div>
                        <div class="flex items-center space-x-3 group">
                            <div class="w-10 h-10 bg-gradient-to-r from-pink-400 to-pink-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">24/7 Support</span>
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-8">
                        <a class="group relative">
                            <div class="absolute -inset-0.5 bg-gradient-to-r from-cyan-400 to-purple-600 rounded-2xl blur opacity-75 group-hover:opacity-100 transition duration-300 group-hover:duration-200 animate-tilt"></div>
                            <button class="relative px-8 py-4 bg-white text-gray-900 font-bold rounded-2xl leading-none flex items-center space-x-3" onclick="openConsultationModal()">
                                <span>Start Your Project</span>
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </button>
                        </a>
                    </div>
                </div>

                <!-- Right Visual -->
                <div class="relative">
                    <!-- Main Device Mockup -->
                    <div class="relative z-10 mx-auto w-80 lg:w-96">
                        <div class="relative bg-gray-900 rounded-[3rem] p-2 shadow-2xl ring-1 ring-white/10">
                            <div class="relative bg-black rounded-[2.5rem] overflow-hidden">
                                <!-- Screen Content -->
                                <div class="relative h-[600px] bg-gradient-to-br from-blue-600 via-purple-600 to-pink-600 p-6">
                                    <!-- Status Bar -->
                                    <div class="flex justify-between items-center text-white text-sm mb-6">
                                        <span class="font-semibold">9:41</span>
                                        <div class="flex items-center space-x-1">
                                            <div class="w-4 h-2 bg-white rounded-sm"></div>
                                            <div class="w-1 h-1 bg-white rounded-full"></div>
                                            <div class="w-6 h-3 bg-white rounded-sm"></div>
                                        </div>
                                    </div>
                                    
                                    <!-- App Interface -->
                                    <div class="space-y-6">
                                        <div class="text-center">
                                            <h3 class="text-2xl font-bold text-white mb-2">Your App</h3>
                                            <p class="text-white/80">Beautiful. Fast. Scalable.</p>
                                        </div>
                                        
                                        <!-- Feature Cards -->
                                        <div class="space-y-4">
                                            <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-4 border border-white/30">
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-10 h-10 bg-white/30 rounded-full"></div>
                                                    <div class="flex-1">
                                                        <div class="h-3 bg-white/40 rounded w-3/4 mb-2"></div>
                                                        <div class="h-2 bg-white/30 rounded w-1/2"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-4 border border-white/30">
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-10 h-10 bg-white/30 rounded-full"></div>
                                                    <div class="flex-1">
                                                        <div class="h-3 bg-white/40 rounded w-2/3 mb-2"></div>
                                                        <div class="h-2 bg-white/30 rounded w-1/3"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Action Button -->
                                        <div class="text-center pt-8">
                                            <div class="inline-block bg-white text-purple-600 font-bold px-8 py-3 rounded-2xl">
                                                Get Started
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Home Indicator -->
                                <div class="absolute bottom-2 left-1/2 transform -translate-x-1/2 w-32 h-1 bg-white/30 rounded-full"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Elements -->
                    <div class="absolute -top-10 -left-10 w-20 h-20 bg-gradient-to-r from-cyan-400 to-blue-500 rounded-2xl rotate-12 animate-pulse shadow-lg"></div>
                    <div class="absolute -bottom-10 -right-10 w-16 h-16 bg-gradient-to-r from-purple-400 to-pink-500 rounded-2xl -rotate-12 animate-pulse delay-700 shadow-lg"></div>
                    <div class="absolute top-20 -right-5 w-12 h-12 bg-gradient-to-r from-green-400 to-cyan-400 rounded-full animate-bounce delay-1000 shadow-lg"></div>
                </div>
            </div>
        </div>
    </section>


                            <!-- Second Section -->
                            <div id="second" class="w-full hidden section h-full">
                                <label for="budget" class="block">
                                    <span class="text-blue-500 font-semibold">2 -></span> Choose your budget range for
                                    this service *
                                </label>
                                <select name="budget" id="budget"
                                    class="w-full text-blue-500 outline-none border-b-2 border-blue-500 p-2 mt-8 bg-transparent">
                                    <option value="">Select an option</option>
                                </select>
                                <button class="bg-blue-500 text-white px-6 py-2 rounded-md mt-8 w-fit hover:bg-blue-600"
                                    id="budget-next">
                                    Next
                                </button>
                            </div>

                            <!-- Third Section -->
                            <div id="third" class="w-full hidden section max-h-full" style="margin-top:-20px;">
                                <label for="contact" class="block">
                                    <span class="text-blue-500 font-semibold">3 -></span> Provide your contact details
                                    below *
                                </label>
                                <div class="space-y-2 mt-8 sm:mt-2">
                                    <label for="name" class="block">Name</label>
                                    <input type="text" id="name" placeholder="Enter your name"
                                        class="w-full text-blue-500 border-b-2 border-blue-500 outline-none p-2 bg-transparent" />
                                </div>
                                <div class="space-y-2 mt-6">
                                    <label for="phone" class="block">Phone number</label>
                                    <div class="flex items-center space-x-2">
                                        <!-- Country Code with Flag -->
                                        <div class="flex items-center w-1/5 border-b-2 border-blue-500 p-2">
                                            <img src="https://flagcdn.com/w40/in.png" alt="India Flag"
                                                class="w-6 h-6 mr-2" id="cFlag">
                                            <input type="text" id="country-code" value="+91" readonly
                                                class="text-blue-500 bg-transparent outline-none w-full " />
                                        </div>
                                        <!-- Phone Number -->
                                        <input type="number" id="phone" placeholder="Enter your phone number"
                                            class="w-4/5 text-blue-500 border-b-2 border-blue-500 outline-none p-2 bg-transparent" />
                                    </div>

                                    <!-- Hidden Input Field -->
                                    <input type="hidden" id="full-phone" name="full-phone" value="">
                                </div>
                                <!-- city -->

                                <div class="relative  space-y-2 mt-6">
                                    <!-- Input Field for Search -->
                                    <label for="city" class="block">City</label>
                                    <input id="searchInput" type="text" placeholder="Search for a city..."
                                        class="w-full text-blue-500 border-b-2 border-blue-500 outline-none p-2 bg-transparent" />

                                    <!-- Dropdown List -->
                                    <div id="citydropdown"
                                        class="absolute z-10 w-full mt-1 bg-white text-black border rounded-md shadow-lg hidden max-h-60 overflow-y-auto">
                                        <!-- Cities will be added here dynamically -->
                                    </div>
                                </div>







                                <div class="space-y-2 mt-6">
                                    <label for="email" class="block">Email</label>
                                    <input type="email" id="email" placeholder="Enter your email"
                                        class="w-full text-blue-500 border-b-2 border-blue-500 outline-none p-2 bg-transparent" />
                                </div>

                                <p class="mt-4" style="font-size: 11px; color: #7c7c7c;">By submitting this form, you
                                    agree to our <a href="/terms-and-conditions">Terms
                                        and Conditions*</a>
                                </p>
                                <button
                                    class="bg-blue-500 text-white px-6 py-2 rounded-md  w-fit hover:bg-blue-600 mt-8"
                                    id="submit" type="submit">
                                    Submit
                                </button>
                            </div>

                        </form>

                        <div id="loader" class="hidden text-center mt-10">
                            <img src="/images/load.gif" alt="sooprs" class="w-38 sm:w-38 mx-auto">
                        </div>

                        <!-- Thank You Section -->
                        <!-- <div class="grid place-content-center hidden text-center" id="thankyou">
            <img src="/images/submitanim.gif" alt="sooprs" class="w-38 sm:w-38 mx-auto mt-3">
            <h2 class="text-blue-500 font-semibold">Your Enquiry has been submitted successfully!</h2>
            <p class="text-gray-600 mt-2">
                You are being redirected to sooprs.com
                in
                <span id="countdown" class="font-bold"></span> 3 seconds. If not,
                <a href="https://sooprs.com" class="text-blue-500 underline">click here</a>.
            </p>
            </div> -->
                    </div>
                </div>

            </div>
        </div>
    </div>



    <!-- <section id="about" class="w-[90%] mx-auto">
        <div class=" px-4 w-full mt-5 mb-10">
            <div class="flex flex-col items-center text-center">
                <div class="w-full">
                    <h4 class="text-4xl font-semibold">
                        <span class="text-blue-500">Expand Your Business with Next-Gen </span> Mobile App Development
                    </h4>
                    <p class="mt-4 text-gray-600 hidden md:block">
                        Achieve success with Sooprs.com - A decade of market leadership trusted by clients worldwide.
                        As a leading mobile app development company, Sooprs.com sets the standard for exceptional
                        app development. With a proven track record of innovation and excellence, we are committed to
                        turning your vision into reality.
                    </p>
                </div>
            </div>
            <section class="my-10">
                 <h1 class="flex justify-center font-bold text-3xl">Why Sooprs is the Best Mobile App Development Company in India</h1>
                <div class="flex flex-wrap justify-around mt-8 gap-4">
                    <div class="flex-1 max-w-xs border grid justify-center text-center text-white align-center px-4 rounded-2xl py-8 gap-2"
                        style="background: linear-gradient(to right, #0266f9, #3f3d57);">
                        <p class="dynamic-number font-bold text-4xl" data-num="15">15+</p>
                        <p class="font-normal text-xl">Years In Business</p>
                    </div>
                    <div class="flex-1 max-w-xs border grid justify-center text-center text-white align-center px-4 rounded-2xl py-8 gap-2"
                        style="background: linear-gradient(to right, #0266f9, #3f3d57);">
                        <p class="dynamic-number font-bold text-4xl" data-num="400">400+</p>
                        <p class="font-normal text-xl">Talent Squad</p>
                    </div>
                    <div class="flex-1 max-w-xs border grid justify-center text-center text-white align-center px-4 rounded-2xl py-8 gap-2"
                        style="background: linear-gradient(to right, #0266f9, #3f3d57);">
                        <p class="dynamic-number font-bold text-4xl" data-num="300">300+</p>
                        <p class="font-normal text-xl">Satisfied Clients</p>
                    </div>
                    <div class="flex-1 max-w-xs border grid justify-center text-center text-white align-center px-4 rounded-2xl py-8 gap-2"
                        style="background: linear-gradient(to right, #0266f9, #3f3d57);">
                        <p class="dynamic-number font-bold text-4xl" data-num="70">70+</p>
                        <p class="font-normal text-xl">Countries Served</p>
                    </div>
                    <div class="flex-1 max-w-xs border grid justify-center text-center text-white align-center px-4 rounded-2xl py-8 gap-2"
                        style="background: linear-gradient(to right, #0266f9, #3f3d57);">
                        <p class="dynamic-number font-bold text-4xl" data-num="5000">5000+</p>
                        <p class="font-normal text-xl">Project Delivered</p>
                    </div>
                </div>

            </section>
        </div>

    </section> -->

    <section class="relative py-20 overflow-hidden bg-gradient-to-br from-slate-50 via-blue-50 to-purple-50">
        <!-- Background Elements -->
        <div class="absolute inset-0">
            <div class="absolute top-10 left-10 w-72 h-72 bg-blue-200/30 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-10 right-10 w-96 h-96 bg-purple-200/30 rounded-full blur-3xl animate-pulse delay-700"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-cyan-200/20 rounded-full blur-2xl animate-pulse delay-1000"></div>
        </div>

        <div class="relative z-10 w-[90%] mx-auto max-w-7xl">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Left Image Section -->
                <div class="relative group animate-fadeInLeft">
                    <!-- Floating decoration -->
                    <div class="absolute -top-8 -left-8 w-20 h-20 bg-gradient-to-r from-blue-400 to-cyan-400 rounded-2xl rotate-12 opacity-80 group-hover:rotate-45 transition-transform duration-500"></div>
                    <div class="absolute -bottom-8 -right-8 w-16 h-16 bg-gradient-to-r from-purple-400 to-pink-400 rounded-full opacity-80 group-hover:scale-125 transition-transform duration-500"></div>
                    
                    <!-- Main image container -->
                    <div class="relative bg-white/70 backdrop-blur-sm rounded-3xl p-8 shadow-2xl border border-white/50 group-hover:shadow-3xl transition-all duration-500">
                        <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736846941/Mockup_o85qkr.png"
                            alt="Hero Banner" 
                            class="w-full h-auto transform group-hover:scale-105 transition-transform duration-500">
                        
                        <!-- Glowing border effect -->
                        <div class="absolute inset-0 rounded-3xl bg-gradient-to-r from-blue-500/20 via-purple-500/20 to-cyan-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
                    </div>
                </div>

                <!-- Right Content Section -->
                <div class="space-y-8 animate-fadeInRight">

                    <!-- Main Heading -->
                    <div class="space-y-4">
                        <h2 class="text-4xl lg:text-5xl font-black leading-tight text-gray-900">
                            <span class="bg-gradient-to-r from-blue-600 via-purple-600 to-cyan-600 bg-clip-text text-transparent">
                                Transforming Ideas
                            </span>
                            <br>
                            <span class="text-gray-800">into Innovative Mobile Apps</span>
                        </h2>
                        
                        <p class="text-xl text-gray-600 leading-relaxed max-w-xl">
                            We specialize in turning your ideas into innovative mobile apps that are user-friendly, engaging,
                            and tailored to meet your business needs, driving success and growth.
                        </p>
                    </div>

                    <!-- Feature Cards -->
                    <div class="space-y-6 pt-4">
                        <!-- Feature 1 -->
                        <div class="group relative">
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/10 to-cyan-600/10 rounded-2xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <div class="relative flex items-start space-x-6 p-6 bg-white/80 backdrop-blur-sm rounded-2xl border border-white/50 shadow-lg hover:shadow-xl transition-all duration-300 group-hover:transform group-hover:scale-105">
                                <div class="flex-shrink-0">
                                    <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" viewBox="0 0 640 512">
                                            <path fill="currentColor" d="M488 192H336v56c0 39.7-32.3 72-72 72s-72-32.3-72-72V126.4l-64.9 39C107.8 176.9 96 197.8 96 220.2v47.3l-80 46.2C.7 322.5-4.6 342.1 4.3 357.4l80 138.6c8.8 15.3 28.4 20.5 43.7 11.7L231.4 448H368c35.3 0 64-28.7 64-64h16c17.7 0 32-14.3 32-32v-64h8c13.3 0 24-10.7 24-24v-48c0-13.3-10.7-24-24-24zM640 128V112C640 50.15 589.8 0 528 0H144C114.9 0 90.98 22.59 83.35 51.98L64 128H640z" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors duration-300">Your Mobile App Partner</h4>
                                    <p class="text-gray-600 leading-relaxed">
                                        We collaborate with you to design and develop mobile apps that drive your business forward.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Feature 2 -->
                        <div class="group relative">
                            <div class="absolute inset-0 bg-gradient-to-r from-purple-600/10 to-pink-600/10 rounded-2xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <div class="relative flex items-start space-x-6 p-6 bg-white/80 backdrop-blur-sm rounded-2xl border border-white/50 shadow-lg hover:shadow-xl transition-all duration-300 group-hover:transform group-hover:scale-105">
                                <div class="flex-shrink-0">
                                    <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" viewBox="0 0 320 512">
                                            <path fill="currentColor" d="M272 0H48C21.5 0 0 21.5 0 48v416c0 26.5 21.5 48 48 48h224c26.5 0 48-21.5 48-48V48c0-26.5-21.5-48-48-48zM160 480c-17.7 0-32-14.3-32-32s14.3-32 32-32 32 14.3 32 32-14.3 32-32 32zm112-108c0 6.6-5.4 12-12 12H60c-6.6 0-12-5.4-12-12V60c0-6.6 5.4-12 12-12h200c6.6 0 12 5.4 12 12v312z" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-purple-600 transition-colors duration-300">Build Powerful Mobile Apps</h4>
                                    <p class="text-gray-600 leading-relaxed">
                                        Develop robust and scalable mobile applications that enhance user engagement and performance.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Custom Animations -->
        <style>
            @keyframes fadeInLeft {
                from {
                    opacity: 0;
                    transform: translateX(-50px);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }
            
            @keyframes fadeInRight {
                from {
                    opacity: 0;
                    transform: translateX(50px);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }
            
            .animate-fadeInLeft {
                animation: fadeInLeft 0.8s ease-out;
            }
            
            .animate-fadeInRight {
                animation: fadeInRight 0.8s ease-out 0.2s both;
            }
        </style>
    </section>


        <section id="about" class="relative  overflow-hidden" style="padding-bottom: 100px;">
            
            <div class="relative z-10 w-[90%] max-w-7xl mx-auto px-4 pt-20">
                <!-- Header Section -->
                <div class="text-center mb-16 ">
                    <h2 class="text-5xl lg:text-6xl font-black text-gray-900 leading-tight mb-6">
                        <span class="bg-gradient-to-r from-blue-600 via-purple-600 to-cyan-600 bg-clip-text text-transparent">
                            Expand Your Business
                        </span>
                        <br>
                        <span class="text-gray-800">with Next-Gen Mobile Apps</span>
                    </h2>

                </div>

                <!-- Stats Section -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6 lg:gap-8">
                    <div class="group relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-blue-700 rounded-2xl blur-lg opacity-75 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="relative bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-2xl p-6 lg:p-8 text-center transform group-hover:scale-105 transition-all duration-300 border border-blue-500/20">
                            <div class="mb-3">
                                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="dynamic-number font-black text-3xl lg:text-4xl mb-2" data-num="15">15+</p>
                            <p class="font-semibold text-sm lg:text-base text-blue-100">Years In Business</p>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-purple-700 rounded-2xl blur-lg opacity-75 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="relative bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-2xl p-6 lg:p-8 text-center transform group-hover:scale-105 transition-all duration-300 border border-purple-500/20">
                            <div class="mb-3">
                                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="dynamic-number font-black text-3xl lg:text-4xl mb-2" data-num="400">400+</p>
                            <p class="font-semibold text-sm lg:text-base text-purple-100">Talent Squad</p>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-cyan-600 to-cyan-700 rounded-2xl blur-lg opacity-75 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="relative bg-gradient-to-r from-cyan-600 to-cyan-700 text-white rounded-2xl p-6 lg:p-8 text-center transform group-hover:scale-105 transition-all duration-300 border border-cyan-500/20">
                            <div class="mb-3">
                                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1a3 3 0 000-6h-1m1 6V8a2 2 0 012-2h.5a2 2 0 011.5.67V8h.5a2 2 0 012-2h.5a2 2 0 012 2v1a2 2 0 01-2 2h-.5v.33a2 2 0 01-1.5.67H12a2 2 0 01-2-2V9z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="dynamic-number font-black text-3xl lg:text-4xl mb-2" data-num="300">300+</p>
                            <p class="font-semibold text-sm lg:text-base text-cyan-100">Satisfied Clients</p>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-2xl blur-lg opacity-75 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="relative bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-2xl p-6 lg:p-8 text-center transform group-hover:scale-105 transition-all duration-300 border border-emerald-500/20">
                            <div class="mb-3">
                                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="dynamic-number font-black text-3xl lg:text-4xl mb-2" data-num="70">70+</p>
                            <p class="font-semibold text-sm lg:text-base text-emerald-100">Countries Served</p>
                        </div>
                    </div>

                    <div class="group relative col-span-2 md:col-span-1">
                        <div class="absolute inset-0 bg-gradient-to-r from-pink-600 to-pink-700 rounded-2xl blur-lg opacity-75 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="relative bg-gradient-to-r from-pink-600 to-pink-700 text-white rounded-2xl p-6 lg:p-8 text-center transform group-hover:scale-105 transition-all duration-300 border border-pink-500/20">
                            <div class="mb-3">
                                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="dynamic-number font-black text-3xl lg:text-4xl mb-2" data-num="5000">5000+</p>
                            <p class="font-semibold text-sm lg:text-base text-pink-100">Projects Delivered</p>
                        </div>
                    </div>
                </div> 
            </div>
        </section>
<!-- Why Choose Us Section -->
    <style>
      .why-choose-us-section {
        background: #ffffff;
        padding: 80px 0 60px 0;
        margin: 0 auto 60px auto;
        max-width: 1300px;
        width: 95vw;
        position: relative;
        overflow: hidden;
      }
      
      .why-choose-us-header {
        text-align: center;
        margin-bottom: 60px;
        position: relative;
        z-index: 2;
      }
      
      .why-choose-us-header h4 {
        font-size: 3rem;
        font-weight: 900;
        color: #1a202c;
        margin-bottom: 20px;
        text-shadow: none;
        animation: fadeInUp 0.8s ease-out;
      }
      
      .why-choose-us-header .text-blue-500 {
        background: linear-gradient(45deg, #667eea, #764ba2);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: none;
      }
      
      .why-choose-us-header p {
        color: #4a5568;
        font-size: 1.2rem;
        max-width: 800px;
        margin: 0 auto;
        line-height: 1.7;
        animation: fadeInUp 0.8s ease-in-out 0.2s both;
      }
      
      .why-choose-us-features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 40px;
        margin-top: 40px;
        position: relative;
        z-index: 2;
        padding: 0 20px;
      }
      
      .why-feature-card {
        background: rgba(255,255,255,0.98);
        border-radius: 25px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        padding: 60px 30px 30px 30px;
        text-align: center;
        transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94) ease;
        position: relative;
        border: 1px solid rgba(0,0,0,0.05);
        animation: fadeInUp 0.8s ease-in-out both;
        margin-top: 35px;
      }
      
      .why-feature-card:nth-child(1) { animation-delay: 0.1s; }
      .why-feature-card:nth-child(2) { animation-delay: 0.2s; }
      .why-feature-card:nth-child(3) { animation-delay: 0.3s; }
      .why-feature-card:nth-child(4) { animation-delay: 0.4s; }
      .why-feature-card:nth-child(5) { animation-delay: 0.5s; }
      .why-feature-card:nth-child(6) { animation-delay: 0.6s; }
      
      .why-feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(45deg, #667eea, #764ba2);
        transform: scaleX(0);
        transition: transform 0.3s ease;
      }
      
      .why-feature-card:hover::before {
        transform: scaleX(1);
      }
      
      .why-feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        background: rgba(255,255,255,1);
      }
      
      .why-feature-icon {
        width: 70px;
        height: 70px;
        margin: 0 auto 25px auto;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        position: absolute;
        top: -35px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
      }
      
      .why-feature-icon img {
        width: 35px;
        height: 35px;
        filter: brightness(0) invert(1);
      }
      
      .why-feature-card:hover .why-feature-icon {
        transform: translateX(-50%) scale(1.1) rotateY(360deg);
        box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
      }
      
      .why-feature-title {
        font-size: 1.4rem;
        font-weight: 800;
        color: #1a202c;
        margin-bottom: 15px;
        line-height: 1.3;
      }
      
      .why-feature-desc {
        color: #4a5568;
        font-size: 1rem;
        line-height: 1.6;
        font-weight: 400;
      }
      
      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(40px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      
      @media (max-width: 1024px) {
        .why-choose-us-features {
          grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
          gap: 60px 30px;
        }
      }
      
      @media (max-width: 768px) {
        .why-choose-us-section {
          padding: 60px 0 40px 0;
          border-radius: 20px;
        }
        
        .why-choose-us-header h4 {
          font-size: 2.2rem;
        }
        
        .why-choose-us-header p {
          font-size: 1.1rem;
          padding: 0 10px;
        }
        
        .why-choose-us-features {
          grid-template-columns: 1fr;
          gap: 60px 25px;
          padding: 0 15px;
        }
        
        .why-feature-card {
          padding: 60px 25px 25px 25px;
          text-align: center;
          margin-top: 35px;
        }
        
        .why-feature-icon {
          margin: 0 auto;
          position: absolute;
          top: -35px;
          left: 50%;
          transform: translateX(-50%);
        }
      }
    </style>
    <div id="services" class="why-choose-us-section">
      <div class="why-choose-us-header">
        <h4><span class="text-blue-500">Why Choose</span> Us?</h4>
        <p>When you partner with us for your requirement, you tap into over 10 years of industry experience. Our deep understanding of the digital landscape allows us to navigate challenges effectively and create innovative solutions tailored to your needs.</p>
      </div>
      <div class="why-choose-us-features">
        <div class="why-feature-card">
          <div class="why-feature-icon"><img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598994/fluent--people-community-12-filled_effckd.svg" class="h-10 w-10" /></div>
          <div class="why-feature-title">Mobile App Consulting</div>
          <div class="why-feature-desc">We help businesses with mobile app development by offering expert advice on the best technology and platforms to use. Our team creates customized solutions to make sure your app works perfectly and meets the latest industry standards.</div>
        </div>
        <div class="why-feature-card">
          <div class="why-feature-icon"><img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598995/fluent--design-ideas-16-filled_fic1cs.svg" class="h-10 w-10" /></div>
          <div class="why-feature-title">Mobile App UI/UX Design</div>
          <div class="why-feature-desc">Our app design and development team conducts in-depth research to understand your business needs. We create wireframes and prototypes that bring your vision to life, focusing on Mobile App UI/UX Design to ensure a smooth, user-friendly experience.</div>
        </div>
        <div class="why-feature-card">
          <div class="why-feature-icon"><img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598994/carbon--application-mobile_kk9vvs.svg" class="h-10 w-10" /></div>
          <div class="why-feature-title">Mobile App Development</div>
          <div class="why-feature-desc">From concept to deployment, we offer top-notch mobile app development services to create new-age mobile applications that perform exceptionally. Our apps feature an easy-to-use UI that engages users effectively.</div>
        </div>
        <div class="why-feature-card">
          <div class="why-feature-icon"><img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598991/oui--integration-general_ceuvhs.svg" class="h-10 w-10" /></div>
          <div class="why-feature-title">Mobile App Integration</div>
          <div class="why-feature-desc">With our best mobile app development service, we make sure your app easily connects with other platforms and technologies, streamlining your workflow. Our expert team focuses on building a seamless and engaging user experience.</div>
        </div>
        <div class="why-feature-card">
          <div class="why-feature-icon"><img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598991/file-icons--testcafe_zxuuuf.svg" class="h-10 w-10" /></div>
          <div class="why-feature-title">Mobile App QA and Testing</div>
          <div class="why-feature-desc">When it comes to mobile apps development, security is our top priority. Our thorough QA process includes detailed security testing to protect both your app and users' data.</div>
        </div>
        <div class="why-feature-card">
          <div class="why-feature-icon"><img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598990/fluent--person-support-16-filled_wyjnua.svg" class="h-10 w-10" /></div>
          <div class="why-feature-title">Maintenance and Support</div>
          <div class="why-feature-desc">Our team provides continuous maintenance and support to ensure your app remains in top shape. Whether it's fixing bugs or upgrading performance, we're always ready to keep your mobile solution running smoothly.</div>
        </div>
      </div>
    </div>

    <!-- future-ready-apps section -->
  <section class="future-ready-apps" >
    <div class="content">
      <h2>Improve productivity, quality, and customer experience.</h2>
      <h1>Application Development &<br>Modernization Services</h1>
      <p>
        Our technical and business expertise across platforms and verticals enable us to deliver powerful,<br>
        robust and stable custom apps for your enterprise – to manage critical processes, complex<br>
        integrations and to provide entirely new, unique capabilities.
      </p>
      <a href="#" class="btn-learn">Learn more</a>
    </div>
    <div class="image-right">
      <img src="https://storage.googleapis.com/content-website/cloudnow/cnw/radio.png" alt="App Image"/>
    </div>
  </section>


  <style>
    .future-ready-apps {
        gap: 150px;
        margin-bottom: 100px;
        display: flex;
        justify-content: center;
        align-items: center;
        background-image: url('https://storage.googleapis.com/content-website/cloudnow/gcp-images/bg.png');
        background-size: cover;
        background-attachment: fixed;
        background-position: center;    
        padding: 60px 80px;
        min-height: 50vh;
        position: relative;
    }

    .content {
        max-width: 50%;
    }

    .content h2 {
        font-size: 24px;
        font-weight: 400;
        margin-bottom: 10px;
        color: #ffffffff;
    }

    .content h1 {
        font-size: 32px;
        font-weight: 700;
        color: #b08effff; /* Blue-violet tone */
        margin-bottom: 20px;
    }

    .content p {
        font-size: 16px;
        line-height: 1.8;
        margin-bottom: 30px;
        color: #ffffffff;
    }

    .btn-learn {
        background-color: #c026d3;
        padding: 12px 24px;
        color: white;
        font-weight: 600;
        border-radius: 50px;
        text-decoration: none;
        transition: background 0.3s ease;
        display: inline-block;
    }

    .btn-learn:hover {
        background-color: #a21caf;
    }

    .image-right img {
        max-width: 550px;
        width: 100%;
        height: auto;
    }

    /* Mobile Responsive Styles */
    @media (max-width: 1024px) {
        .future-ready-apps {
            gap: 80px;
            padding: 40px 40px;
            flex-direction: column;
            text-align: center;
            min-height: auto;
        }

        .content {
            max-width: 100%;
            order: 2;
        }

        .image-right {
            order: 1;
            margin-bottom: 20px;
        }

        .image-right img {
            max-width: 400px;
        }
    }

    @media (max-width: 768px) {
        .future-ready-apps {
            gap: 40px;
            padding: 30px 20px;
            margin-bottom: 60px;
            background-attachment: scroll;
        }

        .content h2 {
            font-size: 18px;
            margin-bottom: 15px;
        }

        .content h1 {
            font-size: 24px;
            margin-bottom: 20px;
            line-height: 1.3;
        }

        .content h1 br {
            display: none;
        }

        .content p {
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .content p br {
            display: none;
        }

        .btn-learn {
            padding: 10px 20px;
            font-size: 14px;
        }

        .image-right img {
            max-width: 280px;
        }
    }

    @media (max-width: 480px) {
        .future-ready-apps {
            gap: 30px;
            padding: 20px 15px;
            margin-bottom: 40px;
        }

        .content h2 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .content h1 {
            font-size: 20px;
            margin-bottom: 15px;
        }

        .content p {
            font-size: 13px;
            margin-bottom: 20px;
        }

        .btn-learn {
            padding: 8px 18px;
            font-size: 13px;
        }

        .image-right img {
            max-width: 220px;
        }
    }
  </style>


        <!-- Portfolio Section -->
    <div id="portfolio" class="w-[90%] md:w-full mx-auto text-center mb-16">
        <h1 class="text-3xl md:text-6xl font-black text-gray-900 leading-tight mb-6">
            We Are Proud of our
            <span class="bg-gradient-to-r from-blue-600 via-purple-600 to-cyan-600 bg-clip-text text-transparent">
                Rich Portfolio!
            </span>
        </h1>
        
        <!-- Subtitle -->
        <p class="text-lg md:text-xl text-gray-600 font-medium max-w-4xl mx-auto leading-relaxed mb-10">
            We proudly present our rich portfolio, highlighting our commitment to excellence and successful projects that transform businesses.
        </p>
    </div>

    <!-- Portfolio Header Responsive Styles -->
    <style>
        @media (max-width: 768px) {
            #portfolio h1 {
                font-size: 2rem !important;
                line-height: 1.2 !important;
                margin-bottom: 1rem !important;
            }
            
            #portfolio p {
                font-size: 1rem !important;
                padding: 0 1rem !important;
                margin-bottom: 2rem !important;
            }
            
            #portfolio {
                margin-bottom: 2rem !important;
            }
        }

        @media (max-width: 480px) {
            #portfolio h1 {
                font-size: 1.75rem !important;
                line-height: 1.1 !important;
            }
            
            #portfolio p {
                font-size: 0.9rem !important;
                padding: 0 0.5rem !important;
                line-height: 1.5 !important;
            }
        }

        @media (max-width: 360px) {
            #portfolio h1 {
                font-size: 1.5rem !important;
            }
            
            #portfolio p {
                font-size: 0.85rem !important;
            }
        }

        /* Portfolio Container Responsive */
        @media (max-width: 768px) {
            .max-w-7xl {
                padding: 0 1rem !important;
                margin-bottom: 3rem !important;
            }
        }

        @media (max-width: 480px) {
            .max-w-7xl {
                padding: 0 0.5rem !important;
                margin-bottom: 2rem !important;
            }
        }
    </style>

    <!-- Portfolio Cards Section -->
    <div class="max-w-7xl mx-auto px-4 mb-20">
        <div class="portfolio-carousel-container relative">
            <button class="carousel-nav carousel-prev" onclick="movePortfolioSlide(-1)">❮</button>
            <div class="portfolio-cards-container" id="portfolioCardsContainer">

                <!-- Neostox Card -->
                <div class="portfolio-card">
                    <div class="portfolio-card-image">
                        <img src="./assets/aerogenie.png" alt="Neostox">
                    </div>
                    <div class="portfolio-card-content">
                        <div class="portfolio-card-header">
                            <h3 class="portfolio-card-title">AEROGENIE</h3>
                            <p class="portfolio-card-subtitle">iOS & Android</p>
                            <p class="portfolio-card-description">
                                AEROGENIE, part of AERO BEE STAR GLOBAL SOLUTIONS INDIA PRIVATE LIMITED, is dedicated to improving lives by bridging gaps in essential services. Our passionate team works tirelessly to bring you innovative solutions that simplify everyday life.

                            </p>
                        </div>
                        <div class="portfolio-stats">
                            <div class="portfolio-stat-item">
                                <span class="portfolio-stat-value">50x</span>
                                <span class="portfolio-stat-label">Traffic</span>
                            </div>
                            <div class="portfolio-stat-item">
                                <span class="portfolio-stat-value">5x</span>
                                <span class="portfolio-stat-label">Calls*</span>
                            </div>
                            <div class="portfolio-stat-item">
                                <span class="portfolio-stat-value">20x</span>
                                <span class="portfolio-stat-label">Customers*</span>
                            </div>
                            <div class="portfolio-stat-item">
                                <span class="portfolio-stat-value">100x</span>
                                <span class="portfolio-stat-label">Downloads</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Aero Card -->
                <div class="portfolio-card">
                    <div class="portfolio-card-image">
                        <img src="./assets/postbox.png" alt="Licious">
                    </div>
                    <div class="portfolio-card-content">
                        <div class="portfolio-card-header">
                            <h3 class="portfolio-card-title">Postbox</h3>
                            <p class="portfolio-card-subtitle">iOS & Android</p>
                            <p class="portfolio-card-description">
                               PostBox is a social media application, designed to enhance user interaction and content sharing. The app offers features such as creating posts, chatting with friends, video sharing, and content discovery
                            </p>
                        </div>
                        <div class="portfolio-stats">
                            <div class="portfolio-stat-item">
                                <span class="portfolio-stat-value">75x</span>
                                <span class="portfolio-stat-label">Traffic</span>
                            </div>
                            <div class="portfolio-stat-item">
                                <span class="portfolio-stat-value">15x</span>
                                <span class="portfolio-stat-label">Calls*</span>
                            </div>
                            <div class="portfolio-stat-item">
                                <span class="portfolio-stat-value">150x</span>
                                <span class="portfolio-stat-label">Customers*</span>
                            </div>
                            <div class="portfolio-stat-item">
                                <span class="portfolio-stat-value">300x</span>
                                <span class="portfolio-stat-label">Downloads</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Post Card -->
                <div class="portfolio-card">
                    <div class="portfolio-card-image">
                        <img src="./assets/ezio.png" alt="Beycome">
                    </div>
                    <div class="portfolio-card-content">
                        <div class="portfolio-card-header">
                            <h3 class="portfolio-card-title">EZIO</h3>
                            <p class="portfolio-card-subtitle">iOS & Android</p>
                            <p class="portfolio-card-description">
                               The EZIO Travel App, designed for traveller's, Discover new places, meet fellow travellers, and share your journey with EZIO - the ultimate travel social media app! is launching soon. Stay tuned for the ultimate travel experience!
                            </p>
                        </div>
                        <div class="portfolio-stats">
                            <div class="portfolio-stat-item">
                                <span class="portfolio-stat-value">120x</span>
                                <span class="portfolio-stat-label">Traffic</span>
                            </div>
                            <div class="portfolio-stat-item">
                                <span class="portfolio-stat-value">25x</span>
                                <span class="portfolio-stat-label">Calls*</span>
                            </div>
                            <div class="portfolio-stat-item">
                                <span class="portfolio-stat-value">200x</span>
                                <span class="portfolio-stat-label">Customers*</span>
                            </div>
                            <div class="portfolio-stat-item">
                                <span class="portfolio-stat-value">500x</span>
                                <span class="portfolio-stat-label">Downloads</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- AIOSell Card -->
                <div class="portfolio-card">
                    <div class="portfolio-card-image">
                        <img src="./assets/aiosell.png" alt="Avis">
                    </div>
                    <div class="portfolio-card-content">
                        <div class="portfolio-card-header">
                            <h3 class="portfolio-card-title">Aiosell</h3>
                            <p class="portfolio-card-subtitle">iOS & Android</p>
                            <p class="portfolio-card-description">
Aiosell Live helps hotels increase sales, rates and reduce efforts by using automated dynamic pricing and artifical intelligence. The product is an all-in-one hotel technology system required to make a hotel successful.
                            </p>
                        </div>
                        <div class="portfolio-stats">
                            <div class="portfolio-stat-item">
                                <span class="portfolio-stat-value">90x</span>
                                <span class="portfolio-stat-label">Traffic</span>
                            </div>
                            <div class="portfolio-stat-item">
                                <span class="portfolio-stat-value">20x</span>
                                <span class="portfolio-stat-label">Calls*</span>
                            </div>
                            <div class="portfolio-stat-item">
                                <span class="portfolio-stat-value">180x</span>
                                <span class="portfolio-stat-label">Customers*</span>
                            </div>
                            <div class="portfolio-stat-item">
                                <span class="portfolio-stat-value">400x</span>
                                <span class="portfolio-stat-label">Downloads</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-nav carousel-next" onclick="movePortfolioSlide(1)">❯</button>
        </div>
        
        <div class="portfolio-carousel-dots">
            <span class="portfolio-dot active" onclick="currentPortfolioSlide(1)"></span>
            <span class="portfolio-dot" onclick="currentPortfolioSlide(2)"></span>
            <span class="portfolio-dot" onclick="currentPortfolioSlide(3)"></span>
            <span class="portfolio-dot" onclick="currentPortfolioSlide(4)"></span>
        </div>
    </div>

    <style>
        .portfolio-carousel-container {
            position: relative;
            overflow: hidden;
            padding: 30px 80px;
            border-radius: 30px;
        }

        .portfolio-cards-container {
            display: flex;
            transition: transform 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            gap: 0px;
            width: 800%;
        }

        .portfolio-card {
            width: calc(12.5% - 40px);
            flex-shrink: 0;
            background: linear-gradient(135deg, #0ea5e9 0%, #3b82f6 50%, #8b5cf6 100%);
            border-radius: 25px;
            overflow: hidden;
            position: relative;
            display: flex;
            flex-direction: row;
            min-height: 320px;
            margin: 0 20px;
        }

        .portfolio-card-image {
            flex: 0 0 45%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            border-radius: 20px;
        }

        .portfolio-card-image img {
            width: auto;
            height: auto;
            object-fit: cover;
            border-radius: 15px;
            transition: transform 0.3s ease;
        }

        .portfolio-card-image img:hover {
            transform: scale(1.05);
        }

        .portfolio-card-content {
            flex: 1;
            padding: 35px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
        }

        .portfolio-card-title {
            font-size: 2.2rem;
            font-weight: 800;
            color: black;
            margin-bottom: 8px;
        }

        .portfolio-card-subtitle {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 600;
            margin-bottom: 18px;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
        }

        .portfolio-card-subtitle::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -5px;
            width: 30px;
            height: 2px;
            background: white;
            border-radius: 2px;
        }

        .portfolio-card-description {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 1);
            line-height: 1.6;
            margin-bottom: 25px;
            flex-grow: 1;
        }

        .portfolio-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-top: auto;
        }

        .portfolio-stat-item {
            text-align: center;
            padding: 15px 8px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.25);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .portfolio-stat-value {
            font-size: 1.8rem;
            font-weight: 800;
            color: white;
            display: block;
            margin-bottom: 4px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .portfolio-stat-label {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .portfolio-additional-info {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.7);
            margin-top: 15px;
            font-style: italic;
            text-align: center;
            opacity: 0.8;
        }

        .carousel-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.8rem;
            color: #3b82f6;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            z-index: 10;
            border: 2px solid rgba(59, 130, 246, 0.1);
        }

        .carousel-nav:hover {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            color: white;
            box-shadow: 0 12px 35px rgba(59, 130, 246, 0.4);
            transform: translateY(-50%) scale(1.1);
        }

        .carousel-nav:active {
            transform: translateY(-50%) scale(0.95);
        }

        .carousel-prev {
            left: 40px;
        }

        .carousel-next {
            right: 40px;
        }

        .portfolio-carousel-dots {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 40px;
        }

        .portfolio-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(59, 130, 246, 0.4);
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .portfolio-dot:hover {
            background: rgba(59, 130, 246, 0.7);
            transform: scale(1.2);
        }

        .portfolio-dot.active {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            transform: scale(1.3);
            border-color: rgba(59, 130, 246, 0.3);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }

        /* Tablet View */
        @media (max-width: 1024px) {
            .portfolio-carousel-container {
                padding: 30px 60px;
            }

            .portfolio-card {
                min-height: 280px;
            }

            .portfolio-card-content {
                padding: 30px;
            }

            .portfolio-card-title {
                font-size: 2rem;
            }

            .carousel-nav {
                width: 45px;
                height: 45px;
                font-size: 1.6rem;
            }

            .carousel-prev {
                left: 30px;
            }

            .carousel-next {
                right: 30px;
            }
        }

        /* Mobile View */
        @media (max-width: 768px) {
            .portfolio-card {
                flex-direction: column;
                min-height: auto;
                width: calc(12.5% - 20px);
                margin: 0 10px;
                padding: 0;
            }

            .portfolio-cards-container {
                width: 800%;
                gap: 0px;
            }

            .portfolio-card-image {
                flex: none;
                height: 250px;
                border-radius: 15px 15px 0 0;
                background: rgba(255, 255, 255, 0.1);
                padding: 15px;
            }

            .portfolio-card-image img {
                width: 200px;
                height: 200px;
                object-fit: cover;
                border-radius: 12px;
            }

            .portfolio-card-content {
                padding: 20px;
                flex: 1;
            }

            .portfolio-card-title {
                font-size: 1.6rem;
                margin-bottom: 6px;
            }

            .portfolio-card-subtitle {
                font-size: 0.9rem;
                margin-bottom: 12px;
            }

            .portfolio-card-description {
                font-size: 0.85rem;
                line-height: 1.4;
                margin-bottom: 15px;
            }

            .portfolio-stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .portfolio-stat-item {
                padding: 10px 6px;
            }

            .portfolio-stat-value {
                font-size: 1.4rem;
            }

            .portfolio-stat-label {
                font-size: 0.7rem;
            }

            .carousel-nav {
                width: 40px;
                height: 40px;
                font-size: 1.4rem;
            }

            .carousel-prev {
                left: 15px;
            }

            .carousel-next {
                right: 15px;
            }

            .portfolio-carousel-container {
                padding: 15px 50px;
            }

            .portfolio-carousel-dots {
                margin-top: 25px;
                gap: 8px;
            }

            .portfolio-dot {
                width: 8px;
                height: 8px;
            }
        }

        /* Small Mobile View */
        @media (max-width: 480px) {
            .portfolio-carousel-container {
                padding: 10px 40px;
            }

            .portfolio-card {
                width: calc(12.5% - 15px);
                margin: 0 7.5px;
            }

            .portfolio-card-image {
                height: 200px;
                padding: 12px;
            }

            .portfolio-card-image img {
                width: 150px;
                height: 150px;
            }

            .portfolio-card-content {
                padding: 15px;
            }

            .portfolio-card-title {
                font-size: 1.4rem;
            }

            .portfolio-card-subtitle {
                font-size: 0.8rem;
                margin-bottom: 10px;
            }

            .portfolio-card-description {
                font-size: 0.8rem;
                margin-bottom: 12px;
            }

            .portfolio-stats {
                gap: 8px;
            }

            .portfolio-stat-item {
                padding: 8px 4px;
            }

            .portfolio-stat-value {
                font-size: 1.2rem;
            }

            .portfolio-stat-label {
                font-size: 0.65rem;
            }

            .carousel-nav {
                width: 35px;
                height: 35px;
                font-size: 1.2rem;
            }

            .carousel-prev {
                left: 10px;
            }

            .carousel-next {
                right: 10px;
            }

            .portfolio-carousel-dots {
                margin-top: 20px;
                gap: 6px;
            }

            .portfolio-dot {
                width: 6px;
                height: 6px;
            }
        }

        /* Extra Small Mobile View */
        @media (max-width: 360px) {
            .portfolio-carousel-container {
                padding: 8px 35px;
            }

            .portfolio-card-image {
                height: 160px;
                padding: 10px;
            }

            .portfolio-card-image img {
                width: 120px;
                height: 120px;
            }

            .portfolio-card-content {
                padding: 12px;
            }

            .portfolio-card-title {
                font-size: 1.2rem;
            }

            .portfolio-card-description {
                font-size: 0.75rem;
            }

            .portfolio-stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 6px;
            }

            .portfolio-stat-item {
                padding: 6px 3px;
            }

            .portfolio-stat-value {
                font-size: 1rem;
            }

            .portfolio-stat-label {
                font-size: 0.6rem;
            }

            .carousel-nav {
                width: 30px;
                height: 30px;
                font-size: 1rem;
            }

            .carousel-prev {
                left: 8px;
            }

            .carousel-next {
                right: 8px;
            }
        }
    </style>

    <script>
        let currentPortfolioSlideIndex = 0;
        const totalPortfolioSlides = 4;
        const portfolioCardsContainer = document.getElementById('portfolioCardsContainer');
        const portfolioDots = document.querySelectorAll('.portfolio-dot');
        let isTransitioning = false;

        function updatePortfolioCarousel() {
            const slideWidth = 100 / 8; // 100% / 8 cards = 12.5% per card
            const offset = -currentPortfolioSlideIndex * slideWidth;
            portfolioCardsContainer.style.transform = `translateX(${offset}%)`;

            // Update dots
            portfolioDots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentPortfolioSlideIndex);
            });
        }

        function movePortfolioSlide(direction) {
            if (isTransitioning) return;
            
            isTransitioning = true;
            currentPortfolioSlideIndex += direction;

            if (currentPortfolioSlideIndex < 0) {
                currentPortfolioSlideIndex = totalPortfolioSlides - 1;
            } else if (currentPortfolioSlideIndex >= totalPortfolioSlides) {
                currentPortfolioSlideIndex = 0;
            }

            updatePortfolioCarousel();
            
            // Reset transition flag after animation completes
            setTimeout(() => {
                isTransitioning = false;
            }, 800);
        }

        function currentPortfolioSlide(index) {
            if (isTransitioning) return;
            
            isTransitioning = true;
            currentPortfolioSlideIndex = index - 1;
            updatePortfolioCarousel();
            
            // Reset transition flag after animation completes
            setTimeout(() => {
                isTransitioning = false;
            }, 800);
        }

        // Auto-play portfolio carousel
        setInterval(() => {
            if (!isTransitioning) {
                movePortfolioSlide(1);
            }
        }, 8000);

        // Initialize portfolio carousel
        updatePortfolioCarousel();
    </script>






    <section class="relative py-20 overflow-hidden bg-white">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="80" height="80" viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23e5e7eb" fill-opacity="0.3"%3E%3Ccircle cx="40" cy="40" r="1"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>
            <!-- Floating geometric elements -->
            <div class="absolute top-20 left-20 w-32 h-32 bg-blue-100/50 rounded-full blur-2xl animate-pulse"></div>
            <div class="absolute bottom-20 right-20 w-40 h-40 bg-purple-100/50 rounded-full blur-3xl animate-pulse delay-700"></div>
            <div class="absolute top-1/2 left-10 w-24 h-24 bg-cyan-100/50 rounded-full blur-xl animate-pulse delay-1000"></div>
            <div class="absolute top-10 right-1/3 w-20 h-20 bg-pink-100/50 rounded-full blur-lg animate-pulse delay-500"></div>
        </div>

        <div class="relative z-10 container mx-auto px-4">
            <!-- Header Section -->
            <div class="text-center mb-16">

                <!-- Main Heading -->
                <h2 class="text-4xl md:text-6xl font-black text-gray-900 leading-tight mb-6">
                    Our
                    <span class="bg-gradient-to-r from-cyan-600 via-blue-600 to-purple-600 bg-clip-text text-transparent">
                        Happy Clients
                    </span>
                </h2>
                
                <!-- Subtitle -->
                <p class="text-xl text-gray-600 font-medium max-w-3xl mx-auto leading-relaxed">
                    Global Companies That Trust Sooprs as Their Mobile App Development Partner
                </p>
            </div>

            <!-- Clients Grid -->
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-8 items-center">
                    <!-- Client Logo 1 -->
                    <div class="group relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-100 to-cyan-100 rounded-3xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative bg-white backdrop-blur-sm rounded-3xl p-6 md:p-8 shadow-lg border border-gray-200 group-hover:shadow-2xl transition-all duration-500 group-hover:scale-105">
                            <div class="flex items-center justify-center h-20">
                                <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1732274077/lorigo_jiizmq.jpg" 
                                     alt="Lorigo" 
                                     class="max-h-16 w-auto object-contain filter group-hover:brightness-110 transition-all duration-300">
                            </div>
                        </div>
                    </div>

                    <!-- Client Logo 2 -->
                    <div class="group relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-purple-100 to-pink-100 rounded-3xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative bg-white backdrop-blur-sm rounded-3xl p-6 md:p-8 shadow-lg border border-gray-200 group-hover:shadow-2xl transition-all duration-500 group-hover:scale-105">
                            <div class="flex items-center justify-center h-20">
                                <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1732273909/gg_abes7e.jpg" 
                                     alt="GG" 
                                     class="max-h-16 w-auto object-contain filter group-hover:brightness-110 transition-all duration-300">
                            </div>
                        </div>
                    </div>

                    <!-- Client Logo 3 -->
                    <div class="group relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-emerald-100 to-cyan-100 rounded-3xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative bg-white backdrop-blur-sm rounded-3xl p-6 md:p-8 shadow-lg border border-gray-200 group-hover:shadow-2xl transition-all duration-500 group-hover:scale-105">
                            <div class="flex items-center justify-center h-20">
                                <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1725715459/download_2_bxspmz.png" 
                                     alt="Google" 
                                     class="max-h-16 w-auto object-contain filter group-hover:brightness-110 transition-all duration-300">
                            </div>
                        </div>
                    </div>

                    <!-- Client Logo 4 -->
                    <div class="group relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-orange-100 to-red-100 rounded-3xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative bg-white backdrop-blur-sm rounded-3xl p-6 md:p-8 shadow-lg border border-gray-200 group-hover:shadow-2xl transition-all duration-500 group-hover:scale-105">
                            <div class="flex items-center justify-center h-20">
                                <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1726148641/Untitled_design-removebg-preview_seyafp.png" 
                                     alt="Dunkin'" 
                                     class="max-h-16 w-auto object-contain filter group-hover:brightness-110 transition-all duration-300">
                            </div>
                        </div>
                    </div>

                    <!-- Client Logo 5 -->
                    <div class="group relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-indigo-100 to-purple-100 rounded-3xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative bg-white backdrop-blur-sm rounded-3xl p-6 md:p-8 shadow-lg border border-gray-200 group-hover:shadow-2xl transition-all duration-500 group-hover:scale-105">
                            <div class="flex items-center justify-center h-20">
                                <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1725874749/logo-dark_mzrsrp.png" 
                                     alt="Deloitte" 
                                     class="max-h-16 w-auto object-contain filter group-hover:brightness-110 transition-all duration-300">
                            </div>
                        </div>
                    </div>

                    <!-- Client Logo 6 -->
                    <div class="group relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-teal-100 to-blue-100 rounded-3xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative bg-white backdrop-blur-sm rounded-3xl p-6 md:p-8 shadow-lg border border-gray-200 group-hover:shadow-2xl transition-all duration-500 group-hover:scale-105">
                            <div class="flex items-center justify-center h-20">
                                <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1725715457/certigoqas-logo_ptxunj.jpg" 
                                     alt="CertigoQAS" 
                                     class="max-h-16 w-auto object-contain filter group-hover:brightness-110 transition-all duration-300">
                            </div>
                        </div>
                    </div>

                    <!-- Client Logo 7 -->
                    <div class="group relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-rose-100 to-pink-100 rounded-3xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative bg-white backdrop-blur-sm rounded-3xl p-6 md:p-8 shadow-lg border border-gray-200 group-hover:shadow-2xl transition-all duration-500 group-hover:scale-105">
                            <div class="flex items-center justify-center h-20">
                                <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1725715456/chaku_logo_new_xpftwt.png" 
                                     alt="Chaku" 
                                     class="max-h-16 w-auto object-contain filter group-hover:brightness-110 transition-all duration-300">
                            </div>
                        </div>
                    </div>

                    <!-- Client Logo 8 -->
                    <div class="group relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-amber-100 to-orange-100 rounded-3xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative bg-white backdrop-blur-sm rounded-3xl p-6 md:p-8 shadow-lg border border-gray-200 group-hover:shadow-2xl transition-all duration-500 group-hover:scale-105">
                            <div class="flex items-center justify-center h-20">
                                <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1725715463/download_1_ccokx3.png" 
                                     alt="Client Logo" 
                                     class="max-h-16 w-auto object-contain filter group-hover:brightness-110 transition-all duration-300">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- App Features & Process Section -->
    <section class="bg-white py-20">
        <style>
            .app-section {
                width: 100%;
                padding: 20px;
                display: none;
            }

            .app-visible {
                display: block;
            }

            .app-container {
                max-width: 1200px;
                margin: auto;
                text-align: center;
            }

            .app-heading {
                font-size: 2.5rem;
                font-weight: 800;
                margin-bottom: 10px;
            }

            .app-subheading {
                color: #6b7280;
                font-size: 1rem;
                margin: 0 auto 30px;
                line-height: 1.6;
            }

            .app-button-group {
                display: flex;
                justify-content: center;
                gap: 12px;
                margin-bottom: 60px;
                flex-wrap: wrap;
            }

            .app-btn-primary,
            .app-btn-secondary {
                padding: 10px 24px;
                font-size: 1rem;
                font-weight: 600;
                border: none;
                cursor: pointer;
                border-radius: 8px;
                transition: 0.3s ease;
            }

            .app-btn-primary {
                background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
                color: white;
                border: 2px solid transparent;
            }

            .app-btn-primary:hover {
                background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
            }

            .app-btn-secondary {
                background-color: white;
                color: #3b82f6;
                border: 2px solid #3b82f6;
            }

            .app-btn-secondary:hover {
                background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
            }

            .app-features-layout {
                display: flex;
                justify-content: center;
                gap: 40px;
                align-items: center;
                min-height: 500px;
                max-width: 1100px;
                margin: 0 auto;
            }

            .app-features-col {
                flex: 1 1 300px;
                max-width: 350px;
                display: flex;
                flex-direction: column;
                gap: 30px;
            }

            /* Process layout - 2x3 grid */
            .app-process-layout {
                display: flex;
                justify-content: center;
                gap: 60px;
                align-items: center;
                min-height: 500px;
                max-width: 1200px;
                margin: 0 auto;
            }

            .app-process-image {
                flex: 0 0 400px;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .app-process-image img {
                width: auto;
                height: 450px;
        max-width: max-content;
            }

            .app-process-grid {
                flex: 1;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 25px;
                max-width: 600px;
            }

            .app-feature-item {
                padding: 20px;
                background: white;
                border-radius: 12px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
                transition: transform 0.3s ease;
            }

            .app-right {
                text-align: left;
            }

            .app-left {
                text-align: right;
            }

            .app-process-item {
                text-align: left;
                padding: 20px;
                background: white;
                border-radius: 12px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
                transition: transform 0.3s ease;
            }

            .app-feature-item:hover,
            .app-process-item:hover {
                transform: translateY(-5px);
            }

            .app-feature-item h3,
            .app-process-item h3 {
                font-size: 1.2rem;
                font-weight: 700;
                color: #3b82f6;
                margin-bottom: 8px;
                align-items: center;
                gap: 8px;
            }

            .app-feature-item p,
            .app-process-item p {
                font-size: 1rem;
                color: #555;
                line-height: 1.5;
                margin: 0;
            }

            .app-features-center {
                flex: 0 0 320px;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 0 20px;
            }

            .app-features-center img {
                width: 100%;
                max-width: 300px;
                height: auto;
                border-radius: 20px;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            }

            /* Responsive */
            @media (max-width: 992px) {
                .app-features-layout,
                .app-process-layout {
                    flex-direction: column;
                    gap: 30px;
                }

                .app-features-col {
                    max-width: 100%;
                    width: 100%;
                }

                .app-process-grid {
                    grid-template-columns: 1fr;
                    max-width: 100%;
                }

                .app-process-image {
                    flex: 0 0 auto;
                    order: -1;
                }

                .app-features-center {
                    flex: 0 0 auto;
                    order: -1;
                }

                .app-feature-item,
                .app-process-item {
                    text-align: center;
                }
            }

            @media (max-width: 768px) {
                .app-heading {
                    font-size: 2rem;
                }

                .app-features-layout,
                .app-process-layout {
                    gap: 20px;
                }

                .app-features-center,
                .app-process-image {
                    padding: 0 10px;
                }

                .app-features-center img,
                .app-process-image img {
                    max-width: 350px;
                    max-height: 350px
                }
            }
        </style>

        <!-- Top Features Section -->
        <section class="app-section app-visible" id="app-features">
            <div class="app-container">
                <h2 class=" text-4xl font-bold mb-6 md:text-6xl bg-gradient-to-r from-cyan-600 via-blue-600 to-purple-600 bg-clip-text text-transparent">Features</h2>
                <h2 class="app-heading">Designed to Deliver Excellence</h2>
                <p class="app-subheading">
                    Explore the robust, user-friendly features that make our apps the perfect solution for your business
                    needs.<br>
                    From seamless navigation to powerful integrations, we ensure your app delivers an exceptional
                    experience.
                </p>

                <div class="app-button-group">
                    <button class="app-btn-primary" onclick="showAppSection('app-features')">Top Features</button>
                    <button class="app-btn-secondary" onclick="showAppSection('app-process')">App Development Process</button>
                </div>

                <div class="app-features-layout">
                    <div class="app-features-col app-left">
                        <div class="app-feature-item">
                            <h3>User-Friendly Interface</h3>
                            <p>Simple navigation and minimalistic layout. Clear, interactive steps to help users get
                                started.</p>
                        </div>
                        <div class="app-feature-item">
                            <h3>Personalization</h3>
                            <p>Allow users to customize their experience with options like Dark mode, light mode, and other
                                visual customizations.</p>
                        </div>
                        <div class="app-feature-item">
                            <h3>Performance and Speed</h3>
                            <p>Deliver quick responses with minimal latency, and ensure content is available even without an
                                internet connection.</p>
                        </div>
                    </div>

                    <div class="app-features-center">
                        <img src="https://dipanshutech.com/mobile-app-development/images/features/app-gif.gif"
                            alt="App GIF" />
                    </div>

                    <div class="app-features-col app-right">
                        <div class="app-feature-item">
                            <h3>Notifications and Alerts</h3>
                            <p>Personalized and relevant updates for orders, messages, or actions needing attention.</p>
                        </div>
                        <div class="app-feature-item">
                            <h3>Security and Privacy</h3>
                            <p>Protect sensitive information through encryption, offer enhanced security for logins, and
                                maintain transparency about data usage.</p>
                        </div>
                        <div class="app-feature-item">
                            <h3>In-App Communication</h3>
                            <p>Instant support via chatbots or customer service agents. Direct communication between users.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- App Development Process Section -->
        <section class="app-section" id="app-process">
            <div class="app-container">
                <h2 class=" text-4xl font-bold mb-6 md:text-6xl bg-gradient-to-r from-cyan-600 via-blue-600 to-purple-600 bg-clip-text text-transparent">Features</h2>
                <h2 class="app-heading">Designed to Deliver Excellence</h2>
                <p class="app-subheading">
                    Explore the robust, user-friendly features that make our apps the perfect solution for your business
                    needs.<br>
                    From seamless navigation to powerful integrations, we ensure your app delivers an exceptional
                    experience.
                </p>


                <div class="app-button-group">
                    <button class="app-btn-secondary" onclick="showAppSection('app-features')">Top Features</button>
                    <button class="app-btn-primary" onclick="showAppSection('app-process')">App Development Process</button>
                </div>

                <div class="app-process-layout">
                    <div class="app-process-image">
                        <img src="https://dipanshutech.com/mobile-app-development/images/features/App-Development-Process.png"
                            alt="App Process Image" />
                    </div>

                    <div class="app-process-grid">
                        <div class="app-process-item">
                            <h3><span>✓</span> Planning</h3>
                            <p>Defining goals, gathering requirements, and creating a roadmap for successful app
                                development.</p>
                        </div>
                        <div class="app-process-item">
                            <h3><span>✓</span> Designing</h3>
                            <p>Creating user-friendly, visually appealing designs that enhance user experience and
                                engagement.</p>
                        </div>
                        <div class="app-process-item">
                            <h3><span>✓</span> Defining</h3>
                            <p>Establishing clear goals, features, and functionalities to guide the app development process.
                            </p>
                        </div>
                        <div class="app-process-item">
                            <h3><span>✓</span> Building</h3>
                            <p>Developing the app with clean code, ensuring functionality, performance, and seamless
                                integration.</p>
                        </div>
                        <div class="app-process-item">
                            <h3><span>✓</span> Testing</h3>
                            <p>Conducting rigorous testing to ensure performance, usability, and bug-free user experience.
                            </p>
                        </div>
                        <div class="app-process-item">
                            <h3><span>✓</span> Deployment & Maintenance</h3>
                            <p>Launching the app and providing ongoing support to ensure optimal performance and updates.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Toggle Script -->
        <script>
            function showAppSection(id) {
                document.getElementById('app-features').classList.remove('app-visible');
                document.getElementById('app-process').classList.remove('app-visible');
                document.getElementById(id).classList.add('app-visible');
            }
        </script>
    </section>

    <section class="bg-white py-14 overflow-hidden">
        <div class="text-center mb-12">
            <h2 class="font-black text-gray-900 leading-tight mb-6" >
                        <span class="bg-gradient-to-r from-blue-600 via-purple-600 to-cyan-600 bg-clip-text text-transparent" style="font-size: 2.5rem;">
                            Technologies We Used
                        </span>
                        <br>
                        <span class="text-gray-800" style="font-size: 1.5rem;">Powering innovation with cutting-edge technology stack</span>
                    </h2>
            
        </div>
        
        <!-- Continuous Carousel Container -->
        <div class="relative ">
            <div class="tech-carousel-wrapper overflow-hidden">
                <div class="tech-carousel-track flex animate-scroll">
                    <!-- First Set of Technologies -->
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598195/mysql_cy1um9.svg" alt="MySQL" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598196/php_j1jwbg.svg" alt="PHP" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598196/node-js_cmbmh3.svg" alt="Node.js" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598194/mongo-db_guc81t.svg" alt="MongoDB" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598195/html_hvwcmv.svg" alt="HTML" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598193/dot-net_hux3es.svg" alt=".NET" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598193/css_ihatj3.svg" alt="CSS" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598194/bootstrap_vfz6zh.webp" alt="Bootstrap" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598194/android_vammjr.png" alt="Android" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598192/angular_g4zgzu.svg" alt="Angular" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598192/jquery_g4ke3w.svg" alt="jQuery" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598192/apple-logo_fkjuop.png" alt="Apple" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598191/swift_ncpfiw.png" alt="Swift" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598190/sqlite-icon_cacdet.svg" alt="SQLite" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a7/React-icon.svg" alt="React" class="h-16 w-16 object-contain">
                        </div>
                    </div>

                    <!-- Duplicate Set for Seamless Loop -->
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598195/mysql_cy1um9.svg" alt="MySQL" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598196/php_j1jwbg.svg" alt="PHP" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598196/node-js_cmbmh3.svg" alt="Node.js" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598194/mongo-db_guc81t.svg" alt="MongoDB" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598195/html_hvwcmv.svg" alt="HTML" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598193/dot-net_hux3es.svg" alt=".NET" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598193/css_ihatj3.svg" alt="CSS" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598194/bootstrap_vfz6zh.webp" alt="Bootstrap" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598194/android_vammjr.png" alt="Android" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598192/angular_g4zgzu.svg" alt="Angular" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598192/jquery_g4ke3w.svg" alt="jQuery" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598192/apple-logo_fkjuop.png" alt="Apple" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598191/swift_ncpfiw.png" alt="Swift" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://res.cloudinary.com/duajvpvod/image/upload/v1736598190/sqlite-icon_cacdet.svg" alt="SQLite" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                    <div class="tech-logo-item flex-shrink-0 mx-6">
                        <div class="flex items-center justify-center p-6 bg-white rounded-2xl border border-black w-full h-full">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a7/React-icon.svg" alt="React" class="h-16 w-16 object-contain">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .tech-carousel-wrapper {
                width: 100%;
                overflow: hidden;
                position: relative;
                padding: 50px 0;

            }

            .tech-carousel-track {
                display: flex;
                width: calc(200% + 48px); /* Double width for seamless loop with increased spacing */
                animation: scroll-left 50s linear infinite;
                /* Removed hover pause effect */
            }

            @keyframes scroll-left {
                0% {
                    transform: translateX(0);
                }
                100% {
                    transform: translateX(-50%);
                }
            }

            .tech-logo-item {
                min-width: 168px; /* Increased from 128px to accommodate larger containers */
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .tech-logo-item > div {
                /* Removed all hover effects and transitions */
                background: linear-gradient(145deg, #ffffff, #f1f5f9);
                box-shadow: 
                    0 8px 32px rgba(0, 0, 0, 0.1),
                    0 2px 8px rgba(0, 0, 0, 0.05),
                    inset 0 1px 0 rgba(255, 255, 255, 0.8);
                border: 1px solid rgba(226, 232, 240, 0.8);
                backdrop-filter: blur(10px);
            }

            /* Enhanced gradient fade effect on edges */
            .tech-carousel-wrapper::before,
            .tech-carousel-wrapper::after {
                content: '';
                position: absolute;
                top: 0;
                bottom: 0;
                width: 120px;
                z-index: 10;
                pointer-events: none;
            }

            .tech-carousel-wrapper::before {
                left: 0;
               
            }

            .tech-carousel-wrapper::after {
                right: 0;
                
            }

            /* Enhanced responsive adjustments */
            @media (max-width: 768px) {
                .tech-carousel-track {
                    animation-duration: 40s;
                    width: calc(200% + 32px);
                }
                
                .tech-logo-item {
                    min-width: 128px; /* Smaller on mobile but still larger than before */
                }
                
                .tech-logo-item > div {
                    width: 112px !important; /* w-28 equivalent */
                    height: 112px !important;
                    padding: 1.25rem !important;
                }
                
                .tech-logo-item img {
                    width: 3.5rem !important;
                    height: 3.5rem !important;
                }

                .tech-carousel-wrapper::before,
                .tech-carousel-wrapper::after {
                    width: 80px;
                }
            }

            @media (max-width: 480px) {
                .tech-logo-item {
                    min-width: 112px;
                }
                
                .tech-logo-item > div {
                    width: 96px !important;
                    height: 96px !important;
                    padding: 1rem !important;
                }
                
                .tech-logo-item img {
                    width: 3rem !important;
                    height: 3rem !important;
                }
            }
        </style>
    </section>

    <!-- <div class="wrapper w-[90vw] mx-auto relative ">
        <div class="flex justify-between items-center">
            <h2 class="text-4xl font-bold text-[#444444] md:mb-2 md:mt-8">Top Professionals</h2>
            <a href="/all-professionals">
            </a>
        </div>
        <button id="prevButton"
            class="absolute left-0 top-1/2 transform -translate-y-1/2 bg-white border  w-10 h-[100px] rounded flex items-center justify-center z-10">
            <span class=" p-1 rounded-[46.73px]">
                <img src="../images/leftArrow.png" alt="" width="100%">
            </span>
        </button>
        <div class="my-slider flex mb-5 mt-5 ">
            <div class="p-4 bg-white rounded-lg shadow-md mx-2 my-2 ">
                <img src="../images/kashish.jpg" alt="Freelancer 1"
                    class="w-full h-[250px] object-cover rounded-lg m-0">
                <div>
                    <div class="flex justify-between items-center mb-0 sm:mb-5 mt-2">
                        <div>
                            <h3 class="font-semibold text-md sm:text-md">Kashish Biserwal</h3>
                            <p>Full Stack Developer</p>
                        </div>
                        <div class="flex items-end text-end flex-col">
                            <p class="text-gray-600 ">From $35/hr</p>
                            <p class="text-yellow-500">⭐ 4.3</p>
                        </div>
                    </div>
                    <p class="text-gray-500 text-sm">NextJs - NodeJs - MongoDB</p>
                </div>
            </div>
            <a class="p-4 bg-white rounded-lg shadow-md mx-2 my-2 ">
                <div>
                    <img src="../images/aniket1.jpg" alt="Freelancer 1"
                        class="w-full h-[250px] object-cover rounded-lg m-0">
                    <div>
                        <div class=" flex justify-between items-center mb-0 sm:mb-5 mt-2">
                            <div>
                                <h3 class="font-semibold text-md sm:text-md"> Aniket Rathaur</h3>
                                <p>Full Stack Developer</p>
                            </div>
                            <div class="flex items-end text-end flex-col">
                                <p class="text-gray-600 ">From $30/hr</p>
                                <p class="text-yellow-500">⭐ 4.8</p>
                            </div>
                        </div>

                        <p class="text-gray-500 text-sm ">PHP - Node.js - Python</p>
                    </div>

                </div>
            </a>
            <a class="p-4 bg-white rounded-lg shadow-md mx-2 my-2 ">
                <div>
                    <img src="../images/tusar.jpg" alt="Freelancer 1"
                        class="w-full h-[250px] object-cover rounded-lg m-0">
                    <div>
                        <div class=" flex justify-between items-center mb-0 sm:mb-5 mt-2">
                            <div>
                                <h3 class="font-semibold text-md sm:text-md">Tushar Singh</h3>
                                <p>Photographer, videographer</p>
                            </div>
                            <div class="flex items-end text-end flex-col">
                                <p class="text-gray-600 ">From $20/hr</p>
                                <p class="text-yellow-500">⭐ 4.6</p>
                            </div>
                        </div>

                        <p class="text-gray-500 text-sm ">Creative - Short Films</p>
                    </div>
                </div>
            </a>
            <a class="p-4 bg-white rounded-lg shadow-md mx-2 my-2 ">
                <div>
                    <img src="../images/varuna.jpg" alt="Freelancer 1"
                        class="w-full h-[250px] object-cover rounded-lg m-0">
                    <div>
                        <div class=" flex justify-between items-center mb-0 sm:mb-5 mt-2">
                            <div>
                                <h3 class="font-semibold text-md sm:text-md">Varuna Singh</h3>
                                <p>Content Writer, SEO</p>
                            </div>
                            <div class="flex items-end text-end flex-col">
                                <p class="text-gray-600 ">From $15/hr</p>
                                <p class="text-yellow-500">⭐ 4.3</p>
                            </div>
                        </div>

                        <p class="text-gray-500 text-sm ">Blog - SEO</p>
                    </div>
                </div>
            </a>
            <a class="p-4 bg-white rounded-lg shadow-md mx-2 my-2 ">
                <div>
                    <img src="../images/saksham.jpg" alt="Freelancer 1"
                        class="w-full h-[250px] object-cover rounded-lg m-0">
                    <div>
                        <div class=" flex justify-between items-center mb-0 sm:mb-5 mt-2">
                            <div>
                                <h3 class="font-semibold text-md sm:text-md">Saksham Yadav</h3>
                                <p>UI/UX Graphic Designer </p>
                            </div>
                            <div class="flex items-end text-end flex-col">
                                <p class="text-gray-600 ">From $25/hr</p>
                                <p class="text-yellow-500">⭐ 4.6</p>
                            </div>
                        </div>

                        <p class="text-gray-500 text-sm ">Figma - Adobe XD</p>
                    </div>
                </div>
            </a>
            <a class="p-4 bg-white rounded-lg shadow-md mx-2 my-2 ">
                <div>
                    <img src="../images/satish.jpg" alt="Freelancer 1"
                        class="w-full h-[250px] object-cover rounded-lg m-0">
                    <div>
                        <div class=" flex justify-between items-center mb-0 sm:mb-5 mt-2">
                            <div>
                                <h3 class="font-semibold text-md sm:text-md">Satish</h3>
                                <p>Front-end Developer</p>
                            </div>
                            <div class="flex items-end text-end flex-col">
                                <p class="text-gray-600 ">From $30/hr</p>
                                <p class="text-yellow-500">⭐ 4.5</p>
                            </div>
                        </div>

                        <p class="text-gray-500 text-sm ">ReactJs-NextJs</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="bg-white">
            <button id="nextButton"
                class="absolute right-0 top-1/2 transform -translate-y-1/2 bg-white  border  w-10 h-[100px] rounded flex items-center justify-center">
                <span class=" p-1 rounded-[46.73px]">
                    <img src="../images/Frame 87.png" alt="" width="100%">
                </span>

            </button>
        </div>
    </div> -->


    <style>


        .web-dev-cycle {
            padding: 50px 20px;
            text-align: center;
        }

        .cycle-header h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .cycle-header span {
            color: #3590ff;
        }

        .cycle-header p {
            color: #000000;
            font-size: 1rem;
            margin-bottom: 40px;
        }

        .cycle-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 0;
        }

        .step-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 180px;
            margin: 0;
        }

        .step {
            position: relative;
            width: 200px;
            height: 150px;
            clip-path: polygon(75% 0%, 100% 50%, 75% 100%, 0% 100%, 25% 50%, 0% 0%);

            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            transition: transform 0.3s;
        }

        .step img {
            width: 50px;
            height: 50px;
            filter: brightness(0) invert(1);
        }

        .step:hover {
            transform: scale(1.05);
            z-index: 1;
        }

        .step-text {
            margin-top: 10px;
            font-weight: 500;
            font-size: 0.95rem;
            color: #000000;
            text-align: center;
            max-width: 180px;
        }

        .red {
            background-color: #f94f4f;
        }

        .yellow {
            background-color: #f5b642;
        }

        .blue {
            background-color: #3296f3;
        }

        .teal {
            background-color: #2ed8b6;
        }

        .dark-blue {
            background-color: #0a3d62;
        }
    </style>

    <section class="web-dev-cycle">
        <div class="cycle-header">
            <h2><strong>App Developement</strong> <span>Life Cycle</span></h2>
            <p>The Seven Steps Of Developing an App</p>
        </div>

        <div class="cycle-container">
            <div class="step-wrapper">
                <div class="step red">
                    <img src="https://dipanshutech.com/wp-content/uploads/2024/08/Designing.png" alt="Designing" />
                </div>
                <p class="step-text">Understanding </p>
            </div>

            <div class="step-wrapper">
                <div class="step dark-blue">
                    <img src="https://dipanshutech.com/wp-content/uploads/2024/08/Development.png" alt="Development" />
                </div>
                <p class="step-text">Research </p>
            </div>

            <div class="step-wrapper">
                <div class="step yellow">
                    <img src="https://dipanshutech.com/wp-content/uploads/2024/08/Maintenance.png" alt="Maintenance" />
                </div>
                <p class="step-text">Planning</p>
            </div>

            <div class="step-wrapper">
                <div class="step blue">
                    <img src="https://dipanshutech.com/wp-content/uploads/2024/08/Planning.png" alt="Planning" />
                </div>
                <p class="step-text">Designing</p>
            </div>

            <div class="step-wrapper">
                <div class="step teal">
                    <img src="https://dipanshutech.com/wp-content/uploads/2024/08/Research-and-Development.png"
                        alt="Research and Dev" />
                </div>
                <p class="step-text">Development</p>
            </div>

            <div class="step-wrapper">
                <div class="step red">
                    <img src="https://dipanshutech.com/wp-content/uploads/2024/08/Testing.png" alt="Testing" />
                </div>
                <p class="step-text">Testing</p>
            </div>

            <div class="step-wrapper">
                <div class="step yellow">
                    <img src="https://dipanshutech.com/wp-content/uploads/2024/08/understanding-client-requirements.png"
                        alt="Client Requirements" />
                </div>
                <p class="step-text">Maintenance</p>
            </div>
        </div>
    </section>


    <section class="faq-section py-10 w-full max-w-[90vw] mx-auto" id="faq">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap items-center">

                <!-- Left Column: FAQ Title and Description -->
                <div class="w-full lg:w-1/3 mb-8 lg:mb-0 px-4 ">
                    <h2 class="text-[#111111] text-2xl md:text-4xl font-bold leading-snug">
                        Frequently Asked Questions
                    </h2>
                    <p class="text-[#111111] text-base md:text-lg mt-4 leading-loose">
                        If you're new or looking for answers to your questions, find solutions to common inquiries.
                    </p>
                </div>

                <!-- Right Column: FAQ Accordion -->
                <div id="faq-container" class="w-full lg:w-2/3 space-y-4 lg:space-y-6 bg-[#f8f8f8]  lg:p-6 rounded-2xl">

                    <!-- FAQ Item 1 -->
                    <div class=" faq-item p-4 bg-white rounded-lg shadow-md flex flex-col">
                        <button onclick="toggleAccordion(event)"
                            class="accordion-header flex justify-between items-center w-full text-left">
                            <h3 class="text-[#111111] text-lg font-medium"> What is the cost of app development for my
                                business needs?</h3>
                            <i class="fas fa-plus icon transition duration-300 ease-in-out"></i>
                        </button>
                        <div class="accordion-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                            <p class="text-[#111111] text-base leading-relaxed">
                                The app development cost varies depending on the complexity, features, and platform of
                                the app. Our app development company offers competitive pricing and scalable solutions
                                tailored to your budget. Whether it's android app development cost or ios app
                                development service, we ensure transparency and affordability.
                            </p>
                        </div>
                    </div>

                    <!-- FAQ Item 2 -->
                    <div class=" faq-item p-4 bg-[#f2f7f7] rounded-lg shadow-md flex flex-col">
                        <button onclick="toggleAccordion(event)"
                            class="accordion-header flex justify-between items-center w-full text-left">
                            <h3 class="text-[#111111] text-lg font-medium"> How do I choose the best mobile app
                                development company?</h3>
                            <i class="fas fa-plus icon transition duration-300 ease-in-out"></i>
                        </button>
                        <div class="accordion-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                            <p class="text-[#111111] text-base leading-relaxed">
                                Look for an app development firm with a proven track record, expertise in mobile app
                                development services, and client-focused solutions. Our team ranks among the best mobile
                                app development companies, offering innovative android app development and ios mobile
                                application development.
                            </p>
                        </div>
                    </div>

                    <!-- FAQ Item 3 -->
                    <div class="faq-item p-4 bg-white rounded-lg shadow-md flex flex-col">
                        <button onclick="toggleAccordion(event)"
                            class="accordion-header flex justify-between items-center w-full text-left">
                            <h3 class="text-[#111111] text-lg font-medium"> Can you develop apps for both iOS and
                                Android platforms?
                            </h3>
                            <i class="fas fa-plus icon transition duration-300 ease-in-out"></i>
                        </button>
                        <div class="accordion-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                            <p class="text-[#111111] text-base leading-relaxed">
                                Yes, we specialize in cross platform mobile app development using technologies like
                                flutter app development and react native mobile app development. This ensures seamless
                                functionality across iOS and Android, saving time and costs for our clients.
                            </p>
                        </div>
                    </div>
                    <div class="faq-item p-4 bg-white rounded-lg shadow-md flex flex-col">
                        <button onclick="toggleAccordion(event)"
                            class="accordion-header flex justify-between items-center w-full text-left">
                            <h3 class="text-[#111111] text-lg font-medium">. What is hybrid app development, and is it
                                suitable for my business? </h3>
                            <i class="fas fa-plus icon transition duration-300 ease-in-out"></i>
                        </button>
                        <div class="accordion-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                            <p class="text-[#111111] text-base leading-relaxed">
                                Hybrid mobile application development allows apps to run on multiple platforms with a
                                single codebase, making it cost-effective and efficient. Our app development service
                                helps you decide if hybrid or native development suits your business needs.
                            </p>
                        </div>
                    </div>
                    <div class="faq-item p-4 bg-white rounded-lg shadow-md flex flex-col">
                        <button onclick="toggleAccordion(event)"
                            class="accordion-header flex justify-between items-center w-full text-left">
                            <h3 class="text-[#111111] text-lg font-medium">Do you offer maintenance and support after
                                app deployment? </h3>
                            <i class="fas fa-plus icon transition duration-300 ease-in-out"></i>
                        </button>
                        <div class="accordion-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                            <p class="text-[#111111] text-base leading-relaxed">
                                Yes, our mobile app development company provides ongoing support, updates, and
                                optimization. From ios development companies to android app development agencies, our
                                team ensures your app remains relevant and high-performing.
                            </p>
                        </div>
                    </div>
                    <div class="faq-item p-4 bg-white rounded-lg shadow-md flex flex-col">
                        <button onclick="toggleAccordion(event)"
                            class="accordion-header flex justify-between items-center w-full text-left">
                            <h3 class="text-[#111111] text-lg font-medium">What technologies do you use for app
                                development? </h3>
                            <i class="fas fa-plus icon transition duration-300 ease-in-out"></i>
                        </button>
                        <div class="accordion-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                            <p class="text-[#111111] text-base leading-relaxed">
                                We use advanced technologies such as flutter app development, react native app
                                development, and custom app development software to deliver cutting-edge solutions.
                                Whether it's ios apps development or android application development, we ensure robust
                                and scalable apps.
                            </p>
                        </div>
                    </div>
                    <div class="faq-item p-4 bg-white rounded-lg shadow-md flex flex-col">
                        <button onclick="toggleAccordion(event)"
                            class="accordion-header flex justify-between items-center w-full text-left">
                            <h3 class="text-[#111111] text-lg font-medium">How long does it take to develop an app?</h3>
                            <i class="fas fa-plus icon transition duration-300 ease-in-out"></i>
                        </button>
                        <div class="accordion-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                            <p class="text-[#111111] text-base leading-relaxed">
                                The timeline for mobile app development depends on the app's features, complexity, and
                                platform. Our app making company works efficiently to deliver high-quality solutions
                                within agreed timelines, whether it's for android app or ios app development .
                            </p>
                        </div>
                    </div>
                    <div class="faq-item p-4 bg-white rounded-lg shadow-md flex flex-col">
                        <button onclick="toggleAccordion(event)"
                            class="accordion-header flex justify-between items-center w-full text-left">
                            <h3 class="text-[#111111] text-lg font-medium"> Can you help with app modernization and
                                upgrades? </h3>
                            <i class="fas fa-plus icon transition duration-300 ease-in-out"></i>
                        </button>
                        <div class="accordion-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                            <p class="text-[#111111] text-base leading-relaxed">
                                Absolutely. Our mobile application development companies specialize in updating and
                                improving existing apps. Whether it's transitioning to hybrid app development or
                                upgrading for new OS versions, we ensure your app stays competitive.
                            </p>
                        </div>
                    </div>
                    <div class="faq-item p-4 bg-white rounded-lg shadow-md flex flex-col">
                        <button onclick="toggleAccordion(event)"
                            class="accordion-header flex justify-between items-center w-full text-left">
                            <h3 class="text-[#111111] text-lg font-medium">How do you ensure app security and data
                                protection? </h3>
                            <i class="fas fa-plus icon transition duration-300 ease-in-out"></i>
                        </button>
                        <div class="accordion-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                            <p class="text-[#111111] text-base leading-relaxed">
                                We prioritize security in every project, implementing best practices for ios application
                                development and android application development. Our app development firm uses
                                encryption and rigorous testing to protect your users' data.
                            </p>
                        </div>
                    </div>
                    <div class="faq-item p-4 bg-white rounded-lg shadow-md flex flex-col">
                        <button onclick="toggleAccordion(event)"
                            class="accordion-header flex justify-between items-center w-full text-left">
                            <h3 class="text-[#111111] text-lg font-medium">What industries do you serve with your app
                                development services? </h3>
                            <i class="fas fa-plus icon transition duration-300 ease-in-out"></i>
                        </button>
                        <div class="accordion-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                            <p class="text-[#111111] text-base leading-relaxed">
                                Our app creation companies cater to diverse industries, including e-commerce,
                                healthcare, and education. As a trusted app development company, we deliver customized
                                solutions for every industry, leveraging our expertise in multiplatform mobile app
                                development and web app development
                            </p>
                        </div>
                    </div>
                    <div class="faq-item p-4 bg-white rounded-lg shadow-md flex flex-col">
                        <button onclick="toggleAccordion(event)"
                            class="accordion-header flex justify-between items-center w-full text-left">
                            <h3 class="text-[#111111] text-lg font-medium">Can I get a free consultation before starting
                                my app development project? </h3>
                            <i class="fas fa-plus icon transition duration-300 ease-in-out"></i>
                        </button>
                        <div class="accordion-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                            <p class="text-[#111111] text-base leading-relaxed">
                                Absolutely! We provide free consult & design services to help you understand the app
                                development process. Whether you're considering android app development company or ios
                                app development service, our experts will guide you with personalized solutions before
                                you even start.
                            </p>
                        </div>
                    </div>
                    <div class="faq-item p-4 bg-white rounded-lg shadow-md flex flex-col">
                        <button onclick="toggleAccordion(event)"
                            class="accordion-header flex justify-between items-center w-full text-left">
                            <h3 class="text-[#111111] text-lg font-medium"> What makes your app development services
                                risk-free?</h3>
                            <i class="fas fa-plus icon transition duration-300 ease-in-out"></i>
                        </button>
                        <div class="accordion-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                            <p class="text-[#111111] text-base leading-relaxed">
                                Our service first, pay later approach ensures you see results before making payments. We
                                follow the work first, worry less model, making it a completely zero-risk service for
                                our clients.
                            </p>
                        </div>
                    </div>
                    <div class="faq-item p-4 bg-white rounded-lg shadow-md flex flex-col">
                        <button onclick="toggleAccordion(event)"
                            class="accordion-header flex justify-between items-center w-full text-left">
                            <h3 class="text-[#111111] text-lg font-medium">Are your app development services affordable
                                for startups? </h3>
                            <i class="fas fa-plus icon transition duration-300 ease-in-out"></i>
                        </button>
                        <div class="accordion-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                            <p class="text-[#111111] text-base leading-relaxed">
                                Yes, we specialize in providing budget-friendly solutions like free demo & consult
                                options. From mobile app development services to hybrid app development, we ensure
                                high-quality results at affordable costs without compromising on features.
                            </p>
                        </div>
                    </div>
                    <div class="faq-item p-4 bg-white rounded-lg shadow-md flex flex-col">
                        <button onclick="toggleAccordion(event)"
                            class="accordion-header flex justify-between items-center w-full text-left">
                            <h3 class="text-[#111111] text-lg font-medium"> How do you ensure there are no hidden
                                charges in the app development process? </h3>
                            <i class="fas fa-plus icon transition duration-300 ease-in-out"></i>
                        </button>
                        <div class="accordion-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                            <p class="text-[#111111] text-base leading-relaxed">
                                Our no hidden fees for demo policy ensures complete transparency. Whether you're working
                                with us for ios mobile application development or android application development, we
                                keep our pricing clear and upfront.
                            </p>
                        </div>
                    </div>
                    <div class="faq-item p-4 bg-white rounded-lg shadow-md flex flex-col">
                        <button onclick="toggleAccordion(event)"
                            class="accordion-header flex justify-between items-center w-full text-left">
                            <h3 class="text-[#111111] text-lg font-medium">Can I try your services without any upfront
                                payment? </h3>
                            <i class="fas fa-plus icon transition duration-300 ease-in-out"></i>
                        </button>
                        <div class="accordion-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                            <p class="text-[#111111] text-base leading-relaxed">
                                Yes, we follow the service first, pay later policy. You can get started with free
                                consult & design, and pay only when you're satisfied with our results. This applies to
                                all our offerings, including react native mobile app development and cross platform app
                                development.
                            </p>
                        </div>
                    </div>
                    <div class="faq-item p-4 bg-white rounded-lg shadow-md flex flex-col">
                        <button onclick="toggleAccordion(event)"
                            class="accordion-header flex justify-between items-center w-full text-left">
                            <h3 class="text-[#111111] text-lg font-medium">Why should I choose your app development
                                company over others? </h3>
                            <i class="fas fa-plus icon transition duration-300 ease-in-out"></i>
                        </button>
                        <div class="accordion-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                            <p class="text-[#111111] text-base leading-relaxed">
                                We are among the best mobile app development companies because of our zero-risk services
                                and commitment to quality. From offering free consult & design to delivering
                                cost-effective solutions like flutter app development company services, we focus on
                                client-first approaches to meet every business need.
                            </p>
                        </div>
                    </div>
                    <div class="faq-item p-4 bg-white rounded-lg shadow-md flex flex-col">
                        <button onclick="toggleAccordion(event)"
                            class="accordion-header flex justify-between items-center w-full text-left">
                            <h3 class="text-[#111111] text-lg font-medium">Do you provide a trial version of the app
                                before finalizing the project? </h3>
                            <i class="fas fa-plus icon transition duration-300 ease-in-out"></i>
                        </button>
                        <div class="accordion-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
                            <p class="text-[#111111] text-base leading-relaxed">
                                Yes, we offer a free demo & consult to showcase the app's design and functionality.
                                Whether it's for android app development company or ios app development service, we
                                ensure you're completely satisfied with the concept before moving forward, with no
                                hidden fees for demo services.
                            </p>
                        </div>
                    </div>


                    <!-- Show More/Less Button -->
                    <div class="mt-4 text-center">
                        <button id="toggle-faqs"
                            class="text-white size-10 font-medium bg-blue-500 rounded-full p-2 hover:scale-110 transition-transform duration-300"
                            onclick="toggleFaqs()"><i class="fa-solid fa-arrow-down"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ====== Call To Action Section Start -->
    <div class="relative w-[90vw] mx-auto bg-cover bg-no-repeat rounded-[16px] overflow-hidden flex flex-col items-center justify-start p-5 mb-5 bg-blue-600"
        style="background: linear-gradient(to right, #00366b, #006ad1);">
        <!-- Title with Background Image -->
        <h2 class=" text-white text-[24px] md:text-[48px] font-poppins font-medium w-full text-center">
            Ready to Elevate Your Business ideas?
        </h2>

        <!-- Subtitle -->
        <div class="text-center text-white text-[12px] md:text-[16px]  font-poppins font-normal mt-2 mb-8">
            Partner with industry experts to transform your vision into success. Get insights, strategies, and solutions
            tailored for your business
        </div>
            <!-- Active link -->
            <a href="https://wa.me/+919289839496" target="_blank" rel="noreferrer noopener">
                <div
                    class="flex items-center justify-center bg-white bg-center rounded-lg px-[48px] py-[16px] max-w-[100%] md:w-[320px] h-[64px]">

                    <div class="text-[#0068FF] md:text-lg text-[12px]  font-semibold leading-[26.40px] cursor">
                        Get Free Consultation
                    </div>
                </div>
            </a>
    </div>

    <!-- ====== Call To Action Section End -->




            <style>
        .contact-info-section {
            display: flex;
            justify-content: center;
            align-items: stretch;
            flex-wrap: wrap;
            gap: 30px;
            padding-top:80px;

        }

        .contact-card-box {
            position: relative;
            background-color: #fff;
            border-radius: 16px;
            padding: 60px 30px 35px;
            width: 320px;
            min-height: 300px;
            text-align: center;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .contact-icon-wrapper {
            width: 70px;
            height: 70px;
            background-color: #fff;
            border-radius: 50%;
            position: absolute;
            top: -35px;
            left: 50%;
            transform: translateX(-50%);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.2);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .contact-icon-wrapper img {
            width: 34px;
            height: 34px;
        }

        .contact-title {
            margin-top: 25px;
            font-size: 22px;
            font-weight: 700;
            color: #0f1b26;
        }

        .contact-details {
            font-size: 16px;
            color: #444;
            margin-top: 16px;
            line-height: 1.8;
        }

        /* Divider line */
        .contact-divider {
            width: 91%;
            height: 1px;
            margin: 30px auto 0;
            background-color: rgba(255, 255, 255, 0.64);
        }
            </style>



    <footer class=" py-2 font-footer-poppins">

    <section class="contact-info-section" id="contactus">
        <div class="contact-card-box">
            <div class="contact-icon-wrapper">
                <img src="https://cdn-icons-png.flaticon.com/512/684/684908.png" alt="Location Icon" />
            </div>
            <h3 class="contact-title">Find us</h3>
            <a class="contact-details" href="https://sooprs.com/">
                https://sooprs.com
    </a>
        </div>

        <div class="contact-card-box">
            <div class="contact-icon-wrapper">
                <img src="https://cdn-icons-png.flaticon.com/512/724/724664.png" alt="Phone Icon" />
            </div>
            <h3 class="contact-title">Call us</h3>
            <p class="contact-details">
                +91 8178924823<br>
                +91 9289839496
            </p>
        </div>

        <div class="contact-card-box">
            <div class="contact-icon-wrapper">
                <img src="https://cdn-icons-png.flaticon.com/512/732/732200.png" alt="Mail Icon" />
            </div>
            <h3 class="contact-title">Mail us</h3>
            <p class="contact-details">
                contact@sooprs.com
            </p>
        </div>

        <div class="contact-divider"></div>
    </section>


        <div class="w-[90vw] mx-auto">
            <div class="flex flex-wrap items-center justify-between  px-2">
                <!-- Logo and Contact -->
                <div
                    class="w-full md:w-1/5 mt-5 md:mt-0  md:text-left flex justify-center flex-col items-center md:items-start border-b md:border-none pb-10 border-gray-400 ">
                    <a href="#">
                        <img src="https://sooprs.com/assets/images/sooprs_white_logo.webp" width="100px" alt="logo">
                    </a>
                    <a href="#">
                        <img src="https://sooprs.com/images/playstore.png" width="150px" alt="playstore">
                    </a>

                    <ul class="text-white mt-4 space-y-2">
                        <li><i class="fa-solid fa-envelope pr-2"></i><a class="text-white hover:underline text-[16px]"
                                href="#">contact@sooprs.com</a></li>
                        <!-- privacy policy -->
                        <li>
                            <i class="fa-solid fa-lock pr-2"></i><a class="text-white hover:underline text-[16px]"
                                href="https://sooprs.com/privacy-policy">Privacy Policy</a>
                        </li>

                    </ul>
                    <div class="flex justify-center md:justify-start mt-5 space-x-3">
                        <a href="https://www.instagram.com/sooprsofficial/" target="_blank" class="text-white hover:text-gray-400">
                            <span class="bg-blue-600 h-9 w-9 flex items-center justify-center rounded-full">
                                <i class="fa-brands fa-instagram"></i>
                            </span>
                        </a>
                        <a href="https://www.facebook.com/sooprs
" target="_blank" class="text-white hover:text-gray-400">
                            <span class="bg-blue-600 h-9 w-9 flex items-center justify-center rounded-full">
                                <i class="fa-brands fa-facebook"></i>
                            </span>
                        </a>
                        <a href="https://www.linkedin.com/company/sooprs-com/" target="_blank" class="text-white hover:text-gray-400">
                            <span class="bg-blue-600 h-9 w-9 flex items-center justify-center rounded-full">
                                <i class="fa-brands fa-linkedin"></i>
                            </span>
                        </a>
                    </div>
                </div>

                <!-- Company Links -->

                <div class="w-full md:w-1/4 mt-4 text-start md:text-center text-sm">
                    <h2 class="text-white text-[18px] font-semibold cursor-pointer flex items-center justify-between md:justify-start"
                        id="companyToggle">
                        Company
                        <i class="fa fa-chevron-down ml-2  transition-transform duration-300 text-gray-400 text-[14px] block md:hidden"
                            id="companyArrow"></i>
                    </h2>
                    <ul id="companyLinks" class="text-[#f8f9fa82] mt-2 space-y-2 leading-[2rem] hidden md:block">
                        <li class="font-[500]">IT Service Company</li>
                        <li class="font-[500]">Web Development Company
                            </li>
                        <li class="font-[500]">App Development Company
                            </li>
                        <li class="font-[500]">Video Editing Company
                            </li>
                        <li class="font-[500]">Designing Company
                            </li>
                        <li class="font-[500]">Ecommerce Solutions Company
                            </li>
                    </ul>
                </div>

                <!-- Solutions Links -->
                <div class="w-full md:w-1/4 mt-4 text-start md:text-left text-sm">
                    <h2 class="text-white text-[18px] font-semibold cursor-pointer flex items-center justify-between md:justify-start "
                        id="solutionsToggle">
                        Our Services
                        <i class="fa fa-chevron-down ml-2 transition-transform duration-300 text-gray-400 text-[14px] block md:hidden "
                            id="solutionsArrow"></i>

                    </h2>
                    <ul id="solutionsLinks" class="text-[#f8f9fa82] mt-2 space-y-2 leading-[2rem] hidden md:block">
                        <li class="font-[500]">Mobile App Development
                            </li>
                        <li class="font-[500]">Web Development
                            </li>
                        <li class="font-[500]">UI/UX Design
                            </li>
                        <li class="font-[500]">E-commerce Solutions
                            </li>
                        <li class="font-[500]">Digital Marketing
                            </li>
                        <li class="font-[500]">Cloud Services
                            </li>
                    </ul>
                </div>

                <!-- Categories Links -->
                <div class="w-full md:w-1/4 mt-4 text-start md:text-left text-sm">
                    <h2 class="text-white text-[18px] font-semibold cursor-pointer flex items-center justify-between md:justify-start "
                        id="categoriesToggle">
                        Categories
                        <i class="fa fa-chevron-down ml-2 transition-transform duration-300 text-gray-400 text-[14px] block md:hidden "
                            id="categoriesArrow"></i>
                    </h2>
                    <ul id="categoriesLinks" class="text-[#f8f9fa82] mt-2 space-y-2 leading-[2rem] hidden md:block">
                        <li class="font-[500]">Development & IT</li>
                        <li class="font-[500]">Mobile App Development</li>
                        <li class="font-[500]">Digital Marketing</li>
                        <li class="font-[500]">Video & Animation</li>
                        <li class="font-[500]">Search Engine Optimization</li>

                        <li class="font-[500]">Internet Of Things</li>
                    </ul>
                </div>
            </div>

            



            <!-- Footer Bottom Section -->
            <div
                class="flex flex-col md:flex-row items-center justify-between  border-t border-gray-400  text-center">
                <div class="w-full md:w-1/3 text-white text-center md:text-left">
                    <p class="text-[12px] md:text-[16px]">Made with <i class="fa fa-heart text-red-600"></i> in India
                        for World</p>
                </div>
                <div class="w-full md:w-1/3 my-4 md:my-0 flex justify-center">
                    <img src="https://sooprs.com/assets/images/dcmimage.png" alt="dcm-protected" class="">
                </div>
                <div class="w-full md:w-1/3 text-white text-[12px] md:text-[16px]">
                    <p>&copy; Sooprs.com. <span id="footerYear"></span>All Rights Reserved</p>
                </div>
            </div>
        </div>
    </footer>

        <!-- Subscribe Floating Button -->
    <div class="subscribe-container">
        <img src="https://6ammart.app/wp-content/uploads/2025/06/notification-bell-1.gif" alt="Bell"
            class="bell-icon" />
        <button class="subscribe-button" onclick="openConsultationModal()">Subscribe</button>
    </div>

    <style>
                .subscribe-container {
            position: fixed;
            top: 50%;
            right: 0;
            z-index: 1000;
        }

        .subscribe-button {
            display: inline-block;
            writing-mode: vertical-rl;
            font-size: 17px;
            text-orientation: mixed;
            background: linear-gradient(135deg, #1d4ed8, #6d28d9);
            color: #ffffff;
            padding: 12px 10px;
            font-weight: bold;
            border-radius: 12px;
            box-shadow: none;
            text-align: center;
            text-decoration: none;
            font-family: sans-serif;
            transition: all 0.3s ease;
            padding: 12px 10px;
            font-weight: bold;
            border: none;
            border-top-left-radius: 12px;
            border-bottom-left-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            font-family: sans-serif;
            cursor: pointer;

        }

        .subscribe-button:hover {

            background: linear-gradient(135deg, #1d4ed8, #6d28d9);
            box-shadow: var(--shadow-xl);
            transform: scale(1.05);
        }

        .bell-icon {
            position: absolute;
            top: -15px;
            left: -15px;
            width: 30px;
            height: 30px;
            z-index: 1001;
            border-radius: 50%;
        }
    </style>


    <script>
        const toggleButton = document.getElementById('toggleButton');
        const logos = document.querySelectorAll('.logo.hidden');
        let expanded = false;

        toggleButton.addEventListener('click', () => {
            logos.forEach((logo, index) => {
                if (expanded) {
                    logo.classList.add('hidden');
                } else {
                    logo.classList.remove('hidden');
                }
            });
            expanded = !expanded;
            toggleButton.innerHTML = expanded ? '<i class="fa-solid fa-arrow-up"></i>' :
                '<i class="fa-solid fa-arrow-down"></i>';
        });
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const duration = 3000;
            const steps = 60;
            const intervalTime = duration / steps;

            const animateNumbers = (element) => {
                const targetNum = parseInt(element.getAttribute("data-num"), 10);
                let currentNum = 0;
                const increment = targetNum / steps;

                const interval = setInterval(() => {
                    currentNum += increment;
                    element.textContent = `${Math.round(currentNum)}+`;

                    if (currentNum >= targetNum) {
                        element.textContent = `${targetNum}+`;
                        clearInterval(interval);
                    }
                }, intervalTime);
            };

            document.querySelectorAll(".dynamic-number").forEach((element) => {
                animateNumbers(element);
            });
        });
    </script>

    <script>
        // Function to smoothly scroll to a section by ID
        function scrollToSection(sectionId) {
            const section = document.getElementById(sectionId);
            if (section) {
                section.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }
    </script>






    <!-- JavaScript to Toggle Dropdowns with Arrow Animation -->
    <script>
        // Function to toggle dropdown and rotate arrow
        function toggleSection(sectionId, arrowId) {
            const sections = ['companyLinks', 'solutionsLinks', 'categoriesLinks'];
            const arrows = ['companyArrow', 'solutionsArrow', 'categoriesArrow'];

            sections.forEach((id, index) => {
                const section = document.getElementById(id);
                const arrow = document.getElementById(arrows[index]);

                if (id === sectionId) {
                    section.classList.toggle('hidden');
                    arrow.classList.toggle('rotate-180');
                } else {
                    section.classList.add('hidden');
                    arrow.classList.remove('rotate-180');
                }
            });
        }

        document.getElementById('companyToggle').addEventListener('click', function () {
            toggleSection('companyLinks', 'companyArrow');
        });

        document.getElementById('solutionsToggle').addEventListener('click', function () {
            toggleSection('solutionsLinks', 'solutionsArrow');
        });

        document.getElementById('categoriesToggle').addEventListener('click', function () {
            toggleSection('categoriesLinks', 'categoriesArrow');
        });
    </script>

    <!-- Tailwind CSS for rotating -->
    <style>
        /* Rotate the arrow on toggle */
        .rotate-180 {
            transform: rotate(180deg);
        }
    </style>



    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- Swiper JS -->
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

    <!-- Owl Carousel JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script>
        const countryCodeInput = document.getElementById('country-code');
        const phoneInput = document.getElementById('phone');
        const fullPhoneInput = document.getElementById('full-phone');




        phoneInput.addEventListener('input', () => {
            const countryCode = countryCodeInput.value;
            const phoneNumber = phoneInput.value;
            fullPhoneInput.value = countryCode + phoneNumber;
        });
    </script>





    <script>
        const searchInput = document.getElementById("searchInput");

        const dropdown = document.getElementById("citydropdown");

        console.log(searchInput.value, dropdown.value, "searchInput, dropdown");

        let cities = [];
        let userCity = city; // Default user city (This should be shown first)

        // Set User's City First
        function setUserCity() {
            if (userCity) {
                searchInput.value = capitalize(userCity); // Show the user's city in input
            }
        }

        // Fetch city names from API
        async function fetchCities() {
            try {
                const response = await fetch("https://countriesnow.space/api/v0.1/countries/population/cities");
                const data = await response.json();

                cities = data.data.map(city => city.city.toLowerCase()); // Store in lowercase for search
            } catch (error) {
                console.error("Error fetching city data:", error);
            }
        }

        // Render Dropdown Cities
        function renderCities(cityList) {
            dropdown.innerHTML = ""; // Clear existing options

            if (cityList.length === 0) {
                dropdown.classList.add("hidden");
                return;
            }

            cityList.forEach(city => {
                const option = document.createElement("div");
                option.classList.add("px-4", "py-2", "hover:bg-gray-100", "cursor-pointer");
                option.textContent = capitalize(city);

                option.addEventListener("click", () => {
                    searchInput.value = capitalize(city); // Update input with selected city
                    dropdown.classList.add("hidden");
                });

                dropdown.appendChild(option);
            });

            dropdown.classList.remove("hidden"); // Show dropdown when cities are found
        }


        // Filter Cities on Search Input
        searchInput.addEventListener("input", () => {
            const searchTerm = searchInput.value.toLowerCase();
            const filteredCities = cities.filter(city => city.includes(searchTerm));

            renderCities(filteredCities);
        });

        // Hide Dropdown on Outside Click
        document.addEventListener("click", (event) => {
            if (!searchInput.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.add("hidden");
            }
        });

        // Capitalize First Letter of Each Word
        function capitalize(str) {
            return str.replace(/\b\w/g, char => char.toUpperCase());
        }

        // Initialize: Set user city first, then fetch cities
        setUserCity();
        fetchCities();
    </script>

    <script>
        const swiper = new Swiper('.swiper-container', {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            slidesPerView: 1,
            spaceBetween: 10,
            breakpoints: {
                640: {
                    slidesPerView: 1,
                },
                768: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                1024: {
                    slidesPerView: 1,
                    // spaceBetween: 30,
                },
            },
        });
    </script>






    <script>
        console.log("made with 💕 by MoG");

        $(document).ready(function () {
            $('.owl-carousel').owlCarousel({
                loop: true,
                margin: 10,
                nav: true,
                navText: ['<i class="fa fa-angle-left" aria-hidden="true"></i>',
                    '<i class="fa fa-angle-right" aria-hidden="true"></i>'
                ],
                dots: false,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 2
                    },
                    1000: {
                        items: 4
                    }
                }
            });

            $('.parra').each(function () {
                var content = $(this).html().trim(); // Preserve any existing HTML structure
                var wordLimit = 10;
                var contentArray = content.split(/\s+/); // Split by any whitespace

                if (contentArray.length > wordLimit) {
                    var visibleText = contentArray.slice(0, wordLimit).join(' ');
                    var hiddenText = contentArray.slice(wordLimit).join(' ');

                    // Set up the new content structure
                    var newContent = visibleText +
                        '<span class="more-dots">... </span><span class="more-text hidden">' + hiddenText +
                        '</span>';
                    $(this).html(newContent);

                    // Hide the hidden text initially and show the dots
                    $(this).find('.more-text').hide();
                    $(this).find('.more-dots').show();
                }
            });

            $(document).on('click', '.parra', function () {
                var moreText = $(this).find('.more-text');
                var dots = $(this).find('.more-dots');

                if (moreText.is(':visible')) {
                    moreText.hide();
                    dots.show();
                } else {
                    moreText.show();
                    dots.hide();
                }
            });
        });

        function toggleAccordion(event) {
            const button = event.currentTarget;
            const accordionBody = button.nextElementSibling;
            const icon = button.querySelector(".icon");

            if (accordionBody.style.maxHeight) {
                accordionBody.style.maxHeight = null;
                icon.classList.replace("fa-minus", "fa-plus");
            } else {
                document.querySelectorAll(".accordion-body").forEach((body) => (body.style.maxHeight = null));
                document.querySelectorAll(".icon").forEach((icon) => icon.classList.replace("fa-minus", "fa-plus"));

                accordionBody.style.maxHeight = accordionBody.scrollHeight + "px";
                icon.classList.replace("fa-plus", "fa-minus");
            }
        }

        function toggleFaqs() {
            const faqContainer = document.getElementById("faq-container");
            const toggleButton = document.getElementById("toggle-faqs");
            const allFaqs = faqContainer.querySelectorAll(".faq-item");

            const currentText = toggleButton.innerHTML;

            if (currentText === '<i class="fa-solid fa-arrow-up"></i>') {
                // Show only the first 4 FAQs
                allFaqs.forEach((faq, index) => {
                    if (index >= 4) faq.classList.remove("show");
                });
                toggleButton.innerHTML = '<i class="fa-solid fa-arrow-down"></i>';
            } else if (currentText === '<i class="fa-solid fa-arrow-down"></i>') {
                // Show first 10 FAQs
                allFaqs.forEach((faq, index) => {
                    if (index < 10) faq.classList.add("show");
                });
                toggleButton.innerHTML = '<i class="fa-solid fa-arrow-down-long"></i>';
            } else if (currentText === '<i class="fa-solid fa-arrow-down-long"></i>') {
                // Show all FAQs
                allFaqs.forEach((faq) => faq.classList.add("show"));
                toggleButton.innerHTML = '<i class="fa-solid fa-arrow-up"></i>';
            }
        }

        // Initially show only the first 4 FAQs
        document.addEventListener("DOMContentLoaded", () => {
            const faqContainer = document.getElementById("faq-container");
            const allFaqs = faqContainer.querySelectorAll(".faq-item");

            allFaqs.forEach((faq, index) => {
                if (index >= 4) faq.classList.remove("show");
                else faq.classList.add("show");
            });
        });
    </script>
    <script>
        $(document).ready(function () {
            // Initialize the first slider
            $('.my-slider').slick({
                slidesToShow: 5,
                slidesToScroll: 1,
                arrows: false,
                dots: false,
                speed: 300,
                infinite: false,
                autoplaySpeed: 5000,
                autoplay: true,
                responsive: [{
                    breakpoint: 991,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 767,
                    settings: {
                        slidesToShow: 1
                    }
                }
                ]
            });

            // Initialize the second slider
            $('.project-slider').slick({
                slidesToShow: 2,
                slidesToScroll: 1,
                arrows: false,
                dots: false,
                speed: 300,
                infinite: false,
                autoplaySpeed: 1000,
                autoplay: false,
                responsive: [{
                    breakpoint: 991,
                    settings: {
                        slidesToShow: 1
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1
                    }
                }
                ]
            });

            // Initialize the third slider with custom arrows
            $('.slider').slick({
                infinite: false,
                slidesToShow: 2,
                slidesToScroll: 1,
                arrows: false,
                // centerMode: true,
                responsive: [{
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 600,
                    settings: {
                        slidesToShow: 1
                    }
                }
                ]
            });

            // Custom button click events for my-slider
            $('#prevButton').click(function () {
                $('.my-slider').slick('slickPrev');
            });
            $('#nextButton').click(function () {
                $('.my-slider').slick('slickNext');
            });

            // Custom button click events for project-slider
            $('#projectPrevButton').click(function () {
                $('.project-slider').slick('slickPrev');
            });
            $('#projectNextButton').click(function () {
                $('.project-slider').slick('slickNext');
            });

            // Custom button click events for the third slider
            $('#sliderPrevButton').click(function () {
                $('.slider').slick('slickPrev');
            });
            $('#sliderNextButton').click(function () {
                $('.slider').slick('slickNext');
            });

            // Update button state function
            function updateButtonState(slick, prevBtn, nextBtn) {
                const currentSlide = slick.slickCurrentSlide();
                const lastSlide = slick.slideCount - slick.options.slidesToShow;
                $(prevBtn).toggleClass('hidden cursor-not-allowed', currentSlide === 0);
                $(nextBtn).toggleClass('hidden cursor-not-allowed', currentSlide >= lastSlide);
            }

            function updateButtonStateCard(slick, prevBtn, nextBtn) {
                const currentSlide = slick.slickCurrentSlide();
                const lastSlide = slick.slideCount - slick.options.slidesToShow;
                $(prevBtn).toggleClass('hidden cursor-not-allowed', currentSlide === 0);
                $(nextBtn).toggleClass('hidden cursor-not-allowed', currentSlide > lastSlide);
            }

            // Update button state for each slider
            $('.my-slider').on('init afterChange', function (event, slick) {
                updateButtonState(slick, '#prevButton', '#nextButton');
            });
            $('.project-slider').on('init afterChange', function (event, slick) {
                updateButtonState(slick, '#projectPrevButton', '#projectNextButton');
            });
            $('.slider').on('init afterChange', function (event, slick) {
                updateButtonStateCard(slick, '#sliderPrevButton', '#sliderNextButton');
            });

            // Trigger initial update for button states
            $('.my-slider, .project-slider, .slider').slick('slickGoTo', 0);
        });
    </script>


    <script>
        // Function to get URL parameters
        function getUrlParameter(param) {
            let params = new URLSearchParams(window.location.search);
            return params.get(param);
        }

        // Extract UTM parameters
        let utm_source = getUrlParameter('utm_source');
        let campaign_id = getUrlParameter('campaign_id');

        // Store the values in variables
        console.log("UTM Source:", utm_source); // Output: google
        console.log("Campaign ID:", campaign_id); // Output: 22041209025
    </script>



    <script>
        async function getCountryDetails(countryCode) {
            const url = `https://restcountries.com/v3.1/alpha/${countryCode}`;
            try {
                const response = await fetch(url);
                if (!response.ok) throw new Error("Country not found");

                const data = await response.json();
                const country = data[0]; // API returns an array, access the first element

                if (!country) throw new Error("Country data is missing in the response");

                // Extract mobile calling code (idd.root + idd.suffixes) and flag
                const mobileCode = `${country.idd.root}${country.idd.suffixes[0]}`; // Combine root and suffix

                const flag = country.flags.png; // Get the PNG flag URL

                return {
                    mobileCode,
                    flag
                };
            } catch (error) {
                console.error("Error:", error.message);
                return null;
            }
        }

        // Example usage: Replace 'IN' with any valid country code

        getCountryDetails(c)
            .then((details) => {
                if (details) {
                    // Set flag image and mobile code in the DOM
                    document.getElementById("cFlag").src = details.flag;
                    document.getElementById("country-code").value = details.mobileCode;
                    cont_code = details.mobileCode;


                    // Log details for debugging
                    console.log("Mobile Code:", cont_code);
                    console.log("Flag URL:", details.flag);
                }
            })
            .catch((error) => console.error("Unhandled Error:", error));
    </script>


    <script>
        // Callback Function
        function handleCredentialResponse(response) {
            try {
                const jwt = response.credential;
                const base64Url = jwt.split('.')[1];
                const base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
                const jsonPayload = decodeURIComponent(atob(base64).split('').map(c =>
                    '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2)
                ).join(''));
                const userData = JSON.parse(jsonPayload);

                // Populate Form Fields
                console.log("User Data:", userData);
                document.getElementById("email").value = userData.email || "Email not found";
                document.getElementById("name").value = userData.name || "Name not found";
            } catch (error) {
                console.error("Google Sign-In failed:", error);
                alert("Google Sign-In failed. Please try again.");
            }
        }

        // Initialize Google Sign-In on page load
        window.onload = function () {
            google.accounts.id.initialize({
                client_id: "241966779723-f4kstb8nim3rt0g386cj27dn8gbf2b0d.apps.googleusercontent.com",
                callback: handleCredentialResponse,
                cancel_on_tap_outside: false // Ensure popup doesn't close on outside click
            });

            // Trigger the prompt manually to control behavior
            google.accounts.id.prompt({
                cancel_on_tap_outside: false // Ensures popup stays open until manually closed
            });
        };
    </script>


    <script>
        // Example category ID and country value
        //const categoryId = 1; // Update dynamically based on logic
        const countryValue = <?php echo $countryValue ?>; // 1 for INR, 0 for USD (update dynamically based on logic)
        console.log(countryValue);

        // Conversion rate for INR
        const conversionRate = 85; // Example: 1 USD = 82 INR

        // JSON URL for fetching data
        const jsonUrl = "/suggestions.json";
        // const jsonUrl = "http://localhost/sooprs/suggestions.json";

        // console.log(jsonUrl, "cdcjnd");

        // Fetch and update budget options dynamically
        function updateBudgetOptionsFromJson(categoryId) {
            console.log("cateforyID", categoryId);

            const budgetSelect = document.getElementById("budget");

            // Clear existing options
            budgetSelect.innerHTML = `<option value="">Select an option</option>`;

            fetch(jsonUrl)
                .then(response => response.json())
                .then(data => {
                    const categoryData = data[categoryId];
                    if (!categoryData) {
                        // If no data for the category, show a placeholder
                        const noOption = document.createElement("option");
                        noOption.textContent = "No options available for this category";
                        noOption.disabled = true;
                        budgetSelect.appendChild(noOption);
                        return;
                    }

                    const budgetRanges = categoryData.budgetSlabs || [];

                    if (budgetRanges.length === 0) {
                        // If no budget ranges for the category, show a placeholder
                        const noOption = document.createElement("option");
                        noOption.textContent = "No budget options available for this category";
                        noOption.disabled = true;
                        budgetSelect.appendChild(noOption);
                        return;
                    }

                    // Add new options dynamically
                    budgetRanges.forEach(range => {
                        let min = range.min;
                        let max = range.max;
                        let currency = "$";

                        if (countryValue === 1) { // Convert to INR if country value is 1
                            min = Math.ceil(min * conversionRate);
                            max = Math.ceil(max * conversionRate);
                            currency = "₹";
                        }

                        const optionText = `${currency} ${min}-${max}`;
                        const optionValue = `${range.min}-${range.max}`; // Keep USD value as actual value
                        const option = document.createElement("option");
                        option.value = optionValue;
                        option.textContent = optionText;
                        budgetSelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error fetching budget data:', error);
                });
        }

        // Fetch and update suggestions dynamically
        function updateSuggestionsFromJson(categoryId) {
            const textarea = document.getElementById("requirement");
            const dropdown = document.createElement("ul");
            dropdown.setAttribute("id", "suggestion-dropdown");
            dropdown.className = "absolute bg-white  w-full max-h-40 overflow-auto";

            textarea.parentNode.appendChild(dropdown);

            fetch(jsonUrl)
                .then(response => response.json())
                .then(data => {
                    const categoryData = data[categoryId];
                    if (!categoryData) return;

                    const suggestions = categoryData.suggestions || [];

                    textarea.addEventListener("input", () => {
                        const input = textarea.value.toLowerCase();
                        dropdown.innerHTML = ""; // Clear previous suggestions

                        suggestions.forEach(suggestion => {
                            if (suggestion.toLowerCase().includes(input)) {
                                const index = suggestion.toLowerCase().indexOf(input);
                                const highlightedText =
                                    index !== -1 ?
                                        `${suggestion.substring(0, index)}<span class="font-bold ">${suggestion.substring(index, index + input.length)}</span>${suggestion.substring(index + input.length)}` :
                                        suggestion;

                                const listItem = document.createElement("li");
                                listItem.className =
                                    "p-2 hover:bg-blue-100 cursor-pointer text-sm text-black ";
                                listItem.innerHTML = highlightedText;
                                listItem.addEventListener("click", () => {
                                    textarea.value = suggestion;
                                    dropdown.innerHTML = "";
                                });
                                dropdown.appendChild(listItem);
                            }
                        });
                    });

                    textarea.addEventListener("blur", () => {
                        setTimeout(() => (dropdown.innerHTML = ""), 200); // Delay to allow click
                    });
                })
                .catch(error => {
                    console.error('Error fetching suggestion data:', error);
                });
        }

        // // Initialize dropdown and suggestions on page load
        // document.addEventListener("DOMContentLoaded", () => {
        //     updateBudgetOptionsFromJson(categoryId);
        //     updateSuggestionsFromJson(categoryId);
        // });
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", async () => {

            // Step 1: Get the current URL
            const currentUrl = window.location.href;

            // Step 2: Remove the query string and hash part
            const urlWithoutQuery = currentUrl.split('?')[0].split('#')[0];

            // Step 3: Split the URL by '/' and get the second-to-last part
            const parts = urlWithoutQuery.split("/");

            // Step 4: The second-to-last segment will be the serviceSlug
            const serviceSlug = parts[parts.length - 1];

            // Check if the serviceSlug was correctly extracted
            console.log(serviceSlug); // This should output "app-development" or "web-development"


            // Step 2: Fetch category data from API
            const categoryResponse = await fetch(
                "https://sooprs.com/api2/public/index.php/sr_services_all", {
                method: "POST",
            });

            if (!categoryResponse.ok) {
                throw new Error("Failed to fetch category data.");
            }

            const categoryData = await categoryResponse.json();

            if (!categoryData.status || !Array.isArray(categoryData.msg)) {
                throw new Error("Invalid category response format.");
            }


            // Step 3: Find the matching category ID
            const matchingCategory = categoryData.msg.find(
                (service) => service.service_slug === serviceSlug
            );

            if (!matchingCategory) {
                throw new Error("Service slug not found in category data.");
            }
            cat_id = matchingCategory.id;
            console.log(cat_id);
            document.getElementById("heding").innerText = matchingCategory.service_name;


            // set titial form values



            const firstSection = document.getElementById("first");
            const secondSection = document.getElementById("second");
            const thirdSection = document.getElementById("third");
            const thankyouSection = document.getElementById("thankyou");

            const requirementInput = document.getElementById("requirement");
            const budgetSelect = document.getElementById("budget");
            const nameInput = document.getElementById("name");
            const phoneInput = document.getElementById("phone");
            const emailInput = document.getElementById("email");

            const requirementNextButton = document.getElementById("requirement-next");
            const budgetNextButton = document.getElementById("budget-next");
            const submitButton = document.getElementById("submit");

            function slideUp(element) {
                element.style.transition = "transform 0.5s ease, opacity 0.5s ease";
                element.style.transform = "translateY(-100%)";
                element.style.opacity = "0";
                setTimeout(() => element.classList.add("hidden"), 500);
            }

            function slideDown(element) {
                element.classList.remove("hidden");
                element.style.transform = "translateY(100%)";
                element.style.opacity = "0";
                setTimeout(() => {
                    element.style.transition = "transform 0.5s ease, opacity 0.5s ease";
                    element.style.transform = "translateY(0)";
                    element.style.opacity = "1";
                }, 10);
            }

            requirementNextButton.addEventListener("click", (e) => {
                e.preventDefault();
                if (requirementInput.value.trim() !== "") {
                    slideUp(firstSection);
                    slideDown(secondSection);
                    document.querySelector(".topheading").style.display = "none";
                } else {
                    alert("Please provide some details about your requirement.");
                }
            });

            budgetNextButton.addEventListener("click", (e) => {
                e.preventDefault();
                if (budgetSelect.value !== "") {
                    slideUp(secondSection);
                    slideDown(thirdSection);
                } else {
                    alert("Please select a budget range.");
                }
            });

            submitButton.addEventListener("click", async (e) => {
                e.preventDefault();
                if (
                    nameInput.value.trim() !== "" &&
                    phoneInput.value.trim() !== "" &&
                    emailInput.value.trim() !== ""
                ) {
                    const fullName = document.getElementById("name").value.trim();
                    const email = document.getElementById("email").value.trim();
                    const mobile = document.getElementById("phone").value.trim();
                    const description = document.getElementById("requirement").value.trim();
                    const city = document.getElementById("searchInput").value.trim();


                    const minBudget = parseFloat(document.getElementById("budget").value.split("-")[
                        0]);
                    const maxBudget = parseFloat(document.getElementById("budget").value.split("-")[
                        1]);
                    if (!fullName || !email || !mobile || !description || isNaN(minBudget) || isNaN(
                        maxBudget)) {
                        alert("All fields are required.");
                        return;
                    }
                    if (minBudget > maxBudget) {
                        alert("Min Budget cannot exceed Max Budget.");
                        return;
                    }
                    document.getElementById("form").reset();
                    slideUp(thirdSection);
                    const loader = document.getElementById("loader");
                    loader.classList.remove("hidden");

                    try {

                        const categoryId = matchingCategory.id;
                        const heading = document.getElementById("heding");
                        const fullPhone = document.getElementById("full-phone").value;
                        heading.textContent = matchingCategory.service_name;

                        const new_mobile_with_code = cont_code + "-" + mobile;


                        // Step 4: Append form data
                        const formData = new FormData();
                        formData.append("username", fullName);
                        formData.append("email", email);
                        formData.append("mobile", new_mobile_with_code);
                        formData.append("category", categoryId);
                        formData.append("tittle", description);
                        formData.append("min_budget", minBudget);
                        formData.append("max_budget", maxBudget);
                        formData.append("ip", ip);
                        formData.append("city", city);
                        formData.append("country", country);
                        formData.append("device_type", deviceType);
                        formData.append("full_phone", fullPhone);


                        if (utm_source) {
                            formData.append("utm_source", utm_source);
                        }
                        if (campaign_id) {
                            formData.append("campaign_id", campaign_id);
                        }


                        console.log("Form Data:", formData.toString());

                        const response = await fetch(
                            "https://sooprs.com/api2/public/index.php/whatsapp-form", {
                            method: "POST",
                            body: formData,
                        }
                        );
                        console.log(response, 'form');


                        if (response.ok) {
                            loader.classList.add("hidden");
                            window.location.href =
                                `https://sooprs.com/thankyou.html?email=${email}&fullPhone=${fullPhone}`;

                        } else {
                            throw new Error("Form submission failed.");
                        }
                    } catch (error) {
                        console.error("Error:", error);
                        alert(error.message);
                    } finally {
                        loader.classList.add("hidden");
                    }
                    slideDown(thankyouSection);

                } else {
                    alert("Please fill out all contact details.");
                }
            });

            const textarea = document.getElementById('requirement');
            const suggestionsBox = document.getElementById('suggestions');
            const categoryId = cat_id; // Example category ID
            console.log("cat_id", cat_id);

            updateBudgetOptionsFromJson(cat_id);
            updateSuggestionsFromJson(cat_id);
        });
    </script>

    <!-- Mobile Menu Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
            const mobileMenuClose = document.getElementById('mobile-menu-close');
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuLinks = document.querySelectorAll('.mobile-menu-link');
            const navLinks = document.querySelectorAll('nav a[href^="#"]');
            
            // Toggle mobile menu
            mobileMenuToggle.addEventListener('click', function() {
                mobileMenu.classList.remove('-translate-y-full');
                mobileMenu.classList.add('translate-y-0');
                document.body.style.overflow = 'hidden';
            });
            
            // Close mobile menu
            mobileMenuClose.addEventListener('click', function() {
                mobileMenu.classList.remove('translate-y-0');
                mobileMenu.classList.add('-translate-y-full');
                document.body.style.overflow = 'auto';
            });
            
            // Close mobile menu when clicking on a link
            mobileMenuLinks.forEach(link => {
                link.addEventListener('click', function() {
                    mobileMenu.classList.remove('translate-y-0');
                    mobileMenu.classList.add('-translate-y-full');
                    document.body.style.overflow = 'auto';
                });
            });
            
            // Close mobile menu when clicking outside
            document.addEventListener('click', function(e) {
                if (!mobileMenu.contains(e.target) && !mobileMenuToggle.contains(e.target)) {
                    mobileMenu.classList.remove('translate-y-0');
                    mobileMenu.classList.add('-translate-y-full');
                    document.body.style.overflow = 'auto';
                }
            });
            


            // Active navigation highlighting
            function updateActiveNavigation() {
                const sections = document.querySelectorAll('section[id], div[id]');
                const scrollPosition = window.scrollY + 100;
                
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    const sectionHeight = section.offsetHeight;
                    const sectionId = section.getAttribute('id');
                    
                    if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                        // Remove active class from all links
                        navLinks.forEach(link => {
                            link.classList.remove('nav-link-active');
                        });
                        mobileMenuLinks.forEach(link => {
                            link.classList.remove('nav-link-active');
                        });
                        
                        // Add active class to current section link
                        const activeDesktopLink = document.querySelector(`nav a[href="#${sectionId}"]`);
                        const activeMobileLink = document.querySelector(`.mobile-menu-link[href="#${sectionId}"]`);
                        
                        if (activeDesktopLink) {
                            activeDesktopLink.classList.add('nav-link-active');
                        }
                        if (activeMobileLink) {
                            activeMobileLink.classList.add('nav-link-active');
                        }
                    }
                });
            }
            
            // Update active navigation on scroll
            window.addEventListener('scroll', updateActiveNavigation);
            
            // Initial call
            updateActiveNavigation();
        });
    </script>

</body>

</html>