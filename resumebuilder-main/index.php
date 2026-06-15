<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <title>Resume Builder</title>
    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-tale-seo-agency.css">
    <link rel="stylesheet" href="assets/css/owl.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
    <style>
        .templates >h2{
            text-align: left;
            font-size: 2rem;
            padding: 20px;
            color: #6a35ab;
            margin-left: 30px;
            font-weight: 600;
        }
        .templates >p{
            font-size: 20px;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            margin-left: 70px;
            text-align: justify;

        }
        #services{
            margin-bottom: 200px;
        }
        .container-section{
            margin:15px;
            padding:30px;
            display:flex;
            flex-direction: row;
            justify-content: space-evenly;
            align-items: center;
            background-color: #5cbed6;
            }
        .resume-1,.resume-2,.resume-3{
            border: 2px solid black;
            width:400px;
            background-color: azure;
            }
            .resume-1,.resume-2,.resume-3>img{
                padding: 30px;
                border-radius: 7px;
                box-shadow: 10px 11px 24px 0px rgba(0,0,0,0.49);
                -webkit-box-shadow: 10px 11px 24px 0px rgba(0,0,0,0.49);
                -moz-box-shadow: 10px 11px 24px 0px rgba(0,0,0,0.49);   
            }
    </style>
</head>

<body>

    <!-- ***** Preloader Start ***** -->
    <div id="js-preloader" class="js-preloader">
        <div class="preloader-inner">
            <span class="dot"></span>
            <div class="dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
    <!-- ***** Preloader End ***** -->

    <!-- ***** Pre-Header Area Start ***** -->
    <div class="pre-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-sm-9">
                    <div class="left-info"></div>
                </div>
                <div class="col-lg-4 col-sm-3"></div>
            </div>
        </div>
    </div>
    <!-- ***** Pre-Header Area End ***** -->

    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <a href="index.html" class="logo"></a>
                        <ul class="nav">
                            <li class="scroll-to-section"><a href="home.html" class="active">Home</a></li>
                            <li class="scroll-to-section"><a href="service.html">Services</a></li>
                            <li class="scroll-to-section"><a href="templete.html">Templates</a></li>
                             <li class="scroll-to-section"><a href="login.html">Login</a></li>
                             <li  class="scroll-to-section"><a href="faqs.html">FAQ</a></li>
                            <li  class="scroll-to-section"><a href="contact.html">Contact</a></li>
                            
                        </ul>
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ***** Header Area End ***** -->

    <div class="main-banner" id="top">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="caption header-text">
                        <h6>RESUME BUILDER</h6>
                        <div class="line-dec"></div>
                        <h4>Build <em>Your</em> Professional<span>Resume</span> in <em>Minutes!</em></h4>
                        <p>Create a stunning resume in a few simple steps. Just fill in your details, choose a template, and download your resume.</p>
                        <div class="main-button scroll-to-section"><a href="#services">Get Started</a></div>
                        
                        <div class="second-button"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

   
   
    

    <div class="infos section" id="infos">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="main-content">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="left-image">
                                    <img src="assets/images/left-infos.jpg" alt="Information Section">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <section id="contact" class="section">
        <div class="container">
            <h2>Contact Us</h2>
            <form action="contact.php" method="POST">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" class="form-control" id="name" name="name" required />
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" class="form-control" id="email" name="email" required />
                </div>
                <div class="form-group">
                    <label for="message">Message:</label>
                    <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
    </section>
     

   
    <!-- Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/isotope.min.js"></script>
    <script src="assets/js/owl-carousel.js"></script>
    <script src="assets/js/tabs.js"></script>
    <script src="assets/js/popup.js"></script>
    <script src="assets/js/custom.js"></script>
</body>

</html>
