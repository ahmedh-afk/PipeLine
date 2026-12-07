<?php
    require("auth.php"); 
    include("DBConnection.php");
    if(!loggedIn()){
        header("Location: login.php");
        exit;
    }
    if($_SESSION["account_type"] != "employer"){
        header("Location: index.php");
        exit;    
    }
    $stmt = $conn->prepare("SELECT a.*, u.username
                            FROM application a
                            JOIN users u ON u.user_id = a.seeker_id
                            JOIN jobs j ON j.job_id = a.job_id
                            WHERE j.employer_id = ?
                            ORDER BY a.application_id DESC
                          ");
    $stmt->bind_param("i", $_SESSION["user_id"]);
    $stmt->execute();
    $result = $stmt->get_result(); 
    $status=NULL;
        
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Application</title>
    <!-- cdn -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css"
     integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous"
     referrerpolicy="no-referrer">
     <link rel="stylesheet" href="./css/view-app.css">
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
                <li ><a href="./index.php">Home</a></li>
                <li> <a href="./About.php">About</a></li>
                <li> <a href="./find-a-job.php">Find a Job</a></li>
                <li> <a href="./contact.php">Contact</a></li>
            </ul>
            </div>
            <div class="col">
                <?php if(!loggedIn()){ ?>
                <a class="btn" href="./login.php">Sign in</a>
                <?php } else {?>
                <a class="btn" href="./logout.php">Sign Out</a>
                <?php }?>
                <?php if(!loggedIn() || $_SESSION["account_type"]!="seeker"){ ?>
                    <a class="btn" href="./Post-a-job.php">Post a Job</a>
                    <?php if(loggedIn() && $_SESSION["account_type"]=="employer"){?>
                    <a class="btn" href="./view-app.php">View Applications</a>
                    <?php }?>
                <?php }else{?>
                    <a class="btn" href="#uploadBlock">Upload CV</a>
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
                    <h1>View Applications</h1>
                </div>
            </div>
        </div>
    </section>
    <section class="Recent-jobs">
        <div class="container">
            <div class="row">
                <div class="col1">
                    <div class="title-form">
                        <span class="icon-form">
                            <i class="fa-solid fa-bars-staggered"></i>
                        </span>
                        <h4>Filter Applications</h4>
                    </div>
                    <form action="" class="search-filter">
                       <div class="filter-box">
                                 <h3>Filter Jobs</h3>
                                 <input type="range" id="salary" min="0" max="200" value="0">
                            <div class="salary-row">
                                     <span class="label">Salary ($k):</span>
                                     <output id="min">0</output>
                                    <span class="to">to</span>
                                    <output id="max">0</output>
                            </div>
                            <button type="button" class="apply">APPLY FILTERS</button>
                       </div>
                    </form>
                </div>
                
                <div class="col2">
                <?php while($row = $result->fetch_assoc()){ ?>
                    <div class="container">
                        <div class="row">
                            <div class="col">
                                <div class="job-card">
                                    <div class="job-items">
                                        <span class="icon-user">
                                            <img src="./images/defaultUser.png" alt="userLogo">
                                        </span>
                                        <div class="discription">
                                            <h4 class="name"><?= htmlspecialchars($row["username"]) ?></h4>
                                            <ul>
                                                <li><button class="cvbtn">View CV</button></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="btn-Status">
                                        <span class="app-status-label status-<?= htmlspecialchars($row["status"]) ?>">
                                            <?= ucfirst(htmlspecialchars($row["status"])) ?>
                                        </span>
                                        <button class="btn accbtn status-action-btn"
                                                data-app-id="<?= (int)$row["application_id"] ?>" data-status="accepted">Accept</button>
                                        <button class="btn decbtn status-action-btn"
                                                data-app-id="<?= (int)$row["application_id"] ?>" data-status="rejected">Decline</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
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
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.status-action-btn').forEach(button => {
                button.addEventListener('click', async () => {
                    // STEP 1: find the card this button lives in and what it should do
                    const card          = button.closest('.job-card');
                    const cardButtons   = card.querySelectorAll('.status-action-btn');
                    const label         = card.querySelector('.app-status-label');
                    const applicationId = button.dataset.appId;
                    const newStatus     = button.dataset.status;    // 'accepted' or 'rejected'

                    // STEP 2: lock both buttons so it can't be clicked twice
                    cardButtons.forEach(b => b.disabled = true);

                    try {
                        // STEP 3: tell the server
                        const res = await fetch('updateStatus.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: `application_id=${encodeURIComponent(applicationId)}&status=${encodeURIComponent(newStatus)}`
                        });
                        const raw = await res.text();
                        
                    const data = JSON.parse(raw);

                        if (data.success) {
                            // STEP 4: show the result on the employer's card
                            label.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
                            label.className = 'app-status-label status-' + newStatus;
                        } else {
                            alert(data.message || 'Failed to update status.');
                            cardButtons.forEach(b => b.disabled = false);
                        }
                    } catch (err) {
                        console.error('Error updating status:', err);
                        alert('Network error while updating status.');
                        cardButtons.forEach(b => b.disabled = false);
                    }
                });
            });
        });
    </script>
</body>
</html>