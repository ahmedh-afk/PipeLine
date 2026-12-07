<?php
include("DBConnection.php");
require("auth.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find a Job</title>
    <!-- cdn -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css"
     integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous"
     referrerpolicy="no-referrer">
     <link rel="stylesheet" href="./css/main.css">
     <link rel="stylesheet" href="./css/about.css">
     <link rel="stylesheet" href="./css/find-a-job.css">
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
                <li ><a href="./index.php">Home</a></li>
                <li> <a href="./About.php">About</a></li>
                <li class="home-page"> <a href="./find-a-job.php">Find a Job</a></li>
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
                    <h1>Get your job</h1>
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
                        <h4>Filter Jobs</h4>
                    </div>
                    <form action="" class="search-filter" id="filterForm">
    <div class="select-job">
        <h4>Job Category</h4>
        <label class="select-loc" for="category"></label>
        <select name="category" id="category">
            <option value="">All categories</option>
            <option value="design">Design &amp; Creative</option>
            <option value="development">Design &amp; Development</option>
            <option value="web">Mobile Application</option>
            <option value="it">Information Technology</option>
            <option value="digital builder">Construction</option>
        </select>
    </div>

    <div class="job-type">
        <h4>Job Type</h4>
        <label class="check">
            <input type="checkbox" name="job_type" value="full-time">
            <span></span>Full Time
        </label>
        <label class="check">
            <input type="checkbox" name="job_type" value="part-time">
            <span></span>Part Time
        </label>
        <label class="check">
            <input type="checkbox" name="job_type" value="remote">
            <span></span>Remote
        </label>
        <label class="check">
            <input type="checkbox" name="job_type" value="freelance">
            <span></span>Freelance
        </label>
    </div>

    <div class="select-job">
        <h4>Job Location</h4>
        <label class="select-loc" for="location">
            <select name="loc" id="location">
                <option value="anyLocation">Any Location</option>
                <option value="upperEgypt">Upper Egypt</option>
                <option value="lowerEgypt">Lower Egypt</option>
                <option value="remote">Remote</option>
            </select>
        </label>
    </div>

    <div class="job-experience">
        <h4>Experience</h4>
        <label class="check">
            <input type="checkbox" name="job-experience" value="1-2 Years">
            <span></span>1-2 Years
        </label>
        <label class="check">
            <input type="checkbox" name="job-experience" value="2-3 Years">
            <span></span>2-3 Years
        </label>
        <label class="check">
            <input type="checkbox" name="job-experience" value="3-6 Years">
            <span></span>3-6 Years
        </label>
        <label class="check">
            <input type="checkbox" name="job-experience" value="6+ Years">
            <span></span>6+ Years
        </label>
    </div>

    <div class="Posted-Within">
        <h4>Posted Within</h4>
        <label class="check">
            <input type="checkbox" name="Posted-Within" value="Any">
            <span></span>Any
        </label>
        <label class="check">
            <input type="checkbox" name="Posted-Within" value="Today">
            <span></span>Today
        </label>
        <label class="check">
            <input type="checkbox" name="Posted-Within" value="Last 2 days">
            <span></span>Last 2 days
        </label>
        <label class="check">
            <input type="checkbox" name="Posted-Within" value="Last 3 days">
            <span></span>Last 3 days
        </label>
        <label class="check">
            <input type="checkbox" name="Posted-Within" value="Last 5 days">
            <span></span>Last 5 days
        </label>
        <label class="check">
            <input type="checkbox" name="Posted-Within" value="Last 10 days">
            <span></span>Last 10 days
        </label>
    </div>

    <div class="filter-box">
        <h3>Filter Jobs</h3>
        <input type="range" id="salary" min="0" max="200" value="0">
        <div class="salary-row">
            <span class="label">Salary ($k):</span>
            <output id="min">0</output>
            <span class="to">to</span>
            <output id="max">0</output>
        </div>
        <button type="button" class="apply" id="applyFiltersBtn">APPLY FILTERS</button>
    </div>
</form>
                </div>
                <div class="col2">
                 <div class="container">
                     <div class="row">
                          <div class="col">
                           <div class="job-card" data-region="lowerEgypt" data-category="design" data-type="full-time" data-experience="3-6 Years" data-days="0">
                          <div class="job-items">
                    <span class="icon-company">
                        <img src="./images/company-1.svg" alt="Lumora logo">
                    </span>
                    <div class="discription">
                        <a href="">
                            <h4>Senior Product Designer</h4>
                        </a>
                        <ul>
                            <li>Lumora Studio</li>
                            <li>
                                <i class="fa-solid fa-location-dot"></i>
                                Smart Village,Cairo
                            </li>
                            <li>EGP 55-60k</li>
                        </ul>
                    </div>
                </div>
                <div class="btn-time">
                    <button class="btn">Full Time</button>
                    <span>2 hours ago</span>
                </div>
            </div>
        </div>
    </div>
        </div>
              <div class="container">
            <div class="row">
                <div class="col">
                    <div class="job-card" data-region="remote" data-category="development" data-type="full-time" data-experience="2-3 Years" data-days="0">
                <div class="job-items">
                    <span class="icon-company">
                        <img src="./images/company-2.svg" alt="Lumora logo">
                    </span>
                    <div class="discription">
                        <a href="">
                            <h4>Frontend Developer</h4>
                        </a>
                        <ul>
                            <li>Kestrel Labs</li>
                            <li>
                                <i class="fa-solid fa-location-dot"></i>
                                 Remote
                            </li>
                            <li>EGP 75-95k</li>
                        </ul>
                    </div>
                </div>
                <div class="btn-time">
                    <button class="btn">Full Time</button>
                    <span>5 hours ago</span>
                </div>
            </div>
                </div>
            </div>
        </div>
              <div class="container">
            <div class="row">
                <div class="col">
                    <div class="job-card" data-region="lowerEgypt" data-category="it" data-type="full-time" data-experience="1-2 Years" data-days="1">
                <div class="job-items">
                    <span class="icon-company">
                        <img src="./images/company-3.svg" alt="Lumora logo">
                    </span>
                    <div class="discription">
                        <a href="">
                            <h4>Customer Success Lead</h4>
                        </a>
                        <ul>
                            <li> Tidewell</li>
                            <li>
                                <i class="fa-solid fa-location-dot"></i>
                                Smouha,Alexandria
                            </li>
                            <li>EGP 35-50k</li>
                        </ul>
                    </div>
                </div>
                <div class="btn-time">
                    <button class="btn">Full Time</button>
                    <span>1 Day ago</span>
                </div>
            </div>
                </div>
            </div>
        </div>
              <div class="container">
            <div class="row">
                <div class="col">
                    <div class="job-card" data-region="lowerEgypt" data-category="design" data-type="full-time" data-experience="1-2 Years" data-days="2">
                <div class="job-items">
                    <span class="icon-company">
                        <img src="./images/company-4.svg" alt="Lumora logo">
                    </span>
                    <div class="discription">
                        <a href="">
                            <h4>Marketing Coordinator</h4>
                        </a>
                        <ul>
                            <li>Corvane Group</li>
                            <li>
                                <i class="fa-solid fa-location-dot"></i>
                                Dokki,Giza
                            </li>
                            <li>EGP 45-60k</li>
                        </ul>
                    </div>
                </div>
                <div class="btn-time">
                    <button class="btn">Full Time</button>
                    <span>2 Day ago</span>
                </div>
            </div>
                </div>
            </div>
        </div>
          <div class="container">
            <div class="row">
                <div class="col">
                    <div class="job-card" data-region="lowerEgypt" data-category="design" data-type="full-time" data-experience="1-2 Years" data-days="2">
                <div class="job-items">
                    <span class="icon-company">
                        <img src="./images/company-4.svg" alt="Lumora logo">
                    </span>
                    <div class="discription">
                        <a href="">
                            <h4>Marketing Coordinator</h4>
                        </a>
                        <ul>
                            <li>Corvane Group</li>
                            <li>
                                <i class="fa-solid fa-location-dot"></i>
                                Dokki,Giza
                            </li>
                            <li>EGP 45-60k</li>
                        </ul>
                    </div>
                </div>
                <div class="btn-time">
                    <button class="btn">Full Time</button>
                    <span>2 Day ago</span>
                </div>
            </div>
                </div>
            </div>
        </div>
          <div class="container">
            <div class="row">
                <div class="col">
                    <div class="job-card" data-region="lowerEgypt" data-category="design" data-type="full-time" data-experience="1-2 Years" data-days="2">
                <div class="job-items">
                    <span class="icon-company">
                        <img src="./images/company-4.svg" alt="Lumora logo">
                    </span>
                    <div class="discription">
                        <a href="">
                            <h4>Marketing Coordinator</h4>
                        </a>
                        <ul>
                            <li>Corvane Group</li>
                            <li>
                                <i class="fa-solid fa-location-dot"></i>
                                Dokki,Giza
                            </li>
                            <li>EGP 45-60k</li>
                        </ul>
                    </div>
                </div>
                <div class="btn-time">
                    <button class="btn">Full Time</button>
                    <span>2 Day ago</span>
                </div>
            </div>
                </div>
            </div>
        </div>
          <div class="container">
            <div class="row">
                <div class="col">
                    <div class="job-card" data-region="lowerEgypt" data-category="design" data-type="full-time" data-experience="1-2 Years" data-days="2">
                <div class="job-items">
                    <span class="icon-company">
                        <img src="./images/company-4.svg" alt="Lumora logo">
                    </span>
                    <div class="discription">
                        <a href="">
                            <h4>Marketing Coordinator</h4>
                        </a>
                        <ul>
                            <li>Corvane Group</li>
                            <li>
                                <i class="fa-solid fa-location-dot"></i>
                                Dokki,Giza
                            </li>
                            <li>EGP 45-60k</li>
                        </ul>
                    </div>
                </div>
                <div class="btn-time">
                    <button class="btn">Full Time</button>
                    <span>2 Day ago</span>
                </div>
            </div>
                </div>
            </div>
        </div>
            </div>
                </div>
                    </div>
    </section>
    <section class="pagination">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="single-wrap">
                    <nav class="num-pages">
                        <ul class="pagination-list">
                            <li class="page-item active"><a class="page-link" href="./find-a-job.php">01</a></li>
                            <li class="page-item"><a class="page-link" href="job_listing.php">02</a></li>
                        </ul>
                    </nav>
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
    <!-- Filter Jobs Script -->
    <script>
    (() => {
        const form = document.getElementById("filterForm");
        const col2 = document.querySelector(".Recent-jobs .col2");
        const salary = document.getElementById("salary");
        const minOut = document.getElementById("min");
        const maxOut = document.getElementById("max");
        const applyBtn = document.getElementById("applyFiltersBtn");
        if (!form || !col2) return;

        // "Posted within" label -> max age in days
        const POSTED_DAYS = { "Any": Infinity, "Today": 0, "Last 2 days": 2,
                              "Last 3 days": 3, "Last 5 days": 5, "Last 10 days": 10 };

        const clean = (s) => (s || "").replace(/\s+/g, " ").trim().toLowerCase();

        // Coming from the home-page search bar: find-a-job.php?q=designer&loc=remote
        const params = new URLSearchParams(window.location.search);
        let keyword = (params.get("q") || "").trim();   // set by the home-page search bar
        const wantedLoc = params.get("loc");
        if ([...form.elements["loc"].options].some((o) => o.value === wantedLoc)) {
            form.elements["loc"].value = wantedLoc;
        }

        // Read each card once. Salary is parsed from the "EGP 55-60k" text.
        const jobs = [...col2.querySelectorAll(".job-card")].map((card) => {
            const salaryText = card.querySelector(".discription li:last-child")?.textContent || "";
            const m = salaryText.match(/(\d+(?:\.\d+)?)(?:\s*-\s*(\d+(?:\.\d+)?))?\s*k/i);
            return {
                wrap: card.closest(".container"),            // the element we show / hide
                haystack: clean(
                    (card.querySelector("h4")?.textContent || "") + " " +
                    (card.querySelector(".discription li")?.textContent || "") + " " +     // company
                    (card.querySelector(".fa-location-dot")?.parentElement.textContent || "")  // city
                ),
                region:     card.dataset.region     || "",
                category:   card.dataset.category   || "",
                type:       card.dataset.type       || "",
                experience: card.dataset.experience || "",
                days:       Number(card.dataset.days ?? Infinity),
                salaryMax:  m ? Number(m[2] ?? m[1]) : null,  // in thousands
            };
        });

        // Result count + "no results" box
        const info = document.createElement("p");
        info.className = "results-info";
        col2.prepend(info);

        const empty = document.createElement("div");
        empty.className = "no-results is-hidden";
        empty.innerHTML = '<p>No jobs match your filters.</p>' +
                          '<button type="button" class="btn">Clear filters</button>';
        col2.appendChild(empty);
        empty.querySelector("button").addEventListener("click", () => {
            form.reset();
            keyword = "";
            history.replaceState(null, "", window.location.pathname);   // drop ?q=&loc= from the URL
            applyFilters();
        });

        const checked = (name) =>
            [...form.querySelectorAll('input[name="' + name + '"]:checked')].map((i) => i.value);

        function applyFilters() {
            const words    = clean(keyword).split(" ").filter(Boolean);
            const category = form.elements["category"].value;
            const loc      = form.elements["loc"].value;
            const types    = checked("job_type");
            const exps     = checked("job-experience");
            const posted   = checked("Posted-Within").map((v) => POSTED_DAYS[v]);
            const maxDays  = posted.length ? Math.max(...posted) : Infinity;  // "Any" => Infinity
            const minSalary = Number(salary.value);

            minOut.textContent = minSalary;
            maxOut.textContent = salary.max;

            let shown = 0;
            jobs.forEach((j) => {
                const match =
                    words.every((w) => j.haystack.includes(w)) &&
                    (!category || j.category === category) &&
                    (loc === "anyLocation" || j.region === loc) &&
                    // a job in a "remote" location also counts as a Remote job type
                    (!types.length || types.includes(j.type) ||
                        (types.includes("remote") && j.region === "remote")) &&
                    (!exps.length || exps.includes(j.experience)) &&
                    j.days <= maxDays &&
                    (minSalary === 0 || (j.salaryMax !== null && j.salaryMax >= minSalary));

                j.wrap.classList.toggle("is-hidden", !match);
                if (match) shown++;
            });

            info.textContent = "Showing " + shown + " of " + jobs.length + " jobs" +
                (keyword ? ' for "' + keyword + '"' : "");
            empty.classList.toggle("is-hidden", shown !== 0);
        }

        form.addEventListener("input",  applyFilters);   // live filtering
        form.addEventListener("change", applyFilters);
        form.addEventListener("submit", (e) => e.preventDefault());
        applyBtn?.addEventListener("click", () => {
            applyFilters();
            if (window.innerWidth < 992) col2.scrollIntoView({ behavior: "smooth" });
        });

        applyFilters();   // also handles browsers restoring form state on refresh
    })();
    </script>
</body>
</html>