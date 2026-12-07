<?php 
    require("auth.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <!-- CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css"
     integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous"
     referrerpolicy="no-referrer">
    <link rel="stylesheet" href="./css/contact.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
        <div class="container">
            <div class="row">
                <div class="col">
             <div class="logo">
            <span class="icon" >
               <a href="index.php"><img src="./images/logo.png" alt="PipeLineLogo"></a>
            </span>
            <div class="text-logo" >
                <a href="index.php" style="text-decoration: none;"><h1>PipleLine </h1></a>
                <a href="index.php" style="text-decoration: none;"><p>Get your dream job</p></a>
            </div>
        </div>
        </div>
        <div class="col">
            <ul class="nav">
                <li><a href="./index.php">Home</a></li>
                <li> <a href="./About.php">About</a></li>
                <li> <a href="./find-a-job.php">Find a Job</a></li>
                <li class="about-page"><a href="./contact.html">Contact</a></li>
            </ul>
            </div>
            <div class="col">
                <?php if(!loggedIn()){ ?>
                    <a class="btn" href="./login.php">Sign in</a>
                <?php } else {?>
                    <a class="btn" href="./logout.php">Sign Out</a>
                <?php }?>
                <?php if(!loggedIn() || $_SESSION["account_type"]!="seeker"){ ?>
                    <a class="btn" href="">Post a Job</a>
                    <?php if(loggedIn() && $_SESSION["account_type"]=="employer"){?>
                    <a class="btn" href="">View Applications</a>
                    <?php }?>
                <?php }else{?>
                    <a class="btn" href="./index.php#uploadBlock">Upload CV</a>
                <?php }?>
            </div>
            </div>
        </div>
       </nav>
    </header>
    <section class="home">
        <div class="home-overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col">
                    <h1>Contact Us</h1>
                </div>
            </div>
        </div>
    </section>
    <section class="contact">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="contact-title">
                            <p>What we are doing</p>
                    <h1>24k Talented people
                        <br> are getting Jobs</h1>
                    </div>
                    <div class="contact-description">
                            <p>Job Finder matches people with employers that
                        <br> publish real salaries, clear hours and a named hiring
                        <br> manager on every listing.</p>
                        <p>Since 2013 our recruiters have helped designers, developers,
                            <br> marketers and office teams find work they enjoy. Employers
                            <br> post a role in minutes, and candidates hear back within a
                            <br> week, whatever the answer.</p>
                            <button class="btn">Post a Job</button>
                    </div>
                </div>
                <div class="col">
                    <div class="contact-img">
                        <img src="./images/Khaled.jpg" alt="view image">
                        <div class="contact-overlay"></div>
                    </div>
                    <div class="support-img-cap-text-center">
                        <p>Since</p>
                        <span>2013</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="contact-body">
        <div class="container">
            <div class="contact-title">
                        <h2 >Get in Touch</h2>
                </div>
            <div class="row">
                <div class="col1">
                    <form action="" class="contact-form">
                    <label for="massage">
                        <textarea name="massage" id="massage" placeholder="Enter yuor Massage"></textarea>
                    </label>
                    <div class="input-group">
                        <span class="input-icon"><i class="fa-solid fa-user"></i></span>
                         <input type="text" class="text" id="Name" name="Name"
                        placeholder="Enter your Name" autocomplete="given-name" required>
                  </div>
                  <div class="input-group">
                        <span class="input-icon"><i class="fa-solid fa-envelope"></i></i></span>
                         <input type="email" class="text" id="mail" name="mail"
                        placeholder="Enter your Email" autocomplete="given-mail" required>
                  </div>
                  <div class="input-group">
                        <span class="input-icon"><i class="fa-solid fa-briefcase"></i></span>
                         <input type="text" class="text" id="subject" name="subject"
                        placeholder="Enter Subject " required>
                  </div>
                  <button type="submit" class="btn">Send</button>
                    </form>
                </div>
                <div class="col2">
                    <div class="contact-info">
                        <span class="contact-icon">
                            <i class="fa-solid fa-house"></i>
                        </span>
                        <div class="contact-description">
                            <h3>210 Example Street</h3>
                            <p>Suite 4, Springfield, IL 62701</p>
                        </div>
                    </div>
                    <div class="contact-info">
                        <span class="contact-icon">
                            <i class="fa-solid fa-phone"></i>
                        </span>
                        <div class="contact-description">
                            <h3>+1 (555) 010-0142</h3>
                            <p>Mon to Fri 9am to 6pm</p>
                        </div>
                    </div>
                    <div class="contact-info">
                        <span class="contact-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                        <div class="contact-description">
                            <h3>
                                <a href="#">hello@example.com</a>
                            </h3>
                            <p>Send us your query anytime!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="Our-latest-blog">
        <div class="container">
            <div class="Our-latest-blog-title">
                <p>Our latest blog</p>
                <h4>Career Advice</h4>
            </div>
            <div class="row">
                <div class="col">
                        <div class="blog-img">
                            <img src="./images/home-blog1.avif" alt="view image">
                        </div>
                        <div class="blog-body">
                            <p>|   Interviews</p>
                                <h5>
                                    <a href="">Five questions to ask at the end of any interview</a>
                                </h5>
                                <a href="#">Read more »</a>
                         </div>
                </div>
                <div class="col">
                    <div class="blog-img">
                            <img src="./images/home-blog2.avif" alt="view image">
                        </div>
                        <div class="blog-body">
                            <p>|   Careers</p>
                                <h5>
                                    <a href="">How to write a CV that gets read in six seconds</a>
                                </h5>
                                <a href="#">Read more »</a>
                </div>
            </div>
        </div>
    </section>
    <Footer class="end">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="head">
                        <h5>About Us</h5>
                    </div>
                    <div class="body">
                        <p>PipleLine connects people
                        <br> with the companies hiring
                        <br> near them, from a first job to
                        <br> a senior role.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="head">
                        <h5>Contact Info</h5>
                    </div>
                    <div class="body">
                        <ul>
                        <li>
                        <p>Address: 210 Example Street, Suite
                        <br> 4, Springfield</p>
                        </li>
                        <li>
                            <a href="">Phone: +1 (555) 010-0142</a>
                        </li>
                        <li>
                            <a href="">Email: hello@example.com</a>
                        </li>
                    </ul>
                    </div>
                </div>
                <div class="col">
                    <div class="head">
                        <h5>Important Link</h5>
                    </div>
                    <div class="body">
                        <ul>
                        <li>
                        <a href="">Find a Job</a>
                        </li>
                        <li>
                            <a href="">Job Details</a>
                        </li>
                        <li>
                            <a href="">About Us</a>
                        </li>
                        <li>
                            <a href="">Career Blog</a>
                        </li>
                        <li>
                            <a href="">Contact Us</a>
                        </li>
                    </ul>
                    </div>
                </div>
                <div class="col">
                    <div class="head">
                         <h5>Newsletter</h5>
                    </div>
                    <div class="body">
                            <p>Weekly job alerts and career tips.
                        <br> Unsubscribe at any time.</p>
                        <form class="email" method="post" action="https://themebubble.com/demo/webify/organic/?na=s">
                                    <input class="mail" type="email" required placeholder="Enter your Email" id="ne">
                                    <button type="submit" class="btn">
                                        <i class="fa-solid fa-paper-plane"></i>
                                    </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="container1">
            <div class="row">
                <div class="col">
                    <span class="logo-img">
                        <img src="./images/logo.png" alt="">
                    </span>
                </div>
                <div class="col">
                    <span class="num">5000+</span>
                    <p>Open Roles</p>
                </div>
                <div class="col">
                    <span class="num">451</span>
                    <p>Hiring Companies</p>
                </div>
                <div class="col">
                    <span class="num">568</span>
                    <p>Hired This Month</p>
                </div>
            </div>
        </div>
        <hr class="border">
        <div class="container1">
            <div class="row1">
                <div class="col">
                    <p class="fuck">Copyright ©2026 All rights reserved</p>
                </div>
                <div class="col">
                    <p>created by I&A&S&A</p>
                </div>
                <div class="col">
                     <span class="icon-bttn1">
                    <i class="fa-brands fa-facebook"></i>
                </span>
                <span class="icon-bttn2">
                    <i class="fa-brands fa-google"></i>
                </span>
                <span class="icon-bttn3">
                    <i class="fa-brands fa-instagram"></i>
                </span>
               <span class="icon-bttn4">
                <i class="fa-brands fa-x-twitter"></i>
            </span> 
                </div>
            </div>
        </div>
    </Footer>
</body>
</html>