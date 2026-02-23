<?php
// index.php
require_once 'config/db.php';

// Handle Contact Form Submission
$contact_msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['contact_form'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $subject, $message])) {
            $contact_msg = '<div class="alert alert-success">Message sent successfully!</div>';
        } else {
            $contact_msg = '<div class="alert alert-danger">Error sending message.</div>';
        }
    }
}

// Fetch Projects
$projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Saiwak Ram - Full Stack Developer Portfolio. Expert in HTML, CSS, JS, PHP, and SQL.">
    <title>Saiwak Ram | Full Stack Developer Portfolio</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body data-theme="light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">SR.</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
                    <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                <div class="ms-lg-3">
                    <button id="theme-toggle" class="btn btn-link nav-link">
                        <i class="fas fa-moon"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 reveal">
                    <h5 class="text-uppercase mb-3" style="letter-spacing: 2px;">Welcome to my world</h5>
                    <h1 class="display-3 fw-bold mb-4">I'm Saiwak Ram</h1>
                    <h4 class="mb-4 text-white-50">
                        <span class="typing-text" data-text="Full Stack Developer | PHP & SQL Expert"></span>
                    </h4>
                    <p class="lead mb-5">
                        Turning Ideas into Powerful Web Applications with Clean Code & Smart Backend Logic. 🚀
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#contact" class="btn btn-light btn-lg px-4">Contact Me</a>
                        <a href="#" class="btn btn-outline-light btn-lg px-4">Download CV</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center reveal">
                    <img src="https://via.placeholder.com/400x400?text=Profile+Photo" alt="Saiwak Ram" class="hero-img img-fluid mt-5 mt-lg-0">
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5 mt-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-5 reveal">
                    <div class="glass p-4 text-center">
                        <h2 class="fw-bold mb-0">3+</h2>
                        <p class="text-muted">Years Experience</p>
                        <h2 class="fw-bold mb-0">50+</h2>
                        <p class="text-muted">Projects Completed</p>
                    </div>
                </div>
                <div class="col-lg-7 reveal">
                    <h2 class="fw-bold mb-4">About Me</h2>
                    <p class="text-muted mb-4">
                        I am a passionate Full Stack Developer with an Intermediate education (Class of 2025). 
                        Despite being early in my professional journey, I have mastered the art of building fully 
                        functional, responsive, and dynamic websites from design to database.
                    </p>
                    <p class="text-muted mb-4">
                        My expertise lies in combining frontend aesthetics with robust backend logic. 
                        I specialize in HTML5, CSS3, JavaScript, Bootstrap 5, PHP, and MySQL. 
                        I love solving complex problems and turning creative ideas into reality.
                    </p>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <i class="fas fa-check-circle text-primary me-2"></i> Quality Code
                        </div>
                        <div class="col-sm-6">
                            <i class="fas fa-check-circle text-primary me-2"></i> Responsive Design
                        </div>
                        <div class="col-sm-6">
                            <i class="fas fa-check-circle text-primary me-2"></i> Database Management
                        </div>
                        <div class="col-sm-6">
                            <i class="fas fa-check-circle text-primary me-2"></i> On-time Delivery
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="py-5 bg-light-subtle">
        <div class="container py-5">
            <div class="text-center mb-5 reveal">
                <h2 class="fw-bold">My Skills</h2>
                <div class="bg-primary mx-auto" style="width: 50px; height: 3px;"></div>
            </div>
            <div class="row g-4 reveal skill-progress">
                <div class="col-md-6">
                    <div class="mb-4">
                        <span class="d-flex justify-content-between">
                            <strong>HTML & CSS</strong>
                            <span>95%</span>
                        </span>
                        <div class="progress mt-2">
                            <div class="progress-bar" role="progressbar" data-width="95" style="width: 0%"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <span class="d-flex justify-content-between">
                            <strong>JavaScript</strong>
                            <span>85%</span>
                        </span>
                        <div class="progress mt-2">
                            <div class="progress-bar" role="progressbar" data-width="85" style="width: 0%"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <span class="d-flex justify-content-between">
                            <strong>Bootstrap 5</strong>
                            <span>90%</span>
                        </span>
                        <div class="progress mt-2">
                            <div class="progress-bar" role="progressbar" data-width="90" style="width: 0%"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <span class="d-flex justify-content-between">
                            <strong>PHP</strong>
                            <span>80%</span>
                        </span>
                        <div class="progress mt-2">
                            <div class="progress-bar" role="progressbar" data-width="80" style="width: 0%"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <span class="d-flex justify-content-between">
                            <strong>SQL & Databases</strong>
                            <span>85%</span>
                        </span>
                        <div class="progress mt-2">
                            <div class="progress-bar" role="progressbar" data-width="85" style="width: 0%"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <span class="d-flex justify-content-between">
                            <strong>UI/UX Design</strong>
                            <span>75%</span>
                        </span>
                        <div class="progress mt-2">
                            <div class="progress-bar" role="progressbar" data-width="75" style="width: 0%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5 reveal">
                <h2 class="fw-bold">Latest Projects</h2>
                <div class="bg-primary mx-auto" style="width: 50px; height: 3px;"></div>
            </div>
            
            <div class="row g-4 reveal">
                <?php if (count($projects) > 0): ?>
                    <?php foreach ($projects as $project): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="project-card glass h-100">
                                <img src="<?php echo !empty($project->image) ? $project->image : 'https://via.placeholder.com/800x600?text=' . urlencode($project->title); ?>" class="project-img w-100" alt="<?php echo htmlspecialchars($project->title); ?>">
                                <div class="p-4">
                                    <h5 class="fw-bold"><?php echo htmlspecialchars($project->title); ?></h5>
                                    <p class="text-muted small"><?php echo htmlspecialchars($project->description); ?></p>
                                    <div class="mb-3">
                                        <?php 
                                        $techs = explode(',', $project->technologies);
                                        foreach ($techs as $tech): ?>
                                            <span class="badge bg-secondary-subtle text-dark me-1"><?php echo trim($tech); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <a href="<?php echo htmlspecialchars($project->github_link); ?>" target="_blank" class="btn btn-outline-primary btn-sm">View GitHub</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center">No projects to display. Add them from the admin panel!</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5 bg-light-subtle">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-5 reveal">
                    <h2 class="fw-bold mb-4">Contact Me</h2>
                    <p class="text-muted mb-5">Have a project in mind? Let's build something amazing together!</p>
                    
                    <div class="d-flex mb-4">
                        <div class="bg-primary text-white rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Email</h6>
                            <p class="mb-0 text-muted">saiwakram786pur@gmail.com</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="bg-primary text-white rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Phone</h6>
                            <p class="mb-0 text-muted">03188280472</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="bg-primary text-white rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Location</h6>
                            <p class="mb-0 text-muted">Punjab, Pakistan</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 reveal">
                    <div class="glass p-4">
                        <?php echo $contact_msg; ?>
                        <form action="#contact" method="POST">
                            <input type="hidden" name="contact_form" value="1">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                                </div>
                                <div class="col-12">
                                    <input type="text" name="subject" class="form-control" placeholder="Subject">
                                </div>
                                <div class="col-12">
                                    <textarea name="message" class="form-control" rows="5" placeholder="Your Message" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100 py-3">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <div class="social-links mb-4">
                <a href="#" class="btn btn-outline-primary rounded-circle me-2"><i class="fab fa-github"></i></a>
                <a href="#" class="btn btn-outline-primary rounded-circle me-2"><i class="fab fa-linkedin"></i></a>
                <a href="#" class="btn btn-outline-primary rounded-circle me-2"><i class="fab fa-twitter"></i></a>
            </div>
            <p class="mb-0 text-muted">&copy; <?php echo date('Y'); ?> Saiwak Ram. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
