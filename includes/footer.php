<!-- Footer Start -->
<footer class="text-light pt-5"
    style="background: linear-gradient(135deg, #1a1a1a, #000); font-family: 'Epunda Slab', serif; overflow: hidden;">
    <div class="container">
        <div class="row gy-4">

            <!-- Brand / About -->
            <div class="col-md-4 fade-in">
                <h3 class="fw-bold mb-3">Abhi Jogdand Photography</h3>
                <p class="small">
                    Capturing timeless wedding moments with elegance and creativity.
                    Every frame tells a story of love, joy, and togetherness.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="col-md-4 fade-in delay-1">
                <h5 class="fw-bold mb-3">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="#home" class="footer-link">Home</a></li>
                    <li><a href="#portfolio" class="footer-link">Portfolio</a></li>
                    <li><a href="#services" class="footer-link">Services</a></li>
                    <li><a href="#about" class="footer-link">About</a></li>
                    <li><a href="#contact" class="footer-link">Contact</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-md-4 fade-in delay-2">
                <h5 class="fw-bold mb-3">Get in Touch</h5>
                <p class="small mb-1"><i class="bi bi-telephone-fill me-2"></i> +91 8262892934</p>
                <p class="small mb-1"><i class="bi bi-envelope-fill me-2"></i> jogdandabhijit@gmail.com</p>
                <p class="small"><i class="bi bi-geo-alt-fill me-2"></i> Aurangabad, Maharashtra, India - 431001</p>

                <!-- Social Icons -->
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-youtube"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

        </div>

        <!-- Copyright -->
        <div class="text-center border-top border-secondary mt-4 pt-3 fade-in delay-3">
            <p class="mb-0 small">&copy; 2025 Abhi Jogdand Photography | All Rights Reserved</p>
            <p class="mb-0 pb-3">Developed By <a href="https://digrowworld.com" class="footer-link">Digrow World</a></p>
        </div>
    </div>
</footer>
<!-- Footer End -->

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
    /* Fade-in animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in {
        animation: fadeInUp 1s ease forwards;
        opacity: 0;
    }

    .delay-1 {
        animation-delay: 0.3s;
    }

    .delay-2 {
        animation-delay: 0.6s;
    }

    .delay-3 {
        animation-delay: 0.9s;
    }

    /* Footer Links */
    .footer-link {
        color: #bbb;
        text-decoration: none;
        position: relative;
        transition: color 0.3s;
    }

    .footer-link:hover {
        color: yellow;
    }

    .footer-link::after {
        content: "";
        position: absolute;
        width: 0;
        height: 2px;
        left: 0;
        bottom: -3px;
        background: yellow;
        transition: width 0.3s;
    }

    .footer-link:hover::after {
        width: 100%;
    }

    /* Social Icons */
    .social-icon {
        color: #bbb;
        font-size: 1.5rem;
        transition: transform 0.3s, color 0.3s;
    }

    .social-icon:hover {
        color: #fff;
        transform: scale(1.2) rotate(5deg);
    }
</style>