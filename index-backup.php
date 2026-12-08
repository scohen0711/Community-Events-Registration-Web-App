<?php
$form_status = "";
$status_class = "";

$quotes = [
    "\"If you set your goals ridiculously high and it's a failure, you will fail above everyone else's success.\" - James Cameron"
];
$random_quote = $quotes[array_rand($quotes)];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = filter_input(INPUT_POST, "name", FILTER_SANITIZE_SPECIAL_CHARS);
    $email   = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
    $subject = filter_input(INPUT_POST, "subject", FILTER_SANITIZE_SPECIAL_CHARS);
    $message = filter_input(INPUT_POST, "message", FILTER_SANITIZE_SPECIAL_CHARS);

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        $form_status = "Thank you, $name! Your message has been received successfully.";
        $status_class = "success";
    } else {
        $form_status = "Please fill in all required fields with a valid email address.";
        $status_class = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sharon Cohen | Portfolio</title>
    <style>
        :root { --bg-color: #0f172a; --card-bg: #1e293b; --accent: #38bdf8; --text-main: #f8fafc; --text-muted: #94a3b8; --border: #334155; }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-main); line-height: 1.6; }
        header { background-color: rgba(15, 23, 42, 0.9); position: sticky; top: 0; width: 100%; border-bottom: 1px solid var(--border); backdrop-filter: blur(8px); z-index: 100; }
        nav { max-width: 1100px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 1rem 2rem; }
        nav h1 { color: var(--accent); font-size: 1.5rem; }
        nav ul { display: flex; list-style: none; gap: 1.5rem; }
        nav a { color: var(--text-main); text-decoration: none; transition: color 0.3s; }
        nav a:hover { color: var(--accent); }
        .container { max-width: 1100px; margin: 0 auto; padding: 3rem 2rem; }
        section { margin-bottom: 4rem; }
        .hero { text-align: center; padding: 4rem 0; }
        .hero h2 { font-size: 2.5rem; margin-bottom: 1rem; }
        .hero span { color: var(--accent); }
        .quote-banner { background-color: var(--card-bg); border-left: 4px solid var(--accent); padding: 2rem; margin: 0 auto 4rem auto; border-radius: 0 8px 8px 0; text-align: center; font-style: italic; font-size: 1.25rem; color: var(--accent); box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .section-title { font-size: 1.8rem; border-bottom: 2px solid var(--accent); display: inline-block; margin-bottom: 2rem; padding-bottom: 0.3rem; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }
        .card { background-color: var(--card-bg); border: 1px solid var(--border); border-radius: 8px; padding: 1.5rem; }
        .skills-list { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1rem; }
        .skill-badge { background-color: #0284c7; color: #fff; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem; }
        .project-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; }
        .project-card h3 { color: var(--accent); margin-bottom: 0.5rem; }
        .contact-info { margin-bottom: 1.5rem; color: var(--text-muted); }
        .contact-info a { color: var(--accent); text-decoration: none; }
        form { display: flex; flex-direction: column; gap: 1rem; }
        input, textarea { width: 100%; padding: 0.8rem; background-color: var(--card-bg); border: 1px solid var(--border); border-radius: 4px; color: var(--text-main); }
        input:focus, textarea:focus { outline: 1px solid var(--accent); }
        button { background-color: var(--accent); color: #0f172a; border: none; padding: 0.8rem 1.5rem; font-weight: bold; border-radius: 4px; cursor: pointer; transition: opacity 0.3s; }
        button:hover { opacity: 0.9; }
        .alert { padding: 1rem; border-radius: 4px; margin-bottom: 1rem; }
        .alert.success { background-color: #065f46; color: #a7f3d0; }
        .alert.error { background-color: #991b1b; color: #fecaca; }
        footer { text-align: center; padding: 2rem; border-top: 1px solid var(--border); color: var(--text-muted); font-size: 0.9rem; }
        @media (max-width: 768px) { .grid-2 { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <header>
        <nav>
            <h1>Sharon Cohen</h1>
            <ul>
                <li><a href="#about">About</a></li>
                <li><a href="#details">Experience</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>
    <div class="container">
        <section id="about" class="hero">
            <h2>Hi, I'm <span>Sharon Cohen</span></h2>
        </section>
        
        <div class="quote-banner">
            <?php echo $random_quote; ?>
        </div>

        <section id="details">
            <h2 class="section-title">Education & Experience</h2>
            <div class="grid-2">
                <div class="card">
                    <h3>Education</h3><br>
                    <strong>Master of Business Administration (MBA)</strong>
                    <p>Concentration in Data Science</p>
                    <br>
                    <strong>Bachelor of Science</strong>
                    <p>Environmental Science and Management (GIS and SQL emphasis)</p>
                </div>
                <div class="card">
                    <h3>Experience</h3><br>
                    <p>As a program manager, I use MBA and PMP-accredited expertise with a proven ability to deliver high-impact programs. In addition, my Bachelor of Science in Environmental Science and Management, with an emphasis on GIS and SQL, enhances my capacity to oversee technical projects. I have facilitated over 120 contracts and monitored more than $80 million in project spending, ensuring fiscal diligence and compliance. Beyond grants and contracts management, I bring cross-sector experience in scaling programs, optimizing processes, and building collaborations that unlock innovation and growth. Dedicated to analytical precision and collaborative execution, I thrive at turning complex challenges into transformative results.</p>
                </div>
            </div>
            <br>
            <div class="card">
                <h3>Core Skills</h3>
                <div class="skills-list">
                    <span class="skill-badge">Program Management (PMP)</span>
                    <span class="skill-badge">Contract & Grant Management</span>
                    <span class="skill-badge">GIS & SQL</span>
                    <span class="skill-badge">Process Optimization</span>
                    <span class="skill-badge">Budget Oversight</span>
                    <span class="skill-badge">Cross-Sector Collaboration</span>
                    <span class="skill-badge">Data Analysis</span>
                </div>
            </div>
        </section>
        <section id="contact">
            <h2 class="section-title">Contact Me</h2>
            <div class="card">
                <p class="contact-info">Direct Email: <a href="mailto:scohen2@scu.edu">scohen2@scu.edu</a></p>
                <?php if (!empty($form_status)): ?>
                    <div class="alert <?php echo $status_class; ?>"><?php echo $form_status; ?></div>
                <?php endif; ?>
                <form action="index.php#contact" method="POST">
                    <div><label for="name">Name</label><input type="text" id="name" name="name" required></div>
                    <div><label for="email">Email</label><input type="email" id="email" name="email" required></div>
                    <div><label for="subject">Subject</label><input type="text" id="subject" name="subject" required></div>
                    <div><label for="message">Message</label><textarea id="message" name="message" rows="5" required></textarea></div>
                    <button type="submit">Send Message</button>
                </form>
            </div>
        </section>
    </div>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Sharon Cohen. Hosted on AWS EC2.</p>
    </footer>
</body>
</html>
