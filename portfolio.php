<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio</title>
    <?php include 'includes/head-links.php'; ?>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>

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


    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/body-links.php'; ?>
</body>

</html>