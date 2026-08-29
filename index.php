<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KLD Student Project Submission Portal</title>
    <meta name="description" content="A centralized platform for Kolehiyo ng Lungsod ng Dasmariñas students and faculty to submit, track, and grade academic projects.">
    
    <!-- GOOGLE FONTS (INTER) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-bg">

    <!-- TOP NAVIGATION BAR -->
    <header class="navbar">
        <a href="index.php" class="nav-logo">
            <!-- REPLACE WITH YOUR LOGO IMAGE -->
            <img src="img/logo.png" alt="KLD Logo">
        </a>
        <nav class="nav-links">
            <a href="aboutUs.php">About Us</a>
            <a href="#faq">FAQs</a>
            <a href="#terms">Terms of Service</a>
            <a href="#privacy">Data Privacy</a>
        </nav>
        <div class="nav-auth">
            <a href="login.php" class="btn btn-signin">Sign In</a>
            <a href="register.php" class="btn btn-create">Create Account</a>
        </div>
    </header>

    <main>
        <!-- HERO SECTION -->
        <section class="hero-section" id="about">
            <div class="hero-content">
                <h1>
                    <span class="text-dark-green">KLD Student Project</span><br>
                    <span class="text-light-green">Submission Portal</span>
                </h1>
                <p>A centralized platform for Kolehiyo ng Lungsod ng Dasmariñas students and faculty to submit, track, and grade academic projects effortlessly.</p>
                <a href="dashboard.php" class="btn btn-dashboard">Go to Dashboard &rarr;</a>
            </div>
            <div class="hero-image">
                <!-- REPLACE WITH YOUR STUDENT CUTOUT IMAGE -->
                <img src="img/model.png" alt="KLD Students">
            </div>
        </section>

        <!-- SECTION 1: DESIGNED FOR KLD STUDENTS & FACULTY -->
        <section class="features-section">
            <h2 class="section-title text-light-green">Designed for KLD<br>Students &amp; Faculty</h2>
            <p class="section-desc">Discover the essential features designed to simplify assignment submissions, track academic progress, and streamline grading for KLD students and faculty.</p>

            <div class="features-container">
                <!-- STUDENTS COLUMN -->
                <div class="feature-col">
                    <h3 class="col-title">For Students</h3>

                    <div class="feature-card">
                        <img src="img/CALENDAE-1.png" alt="Icon" class="card-icon">
                        <div class="card-body">
                            <h4>Track <span class="text-orange">Deadlines</span></h4>
                            <p>View upcoming activity schedules, target due dates, and subject project timelines in one place.</p>
                        </div>
                    </div>

                    <div class="feature-card">
                        <img src="img/SUBMISSION-1.png" alt="Icon" class="card-icon">
                        <div class="card-body">
                            <h4>Easy <span class="text-orange">Submissions</span></h4>
                            <p>Upload activities, assignments, and projects online directly under specific subject modules.</p>
                        </div>
                    </div>

                    <div class="feature-card">
                        <img src="img/FEDDBACK-1.png" alt="Icon" class="card-icon">
                        <div class="card-body">
                            <h4>Faculty <span class="text-orange">Feedback</span></h4>
                            <p>Receive direct evaluation, score updates, and constructive feedback from instructors.</p>
                        </div>
                    </div>
                </div>

                <!-- FACULTY COLUMN -->
                <div class="feature-col">
                    <h3 class="col-title">For Educators</h3>

                    <div class="feature-card">
                        <img src="img/add-1.png" alt="Icon" class="card-icon">
                        <div class="card-body">
                            <h4>Create <span class="text-orange">Assignments</span></h4>
                            <p>Easily post projects, set specific subject deadlines, and manage course activity requirements.</p>
                        </div>
                    </div>

                    <div class="feature-card">
                        <img src="img/ADD-2-1.png" alt="Icon" class="card-icon">
                        <div class="card-body">
                            <h4>Submission <span class="text-orange">Queue</span></h4>
                            <p>Monitor who submitted on time, track late entries, and see who has not yet submitted.</p>
                        </div>
                    </div>

                    <div class="feature-card">
                        <img src="img/asd-1.png" alt="Icon" class="card-icon">
                        <div class="card-body">
                            <h4>Feedback &amp; <span class="text-orange">Scores</span></h4>
                            <p>Review student submissions directly online, assign grades, and provide detailed feedback.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 2: NAVIGATING THE PORTAL -->
        <section class="portal-section">
            <h2 class="section-title text-light-green">Navigating the Portal</h2>
            <p class="section-desc">Follow these simple steps to manage assignments, track progress, and collaborate seamlessly across your KLD courses.</p>

            <div class="steps-grid">
                <div class="step-card">
                    <span class="step-num">01.</span>
                    <h3>Access<br>Account</h3>
                    <p><strong>Sign in</strong> with your <strong>KLD credentials</strong> to open your personalized dashboard and course list.</p>
                </div>

                <div class="step-card">
                    <span class="step-num">02.</span>
                    <h3>Enroll &amp; Navigate<br>Courses</h3>
                    <p>Enter your class <strong>join code</strong> to enroll instantly, view active course lists, and access assigned project tasks.</p>
                </div>

                <div class="step-card">
                    <span class="step-num">03.</span>
                    <h3>Upload &amp;<br>Create</h3>
                    <p>Students <strong>upload</strong> required coursework, while faculty <strong>set up</strong> assignments and set deadlines.</p>
                </div>

                <div class="step-card">
                    <span class="step-num">04.</span>
                    <h3>Track &amp;<br>Evaluate</h3>
                    <p><strong>Monitor</strong> real-time submission progress, <strong>view</strong> scores, and <strong>access</strong> direct feedback.</p>
                </div>
            </div>
        </section>

        <!-- SUPPORT BANNER -->
        <aside class="support-banner" id="faq">
            <div class="banner-text">
                <h2>Need help logging in or submitting your project?</h2>
                <p>Check our guide or contact support for fast assistance.</p>
            </div>
            <a href="faq.php" class="btn btn-faq">Visit FAQ &amp; Support Page &rarr;</a>
        </aside>
    </main>

<!-- TWO-TONE FOOTER SECTION -->
    <footer class="footer-container">
        <div class="footer-top">
            <img src="img/logo.png" alt="Kolehiyo ng Lungsod ng Dasmariñas Seal" class="footer-seal">
        </div>
        <div class="footer-bottom"></div>
    </footer>

</body>
</html>