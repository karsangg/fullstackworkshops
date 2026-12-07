<?php
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Boot Construction",
        "description" => "An introduction to how handmade boots are built, from the last to the sole.",
        "image" => "images/boots.svg",
        "alt" => "Handmade leather boots on a wooden table",
        "category" => ["Level" => "Intermediate", "Length" => 6],
        "link" => "#care",
        "linkText" => "See how to look after them"
    ],
    [
        "title" => "Garment Design",
        "description" => "How unconventional cuts and finishes shape a niche fashion identity.",
        "image" => "images/garment.svg",
        "alt" => "Dark garment with an unconventional cut on a hanger",
        "category" => ["Level" => "Beginner", "Length" => 4],
        "link" => "#materials",
        "linkText" => "Explore the materials"
    ],
    [
        "title" => "Pattern Making",
        "description" => "Turning a sketch into flat pattern pieces that can be cut and sewn.",
        "image" => "images/pattern.svg",
        "alt" => "Paper pattern pieces laid out for cutting",
        "category" => ["Level" => "Beginner", "Length" => 1],
        "link" => "#media",
        "linkText" => "Watch a demonstration"
    ],
    [
        "title" => "Leather Finishing",
        "description" => "Dyeing, burnishing and ageing leather to create object-dyed surfaces.",
        "image" => "images/leather.svg",
        "alt" => "Swatches of different leather textures and colours",
        "category" => ["Level" => "Advanced", "Length" => 8],
        "link" => "#materials",
        "linkText" => "Explore the materials"
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carol Christian Poell | Learning Resources</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="site-header">
        <div class="brand">
            <h1>Carol Christian Poell</h1>
            <p>Learn the craft behind avant-garde boots and clothing</p>
        </div>
        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#craft">Craft</a></li>
                <li><a href="#materials">Materials</a></li>
                <li><a href="#media">Watch &amp; Listen</a></li>
                <li><a href="#care">Care Guide</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <div class="layout">

        <main>
            <section id="home">
                <h2>Welcome</h2>
                <p>This platform helps students of fashion and design understand how experimental footwear and garments are made, from the first pattern to the final finish.</p>
                <figure>
                    <img src="images/atelier.svg" alt="Workshop table with leather pieces, patterns and tools">
                    <figcaption>The atelier: where every piece begins</figcaption>
                </figure>
            </section>

            <section id="craft">
                <h2>The Craft</h2>
                <div class="card-row">
                    <?php foreach ($featuredCourses as $course): ?>
                    <article class="card">
                        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                        <h3><?= $course["title"] ?></h3>
                        <p><?= $course["description"] ?></p>
                        <span><?= $course["category"]["Level"] ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></span>
                        <a href="<?= $course["link"] ?>"><?= $course["linkText"] ?></a>
                    </article>
                    <?php endforeach; ?>
                </div>

                <h3>Beginner Courses</h3>
                <div class="card-row">
                    <?php foreach ($beginnerCourses as $course): ?>
                    <article class="card">
                        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                        <h3><?= $course["title"] ?></h3>
                        <p><?= $course["description"] ?></p>
                        <span><?= $course["category"]["Level"] ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></span>
                        <a href="<?= $course["link"] ?>"><?= $course["linkText"] ?></a>
                    </article>
                    <?php endforeach; ?>
                </div>

                <h3>Course at a Glance</h3>
                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>
                <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
            </section>

            <section id="materials">
                <h2>Materials</h2>
                <div class="resource-grid">
                    <article class="featured">
                        <h3>Leather Types</h3>
                        <p>Leather is the core material of the brand's boots and jackets. Common types students should know:</p>
                        <ul>
                            <li>Vegetable-tanned leather</li>
                            <li>Horse leather</li>
                            <li>Object-dyed finishes</li>
                        </ul>
                        <figure>
                            <img src="images/leather.svg" alt="Swatches of different leather textures and colours">
                            <figcaption>Leather swatches showing different tanning and dye finishes</figcaption>
                        </figure>
                    </article>
                    <article>
                        <h3>Study Notes</h3>
                        <ol>
                            <li>Identify the tanning method</li>
                            <li>Check the grain and thickness</li>
                            <li>Note how the dye ages over time</li>
                        </ol>
                    </article>
                    <article>
                        <h3>Further Reading</h3>
                        <ul>
                            <li><a href="https://en.wikipedia.org/wiki/Leather" target="_blank" rel="noopener">Leather overview</a></li>
                            <li><a href="https://en.wikipedia.org/wiki/Tanning_(leather)" target="_blank" rel="noopener">Tanning methods</a></li>
                            <li><a href="https://en.wikipedia.org/wiki/Bootmaking" target="_blank" rel="noopener">Bootmaking</a></li>
                        </ul>
                    </article>
                </div>
            </section>

            <section id="media">
                <h2>Watch &amp; Listen</h2>
                <div class="media-row">
                    <article>
                        <h3>Video Lesson</h3>
                        <video controls width="400" poster="images/atelier.svg">
                           <source src="shoes.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                        <p>A short video promoting new ccp boots</p>
                    </article>
                    <article>
                        <h3>Audio Guide</h3>
                        <audio controls>
                            <source src="musicshoes.mp3" type="audio/mpeg">
                            Your browser does not support the audio element.
                        </audio>
                        <p>A short audio of ccp 2004 a/w</p>
                    </article>
                </div>
            </section>

            <section id="care">
                <h2>Care Guide</h2>
                <article>
                    <h3>Looking After Your Boots</h3>
                    <figure>
                        <img src="images/care.svg" alt="Brush, cloth and leather conditioner beside a pair of boots">
                        <figcaption>Basic tools for leather care</figcaption>
                    </figure>
                    <ol>
                        <li>Brush off dust after wearing</li>
                        <li>Condition the leather occasionally</li>
                        <li>Store with boot trees</li>
                    </ol>
                </article>
            </section>

            <section id="contact">
                <h2>Contact</h2>
                <p>Email: <a href="mailto:ccp@email.com">ccp@email.com</a></p>
            </section>
        </main>

        <aside>
            <section>
                <h2>Quick Links</h2>
                <ul>
                    <li><a href="#craft">Latest Articles</a></li>
                    <li><a href="#materials">Material Guide</a></li>
                    <li><a href="#media">Video &amp; Audio</a></li>
                    <li><a href="#care">Care Tips</a></li>
                </ul>
            </section>
            <section>
                <h2>Announcements</h2>
                <ul>
                    <li>New leather guide added</li>
                    <li>Audio lessons coming soon</li>
                </ul>
            </section>
            <section>
                <h2>Study Tip</h2>
                <p>Handle real material samples whenever you can. Texture and weight are hard to learn from photos.</p>
            </section>
        </aside>

    </div>

    <footer>
        <div class="footer-grid">
            <div>
                <h3>Carol Christian Poell</h3>
                <p>Learning resources on niche fashion craft.</p>
            </div>
            <div>
                <h3>Sections</h3>
                <ul>
                    <li><a href="#craft">Craft</a></li>
                    <li><a href="#materials">Materials</a></li>
                    <li><a href="#care">Care Guide</a></li>
                </ul>
            </div>
            <div>
                <h3>Contact</h3>
                <p><a href="mailto:ccp@email.com">ccp@email.com</a></p>
            </div>
            <p class="footer-bottom">&copy; 2026 Carol Christian Poell. All rights reserved. <a href="#home">Back to top</a></p>
        </div>
    </footer>

</body>
</html>
