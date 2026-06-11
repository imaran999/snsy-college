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
  .contact-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin-top: 30px;
        }

        .contact-info {
            flex: 1;
            min-width: 300px;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .contact-info h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 24px;
            position: relative;
            padding-bottom: 10px;
        }

        .contact-info h2::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background-color: #3498db;
        }

        .info-item {
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
        }

        .info-item i {
            margin-right: 15px;
            color: #3498db;
            font-size: 20px;
        }

        .info-content h3 {
            font-size: 18px;
            margin-bottom: 5px;
            color: #2c3e50;
        }

        .info-content p, .info-content a {
            color: #7f8c8d;
            text-decoration: none;
            transition: color 0.3s;
        }

        .info-content a:hover {
            color: #3498db;
        }

        .contact-form {
            flex: 1;
            min-width: 300px;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .contact-form h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 24px;
            position: relative;
            padding-bottom: 10px;
        }

        .contact-form h2::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background-color: #3498db;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            transition: border 0.3s;
        }

        .form-control:focus {
            border-color: #3498db;
            outline: none;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        .submit-btn {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #2980b9;
        }

        .weather-info {
            display: flex;
            align-items: center;
            margin-top: 20px;
            color: #7f8c8d;
            font-size: 14px;
        }

        .weather-info i {
            margin-right: 10px;
            color: #f39c12;
        }

        .map-container {
            margin-top: 40px;
            width: 100%;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .map-container iframe {
            width: 100%;
            height: 400px;
            border: none;
        }

        @media (max-width: 768px) {
            .contact-container {
                flex-direction: column;
            }
            
            .contact-info, .contact-form {
                min-width: 100%;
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

    <div class="container">
        <div class="contact-container">
            <div class="contact-info">
                <h2>Office Address</h2>
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div class="info-content">
                        <h3>Location</h3>
                        <p>S.N.S.Y Degree College, Purnia, Bihar (India)</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-phone-alt"></i>
                    <div class="info-content">
                        <h3>Call Us</h3>
                        <p><a href="tel:+919431867283">+91 09934276338</a></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div class="info-content">
                        <h3>Email Us</h3>
                        <p><a href="mailto:snsydegreecollege1984@gmail.com">snsydegreecollege1984@gmail.com</a></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-globe"></i>
                    <div class="info-content">
                        <h3>Website</h3>
                        <p><a href="http://www.dscollegekathar.in" target="_blank">www.snsydegreecollege.in</a></p>
                    </div>
                </div>
                
               
            </div>
            
           <div class="contact-form">
    <h2>Get In Touch</h2>
    <p>Have questions or need more information? We're here to help! Reach out through any of the options below:</p>
    
    <form id="contactForm" action="contact.php" method="POST">
        <div class="form-group">
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email ID</label>
            <input type="email" id="email" name="email" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="subject">Select Subject</label>
            <select id="subject" name="subject" class="form-control" required>
                <option value="" disabled selected>Select a subject</option>
                <option value="admission">Admission Inquiry</option>
                <option value="academics">Academic Information</option>
                <option value="facilities">Campus Facilities</option>
                <option value="other">Other Questions</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="phone">Contact No.</label>
            <input type="tel" id="phone" name="phone" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" class="form-control" required></textarea>
        </div>
        
        <button type="submit" name="submit" class="submit-btn">SEND MESSAGE</button>
    </form>
    
    <?php
    // Database connection
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "snsy_college";
    
    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Process form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
        // Sanitize and validate input
        $name = $conn->real_escape_string(htmlspecialchars($_POST['name']));
        $email = $conn->real_escape_string(filter_var($_POST['email'], FILTER_SANITIZE_EMAIL));
        $subject = $conn->real_escape_string(htmlspecialchars($_POST['subject']));
        $phone = $conn->real_escape_string(htmlspecialchars($_POST['phone']));
        $message = $conn->real_escape_string(htmlspecialchars($_POST['message']));
        
        // Insert into database
        $sql = "INSERT INTO contacts (name, email, subject, phone, message) 
                VALUES ('$name', '$email', '$subject', '$phone', '$message')";
        
        if ($conn->query($sql) === TRUE) {
            echo '<div class="success-message" style="margin-top: 20px; padding: 15px; background-color: #d4edda; color: #155724; border-radius: 4px;">
                    Thank you for your message! We will contact you soon.
                  </div>';
        } else {
            echo '<div class="error-message" style="margin-top: 20px; padding: 15px; background-color: #f8d7da; color: #721c24; border-radius: 4px;">
                    Error: ' . $conn->error . '
                  </div>';
        }
    }
    
    $conn->close();
    ?>
</div>
        </div>
        
        <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d28780.763352957228!2d87.4549536!3d25.7670859!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39efff7c0a3ff65b%3A0x29357bb592d2e499!2sSNSY%20Inter%20College%2C%20Rambagh%2C%20Purnia%2C%20Bihar%2085401!5e0!3m2!1sen!2sin!4v1722436402089!5m2!1sen!2sin"  allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
    
 

        <!--=        Footer Area Start       	=-->
     </div>
    

        <!--=====================================-->
        <!-- Start Footer Area  -->
        <?php include('./footer.php') ?>
        <!-- End Footer Area  -->


   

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

       document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const subject = document.getElementById('subject').value;
            const phone = document.getElementById('phone').value;
            const message = document.getElementById('message').value;
            
            // Here you would typically send the data to a server
            // For demonstration, we'll just show an alert
            alert(`Thank you, ${name}! Your message has been received. We'll contact you soon.`);
            
            // Reset the form
            this.reset();
        });

        // Simple weather update (mock)
        function updateWeather() {
            const weatherElement = document.querySelector('.weather-info span');
            const temperatures = [32, 33, 34, 35];
            const conditions = ['Mostly cloudy', 'Partly sunny', 'Sunny', 'Hazy'];
            
            const randomTemp = temperatures[Math.floor(Math.random() * temperatures.length)];
            const randomCondition = conditions[Math.floor(Math.random() * conditions.length)];
            
            weatherElement.textContent = `${randomTemp}°C ${randomCondition}`;
        }

        // Update weather every hour (for demo)
        updateWeather();
        setInterval(updateWeather, 3600000);
    </script>
</body>


</html>