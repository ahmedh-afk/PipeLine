<?php
include("DBConnection.php");
require("auth.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
    <!-- CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css"
     integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous"
     referrerpolicy="no-referrer">
    <link rel="stylesheet" href="./css/main.css">
    <link rel="stylesheet" href="./css/about.css">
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
                <li class="about-page"> <a href="./About.php">About</a></li>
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
                    <h1>About Us</h1>
                </div>
            </div>
        </div>
    </section>
    <section class="about-body">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="about-body-title">
                            <p>What we are doing</p>
                    <h1>24k Talented people
                        <br> are getting Jobs</h1>
                    </div>
                    <div class="about-body-description">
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
                    <div class="about-body-img">
                        <img src="./images/Khaled.jpg" alt="view image">
                        <div class="about-body-overlay"></div>
                    </div>
                    <div class="support-img-cap-text-center">
                        <p>Since</p>
                        <span>2013</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="Apply-process">
        <div class="container">
            <div class="Apply-process-title">
                <p>Apply process</p>
                <h3>How it works</h3>
            </div>
            <div class="row">
                <div class="col">
                     <span class="logo1">
                       <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <div class="discribtion">
                        <h4>1. Search a job</h4>
                        <P>Search thousands of open roles by title,
                        <br> skill or city, and save the ones that fit.</P>
                    </div>
                </div>
                <div class="col">
                      <span class="logo1">
                       <i class="fa-solid fa-file"></i>
                    </span>
                    <div class="discribtion">
                        <h4>2. Apply for job</h4>
                        <P>Send your CV and a short note in one step.
                        <br> Every listing shows the salary range up front.</P>
                    </div>
                </div>
                <div class="col">
                    <span class="logo1">
                       <i class="fa-solid fa-briefcase"></i>
                    </span>
                    <div class="discribtion">
                        <h4>3. Get your job</h4>
                        <P>Track replies, prepare for interviews and
                        <br> accept the offer that suits you best.</P>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="upload-cv">
        <div class="upload-cv-overlay"></div>
        <div class="container" id="uploadBlock">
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
                    <button class="btn" type="button" id="openCvModalBtn">Upload your CV</button>
                <?php }?>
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
    document.addEventListener("DOMContentLoaded", () => {
  const overlay = document.getElementById("cvModalOverlay");
  const openBtn = document.getElementById("openCvModalBtn");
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
    overlay.classList.add("is-open");
    overlay.setAttribute("aria-hidden", "false");
  };

  const closeModal = () => {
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
  openBtn?.addEventListener("click", openModal);
  closeBtn?.addEventListener("click", closeModal);
  cancelBtn?.addEventListener("click", () => {
    resetFile();
    closeModal();
  });

  overlay?.addEventListener("click", (e) => {
    if (e.target === overlay) closeModal();
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && overlay.classList.contains("is-open")) {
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

      // Update hero button text and close modal after 1.2s
      if (openBtn) openBtn.textContent = "Update your CV";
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