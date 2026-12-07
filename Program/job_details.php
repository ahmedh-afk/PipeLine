<?php 
    require("auth.php"); 
    include("DBConnection.php");
    if(!loggedIn()){
        header("Location: ./login.php");
        exit;
    }

    $jobId = (int)($_GET["job_id"] ?? 0);
    $stmt = $conn->prepare("SELECT * FROM jobs WHERE job_id = ?");
    $stmt->bind_param("i", $jobId);
    $stmt->execute();
    $job = $stmt->get_result()->fetch_assoc();
    if(!$job){ 
        http_response_code(404); 
        exit("Job not found."); 
    }

    function toList($text){   // one <li> per line
        foreach(preg_split('/\R+/', trim((string)$text)) as $line)
            if($line !== '') 
                echo "<li>".htmlspecialchars($line)."</li>";
    }

    function timeAgo($ts){
        $t = $ts ? strtotime($ts) : false;
        if(!$t) return "";
        $d = time() - $t;
        if($d < 3600)  return max(1, floor($d / 60)) . " minutes ago";
        if($d < 86400) return floor($d / 3600) . " hours ago";
        return floor($d / 86400) . " days ago";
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
     <link rel="stylesheet" href="./css/job_details.css">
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
                    <h1>Job Details</h1>
                </div>
            </div>
        </div>
    </section>
    <section class="Details">
            <div class="container">
                <div class="row">
                    <div class="col1">
                        <div class="row">
                            <div class="col">
                                <div class="job-card">
                                    <div class="job-items">
                                        <span class="icon-company">
                                            <img src="./images/company-1.svg" alt="<?= htmlspecialchars($job['company_name']) ?> logo">
                                        </span>
                                        <div class="discription">
                                            <a href="">
                                                <h4><?= htmlspecialchars($job['title']) ?></h4>
                                            </a>
                                            <ul>
                                                <li><?= htmlspecialchars($job['company_name']) ?></li>
                                                <li>
                                                    <?= htmlspecialchars($job['location']) ?>
                                                </li>
                                                <li><?= htmlspecialchars($job['salary_range']) ?></li>
                                            </ul>
                                        </div>
                                    </div>
                    <div class="btn-time">
                        <button class="btn"><?= htmlspecialchars($job['job_nature']) ?></button>
                        <span><?= timeAgo($job['posted_at']) ?></span>
                    </div>
                </div>
            </div>
        </div>
                        <div class="container">
                        <div class="Job-Description">
                            <div class="small-section-tittle">
                                <h4>Job Description</h4>
                            </div>
                           <p><?= nl2br(htmlspecialchars($job['description'])) ?></p>
                        </div>
                        <div class="post-details2">
                            <div class="small-section-tittle">
                                <h4>Required Knowledge, Skills, and Abilities</h4>
                            </div>
                           <ul>
                                <?php toList($job['skills_required']); ?>
                            </ul>
                        </div>
                        <div class="post-details2">
                            <div class="small-section-tittle">
                                <h4>Education + Experience</h4>
                            </div>
                          <ul>
                            <?php toList($job['education_experience']); ?>
                          </ul>
                        </div>
                        </div>
                </div>
                <div class="col2">
                    <div class="post-details3">
                     <div class="small-section-tittle">
                                <h4>Job Overview</h4>
                            </div>
                            <ul>
                              <li>Posted date: 
                                <span><?= date('d M Y', strtotime($job['posted_at'])) ?></span>
                            </li>
                              <li>Location:  
                                <span><?= htmlspecialchars($job['location']) ?></span>
                            </li>
                              <li>Vacancy: 
                                <span><?= (int)$job['vacancy'] ?></span>
                            </li>
                              <li>Job nature: 
                                <span><?= htmlspecialchars($job['job_nature']) ?></span>
                            </li>
                              <li>Salary: 
                                <span><?= htmlspecialchars($job['salary_range']) ?></span>
                            </li>
                               <li>Application deadline: 
                                <span><?= $job['deadline'] ? date('d M Y', strtotime($job['deadline'])) : 'Open' ?></span>
                            </li>
                          </ul>
                         <div class="apply-btn2">
                            <button class="btn" id="applyBtn" data-job-id="<?= (int)$job['job_id'] ?>">Apply Now</button>
                          </div>
                          </div>
                          <div class="post-details4">
                           <div class="small-section-tittle">
                               <h4>Company Information</h4>
                           </div>
                              <span><?= htmlspecialchars($job['company_name']) ?></span>
                              <p><?= htmlspecialchars($job['company_about'] ?? '') ?></p>
                            <ul>
                                <li>Name: <span class="Contact-span"><?= htmlspecialchars($job['company_name'] ?? '') ?></span></li>
                                <li>Web: <span class="Contact-span"><?= htmlspecialchars($job['company_web'] ?? '') ?></span></li>
                                <li>Email: <span class="Contact-span"><?= htmlspecialchars($job['company_email'] ?? '') ?></span></li>
                            </ul>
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
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const applyBtn = document.getElementById('applyBtn');
            if (!applyBtn) return;

            // STEP 1: which job is this page about? (job_details.html?job_id=5)
            const jobId = applyBtn.dataset.jobId ||
                        new URLSearchParams(window.location.search).get('job_id');

            // STEP 2: every look the button can have, in one place
            const STATES = {
                idle:       { text: 'Apply Now',     cls: '',                  disabled: false },
                submitting: { text: 'Submitting...', cls: 'status-submitting', disabled: true  },
                pending:    { text: 'Pending',       cls: 'status-pending',    disabled: true  },
                accepted:   { text: 'Accepted',      cls: 'status-accepted',   disabled: true  },
                rejected:   { text: 'Rejected',      cls: 'status-rejected',   disabled: true  }
            };

            function setState(name) {
                const s = STATES[name];
                applyBtn.textContent = s.text;
                applyBtn.disabled = s.disabled;
                applyBtn.className = ('btn ' + s.cls).trim();   // keep "btn" so styling survives
            }

            // STEP 3: ask the server for this seeker's status on this job
            async function fetchStatus() {
                const res = await fetch(`check_status.php?job_id=${encodeURIComponent(jobId)}`);
                return res.json();                               // {applied:true, status:"pending"}
            }

            // STEP 4: turn a DB status into a button state; poll only while pending
            let pollTimer = null;

            function showStatus(status) {
                const state = (status === 'accepted' || status === 'rejected') ? status : 'pending';
                setState(state);
                if (state === 'pending') {
                    startPolling();
                } else if (pollTimer) {                          // final answer: stop asking
                    clearInterval(pollTimer);
                    pollTimer = null;
                }
            }

            function startPolling() {
                if (pollTimer) return;                           // never run two timers
                pollTimer = setInterval(async () => {
                    try {
                        const data = await fetchStatus();
                        if (data.applied) showStatus(data.status);
                    } catch { /* ignore a temporary network hiccup, try again in 5s */ }
                }, 5000);
            }

            // STEP 5: on page load, restore the button if the user already applied
            if (jobId) {
                fetchStatus()
                    .then(data => { if (data.applied) showStatus(data.status); })
                    .catch(() => {});
            }

            // STEP 6: the click itself: Apply Now -> Submitting... -> Pending
            applyBtn.addEventListener('click', async () => {
                if (!jobId) { alert('Missing job id in the page address.'); return; }

                setState('submitting');
                try {
                    const res = await fetch('apply.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `job_id=${encodeURIComponent(jobId)}`
                    });
                    const data = await res.json();

                    if (data.success) {
                        showStatus(data.status || 'pending');    // Pending + starts polling
                    } else {
                        alert(data.message || 'Could not submit application.');
                        setState('idle');
                    }
                } catch (err) {
                    console.error(err);
                    alert('Network error. Please try again.');
                    setState('idle');
                }
            });
        });
</script>
</body>
</html>