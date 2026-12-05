<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>QuizMaster | Challenge Your Mind</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #07111f;
            color: #f4f8ff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        .navbar {
            width: 100%;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #18304b;
            background: rgba(7, 17, 31, 0.96);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #ffffff;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .logo-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: linear-gradient(135deg, #00d9ff, #4169ff);
            color: #07111f;
            font-size: 25px;
            box-shadow: 0 0 20px #00cfff45;
        }

        .logo span {
            color: #00d9ff;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a {
            color: #b9c8dc;
            font-size: 14px;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: #00d9ff;
        }

        .nav-login {
            border: 1px solid #00cfff;
            padding: 10px 17px;
            border-radius: 8px;
            color: #00d9ff !important;
        }

        .hero {
            max-width: 1200px;
            min-height: 610px;
            margin: auto;
            padding: 85px 7% 65px;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            align-items: center;
            gap: 55px;
        }

        .tag {
            display: inline-block;
            padding: 9px 15px;
            border: 1px solid #164b69;
            border-radius: 30px;
            background: #0b2134;
            color: #00d9ff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 25px;
        }

        h1 {
            font-size: clamp(42px, 5.5vw, 67px);
            line-height: 1.12;
            letter-spacing: -2px;
            margin-bottom: 23px;
        }

        .highlight {
            color: #00d9ff;
            text-shadow: 0 0 30px #00cfff35;
        }

        .hero-text {
            max-width: 520px;
            color: #a8bad0;
            font-size: 16px;
            line-height: 1.9;
            margin-bottom: 32px;
        }

        .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 14px 23px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            transition: 0.25s;
        }

        .btn-primary {
            background: linear-gradient(100deg, #00d9ff, #4384ff);
            color: #06111f;
            box-shadow: 0 0 25px #00cfff25;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 30px #00cfff55;
        }

        .btn-secondary {
            border: 1px solid #2c4562;
            color: #eaf3ff;
            background: #0d1b2c;
        }

        .btn-secondary:hover {
            border-color: #00d9ff;
            color: #00d9ff;
        }

        .hero-art {
            position: relative;
            min-height: 380px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .glow {
            position: absolute;
            width: 290px;
            height: 290px;
            border-radius: 50%;
            background: #006dff;
            filter: blur(100px);
            opacity: 0.22;
        }

        .quiz-card {
            position: relative;
            width: 100%;
            max-width: 365px;
            padding: 30px;
            background: linear-gradient(145deg, #132944, #0a1729);
            border: 1px solid #244667;
            border-radius: 22px;
            box-shadow: 0 25px 80px #00000055,
                        0 0 35px #00bfff12;
            transform: rotate(-2deg);
        }

        .card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .live {
            color: #65f5bd;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .live::before {
            content: "";
            display: inline-block;
            width: 7px;
            height: 7px;
            background: #65f5bd;
            border-radius: 50%;
            margin-right: 7px;
        }

        .card-label {
            color: #8ea5c0;
            font-size: 12px;
        }

        .quiz-card h2 {
            font-size: 23px;
            margin-bottom: 10px;
        }

        .quiz-card p {
            color: #9aafc8;
            font-size: 13px;
            line-height: 1.7;
        }

        .fake-option {
            padding: 13px;
            margin-top: 12px;
            border: 1px solid #29435f;
            border-radius: 9px;
            color: #d6e5f7;
            font-size: 13px;
            background: #0c1d31;
        }

        .fake-option.selected {
            border-color: #00d9ff;
            background: #07354a;
            color: #54e8ff;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            color: #91a9c4;
            font-size: 11px;
            margin-top: 25px;
            margin-bottom: 9px;
        }

        .progress {
            height: 6px;
            background: #23374e;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            width: 70%;
            background: linear-gradient(90deg, #00d9ff, #5278ff);
            border-radius: 10px;
        }

        .features {
            padding: 65px 8%;
            background: #0a1727;
            border-top: 1px solid #192f48;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 38px;
        }

        .section-heading h2 {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .section-heading p {
            color: #9aafc8;
            font-size: 14px;
            line-height: 1.7;
        }

        .feature-grid {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature {
            padding: 27px;
            border: 1px solid #1d3854;
            background: #0d1c2e;
            border-radius: 15px;
            transition: 0.3s;
        }

        .feature:hover {
            transform: translateY(-5px);
            border-color: #00bfff;
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #10334a;
            border-radius: 12px;
            color: #00d9ff;
            font-size: 23px;
            margin-bottom: 20px;
        }

        .feature h3 {
            font-size: 18px;
            margin-bottom: 12px;
        }

        .feature p {
            color: #9aafc8;
            font-size: 13px;
            line-height: 1.8;
        }

        .cta {
            max-width: 1000px;
            margin: 65px auto;
            padding: 45px 25px;
            text-align: center;
            background: linear-gradient(120deg, #0c2940, #102348);
            border: 1px solid #1e5475;
            border-radius: 20px;
        }

        .cta h2 {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .cta p {
            color: #a8bad0;
            margin-bottom: 25px;
            line-height: 1.8;
        }

        footer {
            padding: 25px 8%;
            border-top: 1px solid #1b3047;
            text-align: center;
            color: #8195ad;
            font-size: 12px;
            line-height: 1.8;
        }

        footer strong {
            color: #00d9ff;
        }

        @media (max-width: 800px) {
            .navbar {
                padding: 17px 5%;
                flex-wrap: wrap;
                gap: 18px;
            }

            .nav-links {
                gap: 12px;
                flex-wrap: wrap;
            }

            .nav-links a {
                font-size: 12px;
            }

            .hero {
                grid-template-columns: 1fr;
                padding: 65px 7%;
                gap: 25px;
            }

            .hero-art {
                min-height: 350px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .features {
                padding: 50px 7%;
            }

            .cta {
                margin: 45px 6%;
            }
        }

        @media (max-width: 420px) {
            .logo {
                font-size: 21px;
            }

            .nav-links {
                width: 100%;
                justify-content: space-between;
            }

            h1 {
                letter-spacing: -1px;
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .quiz-card {
                padding: 23px;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <header class="navbar">
        <a href="index.php" class="logo">
            <div class="logo-icon">Q</div>
            Quiz<span>Master</span>
        </a>

        <nav class="nav-links">
            <a href="#home">Home</a>
            <a href="#features">Features</a>
            <a href="admin_login.php">Admin</a>
            <a href="login.php" class="nav-login">Student Login</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <main>
        <section class="hero" id="home">

            <div class="hero-content">
                <div class="tag">⚡ YOUR KNOWLEDGE. YOUR CHALLENGE.</div>

                <h1>
                    Think Smart.<br>
                    Play Hard.<br>
                    <span class="highlight">Score Higher.</span>
                </h1>

                <p class="hero-text">
                    Welcome to QuizMaster, your interactive quiz platform.
                    Explore programming, computer science and technology
                    questions, test your knowledge, and track your progress
                    one quiz at a time.
                </p>

                <div class="buttons">
                    <a href="register.php" class="btn btn-primary">
                        Create Account &nbsp; →
                    </a>

                    <a href="login.php" class="btn btn-secondary">
                        Student Login
                    </a>
                </div>
            </div>

            <!-- Decorative quiz preview -->
            <div class="hero-art">
                <div class="glow"></div>

                <div class="quiz-card">
                    <div class="card-top">
                        <span class="live">READY TO PLAY</span>
                        <span class="card-label">QUIZ PREVIEW</span>
                    </div>

                    <h2>Challenge Yourself</h2>

                    <p>
                        Every question is a new opportunity
                        to learn something.
                    </p>

                    <div class="fake-option selected">
                        ✦ &nbsp; Learn new concepts
                    </div>

                    <div class="fake-option">
                        ◈ &nbsp; Test your knowledge
                    </div>

                    <div class="fake-option">
                        ⌘ &nbsp; Track your progress
                    </div>

                    <div class="progress-info">
                        <span>YOUR JOURNEY</span>
                        <span>Keep learning!</span>
                    </div>

                    <div class="progress">
                        <div class="progress-fill"></div>
                    </div>
                </div>
            </div>

        </section>

        <!-- Features -->
        <section class="features" id="features">
            <div class="section-heading">
                <h2>Built for Curious Minds<span class="highlight">.</span></h2>
                <p>
                    Everything you need to practise, learn, and improve.
                </p>
            </div>

            <div class="feature-grid">

                <div class="feature">
                    <div class="feature-icon">⌘</div>
                    <h3>Multiple Categories</h3>
                    <p>
                        Explore topics such as C Programming, Java,
                        DBMS, Web Technology, Python and Full Stack Development.
                    </p>
                </div>

                <div class="feature">
                    <div class="feature-icon">⚡</div>
                    <h3>Instant Results</h3>
                    <p>
                        Submit your answers and see your quiz score
                        so you can understand your performance.
                    </p>
                </div>

                <div class="feature">
                    <div class="feature-icon">▤</div>
                    <h3>Track Your Progress</h3>
                    <p>
                        Review your previous quiz attempts and
                        follow your learning journey in My Results.
                    </p>
                </div>

            </div>

            <div class="cta">
                <h2>Ready to test your knowledge?</h2>

                <p>
                    Create your account and start exploring
                    the world of quizzes today.
                </p>

                <a href="register.php" class="btn btn-primary">
                    Get Started Now &nbsp; →
                </a>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <p>
            © <?php echo date("Y"); ?>
            <strong>QuizMaster</strong>.
            Learn. Practise. Improve.
        </p>
        <p>Designed for learning and knowledge development.</p>
    </footer>

</body>
</html>