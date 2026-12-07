<?php
// DEV ONLY: remove these 3 lines when the site goes live
ini_set('display_errors', 1);
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

require("auth.php");
include("DBConnection.php");

// Only logged-in employers can post
if (!loggedIn() || ($_SESSION["account_type"] ?? "") !== "employer") {
    header("Location: ./login.php");
    exit;
}

// 55000 -> "55", 7500 -> "7.5"
function numTrim($n) {
    return rtrim(rtrim(number_format($n / 1000, 1, '.', ''), '0'), '.');
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title    = trim($_POST["job-name"] ?? "");
    $company  = trim($_POST["company-name"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $type     = $_POST["job_nature"] ?? "";
    $category = $_POST["sector"] ?? "";
    $exp      = $_POST["experience"] ?? "";
    $min      = (int)($_POST["salary-min"] ?? 0);
    $max      = (int)($_POST["salary-max"] ?? 0);
    $desc     = trim($_POST["job-description"] ?? "");
    $know     = trim($_POST["skills_required"] ?? "");
    $edu      = trim($_POST["education-experience"] ?? "");
    $vacancy  = (int)($_POST["Vacancy"] ?? 1);
    $deadline = $_POST["Application-deadline"] ?? "";
    $comp     = trim($_POST["company_about"] ?? "");
    $web      = trim($_POST["company-web"] ?? "");
    $email    = trim($_POST["company-email"] ?? "");

    if (!in_array($type, ["Full time", "Part time", "Remote"], true)) {
        $error = "Invalid job type.";
    } elseif (!in_array($category, ["design", "development", "web", "it", "digital builder"], true)) {
        $error = "Invalid category.";
    } elseif (!in_array($exp, ["1-2 Years", "2-3 Years", "3-6 Years", "6+ Years"], true)) {
        $error = "Invalid experience level.";
    } elseif ($max < $min) {
        $error = "Max salary must be greater than min salary.";
    } else {
        $salaryRange = "EGP " . numTrim($min) . "-" . numTrim($max) . "numTrim";
        $employerId  = $_SESSION["user_id"];

        try {
            $stmt = $conn->prepare(
                "INSERT INTO jobs (employer_id, company_name, company_about, company_web, company_email,
                                   title, sector, description, skills_required, education_experience,
                                   location, job_nature, experience, vacancy, salary_range, deadline, posted_at)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?, NOW())"
            );

            $types = "i" . str_repeat("s", 12) . "i" . "ss";   // 16 values

            $stmt->bind_param($types,
                $employerId, $company, $comp, $web, $email,
                $title, $category, $desc, $know, $edu,
                $location, $type, $exp, $vacancy, $salaryRange, $deadline);

            $stmt->execute();
            header("Location: ./job_listing.php");
            exit;
        } catch (mysqli_sql_exception $e) {
            $error = "Couldn`t Save Job, Try Again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PipleLine</title>
    <!-- cdn -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css"
     integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous"
     referrerpolicy="no-referrer">
     <link rel="stylesheet" href="./css/Post-a-job.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
        <div class="container">
            <div class="row">
                <div class="col">
             <div class="logo">
            <span class="icon">
                <img src="./images/logo.png" alt="">
            </span>
            <div class="text-logo">
                <h1>PipleLine</h1>
            <p>Get your dream job</p>
            </div>
        </div>
        </div>
        <div class="col">
            <ul class="nav">
                <li><a href="./index.php">Home</a></li>
                <li> <a href="./About.php">About</a></li>
                <li> <a href="./find-a-job.php">Find a Job</a></li>
                <li> <a href="./contact.php">Contact</a></li>
            </ul>
            </div>
            <div class="col">
                <a class="btn" href="./logout.php">Sign Out</a>
                <a class="btn" href="./Post-a-job.php">Post a Job</a>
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
                    <h1>Job Posting</h1>
                </div>
            </div>
        </div>
    </section>
    <section class="job-posting">
        <div class="container">
            <div class="row">
                <div class="col1">
                   <form action="" method="post" class="job-details" id="job-form">
                        <?php if ($error): ?>
                            <p class="error" style="color:#c0392b;margin-bottom:12px;">
                                <?= htmlspecialchars($error) ?>
                            </p>
                        <?php endif; ?>

                        <div class="input-group">
                            <span class="input-icon"><i class="fa-solid fa-briefcase"></i></span>
                            <input type="text" class="text" id="job-name" name="job-name"
                                placeholder="Job Title" required>
                        </div>

                        <div class="input-group">
                            <span class="input-icon"><i class="fa-solid fa-building"></i></span>
                            <input type="text" class="text" id="company-name" name="company-name"
                                placeholder="Company Name" required>
                        </div>

                        <div class="input-group">
                            <span class="input-icon"><i class="fa-solid fa-location-dot"></i></span>
                            <input type="text" class="text" id="location" name="location"
                                placeholder="Location" required>
                        </div>

                        <div class="input-group">
                            <span class="input-icon"><i class="fa-solid fa-clock"></i></span>
                            <select class="text" id="job-type" name="job_nature" required>
                                <option value="" disabled selected>Job Type</option>
                                <option>Full Time</option>
                                <option>Part Time</option>
                                <option>Remote</option>
                            </select>
                        </div>

                        <div class="input-group">
                            <span class="input-icon"><i class="fa-solid fa-layer-group"></i></span>
                            <select class="text" id="sector" name="sector" required>
                                <option value="" disabled selected>Category</option>
                                <option value="design">Design &amp; Creative</option>
                                <option value="development">Design &amp; Development</option>
                                <option value="web">Mobile Application</option>
                                <option value="it">Information Technology</option>
                                <option value="digital builder">Construction</option>
                            </select>
                        </div>

                        <div class="input-group">
                            <span class="input-icon"><i class="fa-solid fa-chart-line"></i></span>
                            <select class="text" id="experience" name="experience" required>
                                <option value="" disabled selected>Experience</option>
                                <option>1-2 Years</option>
                                <option>2-3 Years</option>
                                <option>3-6 Years</option>
                                <option>6+ Years</option>
                            </select>
                        </div>

                        <div class="salary-row">
                            <div class="input-group">
                                <span class="input-icon"><i class="fa-solid fa-money-bill"></i></span>
                                <input type="number" class="text" id="salary-min" name="salary-min"
                                    placeholder="Min Salary" min="0" required>
                            </div>
                            <div class="input-group">
                                <span class="input-icon"><i class="fa-solid fa-money-bill-wave"></i></span>
                                <input type="number" class="text" id="salary-max" name="salary-max"
                                    placeholder="Max Salary" min="0" required>
                            </div>
                        </div>

                        <div class="field">
                            <label for="job-description">Job Description</label>
                            <textarea id="job-description" name="job-description" rows="5"
                                placeholder="Describe the role and responsibilities..." required></textarea>
                        </div>

                        <div class="field">
                            <label for="required-knowledge">Required Knowledge</label>
                            <textarea id="required-knowledge" name="skills_required" rows="5"
                                placeholder="Skills and tools needed (one per line)..." required></textarea>
                        </div>

                        <div class="field">
                            <label for="education-experience">Education &amp; Experience</label>
                            <textarea id="education-experience" name="education-experience" rows="5"
                                placeholder="Degree and years of experience (one per line)..." required></textarea>
                        </div>

                        <div class="field">
                            <label for="comp-description">Company Description</label>
                            <textarea id="comp-description" name="company_about" rows="4"
                                placeholder="Tell applicants about your company..." required></textarea>
                        </div>

                        <div class="input-group">
                            <span class="input-icon"><i class="fa-solid fa-globe"></i></span>
                            <input type="text" class="text" name="company-web" placeholder="Company Website">
                        </div>

                        <div class="input-group">
                            <span class="input-icon"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" class="text" name="company-email" placeholder="Company Email">
                        </div>

                        <button type="submit" class="btn submit-btn">Post Job</button>
                    </form>
                </div>

                <div class="col2">
                    <div class="Job-Overview">
                        <div class="Overview">
                            <div class="field">
                                <label for="Vacancy">Vacancy</label>
                                <div class="input-group">
                                    <span class="input-icon"><i class="fa-solid fa-users"></i></span>
                                    <input type="number" class="text" id="Vacancy" name="Vacancy" min="1" required form="job-form">
                                </div>
                            </div>

                            <div class="field">
                                <label for="Application-deadline">Application deadline</label>
                                <div class="input-group">
                                    <span class="input-icon"><i class="fa-solid fa-hourglass-end"></i></span>
                                    <input type="date" class="text" id="Application-deadline" name="Application-deadline" required form="job-form">
                                </div>
                            </div>
                        </div>
                    </div>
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