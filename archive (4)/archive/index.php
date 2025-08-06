<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Fridge Repair Service</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome for icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<!-- Include Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />




  <style>
/* Reset */
body {
  margin: 0;
  font-family: Arial, sans-serif;
}

/* Top bar */
.top-bar {
  background-color:blue;
  color: white;
  text-align: center;
  padding: 8px;
  font-weight: bold;
  font-size: 14px;
}

/* Navbar */
.nav-bar {
  background-color: white;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  position: sticky;
  top: 0;
  z-index: 1000;
}

.nav-container {
  max-width: 1200px;
  margin: auto;
  padding: 10px 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

/* Logo */
.logo img {
  height: 50px;
}

/* Links */
.nav-links {
  display: flex;
  align-items: center;
  gap: 25px;
}

.nav-links a {
  color: blue;
  text-decoration: none;
  font-weight: 500;
}

.nav-links .call-now {
  background-color: blue;
  color: white;
  padding: 10px 18px;
  border-radius: 6px;
  font-weight: bold;
  transition: 0.3s;
}

.nav-links .call-now:hover {
  background-color:blue;
}

/* Hamburger Icon */
.navbar-toggler {
  display: none;
  background: none;
  border: none;
  font-size: 24px;
  color: blue;
}

/* Responsive */
@media (max-width: 768px) {
  .navbar-toggler {
    display: block;
  }

  .nav-links {
    display: none;
    flex-direction: column;
    background-color: white;
    width: 100%;
    padding: 20px;
    position: absolute;
    top: 100%;
    left: 0;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

  .nav-links.show {
    display: flex;
  }

  .nav-links a {
    padding: 10px 0;
    width: 100%;
    text-align: center;
  }
}

    
    html, body {
  max-width: 100vw;
  overflow-x: hidden;
}

@media (max-width: 768px) {
  section, .container, .row, .col-lg-6, .col-md-6, .col-md-4, .col-12 {
    padding-left: 8px !important;
    padding-right: 8px !important;
    box-sizing: border-box;
  }
  .testimonial-section, .about-text, .service-center {
    text-align: center !important;
  }
  .nav-links {
    flex-direction: column;
    align-items: flex-start;
    width: 100%;
  }
}

@media (max-width: 480px) {
  h1, h2, .section-title, .form-title, .footer-heading {
    font-size: 1.35rem !important;
  }
  .nav-links a, .nav-bar a[style] {
    font-size: 0.95rem !important;
    padding: 8px 12px !important;
  }
  .testimonial-card {
    padding: 1rem !important;
  }
}

   
  .custom-navbar {
    min-height: 80px; /* increase this value as needed */
    padding-top: 1rem;
    padding-bottom: 1rem;
  }

  .custom-navbar .nav-link,
  .custom-navbar .btn {
    padding-top: 0.75rem;
    padding-bottom: 0.75rem;
  }


    body {
      font-family: 'Poppins', sans-serif;
    }

     .about-text h2 {
    font-weight: bold;
    color: #333;
  }

  .about-text p {
    color: #555;
  }

  .about-text ul li i {
    font-size: 1.1rem;
  }

  @media (max-width: 768px) {
    .about-text {
      text-align: center;
    }

    .about-text ul {
      padding-left: 0;
    }
  }

   .icon img {
  background-color: #ffecec;
  padding: 10px;
  border-radius: 12px;
}
.card:hover {
  transform: translateY(-5px);
  transition: 0.3s ease;
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}
    .float {
      position: fixed;
      width: 50px;
      height: 50px;
      bottom: 100px;
      right: 20px;
      background-color: #25d366;
      color: #fff;
      border-radius: 50%;
      text-align: center;
      font-size: 24px;
      line-height: 50px;
      z-index: 1000;
    }

    .float.call {
      bottom: 40px;
      background-color: #0a66c2;
    }

    .counter-section h2 {
    font-size: 2.5rem;
    font-weight: bold;
  }

  .counter-section p {
    font-size: 1.1rem;
    margin-top: 5px;
  }

  .counter-section i {
    color: white;
  }
   

/* Footer Styles */
.footer {
  background: aliceblue;
  color: blue;
  padding: 3rem 0 1rem;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 15px;
}

/* Footer Grid Layout */
.footer-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 2rem;
  margin-bottom: 2rem;
}

/* Brand Section */
.footer-brand {
  padding-right: 1rem;
}

.logo-wrapper {
  display: flex;
  align-items: center;
  margin-bottom: 1rem;
}

.logo-icon {
  font-size: 2rem;
  color: blue;
  margin-right: 10px;
}

.logo-text {
  font-size: 1.8rem;
  font-weight: 700;
  color: white;
}

.logo-highlight {
  color: #3498db;
}

.brand-description {
  font-size: 0.95rem;
  line-height: 1.6;
  margin-bottom: 1.5rem;
  color:blue;
}

.social-links {
  display: flex;
  gap: 1rem;
}

.social-link {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  background: aliceblue;
  border-radius: 50%;
  color: blue;
  transition: all 0.3s ease;
}

.social-link:hover {
  background: blue;
  transform: translateY(-3px);
}

/* Common Footer Sections */
.footer-heading {
  font-size: 1.2rem;
  font-weight: 600;
  margin-bottom: 1.5rem;
  color: rgb(151, 83, 220);
  position: relative;
  padding-bottom: 0.5rem;
}

.footer-heading::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: 0;
  width: 40px;
  height: 2px;
  background: blue;
}

.link-list, .service-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.link-list li, .service-list li {
  margin-bottom: 0.8rem;
}

.footer-link {
  color: blue;
  text-decoration: none;
  transition: color 0.3s ease;
  font-size: 0.95rem;
  display: inline-block;
}

.footer-link:hover {
  color: blue;
  transform: translateX(5px);
}
/**************************contact****************/
  .contact-section {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
  }
  
  .contact-image-container {
    min-height: 400px;
  }
  
  .image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
  }
  
  .icon-wrapper {
    transition: all 0.3s ease;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  .contact-method:hover .icon-wrapper {
    background-color: rgba(59, 130, 246, 0.2) !important;
    transform: scale(1.05);
  }
  
  .contact-link:hover {
    color: blue !important;
    text-decoration: underline !important;
  }
  
  .form-control, .form-select {
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
  }
  
  .form-control:focus, .form-select:focus {
    border-color: blue;
    box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
  }
  
  .btn-primary {
    background: linear-gradient(90deg, blue, #6366f1);
    border: none;
    transition: all 0.3s ease;
  }
  
  .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
  }
  
  @media (max-width: 991.98px) {
    .contact-image-container {
      min-height: 300px;
    }
    
    .overlay-content {
      padding: 2rem;
    }
  }


/* Newsletter */
.newsletter {
  margin-top: 1.5rem;
}

.newsletter-title {
  font-size: 1rem;
  margin-bottom: 0.8rem;
  color: blue;
}

.newsletter-form {
  display: flex;
}

.newsletter-input {
  flex: 1;
  padding: 10px 15px;
  border: none;
  border-radius: 4px 0 0 4px;
  font-size: 0.9rem;
}

.newsletter-btn {
  background: blue;
  color: white;
  border: none;
  padding: 0 15px;
  border-radius: 0 4px 4px 0;
  cursor: pointer;
  transition: background 0.3s ease;
}

.newsletter-btn:hover {
  background: #ef860e;
}

/* Footer Bottom */
.footer-bottom {
  border-top: 1px solid rgba(255,255,255,0.1);
  padding-top: 1.5rem;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}

.copyright {
  font-size: 0.9rem;
  color: #bdc3c7;
  margin-bottom: 1rem;
}

.highlight {
  color: #ef860e;
  font-weight: 600;
}

.legal-links {
  display: flex;
  gap: 1.5rem;
}

.legal-link {
  color: blue;
  text-decoration: none;
  font-size: 0.85rem;
  transition: color 0.3s ease;
}

.legal-link:hover {
  color: blue;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
  .footer-grid {
    grid-template-columns: 1fr 1fr;
  }
  
  .footer-brand {
    grid-column: 1 / -1;
  }
}

@media (max-width: 480px) {
  .footer-grid {
    grid-template-columns: 1fr;
  }
  
  .footer-bottom {
    flex-direction: column;
    gap: 1rem;
  }
  
  .legal-links {
    flex-direction: column;
    gap: 0.5rem;
  }
}

/* Font Awesome for icons */
     .carousel-caption {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    left: 5%;
    right: 5%;
    text-align: left;
    color: white;
  }

  /* Responsive adjustment for small screens */
  @media (max-width: 768px) {
    .carousel-caption h1 {
      font-size: 1.5rem;
    }

    .carousel-caption p {
      font-size: 0.9rem;
    }

    .carousel-caption {
      top: 60%;
      transform: translateY(-50%);
    }
  }

  .carousel-inner img {
    height: 100vh;
    object-fit: cover;
  }
#contact .form-control,
#contact .form-select {
  border-radius: 0.5rem;
  padding: 10px 14px;
}

#contact button:hover {
  background-color: #004080;
  transition: 0.3s;
}




  body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        
        .top-bar {
            background-color: blue; /* Dark green */
            color: aliceblue;
            padding: 8px 0;
            font-size: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .top-bar span {
            margin: 0 20px;
        }
        
        .nav-bar {
            background-color:aliceblue; /* Slightly darker green */
            padding: 20px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .service-center {
            font-weight: bold;
            font-size: 18px;
            color:blue;
            margin-left: 20px;
        }
        
        .nav-links {
            display: flex;
            gap: 20px;
            margin-right: 20px;
        }
        
        .nav-links a {
            color: blue;
            text-decoration: none;
            font-size: 14px;
        }
        
        .pointer {
            font-size: 24px;
            color: #00cc00; /* Light green accent */
            margin-left: 20px;
        }

        
/*************service**************/
  .custom-btn {
    border: 2px solid blue;
    color: blue;
    font-weight: 600;
    transition: all 0.3s ease;
  }

  .custom-btn:hover {
    background-color: blue;
    color: white;
    border: 5px solid blue;
  }

/***************************faq******/
.faq-section {
  font-family: 'Segoe UI', Arial, sans-serif;
}
.faq-accordion .accordion-button:focus,
.faq-accordion .accordion-button:not(.collapsed) {
  background-color: #e0cdf6;
  color: blue;
  box-shadow: none;
}
.faq-accordion .accordion-item {
  border-radius: 10px;
  overflow: hidden;
}
.faq-accordion .accordion-body {
  font-size: 1.09em;
  color: #333;
}
@media (max-width: 990px) {
  .faq-section .row {
    flex-direction: column;
  }
  .faq-section .col-lg-6 {
    width: 100% !important;
    max-width: 100%;
  }
  .faq-section img {
    max-height: 220px;
  }
}



/*************testimonial***************/
 .testimonial-section {
    position: relative;
    overflow: hidden;
  }
  
  .testimonial-card {
    position: relative;
    transition: all 0.3s ease;
    border: 1px solid rgba(0,0,0,0.05);
  }
  
  .testimonial-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
  }
  
  .client-avatar {
    object-fit: cover;
    border: 3px solid #e2e8f0;
  }
  
  .testimonial-text {
    position: relative;
    z-index: 1;
    color: #4a5568;
  }
  
  .star {
    font-size: 1.2rem;
    margin-right: 2px;
  }
  
  .testimonial-track {
    transition: transform 0.5s ease;
  }
  
  .dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: #cbd5e0;
    border: none;
    padding: 0;
    transition: all 0.3s ease;
  }
  
  .dot.active {
    background-color: blue;
    width: 30px;
    border-radius: 5px;
  }
  
  @media (max-width: 768px) {
    .testimonial-slide {
      flex: 0 0 100%;
    }
  }

/*****************contact************/
/* Base Styles */
.contact-section {
  padding: 3rem 0;
  background: #f9f9f9;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 15px;
}

/* Layout */
.contact-wrapper {
  display: flex;
  flex-wrap: wrap;
  gap: 2rem;
}

.contact-image-col, 
.contact-form-col {
  flex: 1 1 45%;
  min-width: 300px;
}

/* Image Column Styles */
.contact-image-container {
  position: relative;
  border-radius: 12px;
  overflow: hidden;
  height: 100%;
  min-height: 350px;
}

.contact-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.image-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: blue; /* rebeccapurple overlay */
  color: white;
  display: flex;
  align-items: flex-end;
  padding: 2rem;
}

.overlay-content {
  width: 100%;
}

.overlay-title {
  font-size: 1.8rem;
  margin-bottom: 0.5rem;
  font-weight: 700;
}

.overlay-text {
  font-size: 1rem;
  margin-bottom: 1.5rem;
  opacity: 0.9;
}

.contact-method {
  display: flex;
  align-items: center;
  margin-bottom: 0.8rem;
}

.icon {
  margin-right: 10px;
  font-size: 1.1rem;
}

.contact-link {
  color: white;
  text-decoration: none;
  transition: opacity 0.3s;
}

.contact-link:hover {
  opacity: 0.8;
}

/* Form Column Styles */
.form-container {
  background: white;
  border-radius: 12px;
  padding: 2rem;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
  height: 100%;
}

.form-title {
  font-size: 1.8rem;
  color: blue; /* rebeccapurple */
  margin-bottom: 0.5rem;
  font-weight: 700;
}

.form-subtitle {
  color: #666;
  margin-bottom: 1.5rem;
  font-size: 0.95rem;
}

.contact-form {
  display: flex;
  flex-direction: column;
  gap: 1.2rem;
}

.form-group {
  position: relative;
}

.form-input {
  width: 100%;
  padding: 12px 15px 12px 40px;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-size: 0.95rem;
  transition: all 0.3s;
}

.form-input:focus {
  outline: none;
  border-color: blue; /* rebeccapurple */
  box-shadow: 0 0 0 3px rgba(102, 51, 153, 0.1);
}

.textarea {
  padding: 12px 15px;
  resize: vertical;
}

.input-icon {
  position: absolute;
  left: 15px;
  top: 50%;
  transform: translateY(-50%);
  color: blue; /* rebeccapurple */
  font-size: 1rem;
}

.submit-btn {
  background: blue; /* rebeccapurple */
  color: white;
  border: none;
  padding: 12px 20px;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  transition: all 0.3s;
}

.submit-btn:hover {
  background: blue; /* Darker rebeccapurple */
  transform: translateY(-2px);
}

/* Responsive Adjustments */
@media (max-width: 768px) {
  .contact-wrapper {
    flex-direction: column;
  }
  
  .contact-image-col, 
  .contact-form-col {
    flex: 1 1 100%;
  }
  
  .contact-image-container {
    min-height: 250px;
  }
  
  .form-container {
    padding: 1.5rem;
  }
}

@media (max-width: 480px) {
  .form-title {
    font-size: 1.5rem;
  }
  
  .overlay-title {
    font-size: 1.5rem;
  }
  
  .form-input {
    padding: 10px 12px 10px 35px;
  }
  
  .input-icon {
    font-size: 0.9rem;
    left: 12px;
  }
}










.custom-sticky-navbar {
  position: sticky;
  top: 0;
  z-index: 1050;
  background: aliceblue;
  width: 100%;
  transition: box-shadow 0.3s;
}

.top-bar {
  background: blue;
  color: aliceblue;
  padding: 8px 0;
  font-size: 14px;
  display: flex;
  align-items: center;
  min-height: 36px;
  justify-content: center;
}

.nav-bar {
  background: aliceblue;
  padding: 10px 0;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  flex-wrap: wrap;
}

.service-center {
  font-weight: bold;
  color: blue;
  font-size: 1.15rem;
  margin-left: 10px;
}

.navbar-toggler {
  display: none;
  background: transparent;
  border: none;
  font-size: 1.7rem;
  color: blue;
  margin-left: auto;
  margin-right: 10px;
}

.nav-links {
  display: flex;
  gap: 16px;
  margin-right: 10px;
  align-items: center;
}

.nav-links a {
  color: blue;
  text-decoration: none;
  font-size: 15px;
  padding: 8px 0;
  font-weight: 500;
  transition: color 0.2s;
}

/* Mobile Responsive Styles */
@media (max-width: 768px) {
  .nav-bar, .top-bar {
    flex-direction: column !important;
    align-items: stretch;
  }
  .service-center {
    text-align: center;
    margin: 8px 0 0 0;
  }
  .navbar-toggler {
    display: block !important;
  }
  .nav-links {
    display: none;
    flex-direction: column;
    width: 100%;
    background: aliceblue;
    border-radius: 0 0 8px 8px;
    margin: 0 0 8px 0;
    box-shadow: 0 4px 10px rgba(102,51,153,0.03);
  }
  .nav-links.active {
    display: flex;
  }
  .nav-links a {
    padding: 12px 16px !important;
    font-size: 1.07rem;
    border-bottom: 1px solid #eee;
    width: 100%;
  }
  .nav-links a:last-child {
    border-bottom: none;
  }
  .call-now-btn {
    width: 98%;
    margin: 8px auto 0 auto;
    display: block;
    padding: 11px 0;
    font-size: 1rem;
    background: blue;
    color: aliceblue !important;
    border-radius: 3px;
    text-align: center;
    text-decoration: none;
    font-weight: bold;
    border: none;
  }
}

/**************************abt**************/
.about-section {
  background-color: #f8f9fa;
}

.border-highlight {
  border: 3px solid blue;
  border-radius: 20px;
}

.about-content h2 {
  font-size: 2rem;
}

.about-content .btn {
  background-color: blue;
  border: none;
}

.about-content .btn:hover {
  background-color: blue;
}

@media (max-width: 767.98px) {
  .about-content {
    padding-left: 0 !important;
    text-align: center;
  }

  .about-content h2 {
    font-size: 1.6rem;
  }

  .about-content p {
    text-align: justify;
  }
}





  </style>
</head>
<body>

<!-- Top Sticky Bar -->
<div class="top-bar">
  Always at Your Service – 24/7, No Breaks
</div>

<!-- Navbar -->
<nav class="nav-bar">
  
    <!-- Logo -->
    <div class="logo" style="padding: right 50px;">
      <img src="image/logo3.jpg" alt="Logo"  />
    </div> 

    <!-- Hamburger Icon -->
    <button class="navbar-toggler" id="mobileNavToggler" aria-label="Toggle navigation">
      <i class="fas fa-bars"></i>
    </button>

    <!-- Navigation Links -->
    <div class="nav-links" id="navLinks" >
      <a href="#index">Home</a>
      <a href="#services">Services</a>
      <a href="#about">About</a>
      <a href="#contact">Contact</a>
      <a href="#whychooseus">Why Choose Us</a>
      <a href="tel:+918080803052" class="call-now">Call Now</a>
    </div>
 
</nav>


   

<!-- Carousel -->
<section id="home" class="hero-banner d-flex align-items-center justify-content-center" style="position: relative; height: 400px; background: url('image/bann2.jpg') center center / cover no-repeat;">
  <!-- Transparent Overlay -->
  <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1;"></div>

  <!-- Content -->
  <div class="container text-center" style="z-index: 2; padding: 40px;">
    <h1 style="color: #fff; font-size: 2.5rem;">Top-Notch Fridge Repair Services</h1>
    <p class="lead" style="color: #fbe8de;">Quick, Trusted & Budget-Friendly Service at Your Door</p>
    <a href="#contact" class="btn btn-light mt-3" style=" background-color: blue; color: aliceblue;" >Book Now</a>
  </div>
</section>





<!-- About Section -->
<section id="about" class="about-section py-5" style="background-color: #f8f9fa;">
  <div class="container">
    <div class="row g-5 align-items-center">
      
      <!-- Image Section -->
      <div class="col-lg-6 col-md-12 order-lg-2">
        <div class="position-relative">
          <img src="image/about1.jpg" alt="Technician Working" class="img-fluid rounded-4 shadow-lg w-100" />
          
          <!-- Bottom Left Badge -->
          <div class="position-absolute bottom-0 start-0 bg-white p-3 rounded-3 shadow-sm m-3 d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3">
              <i class="fas fa-award fs-4"></i>
            </div>
            <div>
              <h6 class="fw-bold mb-1">10+ Years</h6>
              <p class="text-muted small mb-0">Trusted Experience</p>
            </div>
          </div>

          <!-- Top Right Icon -->
          <div class="position-absolute top-0 end-0 bg-white p-3 rounded-circle shadow-sm m-3 d-none d-md-block">
            <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle">
              <i class="fas fa-headset fs-4"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Text Section -->
      <div class="col-lg-6 col-md-12 order-lg-1">
        <div class="about-content">
          <span class="badge bg-primary bg-opacity-10 text-primary mb-3 px-3 py-2 rounded-pill fw-semibold">About Us</span>
          <h2 class="fw-bold mb-4 display-6">
            Expert Home Appliance Services with 
            <span class="text-primary">10+ Years</span> of Trust
          </h2>

          <div class="row mb-3">
            <div class="col-12 col-sm-6 mb-3">
              <div class="d-flex align-items-start">
                <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle me-3">
                  <i class="fas fa-tools"></i>
                </div>
                <div>
                  <h6 class="mb-1 fw-semibold">Certified Technicians</h6>
                  <p class="text-muted small mb-0">Skilled & certified repair experts</p>
                </div>
              </div>
            </div>
            <div class="col-12 col-sm-6 mb-3">
              <div class="d-flex align-items-start">
                <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle me-3">
                  <i class="fas fa-clock"></i>
                </div>
                <div>
                  <h6 class="mb-1 fw-semibold">Same-Day Service</h6>
                  <p class="text-muted small mb-0">Quick response when you need it</p>
                </div>
              </div>
            </div>
          </div>

          <p class="text-muted mb-4">
            We provide fast, reliable repair and maintenance services for all major home appliances. Customer satisfaction and convenience are our top priorities.
          </p>

          <div class="d-flex align-items-center mb-4">
            <div class="me-4 text-center">
              <h3 class="fw-bold text-primary mb-0">5K+</h3>
              <small class="text-muted">Happy Clients</small>
            </div>
            <div class="text-center">
              <h3 class="fw-bold text-primary mb-0">10K+</h3>
              <small class="text-muted">Successful Repairs</small>
            </div>
          </div>

          <div class="d-flex flex-wrap gap-3">
            <a href="#contact" class="btn btn-primary rounded-pill px-4 py-3 fw-semibold">
              Get Free Estimate <i class="fas fa-arrow-right ms-2"></i>
            </a>
            <a href="tel:+919869690379" class="btn btn-outline-primary rounded-pill px-4 py-3 fw-semibold">
              <i class="fas fa-phone-alt me-2"></i> Call Now
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>





<br><br>

<!-- Services Section -->
<section id="services" class="py-6 py-lg-7" style="background: linear-gradient(135deg, #0d6efd 0%, #084298 100%);">
  <div class="container">
    <div class="text-center mb-6">
      <span class="badge bg-white text-primary mb-3 px-4 py-2 rounded-pill fw-semibold">What We Offer</span>
      <h2 class="display-5 fw-bold text-white mb-3">Premium Appliance Services</h2>
      <p class="lead text-white-50 mb-0 mx-auto" style="max-width: 700px;">Expert repairs and maintenance for all your home appliances with guaranteed satisfaction and transparent pricing.</p>
    </div>

    <div class="row g-4">
      <!-- Card 1 -->
      <div class="col-lg-4 col-md-6">
        <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-lg hover-shadow-xl transition-all">
          <div class="card-body p-5 text-center">
            <div class="icon-xl bg-primary bg-opacity-10 text-primary rounded-circle mb-4 mx-auto">
              <img src="image/icon.png" width="48" alt="Cooling Icon" class="img-fluid">
            </div>
            <h4 class="fw-bold mb-3">Cooling Issues</h4>
            <p class="text-muted mb-4">Trouble with cooling? We diagnose and fix cooling problems for optimal performance.</p>
            <a href="#contact" class="btn btn-outline-primary rounded-pill px-4 stretched-link">Get Service</a>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-lg-4 col-md-6">
        <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-lg hover-shadow-xl transition-all">
          <div class="card-body p-5 text-center">
            <div class="icon-xl bg-primary bg-opacity-10 text-primary rounded-circle mb-4 mx-auto">
              <img src="image/icon1.png" width="48" alt="Compressor Icon" class="img-fluid">
            </div>
            <h4 class="fw-bold mb-3">Compressor Repair</h4>
            <p class="text-muted mb-4">Expert compressor repair for efficient fridge functionality and noise reduction.</p>
            <a href="#contact" class="btn btn-outline-primary rounded-pill px-4 stretched-link">Get Service</a>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-lg-4 col-md-6">
        <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-lg hover-shadow-xl transition-all">
          <div class="card-body p-5 text-center">
            <div class="icon-xl bg-primary bg-opacity-10 text-primary rounded-circle mb-4 mx-auto">
              <img src="image/tv.jpg" width="48" alt="TV Repair Icon" class="img-fluid">
            </div>
            <h4 class="fw-bold mb-3">TV Repair Service</h4>
            <p class="text-muted mb-4">Screen blank or flickering? Expert TV repair at your doorstep, any model.</p>
            <a href="#contact" class="btn btn-outline-primary rounded-pill px-4 stretched-link">Get Service</a>
          </div>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-lg-4 col-md-6">
        <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-lg hover-shadow-xl transition-all">
          <div class="card-body p-5 text-center">
            <div class="icon-xl bg-primary bg-opacity-10 text-primary rounded-circle mb-4 mx-auto">
              <img src="image/fridge.png" width="48" alt="Fridge Icon" class="img-fluid">
            </div>
            <h4 class="fw-bold mb-3">Fridge Repair</h4>
            <p class="text-muted mb-4">Cooling issue? We fix all fridge types fast-leakage, noise, 24/7 service available.</p>
            <a href="#contact" class="btn btn-outline-primary rounded-pill px-4 stretched-link">Get Service</a>
          </div>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="col-lg-4 col-md-6">
        <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-lg hover-shadow-xl transition-all">
          <div class="card-body p-5 text-center">
            <div class="icon-xl bg-primary bg-opacity-10 text-primary rounded-circle mb-4 mx-auto">
              <img src="image/wash.png" width="48" alt="Washing Machine Icon" class="img-fluid">
            </div>
            <h4 class="fw-bold mb-3">Washing Machine Repair</h4>
            <p class="text-muted mb-4">Spinning, leakage, or power issue? We fix all washing machines quickly.</p>
            <a href="#contact" class="btn btn-outline-primary rounded-pill px-4 stretched-link">Get Service</a>
          </div>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="col-lg-4 col-md-6">
        <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-lg hover-shadow-xl transition-all">
          <div class="card-body p-5 text-center">
            <div class="icon-xl bg-primary bg-opacity-10 text-primary rounded-circle mb-4 mx-auto">
              <img src="image/oven.png" width="48" alt="Oven Icon" class="img-fluid">
            </div>
            <h4 class="fw-bold mb-3">Oven & Microwave Repair</h4>
            <p class="text-muted mb-4">Oven not heating or showing errors? We repair all types quickly and safely.</p>
            <a href="#contact" class="btn btn-outline-primary rounded-pill px-4 stretched-link">Get Service</a>
          </div>
        </div>
      </div>
    </div>

    <br>
    <br>
  </div>
</section>
<br>
<!-- Why Choose Us -->
 <section id="whychooseus"></section>
<section class="why-choose-us py-6 py-lg-7" style="background-color: #f8fafc;">
  <div class="container">
    <div class="text-center mb-6">
      <span class="badge bg-primary bg-opacity-10 text-primary mb-3 px-4 py-2 rounded-pill fw-semibold">Our Advantages</span>
      <h2 class="display-5 fw-bold mb-3">Why Customers Trust Us</h2>
      <p class="lead text-muted mx-auto" style="max-width: 700px;">Premium appliance repair services with guaranteed satisfaction, transparent pricing, and exceptional customer care.</p>
    </div>

    <div class="row g-4">
      <!-- Box 1 -->
      <div class="col-lg-3 col-md-6">
        <div class="card h-100 border-0 rounded-4 shadow-sm-hover shadow-hover-lg p-5 text-center transition-all">
          <div class="icon-xl bg-primary bg-opacity-10 text-primary rounded-3 mb-4 mx-auto">
            <i class="fas fa-user-tie fa-2x"></i>
          </div>
          <h4 class="fw-bold mb-3">Expert Technicians</h4>
          <p class="text-muted mb-0">Our certified professionals diagnose and fix all appliance issues with precision and care.</p>
          <div class="position-absolute bottom-0 start-50 translate-middle-x mb-4">
            <div class="bg-primary rounded-pill" style="width: 40px; height: 4px;"></div>
          </div>
        </div>
      </div>

      <!-- Box 2 -->
      <div class="col-lg-3 col-md-6">
        <div class="card h-100 border-0 rounded-4 shadow-sm-hover shadow-hover-lg p-5 text-center transition-all">
          <div class="icon-xl bg-primary bg-opacity-10 text-primary rounded-3 mb-4 mx-auto">
            <i class="fas fa-bolt fa-2x"></i>
          </div>
          <h4 class="fw-bold mb-3">Quick Service</h4>
          <p class="text-muted mb-0">Same-day service available with average response time under 2 hours for urgent cases.</p>
          <div class="position-absolute bottom-0 start-50 translate-middle-x mb-4">
            <div class="bg-primary rounded-pill" style="width: 40px; height: 4px;"></div>
          </div>
        </div>
      </div>

      <!-- Box 3 -->
      <div class="col-lg-3 col-md-6">
        <div class="card h-100 border-0 rounded-4 shadow-sm-hover shadow-hover-lg p-5 text-center transition-all">
          <div class="icon-xl bg-primary bg-opacity-10 text-primary rounded-3 mb-4 mx-auto">
            <i class="fas fa-tag fa-2x"></i>
          </div>
          <h4 class="fw-bold mb-3">Fair Pricing</h4>
          <p class="text-muted mb-0">Upfront quotes with no hidden fees. We beat any written estimate by 10%.</p>
          <div class="position-absolute bottom-0 start-50 translate-middle-x mb-4">
            <div class="bg-primary rounded-pill" style="width: 40px; height: 4px;"></div>
          </div>
        </div>
      </div>

      <!-- Box 4 -->
      <div class="col-lg-3 col-md-6">
        <div class="card h-100 border-0 rounded-4 shadow-sm-hover shadow-hover-lg p-5 text-center transition-all">
          <div class="icon-xl bg-primary bg-opacity-10 text-primary rounded-3 mb-4 mx-auto">
            <i class="fas fa-shield-alt fa-2x"></i>
          </div>
          <h4 class="fw-bold mb-3">Service Warranty</h4>
          <p class="text-muted mb-0">90-day warranty on all repairs with free follow-up service if needed.</p>
          <div class="position-absolute bottom-0 start-50 translate-middle-x mb-4">
            <div class="bg-primary rounded-pill" style="width: 40px; height: 4px;"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="text-center mt-6">
     
    </div>
  </div>
</section>




<!-- Counter Section -->
<section class="py-5 text-white counter-section" style="background-color: blue;">
  <div class="container">
    <div class="row text-center">
      <div class="col-md-3 mb-4">
        <i class="fas fa-tools fa-3x mb-3"></i>
        <h2 class="counter" data-target="6820">0</h2>
        <p>Refrigerator Repairs</p>
      </div>
      <div class="col-md-3 mb-4">
        <i class="fas fa-hand-holding-heart fa-3x mb-3"></i>
        <h2 class="counter" data-target="9000">0</h2>
        <p>Satisfied Clients</p>
      </div>
      <div class="col-md-3 mb-4">
        <i class="fas fa-user-cog fa-3x mb-3"></i>
        <h2 class="counter" data-target="236">0</h2>
        <p>Repairing Experts</p>
      </div>
      <div class="col-md-3 mb-4">
        <i class="fas fa-cogs fa-3x mb-3"></i>
        <h2 class="counter" data-target="4560">0</h2>
        <p>Replace Parts</p>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="faq-section py-6 py-lg-7" style="background: linear-gradient(to bottom, #f8f9fa 0%, #ffffff 100%);">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Left: FAQ Accordion -->
      <div class="col-lg-6">
        <div class="pe-lg-5">
          <span class="badge bg-primary bg-opacity-10 text-primary mb-3 px-4 py-2 rounded-pill fw-semibold">Need Help?</span>
          <h2 class="display-5 fw-bold mb-4">Frequently Asked Questions</h2>
          <p class="lead text-muted mb-5">Find quick answers to common questions about our appliance repair services.</p>
          
          <div class="accordion" id="faqAccordion">
            <!-- Item 1 -->
            <div class="accordion-item border-0 mb-3 rounded-4 overflow-hidden shadow-sm">
              <h3 class="accordion-header" id="faq1">
                <button class="accordion-button collapsed px-4 py-3 fw-semibold text-dark bg-white" type="button" 
                  data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
                  <i class="fas fa-clock text-primary me-3"></i>
                  How quickly can you repair my fridge?
                </button>
              </h3>
              <div id="collapse1" class="accordion-collapse collapse" aria-labelledby="faq1" data-bs-parent="#faqAccordion">
                <div class="accordion-body px-4 pb-4 pt-0 bg-white">
                  <p class="mb-0">Most fridge repairs are completed within 2-4 hours of our technician's arrival. Emergency same-day service is available for urgent cases.</p>
                </div>
              </div>
            </div>

            <!-- Item 2 -->
            <div class="accordion-item border-0 mb-3 rounded-4 overflow-hidden shadow-sm">
              <h3 class="accordion-header" id="faq2">
                <button class="accordion-button collapsed px-4 py-3 fw-semibold text-dark bg-white" type="button" 
                  data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                  <i class="fas fa-home text-primary me-3"></i>
                  Do you offer doorstep service?
                </button>
              </h3>
              <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2" data-bs-parent="#faqAccordion">
                <div class="accordion-body px-4 pb-4 pt-0 bg-white">
                  <p class="mb-0">Yes, we provide free home visits across all major areas. Our technicians come fully equipped with tools and replacement parts.</p>
                </div>
              </div>
            </div>

            <!-- Item 3 -->
            <div class="accordion-item border-0 mb-3 rounded-4 overflow-hidden shadow-sm">
              <h3 class="accordion-header" id="faq3">
                <button class="accordion-button collapsed px-4 py-3 fw-semibold text-dark bg-white" type="button" 
                  data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                  <i class="fas fa-shield-alt text-primary me-3"></i>
                  Is there any warranty on repair services?
                </button>
              </h3>
              <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3" data-bs-parent="#faqAccordion">
                <div class="accordion-body px-4 pb-4 pt-0 bg-white">
                  <p class="mb-0">We offer a 90-day warranty on all parts and labor. If the same issue reoccurs, we'll repair it at no additional cost.</p>
                </div>
              </div>
            </div>

            <!-- Item 4 -->
            <div class="accordion-item border-0 rounded-4 overflow-hidden shadow-sm">
              <h3 class="accordion-header" id="faq4">
                <button class="accordion-button collapsed px-4 py-3 fw-semibold text-dark bg-white" type="button" 
                  data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                  <i class="fas fa-tag text-primary me-3"></i>
                  Which fridge brands do you service?
                </button>
              </h3>
              <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="faq4" data-bs-parent="#faqAccordion">
                <div class="accordion-body px-4 pb-4 pt-0 bg-white">
                  <p class="mb-0">We repair all major brands including LG, Samsung, Whirlpool, Haier, Godrej, Voltas, and more. Our technicians are certified for multiple brands.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right: Image -->
      <div class="col-lg-6">
        <div class="position-relative">
          <img src="image/faq3.jpg" alt="Appliance Repair Technician" class="img-fluid rounded-4 shadow-lg w-100" style="height: 500px; object-fit: cover;">
          <div class="position-absolute bottom-0 start-0 bg-white p-4 rounded-3 shadow-sm m-4">
            <div class="d-flex align-items-center">
              <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3">
                <i class="fas fa-headset fs-4"></i>
              </div>
              
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!----testimonial-->
<!-- TESTIMONIAL SECTION -->
<section class="testimonial-section py-5 bg-light">
  <div class="container">
    <div class="section-header text-center mb-5">
      <h2 class="section-title fw-bold display-5">Voices of Satisfaction</h2>
      <p class="section-subtitle text-muted fs-5">Trusted by thousands of happy customers across India</p>
      <div class="divider mx-auto my-4" style="width: 80px; height: 3px; background: linear-gradient(90deg, #3b82f6, #8b5cf6);"></div>
    </div>

    <div class="testimonial-slider position-relative">
      <div class="testimonial-track row g-4 flex-nowrap overflow-hidden py-3">
        <!-- Slide 1 -->
        <div class="testimonial-slide col-12 col-md-6 col-lg-4">
          <div class="testimonial-card bg-white p-4 rounded-4 shadow-sm h-100">
            <div class="quote-icon fs-1 text-primary opacity-10">“</div>
            <div class="client-info d-flex align-items-center mb-3">
              <img src="image/t1.jpg" alt="Neha Patil" class="client-avatar rounded-circle me-3" width="60" height="60">
              <div class="client-details">
                <h5 class="client-name fw-bold mb-0">Neha Patil</h5>
                <p class="client-location text-muted small mb-0">Pune</p>
              </div>
            </div>
            <p class="testimonial-text mb-4">I booked online and got same-day service. The technician arrived on time and fixed my AC in under an hour. Super convenient service!</p>
            <div class="rating text-warning">
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
            </div>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="testimonial-slide col-12 col-md-6 col-lg-4">
          <div class="testimonial-card bg-white p-4 rounded-4 shadow-sm h-100">
            <div class="quote-icon fs-1 text-primary opacity-10">“</div>
            <div class="client-info d-flex align-items-center mb-3">
              <img src="image/t2.jpg" alt="Amit Verma" class="client-avatar rounded-circle me-3" width="60" height="60">
              <div class="client-details">
                <h5 class="client-name fw-bold mb-0">Amit Verma</h5>
                <p class="client-location text-muted small mb-0">Jaipur</p>
              </div>
            </div>
            <p class="testimonial-text mb-4">Great customer service throughout. The technician explained everything clearly and even gave me tips to maintain my washing machine.</p>
            <div class="rating text-warning">
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
            </div>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="testimonial-slide col-12 col-md-6 col-lg-4">
          <div class="testimonial-card bg-white p-4 rounded-4 shadow-sm h-100">
            <div class="quote-icon fs-1 text-primary opacity-10">“</div>
            <div class="client-info d-flex align-items-center mb-3">
              <img src="image/t3.jpg" alt="Siddharth Rao" class="client-avatar rounded-circle me-3" width="60" height="60">
              <div class="client-details">
                <h5 class="client-name fw-bold mb-0">Siddharth Rao</h5>
                <p class="client-location text-muted small mb-0">Hyderabad</p>
              </div>
            </div>
            <p class="testimonial-text mb-4">Quick diagnosis and repair of my microwave. The price was reasonable and they included a 3-month warranty. Very professional!</p>
            <div class="rating text-warning">
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
              <span class="star">★</span>
            </div>
          </div>
        </div>

        
      <!-- Slider Navigation -->
     
    </div>
  </div>
</section>




<!-- Contact -->
<section id="contact" class="contact-section py-5">
  <div class="container">
    <div class="row g-0 shadow-lg rounded-4 overflow-hidden">
      <!-- Contact Image Column -->
      <div class="col-lg-6 position-relative">
        <div class="contact-image-container h-100">
          <img src="image/cont.jpg" 
               alt="Technician repairing appliance" 
               class="contact-image w-100 h-100 object-fit-cover">
          <div class="image-overlay bg-dark bg-opacity-50 text-white p-4 p-lg-5 d-flex flex-column justify-content-center">
            <div class="overlay-content">
              <h3 class="overlay-title display-5 fw-bold mb-3">Need Appliance Repair?</h3>
              <p class="overlay-text fs-5 mb-4">24/7 emergency service with 1-hour response time guarantee</p>
              
              <div class="contact-methods">
                <div class="contact-method d-flex align-items-center mb-3">
                  <div class="icon-wrapper bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                    <i class="fas fa-phone-alt text-primary fs-4"></i>
                  </div>
                  <div>
                    <p class="mb-0 small text-white-50">Emergency Hotline</p>
                    <a href="tel:+919869690379" class="contact-link text-white fs-5 fw-bold text-decoration-none">9869690379</a>
                  </div>
                </div>
                
                <div class="contact-method d-flex align-items-center mb-3">
                  <div class="icon-wrapper bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                    <i class="fas fa-envelope text-primary fs-4"></i>
                  </div>
                  <div>
                    <p class="mb-0 small text-white-50">Email Support</p>
                    <a href="mailto:Info@24x7repairhelpcentre.in" class="contact-link text-white fs-5 fw-bold text-decoration-none">Info@24x7repairhelpcentre.in</a>
                  </div>
                </div>
                
                <div class="contact-method d-flex align-items-center">
                  <div class="icon-wrapper bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                    <i class="fas fa-clock text-primary fs-4"></i>
                  </div>
                  <div>
                    <p class="mb-0 small text-white-50">Service Hours</p>
                    <p class="text-white fs-5 fw-bold mb-0">24/7 All Days</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Contact Form Column -->
      <div class="col-lg-6 bg-white p-4 p-md-5">
        <div class="form-container h-100 d-flex flex-column justify-content-center">
          <div class="text-center text-lg-start mb-4">
            <h3 class="form-title display-6 fw-bold text-primary mb-2">Get a Free Quote</h3>
            <p class="form-subtitle text-muted">Fill this form and we'll contact you within <span class="fw-bold">30 minutes</span></p>
            <div class="divider mx-auto mx-lg-0" style="width: 60px; height: 3px; background: linear-gradient(90deg, #3b82f6, #8b5cf6);"></div>
          </div>
          
          <form id="serviceForm" action="sendmail.php" method="POST" novalidate>

            <div id="formMessages"></div>
            
            <div class="row g-3">
              <div class="col-md-6">
                <div class="form-floating">
                  <input type="text" class="form-control rounded-3" id="name" name="name" placeholder="Your Name" required>
                  <label for="name">Your Name*</label>
                  <div class="invalid-feedback">Please provide your name</div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-floating">
                  <input type="tel" class="form-control rounded-3" id="phone" name="phone" placeholder="Phone Number" required>
                  <label for="phone">Phone Number*</label>
                  <div class="invalid-feedback">Please provide a valid phone number</div>
                </div>
              </div>

              <div class="col-12">
                <div class="form-floating">
                  <input type="email" class="form-control rounded-3" id="email" name="email" placeholder="Email Address">
                  <label for="email">Email Address (Optional)</label>
                </div>
              </div>

              <div class="col-12">
                <div class="form-floating">
                  <select class="form-select rounded-3" id="service" name="service" required>
                    <option value="" selected disabled>Select Service Needed</option>
                    <option value="Fridge Repair">Fridge Repair</option>
                    <option value="AC Repair">AC Repair</option>
                    <option value="Washing Machine Repair">Washing Machine Repair</option>
                    <option value="Other">Other</option>
                  </select>
                  <label for="service">Service Needed*</label>
                  <div class="invalid-feedback">Please select a service</div>
                </div>
              </div>

              <div class="col-12">
                <div class="form-floating">
                  <textarea class="form-control rounded-3" id="message" name="message" placeholder="Describe your issue" style="height: 100px"></textarea>
                  <label for="message">Describe your issue</label>
                </div>
              </div>

              <!-- Hidden honeypot field for spam protection -->
              <input type="text" name="honeypot" style="display:none">

              <div class="col-12 mt-2">
                <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 py-3 fw-bold" id="submitBtn">
                  <span id="submitText">Request Service Now</span>
                  <i class="fas fa-arrow-right ms-2"></i>
                </button>
              </div>

              <div class="col-12">
                <p class="small text-muted text-center mb-0">
                  <i class="fas fa-lock me-1"></i> Your information is secure and will never be shared
                </p>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>



<script>
document.getElementById("serviceForm").addEventListener("submit", function(e) {
  e.preventDefault(); // Prevent default form submission

  const form = e.target;
  const formData = new FormData(form);
  const submitBtn = document.getElementById("submitBtn");
  const submitText = document.getElementById("submitText");
  const formMessages = document.getElementById("formMessages");

  // Change button text to show loading
  submitBtn.disabled = true;
  submitText.textContent = "Sending...";

  fetch("sendmail.php", {
    method: "POST",
    body: formData,
  })
    .then(response => response.text())
    .then(result => {
      submitBtn.disabled = false;
      submitText.textContent = "Request Service Now";

      if (result.trim() === "success") {
        form.reset();
        formMessages.innerHTML = `<div class="alert alert-success">✅ Your request has been sent successfully.</div>`;
      } else {
        formMessages.innerHTML = `<div class="alert alert-danger">❌ ${result}</div>`;
      }
    })
    .catch(error => {
      submitBtn.disabled = false;
      submitText.textContent = "Request Service Now";
      formMessages.innerHTML = `<div class="alert alert-danger">❌ An error occurred. Please try again.</div>`;
    });
});
</script>



<!-- Map -->
<div style="width: 100%; height: 450px;">
  <iframe 
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d241316.70176591733!2d72.71412916451202!3d19.082482212380583!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c6306644edc1%3A0x5da4ed8f8d648c69!2sMumbai%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1754394629622!5m2!1sen!2sin" 
    width="100%" 
    height="100%" 
    style="border:0;" 
    allowfullscreen="" 
    loading="lazy" 
    referrerpolicy="no-referrer-when-downgrade">
  </iframe>
</div>

<!-- Modern Footer -->
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      
      <!-- Brand Info -->
      <div class="footer-brand">
        <div class="logo" style="padding: right 50px;">
      <img src="image/logo3.jpg" alt="Logo" />
    </div>
    <br>
        <p class="brand-description">
          Your trusted partner for fast, reliable, and affordable refrigerator repair services with 24/7 emergency support.
        </p>
        
        <!-- Social Media -->
        <div class="social-links">
          <a href="#" class="social-link" aria-label="Facebook">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="#" class="social-link" aria-label="Twitter">
            <i class="fab fa-twitter"></i>
          </a>
          <a href="#" class="social-link" aria-label="Instagram">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="#" class="social-link" aria-label="WhatsApp">
            <i class="fab fa-whatsapp"></i>
          </a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="footer-links">
        <h3 class="footer-heading">Quick Links</h3>
        <ul class="link-list">
          <li><a href="#home" class="footer-link">Home</a></li>
          <li><a href="#services" class="footer-link">Our Services</a></li>
          <li><a href="#about" class="footer-link">About Us</a></li>
          <li><a href="#contact" class="footer-link">Contact</a></li>
        
        </ul>
      </div>

      <!-- Services -->
      <div class="footer-services">
        <h3 class="footer-heading">Our Services</h3>
        <ul class="service-list">
          <li><a href="#services" class="footer-link">Emergency Repairs</a></li>
          <li><a href="#services" class="footer-link">Preventive Maintenance</a></li>
          <li><a href="#services" class="footer-link">Parts Replacement</a></li>
          <li><a href="#services" class="footer-link">Installation</a></li>
          <li><a href="#services" class="footer-link">Annual Contracts</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="footer-contact">
        <h3 class="footer-heading">Contact Us</h3>
        <div class="contact-info">
          <div class="contact-item">
            <i class="fas fa-map-marker-alt contact-icon"></i>
            <span>Mumbai, Maharastra 400001</span>
          </div>
          <div class="contact-item">
            <i class="fas fa-phone-alt contact-icon"></i>
            <a href="tel:+918080803052">+919869690379</a>
          </div>
          <div class="contact-item">
            <i class="fas fa-envelope contact-icon"></i>
            <a href="mailto:24x7servicecentehelp.com">Info@24x7repairhelpcentre.in</a>
          </div>
        </div>
        
        <!-- Newsletter -->
        <div class="newsletter">
          <h4 class="newsletter-title">Maintenance Tips</h4>
          <form class="newsletter-form">
            <input type="email" placeholder="Your email" class="newsletter-input" required>
            <button type="submit" class="newsletter-btn">
              <i class="fas fa-paper-plane"></i>
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- Copyright -->
    <div class="footer-bottom">
      <div class="copyright">
        &copy; 2025 <span class="highlight" style=" color:blue;">Fridge</span>. All Rights Reserved.
      </div>
      <div class="legal-links">
        <a href="#" class="legal-link">Privacy Policy</a>
        <a href="#" class="legal-link">Terms of Service</a>
        <a href="#" class="legal-link">Sitemap</a>
      </div>
    </div>
  </div>
</footer>


<!-- Include Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"><!-- Floating WhatsApp and Call -->
<a href="https://wa.me/919869690379" class="float whatsapp" target="_blank"><i class="fab fa-whatsapp"></i></a>
<a href="tel:+919869690379" class="float call"><i class="fas fa-phone"></i></a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const counters = document.querySelectorAll('.counter');
  counters.forEach(counter => {
    counter.innerText = '0';

    const updateCounter = () => {
      const target = +counter.getAttribute('data-target');
      const current = +counter.innerText;
      const increment = target / 200;

      if (current < target) {
        counter.innerText = `${Math.ceil(current + increment)}`;
        setTimeout(updateCounter, 10);
      } else {
        counter.innerText = target;
      }
    };

    updateCounter();
  });
</script>
<script>
// Simple slider implementation
document.addEventListener('DOMContentLoaded', function() {
  const slider = document.querySelector('.testimonial-slider');
  const slides = document.querySelectorAll('.testimonial-slide');
  const dotsContainer = document.querySelector('.slider-dots');
  const prevBtn = document.querySelector('.prev-btn');
  const nextBtn = document.querySelector('.next-btn');
  
  // Create dots
  slides.forEach((_, index) => {
    const dot = document.createElement('span');
    dot.classList.add('dot');
    if (index === 0) dot.classList.add('active');
    dot.addEventListener('click', () => {
      goToSlide(index);
    });
    dotsContainer.appendChild(dot);
  });
  
  const dots = document.querySelectorAll('.slider-dots .dot');
  
  let currentIndex = 0;
  
  function updateSlider() {
    slider.scrollTo({
      left: slides[currentIndex].offsetLeft - slider.offsetLeft,
      behavior: 'smooth'
    });
    
    dots.forEach((dot, index) => {
      dot.classList.toggle('active', index === currentIndex);
    });
  }
  
  function goToSlide(index) {
    currentIndex = index;
    updateSlider();
  }
  
  function nextSlide() {
    currentIndex = (currentIndex + 1) % slides.length;
    updateSlider();
  }
  
  function prevSlide() {
    currentIndex = (currentIndex - 1 + slides.length) % slides.length;
    updateSlider();
  }
  
  prevBtn.addEventListener('click', prevSlide);
  nextBtn.addEventListener('click', nextSlide);
  
  // Auto-advance (optional)
  // setInterval(nextSlide, 5000);
});
<!-- Responsive Script -->
const toggler = document.getElementById("mobileNavToggler");
  const navLinks = document.getElementById("navLinks");

  toggler.addEventListener("click", () => {
    navLinks.classList.toggle("show");
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const track = document.querySelector('.testimonial-track');
    const slides = document.querySelectorAll('.testimonial-slide');
    const dots = document.querySelectorAll('.dot');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    
    let currentIndex = 0;
    const slideCount = slides.length;
    const slidesToShow = window.innerWidth < 768 ? 1 : window.innerWidth < 992 ? 2 : 3;
    
    function updateSlider() {
      const slideWidth = slides[0].offsetWidth;
      track.style.transform = `translateX(-${currentIndex * slideWidth}px)`;
      
      // Update dots
      dots.forEach((dot, index) => {
        dot.classList.toggle('active', index === currentIndex);
      });
    }
    
    function goToSlide(index) {
      currentIndex = Math.max(0, Math.min(index, slideCount - slidesToShow));
      updateSlider();
    }
    
    function nextSlide() {
      if (currentIndex < slideCount - slidesToShow) {
        goToSlide(currentIndex + 1);
      } else {
        goToSlide(0);
      }
    }
    
    function prevSlide() {
      if (currentIndex > 0) {
        goToSlide(currentIndex - 1);
      } else {
        goToSlide(slideCount - slidesToShow);
      }
    }
    
    // Event listeners
    nextBtn.addEventListener('click', nextSlide);
    prevBtn.addEventListener('click', prevSlide);
    
    dots.forEach((dot, index) => {
      dot.addEventListener('click', () => goToSlide(index));
    });
    
    // Auto-rotate slides
    let slideInterval = setInterval(nextSlide, 5000);
    
    // Pause on hover
    const slider = document.querySelector('.testimonial-slider');
    slider.addEventListener('mouseenter', () => clearInterval(slideInterval));
    slider.addEventListener('mouseleave', () => {
      slideInterval = setInterval(nextSlide, 5000);
    });
    
    // Responsive adjustments
    window.addEventListener('resize', () => {
      updateSlider();
    });
  });
</script>


<script>
  // Form validation
  (function() {
    'use strict'
    
    const forms = document.querySelectorAll('.needs-validation')
    
    Array.from(forms).forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        
        form.classList.add('was-validated')
      }, false)
    })
  })()
  
  // Animation on scroll
  document.addEventListener('DOMContentLoaded', function() {
    const contactSection = document.getElementById('contact');
    
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.querySelector('.image-overlay').style.opacity = '1';
          entry.target.querySelector('.form-container').style.opacity = '1';
          entry.target.querySelector('.image-overlay').style.transform = 'translateY(0)';
          entry.target.querySelector('.form-container').style.transform = 'translateY(0)';
        }
      });
    }, { threshold: 0.1 });
    
    if (contactSection) {
      observer.observe(contactSection);
      
      // Set initial state for animation
      contactSection.querySelector('.image-overlay').style.opacity = '0';
      contactSection.querySelector('.form-container').style.opacity = '0';
      contactSection.querySelector('.image-overlay').style.transform = 'translateY(20px)';
      contactSection.querySelector('.form-container').style.transform = 'translateY(20px)';
      contactSection.querySelector('.image-overlay').style.transition = 'all 0.6s ease-out';
      contactSection.querySelector('.form-container').style.transition = 'all 0.6s ease-out 0.2s';
    }
  });
</script>





</body>
</html>
