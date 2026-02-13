<?php
// Get current page name without .php
$currentPage = basename($_SERVER['PHP_SELF'], ".php");
?>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index">
      <img src="assets/images/logo/abhi logo.jpg" alt="Logo" height="40">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link <?php if ($currentPage == 'index') {
            echo 'active text-warning';
          } ?>" href="index">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if ($currentPage == 'portfolio') {
            echo 'active text-warning';
          } ?>"
            href="portfolio">Portfolio</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if ($currentPage == 'about') {
            echo 'active text-warning';
          } ?>" href="about">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if ($currentPage == 'services') {
            echo 'active text-warning';
          } ?>"
            href="services">Services</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if ($currentPage == 'contact') {
            echo 'active text-warning';
          } ?>"
            href="contact">Contact</a>
        </li>

      </ul>
    </div>
  </div>
</nav>