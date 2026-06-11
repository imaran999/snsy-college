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
        
        .notice-board {
            background-color: #f9f9f9;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .notice-item {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #ccc;
        }
        
        .notice-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .notice-date {
            font-weight: bold;
            color: #e74c3c;
            margin-bottom: 5px;
        }
        
        .notice-title {
            font-weight: bold;
            margin-bottom: 8px;
            color: #2c3e50;
        }
        
        .notice-content {
            margin-bottom: 10px;
            color: #555;
        }
        
        .download-link {
            color: #3498db;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
            margin-top: 5px;
        }
        
        .download-link:hover {
            text-decoration: underline;
        }
        
        .read-more {
            display: inline-block;
            margin-top: 20px;
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }
        
        .read-more:hover {
            text-decoration: underline;
        }
        
        .download-icon {
            font-size: 12px;
            margin-right: 5px;
        }
        .principal-desk {
    max-width: 1200px;
    margin: 0 auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.main-heading {
    text-align: left;
    font-size: 2.5rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 30px;
    border-left: 5px solid #e67e22;
    padding-left: 15px;
}

.principal-container {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
}

/* Left Side: Principal's Card */
.principal-info {
    flex: 1;
    min-width: 280px;
}

.principal-card {
    text-align: center;
    padding: 20px;
}

.principal-photo {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid #e67e22;
    margin-bottom: 20px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

.principal-card h3 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #34495e;
    margin-bottom: 5px;
}

.principal-card .title {
    font-size: 1.1rem;
    color: #7f8c8d;
    font-family: 'Tiro Devanagari Hindi', sans-serif;
    font-weight: 700;
    margin-bottom: 25px;
}

.read-more-btn {
    display: inline-block;
    background-color: #e67e22;
    color: #ffffff;
    padding: 12px 25px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 600;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.read-more-btn:hover {
    background-color: #d35400;
    transform: translateY(-2px);
}

/* Right Side: Principal's Message */
.principal-message {
    flex: 2.5;
    min-width: 300px;
    text-align: justify;
}

.principal-message h4 {
    font-family: 'Tiro Devanagari Hindi', sans-serif;
    font-size: 1.8rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 20px;
}

.principal-message p {
    font-family: 'Tiro Devanagari Hindi', sans-serif;
    font-size: 1.1rem;
    line-height: 1.8;
    color: #555;
    margin-bottom: 15px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .principal-container {
        flex-direction: column;
        align-items: center;
    }

    .main-heading {
        font-size: 2rem;
        text-align: center;
        border-left: none;
        border-bottom: 4px solid #e67e22;
        padding-left: 0;
        padding-bottom: 10px;
    }
    
    .principal-message {
        text-align: left;
    }
}
 /* Gallery Container */
        .gallery-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            text-align: center;
        }

        .gallery-container h1 {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .gallery-container p {
            font-size: 1.1rem;
            color: #7f8c8d;
            margin-bottom: 40px;
        }

        /* Image Grid */
        .image-grid {
            display: grid;
            /* Responsive columns: 3 on large screens, 2 on medium, 1 on small */
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .image-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .image-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.2);
        }

        .image-card img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Ensures images cover the card without distortion */
            display: block;
        }
        
        /* Lightbox (Popup) Styles */
        .lightbox {
            display: none; /* Hidden by default */
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.85);
            justify-content: center;
            align-items: center;
        }

        .lightbox-content {
            max-width: 90%;
            max-height: 85%;
            animation: zoomIn 0.4s ease;
        }

        .close-btn {
            position: absolute;
            top: 20px;
            right: 35px;
            color: #fff;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close-btn:hover {
            color: #bbb;
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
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

       
        <!--=====================================-->
        <!--=       Hero Banner Area Start      =-->
        <!--=====================================-->
        <div class="carousel-container">
        <div class="carousel-track">
            <div class="carousel-slide" style="background-image: url(images/front-campas.jpg);">
                <div class="slide-content">
                    <p class="welcome-text" style="font-size:34px; color:gold; font-style:italic;">WELCOME TO</p>
                    <h1 style="color:white;">S.N.S.Y Degree  College Purnia</h1>
                    <p class="description">The basic goal of the S.N.S.Y College institution is to impart qualitative and innovative teaching to the students of one of the most backward areas of the state.</p>
                    <div class="button-group">
                        <a href="#about" class="btn btn-primary">ABOUT MORE →</a>
                        <a href="#contact" class="btn btn-secondary">CONTACT NOW →</a>
                    </div>
                </div>
            </div>
            <div class="carousel-slide" style="background-image: url(images/campass.jpg);">
                <div class="slide-content">
                    <h1 style="color:white;">S.N.S.Y  College Purnia</h1>
                    <h1 style="color:white;"> Vibrant Campus Life</h1>
                    <p class="description">Engage in extracurricular activities, sports, and clubs that foster growth and community.</p>
                    <div class="button-group">
                        <a href="#campus" class="btn btn-primary">EXPLORE LIFE →</a>
                        <a href="#events" class="btn btn-secondary">SEE EVENTS →</a>
                    </div>
                </div>
            </div>
            <div class="carousel-slide" style="background-image: url('images/campass-wide.jpg');">
                <div class="slide-content">
                    
                    <h1 style="color:white;">S.N.S.Y  College Purnia</h1>
                    <p class="description">We provide top-notch education and career opportunities to help you succeed.</p>
                    <div class="button-group">
                        <a href="#courses" class="btn btn-primary">VIEW COURSES →</a>
                        <a href="#admissions" class="btn btn-secondary">ADMISSIONS →</a>
                    </div>
                </div>
            </div>
        </div>

        <button class="carousel-control prev">←</button>
        <button class="carousel-control next">→</button>
        
        <div class="carousel-nav">
            <button class="nav-dot active"></button>
            <button class="nav-dot"></button>
            <button class="nav-dot"></button>
        </div>
    </div>
        <!--=====================================-->
        <!--=       Features Area Start      =-->
        <!--=====================================-->
        <!-- Start Categories Area  -->
        <div class="features-area-2">
            <div class="container">
                <div class="features-grid-wrap">
                    <div class="features-box features-style-2 edublink-svg-animate">
                        <div class="icon">
                            <img class="svgInject" src="assets/images/animated-svg-icons/online-class.svg" alt="animated icon">
                        </div>
                        <div class="content">
                            <h5 class="title"><span>1</span> Library</h5>
                        </div>
                    </div>
                    <div class="features-box features-style-2 edublink-svg-animate">
                        <div class="icon">
                            <img class="svgInject" src="assets/images/animated-svg-icons/instructor.svg" alt="animated icon">
                        </div>
                        <div class="content">
                            <h5 class="title"><span>Top</span>Instructors</h5>
                        </div>
                    </div>
                    <div class="features-box features-style-2 edublink-svg-animate">
                        <div class="icon certificate">
                            <img class="svgInject" src="assets/images/animated-svg-icons/certificate.svg" alt="animated icon">
                        </div>
                        <div class="content">
                            <h5 class="title"><span></span>Certifications</h5>
                        </div>
                    </div>
                    <div class="features-box features-style-2 edublink-svg-animate">
                        <div class="icon">
                            <img class="svgInject" src="assets/images/animated-svg-icons/user.svg" alt="animated icon">
                        </div>
                        <div class="content">
                            <h5 class="title"><span>6000</span>Members</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Categories Area  -->
        <!--=====================================-->
        <!--=       Categories Area Start      =-->
         <!--=====================================-->
        <!--=       Features Area Start      =-->
        <!--=====================================-->
        <!-- NOTICE -->
       
   <?php
// Database connection
$servername = "localhost";
$username = "root"; // Change to your database username
$password = ""; // Change to your database password
$dbname = "snsy_college";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch last 3 notices from database
$sql = "SELECT * FROM notices ORDER BY notice_date DESC LIMIT 3";
$result = $conn->query($sql);
?>

<div class="notice-board">
    <h2>Notice Board</h2>
    
    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $formattedDate = date("d/m/Y", strtotime($row['notice_date']));
            $pdf_path = $row['pdf_path'];
            
            // Ensure the PDF path is correct
            if (strpos($pdf_path, 'cpanel/assets/notice/') !== 0) {
                $filename = basename($pdf_path);
                $pdf_path = 'cpanel/assets/notice/' . $filename;
            }
            
            echo '<div class="notice-item">
                <div class="notice-date">Date: '.$formattedDate.'</div>
                <div class="notice-title">'.$row['title'].'</div>
                <div class="notice-content">
                    '.$row['description'].'
                </div>
                <a href="'.$pdf_path.'" class="download-link" download>
                    <span class="download-icon">▲</span> Click on icon to download files
                </a>
            </div>';
        }
    } else {
        echo '<p>No notices found.</p>';
    }
    $conn->close();
    ?>
    
    <a href="notice.php" class="read-more">READ MORE →</a>
</div>
        <!-- NOTICE  -->
        <!--=====================================-->
        <!--=       NOTICE      =-->
        <!--=====================================-->
        <!-- Start Categories Area  -->
        <div class="edu-categorie-area categorie-area-2 edu-section-gap">
            <div class="container">
                <div class="section-title section-center" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                    <h2 class="title">Department</h2>
                    <span class="shape-line"><i class="icon-19"></i></span>
                    <p>The departments at Snsy College, Purnia, cover various disciplines.</p>
                </div>

                <div class="row g-5">
                    <div class="col-lg-4 col-md-6" data-sal-delay="50" data-sal="slide-up" data-sal-duration="800">
                        <div class="categorie-grid categorie-style-2 color-primary-style edublink-svg-animate">
                            <div class="icon">
                                <i class="icon-9"></i>
                            </div>
                            <div class="content">
                                <a href="coming-soon.php">
                                    <h5 class="title">B.A</h5>
                                </a>
                            </div>
                        </div>
                    </div>

                   
                  

                    <div class="col-lg-4 col-md-6" data-sal-delay="50" data-sal="slide-up" data-sal-duration="800">
                        <div class="categorie-grid categorie-style-2 color-tertiary-style">
                            <div class="icon">
                                <i class="icon-12 health-fitness"></i>
                            </div>
                            <div class="content">
                                <a href="coming-soon.php">
                                    <h5 class="title">B.SC</h5>
                                </a>
                            </div>
                        </div>
                    </div>

                   

                    <div class="col-lg-4 col-md-6" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                        <div class="categorie-grid categorie-style-2 color-extra03-style">
                            <div class="icon">
                                <i class="icon-14"></i>
                            </div>
                            <div class="content">
                                <a href="coming-soon.php">
                                    <h5 class="title">B.COM</h5>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6" data-sal-delay="50" data-sal="slide-up" data-sal-duration="800">
                        <div class="categorie-grid categorie-style-2 color-extra04-style">
                            <div class="icon">
                                <i class="icon-15"></i>
                            </div>
                            <div class="content">
                                <a href="coming-soon.php">
                                    <h5 class="title">Business & Finance</h5>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6" data-sal-delay="100" data-sal="slide-up" data-sal-duration="800">
                        <div class="categorie-grid categorie-style-2 color-extra05-style">
                            <div class="icon">
                                <i class="icon-16 computer-science"></i>
                            </div>
                            <div class="content">
                                <a href="coming-soon.php">
                                    <h5 class="title">BCA</h5>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                        <div class="categorie-grid categorie-style-2 color-extra06-style">
                            <div class="icon">
                                <i class="icon-17 video-photography"></i>
                            </div>
                            <div class="content">
                                <a href="coming-soon.php">
                                    <h5 class="title">B.ED</h5>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Categories Area  -->
        <!--=====================================-->
        <!--=       About Us Area Start      	=-->
        <!--=====================================-->
        <div class="gap-bottom-equal edu-about-area about-style-1">
            <div class="container edublink-animated-shape">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6">
                        <div class="about-image-gallery">
                            <img class="main-img-1" src="images/principal.jpg" alt="About Image">
                            <div class="video-box" >
                               
                            </div>
                            
                            <ul class="shape-group">
                                <li class="shape-1 scene" data-sal-delay="500" data-sal="fade" data-sal-duration="200">
                                    <img data-depth="1" src="assets/images/about/shape-36.png" alt="Shape">
                                </li>
                                <li class="shape-2 scene" data-sal-delay="500" data-sal="fade" data-sal-duration="200">
                                    <img data-depth="-1" src="assets/images/about/shape-37.png" alt="Shape">
                                </li>
                                <li class="shape-3 scene" data-sal-delay="500" data-sal="fade" data-sal-duration="200">
                                    <img data-depth="1" src="assets/images/about/shape-02.png" alt="Shape">
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6" data-sal-delay="150" data-sal="slide-left" data-sal-duration="800">
                        <div class="about-content">
                            <div class="section-title section-left">
                                <span class="pre-title">About Us</span>
                                <h2 class="title">Welcome To  <span class="color-secondary">S.N.S.Y Degree College,</span> <span>Purnia.</span></h2>
                                <span class="shape-line"><i class="icon-19"></i></span>
                                <p>एस॰ एन॰ एस॰ वाई॰ डिग्री कालेज, रामबाग, पूर्णियाँ भारतवर्ष, बंगलादेश तथा नेपाल के अन्तर्राष्ट्रीय तथा बिहार राज्य के उत्तर भाग में अवस्थित है। पूर्णियाँ के इतिहास एवं संस्कृति का महत्त्व अग्रगणी रहा है। यह महाविद्यालय खास कर पिछड़े, दलितों, हरिजन-आदिवासी बाहुल्य क्षेत्र में अवस्थित है। इस महाविद्यालय के स्थापना का मूल उद्देश्य बिहार के अति पिछड़े क्षेत्र के लोगों को शिक्षा उपलब्ध कराना है। जहाँ शिक्षा का बिल्कुल अभाव रहा है इस क्षेत्र में शिक्षा का अलख जगाने का कार्य डॉ॰ शिवनारायण यादव शिक्षाविद्, ग्राम+पोस्ट - माधवनगर, जिला - पूर्णियाँ के द्वारा आरंभ किया गया है। महाविद्यालय के स्थापना के प्रेरणाश्रोत रहे भारतीय स्वतंत्रता संग्राम के अमर सेनानी स्व॰ रामलाल सिंह यादव का बहुमूल्य योगदान रहा है।   स्थापना काल से प्रबंध समिति के अध्यक्ष माननीय श्री रूद्रनारायण सिंह यादव, ग्राम + पोस्ट - माधवनगर, जिला - पूर्णियाँ के द्वारा व्यवस्था एवं निर्माण में इनका जो योगदान रहा इस महाविद्यालय की एक-एक ईंट उसका गवाह है साथ ही शिक्षक एवं शिक्षकेत्तर कर्मियों के बीच इनके योगदान की चर्चा होती रहती है। इनके योगदान को भी भुलाया नहीं जा सकता। इस महाविद्यालय को स्थायी संबंद्धता मिलने में बिहार सरकार के पूर्व मंत्री डॉ॰ रामचन्द्र पूर्वे का आशीर्वाद मिलता रहा। सर्वप्रथम इस महाविद्यालय को ललित नारायण मिथिला विश्वविद्यालय दरभंगा से संबंद्धता प्राप्त हुआ। 15 जनवरी 1992 से यह महाविद्यालय भपेन्द्र नारायण मंडल विश्वविद्यालय मधेपुरा के क्षेत्राधिकार में आ गया।</p>
                            </div>
                            <ul class="features-list">
                                <li>Our mission at S.N.S.Y College is to foster an environment of academic...{Read More}</li>
                                <li>Our vision is to establish S.N.S.Y College, purnia, as a premier...{Read More}</li>
                                
                            </ul>
                        </div>
                    </div>
                </div>
                <ul class="shape-group">
                    <li class="shape-1 circle scene" data-sal-delay="500" data-sal="fade" data-sal-duration="200">
                        <span data-depth="-2.3"></span>
                    </li>
                </ul>
            </div>
        </div>
        <!--=====================================-->
        <!--=       Course Area Start      		=-->
        <!--=====================================-->
        <!-- Start Course Area  -->
        <div class="edu-course-area course-area-1 edu-section-gap bg-lighten01">
            <div class="container">
                <div class="section-title section-center" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                    <span class="pre-title">Let's Check Our Courses</span>
                    <h2 class="title">S.N.S.Y College in Purnia offers a variety of undergraduate and postgraduate courses across different streams. Here's a brief overview:</h2>
                    <span class="shape-line"><i class="icon-19"></i></span>
                </div>
                <div class="row g-5">
                    <!-- Start Single Course  -->
                    <div class="col-md-6 col-xl-3" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                        <div class="edu-course course-style-1 hover-button-bg-white">
                            <div class="inner">
                                <div class="thumbnail">
                                    <a href="course-details.html">
                                        <img src="assets/images/course/course-07.jpg" alt="Course Meta">
                                    </a>
                                    <div class="time-top">
                                        <span class="duration"><i class="icon-61"></i>3 Years</span>
                                    </div>
                                </div>
                                <div class="content">
                                    <span class="course-level">Undergraduate</span>
                                    <h6 class="title">
                                        <a href="#">Bachelor of Science (B.Sc)</a>
                                    </h6>
                                    <div class="course-rating">
                                        <div class="rating">
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                        </div>
                                        <span class="rating-count">(4.8 /5 Rating)</span>
                                    </div>
                                    <div class="course-price">₹15,000/year</div>
                                    <ul class="course-meta">
                                        <li><i class="icon-24"></i>36 Subjects</li>
                                        <li><i class="icon-25"></i>120 Students</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="course-hover-content-wrapper">
                                <button class="wishlist-btn"><i class="icon-22"></i></button>
                            </div>
                            <div class="course-hover-content">
                                <div class="content">
                                    <button class="wishlist-btn"><i class="icon-22"></i></button>
                                    <span class="course-level">Undergraduate</span>
                                    <h6 class="title">
                                        <a href="course-details.html">Bachelor of Science (B.Sc)</a>
                                    </h6>
                                    <div class="course-rating">
                                        <div class="rating">
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                        </div>
                                        <span class="rating-count">(4.8 /5 Rating)</span>
                                    </div>
                                    <div class="course-price">₹15,000/year</div>
                                    <p>Our B.Sc program offers specializations in Physics, Chemistry, Mathematics, Botany, and Zoology with well-equipped labs and experienced faculty.</p>
                                    <ul class="course-meta">
                                        <li><i class="icon-24"></i>36 Subjects</li>
                                        <li><i class="icon-25"></i>120 Students</li>
                                    </ul>
                                    <a href="course-details.html" class="edu-btn btn-secondary btn-small">Enrolled <i class="icon-4"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Course  -->
                    <!-- Start Single Course  -->
                    <div class="col-md-6 col-xl-3" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                        <div class="edu-course course-style-1 hover-button-bg-white">
                            <div class="inner">
                                <div class="thumbnail">
                                    <a href="course-details.html">
                                        <img src="assets/images/course/course-04.jpg" alt="Course Meta">
                                    </a>
                                    <div class="time-top">
                                        <span class="duration"><i class="icon-61"></i>3 Years</span>
                                    </div>
                                </div>
                                <div class="content">
                                    <span class="course-level">Undergraduate</span>
                                    <h6 class="title">
                                        <a href="#">Bachelor of Arts (B.A)</a>
                                    </h6>
                                    <div class="course-rating">
                                        <div class="rating">
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                        </div>
                                        <span class="rating-count">(4.5 /5 Rating)</span>
                                    </div>
                                    <div class="course-price">₹12,000/year</div>
                                    <ul class="course-meta">
                                        <li><i class="icon-24"></i>32 Subjects</li>
                                        <li><i class="icon-25"></i>180 Students</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="course-hover-content-wrapper">
                                <button class="wishlist-btn"><i class="icon-22"></i></button>
                            </div>
                            <div class="course-hover-content">
                                <div class="content">
                                    <button class="wishlist-btn"><i class="icon-22"></i></button>
                                    <span class="course-level">Undergraduate</span>
                                    <h6 class="title">
                                        <a href="course-details.html">Bachelor of Arts (B.A)</a>
                                    </h6>
                                    <div class="course-rating">
                                        <div class="rating">
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                        </div>
                                        <span class="rating-count">(4.5 /5 Rating)</span>
                                    </div>
                                    <div class="course-price">₹12,000/year</div>
                                    <p>The B.A program offers majors in History, Political Science, Economics, Hindi, English, and Sociology with a focus on holistic development.</p>
                                    <ul class="course-meta">
                                        <li><i class="icon-24"></i>32 Subjects</li>
                                        <li><i class="icon-25"></i>180 Students</li>
                                    </ul>
                                    <a href="course-details.html" class="edu-btn btn-secondary btn-small">Enrolled <i class="icon-4"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Course  -->
                    <!-- Start Single Course  -->
                    <div class="col-md-6 col-xl-3" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                        <div class="edu-course course-style-1 hover-button-bg-white">
                            <div class="inner">
                                <div class="thumbnail">
                                    <a href="course-details.html">
                                        <img src="assets/images/course/course-05.jpg" alt="Course Meta">
                                    </a>
                                    <div class="time-top">
                                        <span class="duration"><i class="icon-61"></i>3 Years</span>
                                    </div>
                                </div>
                                <div class="content">
                                    <span class="course-level">Undergraduate</span>
                                    <h6 class="title">
                                        <a href="#">Bachelor of Commerce (B.Com)</a>
                                    </h6>
                                    <div class="course-rating">
                                        <div class="rating">
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                        </div>
                                        <span class="rating-count">(4.7 /5 Rating)</span>
                                    </div>
                                    <div class="course-price">₹14,000/year</div>
                                    <ul class="course-meta">
                                        <li><i class="icon-24"></i>30 Subjects</li>
                                        <li><i class="icon-25"></i>90 Students</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="course-hover-content-wrapper">
                                <button class="wishlist-btn"><i class="icon-22"></i></button>
                            </div>
                            <div class="course-hover-content">
                                <div class="content">
                                    <button class="wishlist-btn"><i class="icon-22"></i></button>
                                    <span class="course-level">Undergraduate</span>
                                    <h6 class="title">
                                        <a href="course-details.html">Bachelor of Commerce (B.Com)</a>
                                    </h6>
                                    <div class="course-rating">
                                        <div class="rating">
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                        </div>
                                        <span class="rating-count">(4.7 /5 Rating)</span>
                                    </div>
                                    <div class="course-price">₹14,000/year</div>
                                    <p>Our B.Com program provides comprehensive knowledge in Accounting, Business Management, Economics, and Finance with practical training.</p>
                                    <ul class="course-meta">
                                        <li><i class="icon-24"></i>30 Subjects</li>
                                        <li><i class="icon-25"></i>90 Students</li>
                                    </ul>
                                    <a href="course-details.html" class="edu-btn btn-secondary btn-small">Enrolled <i class="icon-4"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Course  -->
                    <!-- Start Single Course  -->
                    <div class="col-md-6 col-xl-3" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                        <div class="edu-course course-style-1 hover-button-bg-white">
                            <div class="inner">
                                <div class="thumbnail">
                                    <a href="course-details.html">
                                        <img src="assets/images/course/course-06.jpg" alt="Course Meta">
                                    </a>
                                    <div class="time-top">
                                        <span class="duration"><i class="icon-61"></i>2 Years</span>
                                    </div>
                                </div>
                                <div class="content">
                                    <span class="course-level">Postgraduate</span>
                                    <h6 class="title">
                                        <a href="#">Master of Arts (M.A)</a>
                                    </h6>
                                    <div class="course-rating">
                                        <div class="rating">
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                        </div>
                                        <span class="rating-count">(4.6 /5 Rating)</span>
                                    </div>
                                    <div class="course-price">₹18,000/year</div>
                                    <ul class="course-meta">
                                        <li><i class="icon-24"></i>24 Subjects</li>
                                        <li><i class="icon-25"></i>60 Students</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="course-hover-content-wrapper">
                                <button class="wishlist-btn"><i class="icon-22"></i></button>
                            </div>
                            <div class="course-hover-content">
                                <div class="content">
                                    <button class="wishlist-btn"><i class="icon-22"></i></button>
                                    <span class="course-level">Postgraduate</span>
                                    <h6 class="title">
                                        <a href="course-details.html">Master of Arts (M.A)</a>
                                    </h6>
                                    <div class="course-rating">
                                        <div class="rating">
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                            <i class="icon-23"></i>
                                        </div>
                                        <span class="rating-count">(4.6 /5 Rating)</span>
                                    </div>
                                    <div class="course-price">₹18,000/year</div>
                                    <p>The M.A program offers advanced studies in Hindi, English, History, Political Science, and Economics with research opportunities.</p>
                                    <ul class="course-meta">
                                        <li><i class="icon-24"></i>24 Subjects</li>
                                        <li><i class="icon-25"></i>60 Students</li>
                                    </ul>
                                    <a href="course-details.html" class="edu-btn btn-secondary btn-small">Enrolled <i class="icon-4"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Course  -->
                </div>
                <div class="course-view-all" data-sal-delay="150" data-sal="slide-up" data-sal-duration="1200">
                    <a href="course-one.html" class="edu-btn">Browse more courses <i class="icon-4"></i></a>
                </div>
            </div>
        </div>
        <!-- End Course Area -->
          <!--=       Testimonial Area Start      =-->
         <section class="principal-desk">
        <h2 class="main-heading">Principal Desk</h2>
        <div class="principal-container">
            <div class="principal-info">
                <div class="principal-card">
                    <img src="images/principal.jpg" alt="Principal Mrityunjay Yadav" class="principal-photo">
                    <h3>Mrityunjay Yadav</h3>
                    <p class="title">प्रधानाचार्य</p>
                    <a href="#" class="read-more-btn">READ MORE →</a>
                </div>
            </div>

            <div class="principal-message">
                <h4>प्रधानाचार्य की कलम से...</h4>
                <h5>
                    बिहार की ऐतिहासिक और सांस्कृतिक रूप से समृद्ध भूमि पूर्णिया में स्थित, एस० एन० एस० वाई० कॉलेज, रामबाग इस क्षेत्र के युवाओं को गुणवत्तापूर्ण शिक्षा प्रदान करने के लिए प्रतिबद्ध है। हमारा महाविद्यालय महान कोसी और महानंदा नदियों से घिरे इस पावन क्षेत्र के शैक्षिक परिदृश्य का एक महत्वपूर्ण हिस्सा है।
</h5>
                <h5>
                    एस० एन० एस० वाई० कॉलेज की स्थापना का मुख्य उद्देश्य ज्ञान, अनुशासन और नैतिक मूल्यों के प्रकाश से छात्र-छात्राओं के भविष्य को उज्ज्वल बनाना है। हम एक ऐसा वातावरण प्रदान करते हैं जहाँ विद्यार्थी न केवल अकादमिक रूप से उत्कृष्टता प्राप्त करते हैं, बल्कि वे समाज के जिम्मेदार और जागरूक नागरिक भी बनते हैं। हमारा लक्ष्य है कि हमारे विद्यार्थी आधुनिक चुनौतियों का सामना करने के लिए तैयार हों और राष्ट्र निर्माण में अपना बहुमूल्य योगदान दें। हम अपने सभी विद्यार्थियों के सफल और गौरवशाली भविष्य की कामना करते हैं।
</h5>
            </div>
        </div>
    </section>

        <!--=====================================-->
        <!--=       CounterUp Area Start      	=-->
        <!--=====================================-->
        <div class="counterup-area-2">
            <div class="container">
                <div class="row g-5 justify-content-center">
                    <div class="col-lg-8">
                        <div class="counterup-box-wrap">
                            <div class="counterup-box counterup-box-1">
                                <div class="edu-counterup counterup-style-2">
                                    <h2 class="counter-item count-number primary-color">
                                        <span class="odometer" data-odometer-final="45.2">.</span><span>K</span>
                                    </h2>
                                    <h6 class="title">+ OUR STUDENT</h6>
                                </div>
                                <div class="edu-counterup counterup-style-2">
                                    <h2 class="counter-item count-number secondary-color">
                                        <span class="odometer" data-odometer-final="10">.</span>
                                    </h2>
                                    <h6 class="title">OUR COURSE</h6>
                                </div>
                            </div>
                            <div class="counterup-box counterup-box-2">
                                <div class="edu-counterup counterup-style-2">
                                    <h2 class="counter-item count-number extra05-color">
                                        <span class="odometer" data-odometer-final="34">.</span><span>+</span>
                                    </h2>
                                    <h6 class="title">Top Instructors</h6>
                                </div>
                                <div class="edu-counterup counterup-style-2">
                                    <h2 class="counter-item count-number extra02-color">
                                        <span class="odometer" data-odometer-final="99.9">.</span><span>%</span>
                                    </h2>
                                    <h6 class="title">Satisfaction Rate</h6>
                                </div>
                            </div>
                            <ul class="shape-group">
                                <li class="shape-1 scene">
                                    <img data-depth="-2" src="assets/images/about/shape-13.png" alt="Shape">
                                </li>
                                <li class="shape-2">
                                    <img class="rotateit" src="assets/images/counterup/shape-02.png" alt="Shape">
                                </li>
                                <li class="shape-3 scene">
                                    <img data-depth="1.6" src="assets/images/counterup/shape-04.png" alt="Shape">
                                </li>
                                <li class="shape-4 scene">
                                    <img data-depth="-1.6" src="assets/images/counterup/shape-05.png" alt="Shape">
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--=====================================-->
       
        <!--=====================================-->
        <!-- Start Testimonial Area  -->
        <div class="testimonial-area-1 section-gap-equal">
            <div class="container">
                <div class="row g-lg-5">
                    <div class="col-lg-5">
                        <div class="testimonial-heading-area">
                            <div class="section-title section-left" data-sal-delay="50" data-sal="slide-up" data-sal-duration="800">
                                <span class="pre-title">Testimonials</span>
                                <h2 class="title">What Our Students Have To Say</h2>
                                <span class="shape-line"><i class="icon-19"></i></span>
                                <p>Hear from our students about their experiences at S.N.S.Y College and how it has shaped their careers and lives.</p>
                                <a href="#" class="edu-btn btn-large">View All<i class="icon-4"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="home-one-testimonial-activator swiper ">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="testimonial-grid">
                                        <div class="thumbnail">
                                            <img src="https://img.freepik.com/free-photo/front-view-smiley-man-with-headphones_23-2149915902.jpg?semt=ais_hybrid&w=740&q=80" alt="Testimonial">
                                            <span class="qoute-icon"><i class="icon-26"></i></span>

                                        </div>
                                        <div class="content">
                                            <p>S.N.S.Y College provided me with excellent education and opportunities. The faculty is very supportive and the campus environment is conducive to learning. I'm proud to be an alumnus of this institution.</p>
                                            <div class="rating-icon">
                                                <i class="icon-23"></i>
                                                <i class="icon-23"></i>
                                                <i class="icon-23"></i>
                                                <i class="icon-23"></i>
                                                <i class="icon-23"></i>
                                            </div>
                                            <h5 class="title">Rahul Kumar</h5>
                                            <span class="subtitle">B.Sc Graduate, 2022</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-grid">
                                        <div class="thumbnail">
                                            <img src="https://img.freepik.com/premium-photo/portrait-smiling-young-man-standing-footpath-night_1048944-9237651.jpg?semt=ais_hybrid&w=740&q=80" alt="Testimonial">
                                            <span class="qoute-icon"><i class="icon-26"></i></span>

                                        </div>
                                        <div class="content">
                                            <p>As a student from a rural background, I found S.N.S.Y College to be very welcoming and supportive. The teachers go out of their way to ensure every student understands the concepts. The college truly lives up to its mission of serving backward areas.</p>
                                            <div class="rating-icon">
                                                <i class="icon-23"></i>
                                                <i class="icon-23"></i>
                                                <i class="icon-23"></i>
                                                <i class="icon-23"></i>
                                                <i class="icon-23"></i>
                                            </div>
                                            <h5 class="title">Priya Singh</h5>
                                            <span class="subtitle">B.A Student</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-grid">
                                        <div class="thumbnail">
                                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQvUwN7tC5cXxYGSHJhUX_uytzJURGlcisiEQ&s" alt="Testimonial">
                                            <span class="qoute-icon"><i class="icon-26"></i></span>

                                        </div>
                                        <div class="content">
                                            <p>The B.Com program at S.N.S.Y College gave me practical knowledge that helped me start my own business right after graduation. The commerce department has excellent faculty who are always ready to guide students.</p>
                                            <div class="rating-icon">
                                                <i class="icon-23"></i>
                                                <i class="icon-23"></i>
                                                <i class="icon-23"></i>
                                                <i class="icon-23"></i>
                                                <i class="icon-23"></i>
                                            </div>
                                            <h5 class="title">Amit Sharma</h5>
                                            <span class="subtitle">B.Com Graduate, 2021</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-grid">
                                        <div class="thumbnail">
                                            <img src="https://assets.telegraphindia.com/telegraph/3aef5480-a7f6-4e97-8210-a57e9a215e4e.jpg" alt="Testimonial">
                                            <span class="qoute-icon"><i class="icon-26"></i></span>

                                        </div>
                                        <div class="content">
                                            <p>I completed my M.A in Political Science from S.N.S.Y College and now I'm preparing for civil services. The college library has excellent resources and the faculty provided me with great guidance for my competitive exams preparation.</p>
                                            <div class="rating-icon">
                                                <i class="icon-23"></i>
                                                <i class="icon-23"></i>
                                                <i class="icon-23"></i>
                                                <i class="icon-23"></i>
                                                <i class="icon-23"></i>
                                            </div>
                                            <h5 class="title">Neha Verma</h5>
                                            <span class="subtitle">M.A Graduate, 2020</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Testimonial Area  -->
        <!--=====================================-->
        <!--=      Call To Action Area Start   	=-->
        <!--=====================================-->
      
        <!--=====================================-->
        <!--=      		Team Area Start   		=-->
        <!--=====================================-->
        <!-- Start Team Area  -->
        <div class="edu-team-area team-area-1 gap-tb-text">
            <div class="container">
                <div class="section-title section-center" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                    <span class="pre-title">Instructors</span>
                    <h2 class="title">Course Instructors</h2>
                    <span class="shape-line"><i class="icon-19"></i></span>
                </div>
                <div class="row g-5">
                    <!-- Start Instructor Grid  -->
                    <div class="col-lg-3 col-sm-6 col-12" data-sal-delay="50" data-sal="slide-up" data-sal-duration="800">
                        <div class="edu-team-grid team-style-1">
                            <div class="inner">
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail">
                                        <a href="team-details.html">
                                            <img src="assets/images/team/team-01.webp" alt="team images">
                                        </a>
                                    </div>
                                    <ul class="team-share-info">
                                        <li><a href="#"><i class="icon-share-alt"></i></a></li>
                                        <li><a href="#"><i class="icon-facebook"></i></a></li>
                                        <li><a href="#"><i class="icon-twitter"></i></a></li>
                                        <li><a href="#"><i class="icon-linkedin2"></i></a></li>
                                    </ul>
                                </div>
                                <div class="content">
                                    <h5 class="title"><a href="team-details.html">Jane Seymour</a></h5>
                                    <span class="designation">UI Designer</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Instructor Grid  -->
                    <!-- Start Instructor Grid  -->
                    <div class="col-lg-3 col-sm-6 col-12" data-sal-delay="100" data-sal="slide-up" data-sal-duration="800">
                        <div class="edu-team-grid team-style-1">
                            <div class="inner">
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail">
                                        <a href="team-details.html">
                                            <img src="assets/images/team/team-02.webp" alt="team images">
                                        </a>
                                    </div>
                                    <ul class="team-share-info">
                                        <li><a href="#"><i class="icon-share-alt"></i></a></li>
                                        <li><a href="#"><i class="icon-facebook"></i></a></li>
                                        <li><a href="#"><i class="icon-twitter"></i></a></li>
                                        <li><a href="#"><i class="icon-linkedin2"></i></a></li>
                                    </ul>
                                </div>
                                <div class="content">
                                    <h5 class="title"><a href="team-details.html">Edward Norton</a></h5>
                                    <span class="designation">Web Developer</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Instructor Grid  -->
                    <!-- Start Instructor Grid  -->
                    <div class="col-lg-3 col-sm-6 col-12" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                        <div class="edu-team-grid team-style-1">
                            <div class="inner">
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail">
                                        <a href="team-details.html">
                                            <img src="assets/images/team/team-03.webp" alt="team images">
                                        </a>
                                    </div>
                                    <ul class="team-share-info">
                                        <li><a href="#"><i class="icon-share-alt"></i></a></li>
                                        <li><a href="#"><i class="icon-facebook"></i></a></li>
                                        <li><a href="#"><i class="icon-twitter"></i></a></li>
                                        <li><a href="#"><i class="icon-linkedin2"></i></a></li>
                                    </ul>
                                </div>
                                <div class="content">
                                    <h5 class="title"><a href="team-details.html">Penelope Cruz</a></h5>
                                    <span class="designation">Digital Marketer</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Instructor Grid  -->
                    <!-- Start Instructor Grid  -->
                    <div class="col-lg-3 col-sm-6 col-12" data-sal-delay="200" data-sal="slide-up" data-sal-duration="800">
                        <div class="edu-team-grid team-style-1">
                            <div class="inner">
                                <div class="thumbnail-wrap">
                                    <div class="thumbnail">
                                        <a href="team-details.html">
                                            <img src="assets/images/team/team-04.webp" alt="team images">
                                        </a>
                                    </div>
                                    <ul class="team-share-info">
                                        <li><a href="#"><i class="icon-share-alt"></i></a></li>
                                        <li><a href="#"><i class="icon-facebook"></i></a></li>
                                        <li><a href="#"><i class="icon-twitter"></i></a></li>
                                        <li><a href="#"><i class="icon-linkedin2"></i></a></li>
                                    </ul>
                                </div>
                                <div class="content">
                                    <h5 class="title"><a href="team-details.html">John Travolta</a></h5>
                                    <span class="designation">WordPress Expert</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Instructor Grid  -->
                </div>
            </div>
        </div>
        <!-- End Team Area  -->
        <!--=====================================-->

    <div class="gallery-container">
        <h1>Our Photo Gallery</h1>
        <p style="font-size:18px;">A showcase of the vibrant academic and cultural life at our institution.</p>
        
        <div class="image-grid">
            <div class="image-card">
                <img src="images/campass-gate.jpg" alt="College Campus">
            </div>
            <div class="image-card">
                <img src="images/campass-wide.jpg" alt="Graduation Ceremony">
            </div>
            <div class="image-card">
                <img src="images/campass.jpg" alt="Students in a group">
            </div>
            <div class="image-card">
                <img src="images/front-campas.jpg" alt="Classroom lecture">
            </div>
            <div class="image-card">
                <img src="images/drone-view.jpg" alt="Library with books">
            </div>
            <div class="image-card">
                <img src="images/filed.jpg" alt="Students studying">
            </div>
        </div>
    </div>

    <div id="myLightbox" class="lightbox">
        <span class="close-btn">&times;</span>
        <img class="lightbox-content" id="lightboxImg">
    </div>


        <!--=        Footer Area Start       	=-->
        <!--=====================================-->
        <!-- Start Footer Area  -->
        <?php include('./footer.php') ?>
        <!-- End Footer Area  -->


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
    </script>
</body>


</html>