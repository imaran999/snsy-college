<!DOCTYPE html>
<html class="no-js" lang="zxx">



<head>
    <!-- Meta Data -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Snsy Education Platform</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/logo/logo.png">
    <!-- CSS
	============================================ -->
    <link rel="stylesheet" href="assets/css/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/vendor/icomoon.css">
    <link rel="stylesheet" href="assets/css/vendor/remixicon.css">
    <link rel="stylesheet" href="assets/css/vendor/magnifypopup.min.css">
    <link rel="stylesheet" href="assets/css/vendor/odometer.min.css">
    <link rel="stylesheet" href="assets/css/vendor/lightbox.min.css">
    <link rel="stylesheet" href="assets/css/vendor/animation.min.css">
    <link rel="stylesheet" href="assets/css/vendor/jqueru-ui-min.css">
    <link rel="stylesheet" href="assets/css/vendor/swiper-bundle.min.css">
    <link rel="stylesheet" href="assets/css/vendor/tipped.min.css">

    <!-- Site Stylesheet -->
    <link rel="stylesheet" href="assets/css/app.css">
    <style>.mainmenu-nav .mainmenu>li>a {
    color: var(--color-heading);
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight:500;
   gap:2px;
    display: block;
    height: 80px;
    line-height: 94px;
    -webkit-transition: 0.3s;
    transition: 0.3s;
}

/* Carousel Container */
.carousel-container {
    position: relative;
    width: 100%;
    height: 500px; /* Fixed height */
    overflow: hidden;
}

.carousel-track {
    display: flex;
    height: 100%;
    transition: transform 0.5s ease-in-out;
}

.carousel-slide {
    min-width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    position: relative;
    color: white;
}

/* Content inside the slide */
.slide-content {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5); /* Dark overlay for readability */
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 20px;
}

.welcome-text {
    font-size: 1.2rem;
    font-weight: 500;
    font-color:white;
}

.slide-content h1 {
    font-size: 3rem;
    font-weight: 700;
    margin: 10px 0;
    text-transform: uppercase;
     font-color:white;
}

.description {
    font-size: 1rem;
    max-width: 600px;
    margin-bottom: 30px;
}

/* Buttons */
.button-group {
    display: flex;
    gap: 15px;
}

.btn {
    padding: 12px 25px;
    text-decoration: none;
    font-weight: 500;
    border-radius: 5px;
    transition: all 0.3s ease;
    font-size: 0.9rem;
    border: 2px solid transparent;
}

.btn-primary {
    background-color: #ffc107; /* Yellow */
    color: #111;
}

.btn-primary:hover {
    background-color: #e0a800;
}

.btn-secondary {
    background-color: transparent;
    color: white;
    border-color: white;
}

.btn-secondary:hover {
    background-color: white;
    color: #111;
}

/* Arrow Controls */
.carousel-control {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0, 0, 0, 0.4);
    border: none;
    color: white;
    font-size: 2rem;
    cursor: pointer;
    padding: 10px 15px;
    z-index: 10;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

.carousel-control:hover {
    background: rgba(0, 0, 0, 0.7);
}

.prev {
    left: 20px;
}

.next {
    right: 20px;
}

/* Navigation Dots */
.carousel-nav {
    position: absolute;
    bottom: 25px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 10px;
    z-index: 10;
}

.nav-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    border: none;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.nav-dot.active {
    background: white;
}


/* Responsive Design */
@media (min-width: 768px) {
    .slide-content {
        align-items: flex-start;
        text-align: left;
        padding: 0 80px;
    }
    
    .slide-content h1 {
        font-size: 4.5rem;
    }

    .description {
        font-size: 1.1rem;
        text-align: left;
        max-width: 50%;
    }
}
 h1 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        h2 {
            color: #2980b9;
            margin-top: 30px;
            margin-bottom: 15px;
        }
        

.main-container {

    display: flex;

    justify-content: center;

    align-items: center;

    min-height: 100vh;

    width: 100%;

    padding: 2rem;

    background: linear-gradient(rgba(1, 22, 48, 0.85), rgba(1, 22, 48, 0.85)), url("images/campass.jpg") no-repeat center center/cover;

    /* You can replace the Unsplash URL with your own college campus image */

}



.content-wrapper {

    max-width: 800px;

    width: 100%;

    text-align: center;

    padding: 3rem;

    background: rgba(0, 0, 0, 0.2);

    border-radius: 15px;

    backdrop-filter: blur(8px);

    border: 1px solid rgba(255, 255, 255, 0.1);

    animation: fadeIn 1s ease-in-out;

}



@keyframes fadeIn {

    from { opacity: 0; transform: translateY(20px); }

    to { opacity: 1; transform: translateY(0); }

}



.college-name {

    font-family: var(--font-heading);

    font-weight: 800;

    font-size: 1.5rem;

    letter-spacing: 2px;

    text-transform: uppercase;

    color: var(--accent-color);

    margin-bottom: 2rem;

}



.subtitle {

    font-family: var(--font-heading);

    font-weight: 700;

    font-size: 1rem;

    letter-spacing: 3px;

    color: var(--accent-color);

    opacity: 0.8;

}



.title {

    font-family: var(--font-heading);

    font-weight: 800;

    font-size: clamp(2rem, 5vw, 3.5rem); /* Responsive font size */

    margin: 0.5rem 0 1.5rem 0;

}



.title .highlight {

    color: var(--accent-color);

}



.description {

    max-width: 600px;

    margin: 0 auto 2.5rem auto;

    font-size: 1.1rem;

    opacity: 0.9;

}



.countdown {

    display: flex;

    justify-content: center;

    gap: 1.5rem;

    margin-bottom: 3rem;

}



.time-card {

    background: rgba(255, 255, 255, 0.1);

    padding: 1.5rem;

    border-radius: 10px;

    min-width: 110px;

    transition: transform 0.3s ease;

}



.time-card:hover {

    transform: translateY(-5px);

}



.time-card span {

    display: block;

    font-family: var(--font-heading);

    font-size: 3rem;

    font-weight: 700;

    color: var(--accent-color);

}



.time-card .label {

    font-size: 0.8rem;

    text-transform: uppercase;

    letter-spacing: 1px;

    margin-top: 0.5rem;

    opacity: 0.7;

}



.subscription-section p {

    margin-bottom: 1rem;

    font-weight: 600;

}



.subscription-form {

    display: flex;

    justify-content: center;

    max-width: 500px;

    margin: 0 auto;

    gap: 0.5rem;

}



.subscription-form input {

    width: 100%;

    padding: 0.9rem 1.2rem;

    border: 1px solid rgba(255, 255, 255, 0.3);

    border-radius: 50px;

    background-color: rgba(255, 255, 255, 0.1);

    color: var(--text-color);

    font-family: var(--font-body);

    font-size: 1rem;

}



.subscription-form input::placeholder {

    color: rgba(255, 255, 255, 0.7);

}



.subscription-form input:focus {

    outline: none;

    border-color: var(--accent-color);

}



.subscription-form button {

    padding: 0.9rem 2rem;

    border: none;

    border-radius: 50px;

    background-color: var(--accent-color);

    color: var(--dark-text);

    font-family: var(--font-heading);

    font-weight: 700;

    font-size: 1rem;

    cursor: pointer;

    transition: background-color 0.3s ease;

}



.subscription-form button:hover {

    background-color: #ffc400;

}







/* Responsive Adjustments */

@media (max-width: 768px) {

    .content-wrapper {

        padding: 2rem;

    }

    .subscription-form {

        flex-direction: column;

    }

    .subscription-form button {

        width: 100%;

    }

}



@media (max-width: 480px) {

    .countdown {

        gap: 1rem;

    }

    .time-card {

        padding: 1rem;

        min-width: 80px;

    }

    .time-card span {

        font-size: 2rem;

    }

}
       
</style>

</head>

<body class="sticky-header">
   

    <div id="main-wrapper" class="main-wrapper">

        <!--=====================================-->
        <!--=        Header Area Start       	=-->
        <!--=====================================-->
    <?php include('./desktop-header.php') ?>
    <?php include('./mobile-header.php') ?>

       
        <div class="main-container">
        <div class="content-wrapper">
            <header class="header">
                <h1 class="college-name">SNSY DEGREE COLLEGE</h1>
            </header>

            <main class="main-content">
                <p class="subtitle">GET READY</p>
                <h2 class="title">A New Digital Campus is <span class="highlight">Launching</span> Soon</h2>
                <p class="description">
                    We're building a brand new online experience for our students, faculty, and community.
                    Stay tuned for something amazing.
                </p>

                <div id="countdown" class="countdown">
                    <div class="time-card">
                        <span id="days">0</span>
                        <div class="label">Days</div>
                    </div>
                    <div class="time-card">
                        <span id="hours">0</span>
                        <div class="label">Hours</div>
                    </div>
                    <div class="time-card">
                        <span id="minutes">0</span>
                        <div class="label">Minutes</div>
                    </div>
                    <div class="time-card">
                        <span id="seconds">0</span>
                        <div class="label">Seconds</div>
                    </div>
                </div>

                <div class="subscription-section">
                    <p>Be the first to know when we go live!</p>
                    <form class="subscription-form" id="notifyForm">
                        <input type="email" name="email" placeholder="Enter your email address" required>
                        <button type="submit">Notify Me</button>
                    </form>
                </div>
            </main>
</div>

        <!--=        Footer Area Start       	=-->
 

    </div>

    <div class="rn-progress-parent">
        <svg class="rn-back-circle svg-inner" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>

    <!-- JS
	============================================ -->
    <!-- Modernizer JS -->
    <script src="assets/js/vendor/modernizr.min.js"></script>
    <!-- Jquery Js -->
    <script src="assets/js/vendor/jquery.min.js"></script>
    <script src="assets/js/vendor/bootstrap.min.js"></script>
    <script src="assets/js/vendor/sal.min.js"></script>
    <script src="assets/js/vendor/jquery.waypoints.js"></script>
    <script src="assets/js/vendor/backtotop.min.js"></script>
    <script src="assets/js/vendor/magnifypopup.min.js"></script>
    <script src="assets/js/vendor/jquery.countdown.min.js"></script>
    <script src="assets/js/vendor/jQuery.rProgressbar.min.js"></script>
    <script src="assets/js/vendor/easypie.js"></script>
    <script src="assets/js/vendor/odometer.min.js"></script>
    <script src="assets/js/vendor/isotop.min.js"></script>
    <script src="assets/js/vendor/imageloaded.min.js"></script>
    <script src="assets/js/vendor/lightbox.min.js"></script>
    <script src="assets/js/vendor/paralax.min.js"></script>
    <script src="assets/js/vendor/paralax-scroll.min.js"></script>
    <script src="assets/js/vendor/jquery-ui.min.js"></script>
    <script src="assets/js/vendor/swiper-bundle.min.js"></script>
    <script src="assets/js/vendor/svg-inject.min.js"></script>
    <script src="assets/js/vendor/vivus.min.js"></script>
    <script src="assets/js/vendor/tipped.min.js"></script>
    <script src="assets/js/vendor/smooth-scroll.min.js"></script>
    <script src="assets/js/vendor/isInViewport.jquery.min.js"></script>

    <!-- Site Scripts -->
    <script src="assets/js/app.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const track = document.querySelector('.carousel-track');
        const slides = document.querySelectorAll('.carousel-slide');
        const nextButton = document.querySelector('.carousel-control.next');
        const prevButton = document.querySelector('.carousel-control.prev');
        const dots = document.querySelectorAll('.nav-dot');
        
        let currentIndex = 0;
        const slideCount = slides.length;
        
        // Initialize the carousel
        function updateCarousel() {
            track.style.transform = `translateX(-${currentIndex * 100}%)`;
            
            // Update active dot
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentIndex);
            });
        }
        
        // Next slide
        function nextSlide() {
            currentIndex = (currentIndex + 1) % slideCount;
            updateCarousel();
        }
        
        // Previous slide
        function prevSlide() {
            currentIndex = (currentIndex - 1 + slideCount) % slideCount;
            updateCarousel();
        }
        
        // Event listeners
        nextButton.addEventListener('click', nextSlide);
        prevButton.addEventListener('click', prevSlide);
        
        // Dot navigation
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentIndex = index;
                updateCarousel();
            });
        });
        
        // Auto-slide
        let autoSlideInterval = setInterval(nextSlide, 5000);
        
        // Pause on hover
        const carousel = document.querySelector('.carousel-container');
        carousel.addEventListener('mouseenter', () => {
            clearInterval(autoSlideInterval);
        });
        
        carousel.addEventListener('mouseleave', () => {
            autoSlideInterval = setInterval(nextSlide, 5000);
        });
        
        // Handle window resize
        window.addEventListener('resize', () => {
            track.style.transition = 'none';
            updateCarousel();
            track.style.transition = 'transform 0.5s ease-in-out';
        });
    });

     function downloadFile(filename) {
            // In a real implementation, this would trigger a file download
            alert('Downloading file: ' + filename);
            // Normally you would use something like:
            // window.location.href = '/downloads/' + filename;
        }
        
        document.getElementById('readMoreLink').addEventListener('click', function(e) {
            e.preventDefault();
            alert('Loading more notices...');
            // In a real implementation, this would load more notices
            // For example:
            // fetchMoreNotices();
        });
        
        // Function to fetch more notices (example)
        function fetchMoreNotices() {
            // This would be an AJAX call to get more notices from the server
            console.log('Fetching more notices...');
        }

         // Get all necessary elements
        const lightbox = document.getElementById('myLightbox');
        const lightboxImg = document.getElementById('lightboxImg');
        const imageCards = document.querySelectorAll('.image-card');
        const closeBtn = document.querySelector('.close-btn');

        // Function to open the lightbox
        function openLightbox(e) {
            lightbox.style.display = 'flex'; // Use flex to center content
            // Get the image src from the clicked card
            lightboxImg.src = e.currentTarget.querySelector('img').src;
        }

        // Function to close the lightbox
        function closeLightbox() {
            lightbox.style.display = 'none';
        }

        // Add click event listener to each image card
        imageCards.forEach(card => {
            card.addEventListener('click', openLightbox);
        });

        // Add click event listener to the close button
        closeBtn.addEventListener('click', closeLightbox);

        // Optional: Close lightbox when clicking outside the image
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) {
                closeLightbox();
            }
        });
        document.addEventListener('DOMContentLoaded', function() {

    // --- SET THE LAUNCH DATE HERE ---
    // The format is: 'Month Day, Year HH:MM:SS'
    // Example: 'Jan 1, 2026 00:00:00'
    const launchDate = new Date('Jan 1, 2026 00:00:00').getTime();

    // Update the countdown every 1 second
    const countdownInterval = setInterval(function() {
        const now = new Date().getTime();
        const distance = launchDate - now;

        // Time calculations for days, hours, minutes and seconds
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        // Display the results in the corresponding elements
        document.getElementById('days').innerText = days;
        document.getElementById('hours').innerText = hours;
        document.getElementById('minutes').innerText = minutes;
        document.getElementById('seconds').innerText = seconds;

        // If the countdown is over, display a message
        if (distance < 0) {
            clearInterval(countdownInterval);
            document.getElementById('countdown').innerHTML = '<h3 class="title">Our Website is Now Live!</h3>';
        }
    }, 1000);
    
    // Handle form submission
    const notifyForm = document.getElementById('notifyForm');
    notifyForm.addEventListener('submit', function(event) {
        event.preventDefault(); // Prevents the page from reloading
        const emailInput = notifyForm.querySelector('input[type="email"]');
        
        // You can add an API call here to save the email to a database or mailing list
        alert(`Thank you! We will notify ${emailInput.value} on launch day.`);
        
        emailInput.value = ''; // Clear the input field
    });
});
    </script>
   
</body>


</html>