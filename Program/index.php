<?php
include("DBConnection.php");
require("auth.php");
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
     <link rel="stylesheet" href="./css/main.css">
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
                <li class="home-page"><a href="./index.php">Home</a></li>
                <li> <a href="./About.php">About</a></li>
                <li> <a href="./find-a-job.php">Find a Job</a></li>
                <li> <a href="./contact.php">Contact</a></li>
            </ul>
            </div>
            <div class="col">
                <?php if(!loggedIn()){ ?>
                <a class="btn" href="./login.php">Sign in</a>
                <?php } else {?>
                <a class="loggedUser" style="margin:0; font-size:17px; font-weight:600; color:#fff;"><?=$_SESSION["username"]?></a>
                <a class="btn" href="./logout.php">Sign Out</a>
                <?php }?>
                <?php if(!loggedIn() || $_SESSION["account_type"]!="seeker"){ ?>
                    <a class="btn" href="Post-a-job.php">Post a Job</a>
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
        <video class="home-video" autoplay muted loop playsinline>
        <source src="./Images/7643457-uhd_4096_2160_25fps.mp4" type="video/mp4">
    </video>
    <div class="home-overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="titel-home">
                        <h1>Find the job that fits the life you want</h1>
                        <p>Browse thousands of openings from employers hiring right now, and apply in minutes.</p>
                            <form action="job_listing.php" class="check-box" method="get">
                               <div class="input-form">
                                <label for="jobs"></label>
                                <input type="text" name="jobSearch" id="jobs" placeholder="Job title or keyword" data-search-title>
                               </div>
                               <div class="select-form">
                                <label class="select-loc" for="location"></label>
                                    <select name="loc" id="location" data-location>
                                        <option value="anyLocation">Any Location</option>
                                        <option value="upperEgypt">Upper Egypt</option>
                                        <option value="lowerEgypt">Lower Egypt</option>
                                        <option value="remote">Remote</option>
                                    </select>
                                    </div>
                                    <div class="search-form">
                                        <button class="btn" type="submit">Find Job</button>
                               </div>
                            </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="Popular-categories">
        <div class="container">
            <div class="Popular-categories-title">
                <p>Popular categories</p>
                <h2>Browse Top Categories</h2>
            </div>
            <div class="row">
                <div class="col">
                    <span class="logo1">
                        <i class="fa-solid fa-palette"></i>
                    </span>
                    <div class="discribtion">
                    <h2>
                        <a href="./find-a-job.php">Design & Creative</a>
                    </h2>
                    <span class="num">(653)</span>
                    </div>
                </div>
                <div class="col">
                     <span class="logo1">
                        <i class="fa-solid fa-code"></i>
                    </span>
                    <div class="discribtion">
                    <h2>
                        <a href="./find-a-job.php">Design & Development</a>
                    </h2>
                    <span class="num">(518)</span>
                    </div>
                </div>
                <div class="col">
                     <span class="logo1">
                       <i class="fa-solid fa-chart-column"></i>
                    </span>
                    <div class="discribtion">
                    <h2>
                        <a href="./find-a-job.php">Sales & Marketing</a>
                    </h2>
                    <span class="num">(742)</span>
                    </div>
                </div>
                <div class="col">
                     <span class="logo1">
                       <i class="fa-solid fa-mobile"></i>
                    </span>
                    <div class="discribtion">
                    <h2>
                        <a href="./find-a-job.php">Mobile Application</a>
                    </h2>
                    <span class="num">(306)</span>
                    </div>
                </div>
                <div class="col">
                     <span class="logo1">
                       <i class="fa-solid fa-helmet-safety"></i>
                    </span>
                    <div class="discribtion">
                    <h2>
                        <a href="./find-a-job.php">Construction</a>
                    </h2>
                    <span class="num">(289)</span>
                    </div>
                </div>
                <div class="col">
                     <span class="logo1">
                        <i class="fa-solid fa-microchip"></i>
                    </span>
                    <div class="discribtion">
                    <h2>
                        <a href="./find-a-job.php">Information Technology</a>
                    </h2>
                    <span class="num">(864)</span>
                    </div>
                </div>
                <div class="col">
                     <span class="logo1">
                        <i class="fa-solid fa-building"></i>
                    </span>
                    <div class="discribtion">
                    <h2>
                        <a href="./find-a-job.php">Real Estate</a>
                    </h2>
                    <span class="num">(197)</span>
                    </div>
                    </div>
                <div class="col">
                     <span class="logo1">
                        <i class="fa-solid fa-pen"></i>
                    </span>
                    <div class="discribtion">
                    <h2>
                        <a href="./find-a-job.php">Content Writer</a>
                    </h2>
                    <span class="num">(231)</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="btnn">
            <button class="btn" type="button" id="browseSectorBtn">Browse All Sectors</button>
        </div>
    </section>
    <section class="upload-cv" >
        <div class="upload-cv-overlay" id="uploadBlock"></div>
        <div class="container">
            <div class="row">
            <div class="col">
            <?php if(!loggedIn()){ ?>
                <p>Stand out to employers</p>
                <h2> Make a Difference with Your Online Resume!</h2>    
                <a class="btn" href="./sign-up.php">Upload your CV</a>
            <?php }elseif(loggedIn() && $_SESSION["account_type"]!="seeker"){?>
                <p>Be Part Of The Change</p>
                <h2>Post Your Jobs!</h2>
                <a class="btn" href="./post-a-job.php">Post A Job</a>
            <?php }else{?>
                <p>Stand out to employers</p>
                <h2> Make a Difference with Your Online Resume!</h2>    
                <button class="btn" id="openCvModalBtn" type="button">Upload your CV</button>
            <?php }?>
            </div>
            </div>
        </div>
    </section>
    <section class="Recent-jobs" id="recentJobsSection">
        <div class="Recent-jobs-title">
            <p id="jobsSubtitle">Recent jobs</p>
            <h3 id="jobsHeading">Featured Jobs</h3>
        </div>
        <div id="jobsList">
       <div class="container">
    <div class="row">
        <div class="col">
             <div class="job-card">
                <div class="job-items">
                    <span class="icon-company">
                        <img src="./images/company-1.svg" alt="Lumora logo">
                    </span>
                    <div class="discription">
                        <a href="./job_details.php">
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
                    <div class="job-card">
                <div class="job-items">
                    <span class="icon-company">
                        <img src="./images/company-2.svg" alt="Lumora logo">
                    </span>
                    <div class="discription">
                        <a href="./job_details.php">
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
                    <div class="job-card">
                <div class="job-items">
                    <span class="icon-company">
                        <img src="./images/company-3.svg" alt="Lumora logo">
                    </span>
                    <div class="discription">
                        <a href="./job_details.php">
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
                    <div class="job-card">
                <div class="job-items">
                    <span class="icon-company">
                        <img src="./images/company-4.svg" alt="Lumora logo">
                    </span>
                    <div class="discription">
                        <a href="./job_details.php">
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
    <section class="Our-latest-blog">
        <div class="container">
            <div class="Our-latest-blog-title">
                <p>Our latest blog</p>
                <h4>Career advice</h4>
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
    <!-- Modal for CV Upload -->
    <div class="pl-modal-overlay" id="cvModalOverlay" aria-hidden="true">
  <div class="pl-modal" role="dialog" aria-modal="true" aria-labelledby="cvModalTitle">
    
    <div class="pl-modal-header">
      <div class="pl-modal-title-group">
        <span class="pl-accent-dot" aria-hidden="true"></span>
        <h2 class="pl-modal-title" id="cvModalTitle">Upload CV</h2>
      </div>
      <button type="button" class="pl-close-btn" id="closeCvModalBtn" aria-label="Close modal">
        &times;
      </button>
    </div>
    <form class="pl-modal-body" id="cvUploadForm">
      <label class="pl-dropzone" id="cvDropzone" for="cvFileInput">
        <input
          type="file"
          id="cvFileInput"
          name="cv_file"
          accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
          hidden
        />

        <div class="pl-dropzone-icon" aria-hidden="true">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="17 8 12 3 7 8"/>
            <line x1="12" y1="3" x2="12" y2="15"/>
          </svg>
        </div>

        <p class="pl-dropzone-text">
          Drop your CV here or <span class="pl-link-text">click to upload</span>
        </p>
        <p class="pl-dropzone-subtext">PDF, DOC, or DOCX &bull; Max 5 MB</p>
      </label>

      <!-- Selected File Preview -->
      <div class="pl-file-preview" id="cvFilePreview" hidden>
        <div class="pl-file-info">
          <span class="pl-file-badge" id="cvFileExt">PDF</span>
          <div class="pl-file-meta">
            <span class="pl-file-name" id="cvFileName">resume.pdf</span>
            <span class="pl-file-size" id="cvFileSize">1.2 MB</span>
          </div>
        </div>
        <button type="button" class="pl-remove-btn" id="removeCvFileBtn">Remove</button>
      </div>

      <!-- Status Message (Error or Success) -->
      <p class="pl-status-msg" id="cvStatusMsg" role="alert" hidden></p>

      
      <div class="pl-modal-footer">
        <button type="button" class="pl-btn pl-btn-ghost" id="cancelCvModalBtn">Cancel</button>
        <button type="submit" class="pl-btn pl-btn-primary" id="submitCvBtn" disabled>Save CV</button>
      </div>
    </form>

  </div>
</div>
    <script>
        // Making the "Browse All Sectors" button navigate to the "find-a-job.php" page
  const browseSectorBtn = document.getElementById("browseSectorBtn");
  if (browseSectorBtn) {
    browseSectorBtn.addEventListener("click", () => {
      window.location.href = "find-a-job.php";
    });
  }

// Search Title and Location Dropdown
  // The hero form submits (GET) to job_listing.php, which filters the jobs there.



//  Popup Modal for CV Upload
  document.addEventListener("DOMContentLoaded", () => {
    const overlay = document.getElementById("cvModalOverlay");
    // Targets both the banner button (#openCvModalBtn) and navbar link (href="#uploadBlock")
    const openBtns = document.querySelectorAll('#openCvModalBtn, a[href="#uploadBlock"]');
    const closeBtn = document.getElementById("closeCvModalBtn");
    const cancelBtn = document.getElementById("cancelCvModalBtn");

    const uploadForm = document.getElementById("cvUploadForm");
    const dropzone = document.getElementById("cvDropzone");
    const fileInput = document.getElementById("cvFileInput");
    const filePreview = document.getElementById("cvFilePreview");
    const fileNameEl = document.getElementById("cvFileName");
    const fileSizeEl = document.getElementById("cvFileSize");
    const fileExtEl = document.getElementById("cvFileExt");
    const removeFileBtn = document.getElementById("removeCvFileBtn");
    const statusMsgEl = document.getElementById("cvStatusMsg");
    const submitBtn = document.getElementById("submitCvBtn");

    const ALLOWED_EXTS = ["pdf", "doc", "docx"];
    const MAX_BYTES = 5 * 1024 * 1024; // 5 MB
    let selectedFile = null;

    const openModal = () => {
      if (!overlay) return;
      overlay.classList.add("is-open");
      overlay.setAttribute("aria-hidden", "false");
    };

    const closeModal = () => {
      if (!overlay) return;
      overlay.classList.remove("is-open");
      overlay.setAttribute("aria-hidden", "true");
    };

    const showStatus = (message, type = "error") => {
      statusMsgEl.textContent = message;
      statusMsgEl.className = `pl-status-msg is-${type}`;
      statusMsgEl.hidden = false;
    };

    const resetFile = () => {
      selectedFile = null;
      fileInput.value = "";
      filePreview.hidden = true;
      statusMsgEl.hidden = true;
      submitBtn.disabled = true;
      submitBtn.textContent = "Save CV";
    };

    const formatBytes = (bytes) => {
      if (bytes < 1024) return `${bytes} B`;
      if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
      return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
    };

    const handleFile = (file) => {
      statusMsgEl.hidden = true;
      if (!file) return;

      const ext = file.name.split(".").pop().toLowerCase();
      if (!ALLOWED_EXTS.includes(ext)) {
        resetFile();
        showStatus("Please upload a valid PDF, DOC, or DOCX file.", "error");
        return;
      }

      if (file.size > MAX_BYTES) {
        resetFile();
        showStatus("File exceeds the 5 MB limit.", "error");
        return;
      }

      selectedFile = file;
      fileExtEl.textContent = ext.toUpperCase();
      fileNameEl.textContent = file.name;
      fileSizeEl.textContent = formatBytes(file.size);
      filePreview.hidden = false;
      submitBtn.disabled = false;
    };

    // Open & Close Modal
    openBtns.forEach((btn) => {
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        openModal();
      });
    });

    closeBtn?.addEventListener("click", closeModal);
    cancelBtn?.addEventListener("click", () => {
      resetFile();
      closeModal();
    });

    overlay?.addEventListener("click", (e) => {
      if (e.target === overlay) closeModal();
    });

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && overlay?.classList.contains("is-open")) {
        closeModal();
      }
    });

    // File Selection & Drag-and-Drop
    fileInput?.addEventListener("change", () => {
      handleFile(fileInput.files[0]);
    });

    ["dragenter", "dragover"].forEach((evt) => {
      dropzone?.addEventListener(evt, (e) => {
        e.preventDefault();
        dropzone.classList.add("is-dragover");
      });
    });

    ["dragleave", "drop"].forEach((evt) => {
      dropzone?.addEventListener(evt, (e) => {
        e.preventDefault();
        dropzone.classList.remove("is-dragover");
      });
    });

    dropzone?.addEventListener("drop", (e) => {
      const droppedFile = e.dataTransfer?.files[0];
      if (droppedFile) handleFile(droppedFile);
    });

    removeFileBtn?.addEventListener("click", resetFile);

    // Async Upload via fetch()
    uploadForm?.addEventListener("submit", async (e) => {
      e.preventDefault();
      if (!selectedFile) return;

      const formData = new FormData();
      formData.append("cv_file", selectedFile);

      submitBtn.disabled = true;
      submitBtn.textContent = "Uploading...";
      statusMsgEl.hidden = true;

      try {
        const response = await fetch("upload_cv.php", {
          method: "POST",
          body: formData,
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
          throw new Error(result.message || "Upload failed. Please try again.");
        }

        showStatus(result.message || "CV uploaded successfully!", "success");
        submitBtn.textContent = "Saved";

        openBtns.forEach((btn) => {
          btn.textContent = "Update CV";
        });

        setTimeout(() => {
          resetFile();
          closeModal();
        }, 1200);

      } catch (error) {
        showStatus(error.message, "error");
        submitBtn.disabled = false;
        submitBtn.textContent = "Save CV";
      }
    });
  });
</script>
</body>
</html>