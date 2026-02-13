<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abhi Films</title>
    <?php include 'includes/head-links.php'; ?>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="assets/images/logo/abhi logo.jpg" type="image/x-icon">
</head>

<body>
    <?php include 'includes/header.php'; ?>
    <!-- Hero Start -->
    <section class="hero">
        <video autoplay muted loop>
            <source src="assets/videos/abhi-hero.mov" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="display-3 fw-bold">Abhi Jogdand Photography</h1>
            <p class="lead">Capturing moments that last forever</p>
            <a href="#portfolio" class="btn btn-light rounded-0 btn-lg">View Portfolio</a>
        </div>
    </section>
    <!-- Hero Ends -->

    <!-- looking For Photographer Start-->
    <section id="looking-for-photographer" class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">

                <!-- Left Side Image -->
                <div class="col-md-6 mb-4 mb-md-0">
                    <img src="assets/images/portfolio/abhi-1.jpg" alt="Wedding Photography" class="img-fluid shadow">
                </div>

                <!-- Right Side Content -->
                <div class="col-md-6">
                    <h2 class="fw-bold mb-4" style="font-family: 'Epunda Slab', serif;">
                        Looking For A Wedding Photographer?
                    </h2>
                    <p class="mb-4 fs-4 text-secondary">
                        Hello! I’m a wedding & portrait photographer dedicated to capturing your most precious
                        moments with creativity and elegance. With a passionate team, we turn your ideas into
                        timeless memories you’ll cherish forever.
                    </p>
                    <a href="contact" class="btn btn-dark rounded-0 btn-lg px-4 fw-bold">Contact Me</a>
                </div>

            </div>
        </div>
    </section>

    <!-- Looking For Photographer Ends -->

    <!-- Video Start -->
    <section class="videos py-5">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold" style="font-family: 'Epunda Slab', serif;">
                Videos
            </h2>
            <div class="row g-4 mb-5">

                <!-- Video 1 -->
                <div class="col-md-3 col-12">
                    <a href="video1.mp4" class="video-link">
                        <div class="video-wrapper">
                            <img src="assets/images/portfolio/abhi-1.jpg" alt="Video 1"
                                class="video-thumb img-fluid rounded shadow">
                            <div class="play-icon">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Video 2 -->
                <div class="col-md-3 col-12">
                    <a href="video2.mp4" class="video-link">
                        <div class="video-wrapper">
                            <img src="assets/images/portfolio/candid-smile.jpg" alt="Video 2"
                                class="video-thumb img-fluid rounded shadow">
                            <div class="play-icon">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Video 3 -->
                <div class="col-md-3 col-12">
                    <a href="video3.mp4" class="video-link">
                        <div class="video-wrapper">
                            <img src="assets/images/portfolio/joyful-dance.jpg" alt="Video 3"
                                class="video-thumb img-fluid rounded shadow">
                            <div class="play-icon">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Video 4 -->
                <div class="col-md-3 col-12">
                    <a href="video4.mp4" class="video-link">
                        <div class="video-wrapper">
                            <img src="assets/images/portfolio/romantic-sunset.jpg" alt="Video 4"
                                class="video-thumb img-fluid rounded shadow">
                            <div class="play-icon">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <style>
        .video-thumb {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .video-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .play-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 40px;
            color: white;
            padding: 12px 16px;
            border-radius: 50%;
            transition: 0.3s;
        }

        .video-link {
            text-decoration: none;
        }
    </style>



    <!-- Videos Ends -->

    <!-- Portfolio Section Start -->
    <section id="portfolio" class="py-5 bg-light">
        <div class="container-fluid">
            <h2 class="text-center mb-5 fw-bold" style="font-family: 'Epunda Slab', serif;">
                Top Featured Albums
            </h2>
            <div class="row g-4">

                <!-- Portfolio Item 1 -->
                <div class="col-md-3">
                    <div class="card border-0">
                        <img src="assets/images/portfolio/the-perfect-vows.jpg" class="card-img-top" alt="abhi-1">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">The Perfect Vows</h5>
                        </div>
                    </div>
                </div>

                <!-- Portfolio Item 2 -->
                <div class="col-md-3">
                    <div class="card border-0">
                        <img src="assets/images/portfolio/bridal-elegance.jpg" class="card-img-top" alt="abhi-2">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">Bridal Elegance</h5>
                        </div>
                    </div>
                </div>

                <!-- Portfolio Item 3 -->
                <div class="col-md-3">
                    <div class="card border-0">
                        <img src="assets/images/portfolio/forever-together.jpg" class="card-img-top"
                            alt="Forever Together">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">Forever Together</h5>
                        </div>
                    </div>
                </div>

                <!-- Portfolio Item 4 -->
                <div class="col-md-3">
                    <div class="card border-0">
                        <img src="assets/images/portfolio/joyful-moment.jpg" class="card-img-top" alt="abhi-4">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">Joyful Moments</h5>
                        </div>
                    </div>
                </div>

                <!-- Portfolio Item 5 -->
                <div class="col-md-3">
                    <div class="card border-0">
                        <img src="assets/images/portfolio/grand-entry.jpg" class="card-img-top" alt="abhi-5">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">The Grand Entry</h5>
                        </div>
                    </div>
                </div>

                <!-- Portfolio Item 6 -->
                <div class="col-md-3">
                    <div class="card border-0">
                        <img src="assets/images/portfolio/joyful-dance.jpg" class="card-img-top" alt="abhi-6">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">Joyful Dance</h5>
                        </div>
                    </div>
                </div>

                <!-- Portfolio Item 7 -->
                <div class="col-md-3">
                    <div class="card border-0">
                        <img src="assets/images/portfolio/candid-smile.jpg" class="card-img-top" alt="abhi-7">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">Candid Smiles</h5>
                        </div>
                    </div>
                </div>

                <!-- Portfolio Item 8 -->
                <div class="col-md-3">
                    <div class="card border-0">
                        <img src="assets/images/portfolio/romantic-sunset.jpg" class="card-img-top" alt="abhi-8">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">Romantic Sunset</h5>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- Portfolio Section Ends -->
    <!-- Counter Section Start -->
    <!-- Counter Section -->
    <section class="counter-section py-5 text-white"
        style="position: relative; background: url('assets/images/portfolio/grand-entry.jpg') no-repeat center center/cover; min-height: 400px;">
        <!-- Overlay -->
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8);"></div>

        <div class="container position-relative d-flex align-items-center justify-content-center"
            style="z-index: 1; min-height: 400px;">
            <div class="row text-center w-100">
                <!-- Counter 1 -->
                <div class="col-md-3 col-6 mb-4">
                    <i class="fas fa-users fa-3x mb-3"></i>
                    <h2 class="display-4 fw-bold" data-count="500">0</h2>
                    <p class="fs-5">Happy Clients</p>
                </div>

                <!-- Counter 2 -->
                <div class="col-md-3 col-6 mb-4">
                    <i class="fas fa-tasks fa-3x mb-3"></i>
                    <h2 class="display-4 fw-bold" data-count="300">0</h2>
                    <p class="fs-5">Projects Completed</p>
                </div>

                <!-- Counter 3 -->
                <div class="col-md-3 col-6 mb-4">
                    <i class="fas fa-briefcase fa-3x mb-3"></i>
                    <h2 class="display-4 fw-bold" data-count="10">0</h2>
                    <p class="fs-5">Years of Experience</p>
                </div>

                <!-- Counter 4 -->
                <div class="col-md-3 col-6 mb-4">
                    <i class="fas fa-award fa-3x mb-3"></i>
                    <h2 class="display-4 fw-bold" data-count="50">0</h2>
                    <p class="fs-5">Awards Won</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Counter Animation Script -->
    <script>
        const counters = document.querySelectorAll("[data-count]");
        const speed = 200; // Adjust speed

        const startCounter = (counter) => {
            const updateCount = () => {
                const target = +counter.getAttribute("data-count");
                const count = +counter.innerText;

                const increment = Math.ceil(target / speed);

                if (count < target) {
                    counter.innerText = count + increment;
                    setTimeout(updateCount, 20);
                } else {
                    counter.innerText = target;
                }
            };
            updateCount();
        };

        // Animate when section is visible
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.querySelectorAll("[data-count]").forEach(startCounter);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        observer.observe(document.querySelector(".counter-section"));
    </script>


    <!-- Counter Section Ends -->
    <!-- Gallery Section Start -->
    <section class="gallery py-5">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold" style="font-family: 'Epunda Slab', serif;">
                Our Gallery
            </h2>

            <!-- Filter Buttons -->
            <div class="text-center mb-5">
                <button class="btn btn-outline-dark m-1 filter-btn active" data-filter="all">All</button>
                <button class="btn btn-outline-dark m-1 filter-btn" data-filter="engagement">Engagement</button>
                <button class="btn btn-outline-dark m-1 filter-btn" data-filter="wedding">Wedding</button>
                <button class="btn btn-outline-dark m-1 filter-btn" data-filter="haldi">Haldi & Mehndi</button>
                <button class="btn btn-outline-dark m-1 filter-btn" data-filter="baby">Baby Shoot</button>
                <button class="btn btn-outline-dark m-1 filter-btn" data-filter="prewedding">Pre Wedding</button>
            </div>

            <!-- Gallery Items -->
            <div class="row g-3">
                <!-- Wedding -->
                <div class="col-md-4 col-sm-6 col-12 gallery-item" data-category="wedding">
                    <img src="assets/images/portfolio/weeding-moment.jpg" alt="Gallery 1" class="img-fluid">
                    <div class="overlay">
                        <h5>Wedding Moment</h5>
                    </div>
                </div>

                <!-- Wedding -->
                <div class="col-md-4 col-sm-6 col-12 gallery-item" data-category="wedding">
                    <img src="assets/images/portfolio/bridal-elegance.jpg" alt="Gallery 2" class="img-fluid">
                    <div class="overlay">
                        <h5>Bridal Portrait</h5>
                    </div>
                </div>

                <!-- Engagement -->
                <div class="col-md-4 col-sm-6 col-12 gallery-item" data-category="engagement">
                    <img src="assets/images/portfolio/candid-smile.jpg" alt="Gallery 3" class="img-fluid">
                    <div class="overlay">
                        <h5>Engagement Smile</h5>
                    </div>
                </div>

                <!-- Haldi -->
                <div class="col-md-4 col-sm-6 col-12 gallery-item" data-category="haldi">
                    <img src="assets/images/portfolio/the-perfect-vows.jpg" alt="Gallery 4" class="img-fluid">
                    <div class="overlay">
                        <h5>Haldi Ceremony</h5>
                    </div>
                </div>

                <!-- Pre Wedding -->
                <div class="col-md-4 col-sm-6 col-12 gallery-item" data-category="prewedding">
                    <img src="assets/images/portfolio/romantic-sunset.jpg" alt="Gallery 5" class="img-fluid">
                    <div class="overlay">
                        <h5>Romantic Sunset</h5>
                    </div>
                </div>

                <!-- Baby -->
                <div class="col-md-4 col-sm-6 col-12 gallery-item" data-category="baby">
                    <img src="assets/images/portfolio/joyful-dance.jpg" alt="Gallery 6" class="img-fluid">
                    <div class="overlay">
                        <h5>Baby Shoot</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery CSS -->
    <style>
        .gallery-item {
            position: relative;
            overflow: hidden;
            border: none;
            cursor: pointer;
            display: block;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            /* fixed height for uniform look */
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-item .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.55);
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.4s ease;
            color: #fff;
            text-align: center;
        }

        .gallery-item:hover .overlay {
            opacity: 1;
        }

        .gallery-item .overlay h5 {
            font-size: 1.2rem;
            font-weight: bold;
            letter-spacing: 1px;
        }

        /* Hide items when filtered */
        .gallery-item.hide {
            display: none !important;
        }
    </style>

    <!-- Filter JS -->
    <script>
        const filterBtns = document.querySelectorAll(".filter-btn");
        const galleryItems = document.querySelectorAll(".gallery-item");

        filterBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                // Remove active class from all buttons
                filterBtns.forEach(b => b.classList.remove("active"));
                btn.classList.add("active");

                const filter = btn.getAttribute("data-filter");

                galleryItems.forEach(item => {
                    if (filter === "all" || item.getAttribute("data-category") === filter) {
                        item.classList.remove("hide");
                    } else {
                        item.classList.add("hide");
                    }
                });
            });
        });
    </script>


    <!-- Gallery Section Ends -->


    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/body-links.php'; ?>
    <script src="assets/js/script.js"></script>
</body>

</html>