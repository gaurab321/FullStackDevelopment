<?php
// Load the reusable functions (require_once = loaded only once, even if repeated)
require_once 'function.php';

// DATA: every course uses the same keys.
// "category" is itself an array holding Level and Length.
$featuredCourses = [
    [
        "title" => "Web Development Basics",
        "description" => "Understand how websites are structured with HTML and styled with CSS.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=700&q=80",
        "alt" => "Laptop displaying a programming workspace",
        "category" => ["Level" => "Beginner", "Length" => "6 weeks"],
        "subject" => "TECHNOLOGY",
        "tagClass" => "tag-blue",
        "link" => "https://developer.mozilla.org/en-US/docs/Learn",
        "linkText" => "Start learning ↗"
    ],
    [
        "title" => "Maths Study Notes",
        "description" => "Revise important concepts, practise problems and strengthen your basics.",
        "image" => "https://images.unsplash.com/photo-1453738773917-9c3eff1db985?auto=format&fit=crop&w=700&q=80",
        "alt" => "Open notebook with handwritten mathematics notes",
        "category" => ["Level" => "Beginner", "Length" => "4 weeks"],
        "subject" => "MATHEMATICS",
        "tagClass" => "tag-purple",
        "link" => "https://www.khanacademy.org/math",
        "linkText" => "Explore maths ↗"
    ],
    [
        "title" => "Digital Skills Guide",
        "description" => "Explore practical digital skills that can support your future career.",
        "image" => "https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&w=700&q=80",
        "alt" => "Person learning online using a laptop",
        "category" => ["Level" => "Intermediate", "Length" => "3 weeks"],
        "subject" => "CAREER SKILLS",
        "tagClass" => "tag-green",
        "link" => "https://www.skillsyouneed.com/",
        "linkText" => "View the guide ↗"
    ],
    [
        "title" => "AI Fundamentals",
        "description" => "Discover what artificial intelligence is and how it is used today.",
        "image" => "https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&w=700&q=80",
        "alt" => "Abstract illustration of artificial intelligence",
        "category" => ["Level" => "Intermediate", "Length" => "6 weeks"],
        "subject" => "AI",
        "tagClass" => "tag-blue",
        "link" => "https://www.ibm.com/think/topics/artificial-intelligence",
        "linkText" => "Discover AI ↗"
    ]
];

// FUNCTION CALLS (from functions.php)
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub | Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- HEADER: website branding and main navigation -->
    <header class="site-header" id="home">
        <div class="container header-inner">
            <a class="brand" href="#home" aria-label="LearnHub home">
                <span class="brand-mark">L</span>
                <span>Learn<span class="brand-accent">Hub</span><small>LEARN. GROW. SUCCEED.</small></span>
            </a>

            <nav class="main-nav" aria-label="Main navigation">
                <a href="#home">Home</a>
                <a href="#resources">Resources</a>
                <a href="#beginner">Beginner</a>
                <a href="#courses">Courses</a>
                <a href="#media">Media</a>
                <a href="#about">About</a>
            </nav>
            <a class="header-button" href="#resources">Explore resources <span>→</span></a>
        </div>
    </header>

    <main>
        <!-- HERO: the first section visitors see -->
        <section class="hero">
            <div class="container hero-content">
                <div class="hero-copy">
                    <p class="eyebrow"><span class="eyebrow-dot"></span> YOUR LEARNING SPACE</p>
                    <h1>Learn something<br><span>new every day.</span></h1>
                    <p class="hero-description">
                        One simple place for notes, tutorials and useful learning resources.
                        Build your skills at your own pace.
                    </p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="#resources">Explore resources <span>→</span></a>
                        <a class="text-link" href="#about">Discover LearnHub</a>
                    </div>
                    <div class="hero-proof">
                        <div class="proof-avatars"><span> S </span><span> A </span><span> R </span></div>
                        <p><strong>Keep learning</strong><br><small>Small steps make big progress.</small></p>
                    </div>
                </div>
                <figure class="hero-figure">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1000&q=85"
                         alt="Students studying together around a table with laptops and notebooks">
                    <figcaption>Learn together, achieve together.</figcaption>
                </figure>
            </div>
        </section>

        <!-- MAIN PAGE GRID: content plus sidebar -->
        <div class="container page-layout">
            <div class="main-column">
                <!-- RESOURCE CARDS: printed with foreach from $featuredCourses -->
                <section class="section-block" id="resources">
                    <div class="section-heading">
                        <div>
                            <p class="eyebrow">START EXPLORING</p>
                            <h2>Popular learning resources</h2>
                        </div>
                        <a class="text-link" href="#courses">View all topics →</a>
                    </div>

                    <div class="resource-grid">
                        <?php foreach ($featuredCourses as $course): ?>
                        <article class="resource-card">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                            <div class="card-content">
                                <span class="tag <?= $course["tagClass"] ?>"><?= $course["subject"] ?></span>
                                <h3><?= $course["title"] ?></h3>
                                <p><?= $course["description"] ?></p>
                                <p class="course-meta"><?= $course["category"]["Level"] ?> · <?= formatDuration((int) $course["category"]["Length"]) ?></p>
                                <a href="<?= $course["link"] ?>" target="_blank" rel="noopener"><?= $course["linkText"] ?></a>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- BEGINNER COURSES: array_filter via getCoursesByLevel() -->
                <section class="section-block" id="beginner">
                    <div class="section-heading">
                        <div>
                            <p class="eyebrow">NEW TO THIS?</p>
                            <h2>Beginner Courses</h2>
                        </div>
                    </div>

                    <div class="resource-grid">
                        <?php foreach ($beginnerCourses as $course): ?>
                        <article class="resource-card">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                            <div class="card-content">
                                <span class="tag <?= $course["tagClass"] ?>"><?= $course["subject"] ?></span>
                                <h3><?= $course["title"] ?></h3>
                                <p><?= $course["description"] ?></p>
                                <p class="course-meta"><?= $course["category"]["Level"] ?> · <?= formatDuration((int) $course["category"]["Length"]) ?></p>
                                <a href="<?= $course["link"] ?>" target="_blank" rel="noopener"><?= $course["linkText"] ?></a>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- COURSE AT A GLANCE: array_map + array_reduce -->
                <section class="section-block glance-section">
                    <div class="section-heading">
                        <div>
                            <p class="eyebrow">QUICK OVERVIEW</p>
                            <h2>Course at a glance</h2>
                        </div>
                    </div>
                    <div class="glance-card">
                        <ul>
                            <?php foreach ($courseSummaries as $summary): ?>
                            <li><?= $summary ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <p class="glance-total">Total study time: <?= $totalWeeks ?> weeks</p>
                    </div>
                </section>

                <!-- COURSE CATEGORY SECTION -->
                <section class="section-block courses-section" id="courses">
                    <div class="section-heading">
                        <div>
                            <p class="eyebrow">FIND YOUR INTEREST</p>
                            <h2>Browse by subject</h2>
                        </div>
                    </div>
                    <div class="subject-list">
                        <a href="https://developer.mozilla.org/en-US/docs/Web/HTML" target="_blank" rel="noopener" class="subject-item">
                            <span class="subject-icon icon-orange">&lt;/&gt;</span>
                            <span><strong>Web Development</strong><small>HTML, CSS and JavaScript</small></span>
                            <span class="subject-arrow">↗</span>
                        </a>
                        <a href="https://www.khanacademy.org/math" target="_blank" rel="noopener" class="subject-item">
                            <span class="subject-icon icon-blue">∑</span>
                            <span><strong>Mathematics</strong><small>Numbers, logic and problem solving</small></span>
                            <span class="subject-arrow">↗</span>
                        </a>
                        <a href="https://www.ibm.com/think/topics/artificial-intelligence" target="_blank" rel="noopener" class="subject-item">
                            <span class="subject-icon icon-purple">✳</span>
                            <span><strong>Artificial Intelligence</strong><small>Discover the world of AI</small></span>
                            <span class="subject-arrow">↗</span>
                        </a>
                        <a href="https://www.microsoft.com/en-us/learning" target="_blank" rel="noopener" class="subject-item">
                            <span class="subject-icon icon-green">▤</span>
                            <span><strong>Computer Science</strong><small>Computing concepts and technology</small></span>
                            <span class="subject-arrow">↗</span>
                        </a>
                    </div>
                </section>

                <!-- MULTIMEDIA SECTION: HTML5 video and audio -->
                <section class="section-block media-section" id="media">
                    <div class="section-heading">
                        <div>
                            <p class="eyebrow">LEARN IN DIFFERENT WAYS</p>
                            <h2>Watch and listen</h2>
                        </div>
                    </div>
                    <div class="media-grid">
                        <article class="media-card">
                            <div class="media-label">VIDEO LESSON</div>
                            <h3>Introduction to learning</h3>
                            <p>Use the video controls to play, pause or adjust the volume.</p>
                            <video controls preload="metadata" poster="https://images.unsplash.com/photo-1501504905252-473c47e087f8?auto=format&fit=crop&w=900&q=80">
                                <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
                                Your browser does not support HTML5 video.
                            </video>
                            <small class="media-note">Sample HTML5 video used to demonstrate the video element.</small>
                        </article>
                        <article class="media-card audio-card">
                            <div class="audio-icon">♫</div>
                            <div class="media-label">AUDIO RESOURCE</div>
                            <h3>Take a listening break</h3>
                            <p>This audio player demonstrates how an audio resource can be added to a webpage.</p>
                            <audio controls>
                                <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
                                Your browser does not support HTML5 audio.
                            </audio>
                            <small class="media-note">Sample audio used for the workshop demonstration.</small>
                        </article>
                    </div>
                </section>

                <!-- ABOUT SECTION -->
                <section class="about-panel" id="about">
                    <div class="about-symbol">✦</div>
                    <div>
                        <p class="eyebrow">ABOUT LEARNHUB</p>
                        <h2>Learning should be simple and accessible.</h2>
                        <p>LearnHub is a sample student learning platform created to bring useful study materials, subject links and multimedia resources together in one organised space.</p>
                    </div>
                </section>
            </div>

            <!-- SIDEBAR: secondary information -->
            <aside class="sidebar">
                <section class="sidebar-card welcome-card">
                    <span class="sidebar-icon">✦</span>
                    <p class="eyebrow">STUDENT CORNER</p>
                    <h2>Make today count.</h2>
                    <p>Set a small goal, focus on one topic and celebrate your progress.</p>
                    <a href="#resources">Find a resource →</a>
                </section>

                <section class="sidebar-card">
                    <div class="sidebar-heading">
                        <h3>Latest announcements</h3>
                        <span class="notification-dot"></span>
                    </div>
                    <article class="announcement">
                        <small>01 DEC 2026</small>
                        <h4>Welcome to LearnHub</h4>
                        <p>Explore the learning resources available on this page.</p>
                    </article>
                    <article class="announcement">
                        <small>STUDY REMINDER</small>
                        <h4>Plan your study time</h4>
                        <p>Try short, focused study sessions and take regular breaks.</p>
                    </article>
                </section>

                <section class="sidebar-card tips-card">
                    <p class="eyebrow">QUICK STUDY TIPS</p>
                    <h3>Study smarter</h3>
                    <ul>
                        <li>Set one clear goal for each session.</li>
                        <li>Take notes in your own words.</li>
                        <li>Practise what you learn.</li>
                        <li>Review topics regularly.</li>
                    </ul>
                </section>

                <figure class="sidebar-image">
                    <img src="https://images.unsplash.com/photo-1498243691581-b145c3f54a5a?auto=format&fit=crop&w=700&q=80"
                         alt="Quiet library with shelves of books and study tables">
                    <figcaption>A quiet place can help you focus.</figcaption>
                </figure>
            </aside>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="container footer-main">
            <div class="footer-brand">
                <a class="brand footer-logo" href="#home">
                    <span class="brand-mark">L</span>
                    <span>Learn<span class="brand-accent">Hub</span><small>LEARN. GROW. SUCCEED.</small></span>
                </a>
                <p>A simple learning space for curious students.</p>
            </div>
            <div class="footer-links">
                <h3>Explore</h3>
                <a href="#resources">Resources</a>
                <a href="#courses">Subjects</a>
                <a href="#media">Media</a>
            </div>
            <div class="footer-links">
                <h3>Useful links</h3>
                <a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a>
                <a href="https://www.khanacademy.org/" target="_blank" rel="noopener">Khan Academy</a>
                <a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a>
            </div>
            <div class="footer-contact">
                <h3>Keep learning</h3>
                <p>Curiosity is the beginning of every great achievement.</p>
                <a class="footer-top" href="#home">Back to top ↑</a>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>© 2026 LearnHub. Created for the 5CS045 Week 2 Workshop.</p>
            <p>Designed for students, by students.</p>
        </div>
    </footer>
</body>
</html>
