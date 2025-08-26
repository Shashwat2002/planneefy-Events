<?php
if (isset($_POST['send'])) {
  $subject = "Contact Us";
  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $to = "shshwtchauhan@gmail.com";
  $message = $_POST['message'];
  $data = "Name = " . $name . "\nEmail = " . $email . "\nPhone = " . $phone . "\nMessage = " . $message;
  $header = "from :MyPlanneefy Events";
  if (mail($to, $subject, $data, $header)) {
    echo "Thank You For Contacting Us.";
  } else {
    die("Something went wrong");
  }
} ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Myplanneefy Events</title>

  <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="favicon.ico" type="image/svg+xml">
  <link rel="icon" href="favicon-16x16.png" type="image/x-icon">
  <link rel="icon" href="favicon-32x32.png" type="image/x-icon">
  <link rel="icon" href="apple-touch-icon.png" type="image/x-icon">
  <link rel="icon" href="android-chrome-512x512.png" type="image/x-icon">
  <link rel="icon" href="android-chrome-192x192.png" type="image/x-icon">

  <!-- 
    - custom css link
  -->
  <link rel="stylesheet" href="./assets/css/style.css">

  <!-- 
    - google font link
  -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Cuprum:wght@500;600;700&family=Poppins:wght@400;500;600&display=swap"
    rel="stylesheet">

  <!-- 
    - preload images
  -->
  <link rel="preload" as="image" href="event.gif">

</head>

<body>

  <!-- 
    - #HEADER
  -->

  <header class="header" data-header>
    <div class="container">

      <a href="about.html" class="logo">Myplanneefy Events</a>


      <nav class="navbar" data-navbar>

        <div class="wrapper">
          <a href="#" class="logo">
            <img src="favicon.ico" alt="Myplanneefy Events Logo">
          </a>

          <button class="nav-close-btn" aria-label="close menu" data-nav-toggler>
            <ion-icon name="close-outline" aria-hidden="true"></ion-icon>
          </button>
        </div>

        <ul class="navbar-list">

          <li>
            <a href="#home" class="navbar-link" data-nav-link>Home</a>
          </li>

          <li>
            <a href="about.html" class="navbar-link" data-nav-link>About</a>
          </li>

          <li>
            <a href="Services.html" class="navbar-link" data-nav-link>Services</a>
          </li>

          <li>
            <a href="Features.html" class="navbar-link" data-nav-link>Features</a>
          </li>

          <li>
            <a href="FAq.html" class="navbar-link" data-nav-link>FAQ</a>
          </li>

        </ul>

      </nav>




      <button class="nav-open-btn" aria-label="open menu" data-nav-toggler>
        <ion-icon name="menu-outline" aria-hidden="true"></ion-icon>
      </button>

      <button class="btn-outline" id="contact">Lets talk</button>

      <div class="overlay" data-nav-toggler data-overlay></div>

    </div>
  </header>





  <main>
    <article>

      <!-- 
        - #HERO
      -->

      <section class="section hero" id="home" aria-label="hero">
        <div class="container">

          <div class="hero-content">

            <p class="hero-subtitle has-before">Wellcome to MyPlanneefy Events</p>

            <h1 class="h1 hero-title">"Turning Dreams into Events!"</h1>

            <p class="hero-text">
              "Elevate Every Occasion with MyPlanneefy Events: Where Dreams Turn into Unforgettable Memories!"
            </p>

            <div class="btn-group">
              <button id="talk" class="btn btn-primary">Contact Us</a>

              <button class="flex-btn">
                <a href="https://instagram.com/eventsatmyplanify?utm_source=qr&igshid=NGExMmI2YTkyZg%3D%3D" class="flex-btn">
                  <div class="btn-icon">
                    <ion-icon name="play" aria-hidden="true"></ion-icon>
                  </div>
                  
                  <span class="span">Check</span>
                </a>
                
              </button>
            </div>

          </div>

          <figure class="hero-banner has-before img-holder" style="--width: 650; --height: 650;">
            <img src="event.gif" width="650" height="650" alt="hero banner" class="img-cover">
          </figure>

        </div>
      </section>





      <!-- 
        - #ABOUT
      -->

      <section class="section about" id="about" aria-label="about">
        <div class="container">

          <figure class="about-banner">
            <img src="assets/images/plan.jpeg" width="802" height="654" loading="lazy" alt="about banner" class="w-100">
          </figure>

          <div class="about-content">

            <h2 class="h2-sm section-title">Let's Celebrate Together</h2>

            <p class="section-text">
              Our company has been working for three years to make your events classy and comfortable, which is also
              affordable.
            </p>

            <ul class="about-list">

              <li class="has-before">
                Tailored Experiences
              </li>

              <li class="has-before">
                Seamless Coordination
              </li>

              <li class="has-before">
                Stress-Free Solutions
              </li>

            </ul>

            <div class="btn-group">
              <a href="about.html" class="btn btn-primary">Know More</a>

              <button class="flex-btn">
                <div class="btn-icon">
                  <ion-icon name="medal-outline" aria-hidden="true"></ion-icon>
                </div>

                <span class="span">3+ Years Experience</span>
              </button>
            </div>

          </div>

        </div>
      </section>





      <!-- 
        - #SERVICE
      -->

      <section class="section service" id="services" aria-label="service">
        <div class="container">

          <p class="section-subtitle text-center">-What We Offer-</p>

          <h2 class="h2 section-title text-center">Our Services</h2>

          <p class="section-text text-center">

            "Elevating Your Occasions with Exquisite Event Experiences: Where Elegance Meets Affordability, and Your
            Comfort is Our Priority – Myplanneefy Events Services."
          </p>

          <ul class="grid-list">

            <li>
              <div class="service-card has-after">

                <figure class="card-icon">
                  <img src="assets/images/8792873.png" width="140" height="140" loading="lazy"
                    alt="UI/UX Creative Design" class="img">
                </figure>

                <div class="card-content">

                  <h3 class="h3 card-title">Decorations</h3>

                  <p class="card-text">

                    "Transforming spaces into captivating experiences through carefully curated decorations that embody
                    the essence of each event."
                  </p>

                  <a href="https://wa.link/9e6ogk" class="btn-link">
                    <span class="span">LETS TALK</span>

                    <ion-icon name="arrow-forward-outline" aria-hidden="true"></ion-icon>
                  </a>

                </div>

              </div>
            </li>

            <li>
              <div class="service-card has-after">

                <figure class="card-icon">
                  <img src="./assets/images/brid.gif" width="140" height="140" loading="lazy" alt="" class="img">
                </figure>

                <div class="card-content">

                  <h3 class="h3 card-title">Bride Groom Entry</h3>

                  <p class="card-text">
                    "Elevating the anticipation with a grand and memorable entry for the bride and groom, setting the
                    tone for their special day."
                  </p>

                  <a href="https://wa.link/9e6ogk" class="btn-link">
                    <span class="span">LETS TALK</span>

                    <ion-icon name="arrow-forward-outline" aria-hidden="true"></ion-icon>
                  </a>

                </div>

              </div>
            </li>

            <li>
              <div class="service-card has-after">

                <figure class="card-icon">
                  <img src="./assets/images/cater.jpg" width="140" height="140" loading="lazy" alt="" class="img">
                </figure>

                <div class="card-content">

                  <h3 class="h3 card-title">caterning </h3>

                  <p class="card-text">

                    "Crafting culinary experiences that delight and satisfy, catering goes beyond food, enhancing events
                    with taste, presentation, and hospitality."
                  </p>

                  <a href="https://wa.link/9e6ogk" class="btn-link">
                    <span class="span">LETS TALK</span>

                    <ion-icon name="arrow-forward-outline" aria-hidden="true"></ion-icon>
                  </a>

                </div>

              </div>
            </li>

            <li>
              <div class="service-card has-after">

                <figure class="card-icon">
                  <img src="./assets/images/dj.gif" width="140" height="140" loading="lazy" alt="Graphic Design"
                    class="img">
                </figure>

                <div class="card-content">

                  <h3 class="h3 card-title">DJ & Entertainment</h3>

                  <p class="card-text">

                    "Elevating events with dynamic DJ and entertainment services that set the rhythm for unforgettable
                    experiences."
                  </p>

                  <a href="https://wa.link/9e6ogk" class="btn-link">
                    <span class="span">LETS TALK</span>

                    <ion-icon name="arrow-forward-outline" aria-hidden="true"></ion-icon>
                  </a>

                </div>

              </div>
            </li>

          </ul>

          <a href="Services.html" class="btn btn-primary">More</a>

        </div>
      </section>













      <!-- 
    - #FOOTER
  -->

      <footer class="footer">

        <div class="footer-top section">
          <div class="container">

            <div class="footer-brand">

              <a href="#" class="logo">
                <img src="favicon.ico" alt="Myplanneefy Events Logo">
              </a>

              <p class="footer-text">
                MyPlanneefy Events
              </p>

              <form action="" class="newsletter-form">
                <input type="email" name="email_address" placeholder="Enter your email" required class="email-field">

                <button type="submit" class="form-btn">
                  <ion-icon name="paper-plane" aria-hidden="true"></ion-icon>
                </button>
              </form>

            </div>

            <ul class="footer-list">

              <li>
                <p class="footer-list-title">"Turning Dreams into Events!"</p>
              </li>

              <li>
                <a href="index.php" class="footer-link">Home</a>
              </li>

              <li>
                <a href="about.html" class="footer-link">About</a>
              </li>

              <li>
                <a href="Services.html" class="footer-link">Services</a>
              </li>

              <li>
                <a href="Features.html" class="footer-link">Features</a>
              </li>

              <li>
                <a href="FAq.html" class="footer-link">FAQ</a>
              </li>

  

            </ul>

            <ul class="footer-list">

              <li>
                <p class="footer-list-title">Our Services</p>
              </li>

              <li>
                <a href="https://wa.link/9e6ogk" class="footer-link">
                  Decorations</a>
              </li>

              <li>
                <a href="https://wa.link/9e6ogk" class="footer-link">Bride Groom Entry</a>
              </li>

              <li>
                <a href="https://wa.link/9e6ogk" class="footer-link">
                  caterning</a>
              </li>

              <li>
                <a href="https://wa.link/9e6ogk" class="footer-link">
                  DJ & Entertainment</a>
              </li>

              <li>
                <a href="https://wa.link/9e6ogk" class="footer-link">Contact Us</a>
              </li>

              <li>
                <a href="https://wa.link/9e6ogk" class="footer-link">Bridal Make-up
                </a>
              </li>

            </ul>

            <ul class="footer-list">

              <li>
                <p class="footer-list-title">Contact Us</p>
              </li>

              <li class="footer-item">
                <ion-icon name="location" aria-hidden="true"></ion-icon>

                <address class="contact-link address">
                  MyPlanneefy Events
                </address>
              </li>

              <li class="footer-item">
                <ion-icon name="call" aria-hidden="true"></ion-icon>

                <a href="tel:+91 9793786379" class="contact-link">+91 9793786379</a>
              </li>

              <li class="footer-item">
                <ion-icon name="mail" aria-hidden="true"></ion-icon>
                <a href="mailto:eventsatmyplanneefy@gmail.com" class="contact-link">eventsatmyplanneefy@gmail.com</a>
              </li>
              

              <li class="footer-item">
                <ul class="social-list">

                  <li>
                    <a href="https://instagram.com/eventsatmyplanify?utm_source=qr&igshid=NGExMmI2YTkyZg%3D%3D" class="social-link">
                      <ion-icon name="logo-facebook"></ion-icon>
                    </a>
                  </li>

                  <li>
                    <a href="https://instagram.com/eventsatmyplanify?utm_source=qr&igshid=NGExMmI2YTkyZg%3D%3D" class="social-link">
                      <ion-icon name="logo-twitter"></ion-icon>
                    </a>
                  </li>

                  <li>
                    <a href="https://instagram.com/eventsatmyplanify?utm_source=qr&igshid=NGExMmI2YTkyZg%3D%3D" class="social-link">
                      <ion-icon name="logo-instagram"></ion-icon>
                    </a>
                  </li>

                  <li>
                    <a href="https://pin.it/7gWit8m" class="social-link">
                      <ion-icon name="logo-pinterest"></ion-icon>
                    </a>
                  </li>

                </ul>
              </li>

            </ul>

          </div>
        </div>

        <div class="footer-bottom">
          <div class="container">

            <p class="copyright">
              &copy; 2023 | All Rights Reserved by <a href="about.html" class="copyright-link">MyPlanneefy Events</a>
            </p>

            <ul class="footer-bottom-list">

              <li>
                <a href="about.html" class="footer-bottom-link">Privacy Policy</a>
              </li>

              <li>
                <a href="about.html" class="footer-bottom-link">Terms of Use</a>
              </li>

            </ul>

          </div>
        </div>

      </footer>


      <div class="ovrlay" id="ovrlay"></div>
      <div class="contactBox">
        <h2>Contact Us</h2>
        <span class="cross">&times;</span>
        <form method="post">
          <input type="text" name="name" placeholder="Your Name" required />
          <input type="email" name="email" placeholder="Your Email" required />
          <input type="tel" name="phone" placeholder="Mobile No." required />
          <textarea name="message" cols="30" rows="3" placeholder="Write your message here.." required></textarea>
          <button type="submit" name='send' id="send">SUBMIT</button>
        </form>
      </div>



      <!-- 
    - custom js link
  -->
      <script src="./assets/js/script.js"></script>

      <!-- 
    - ionicon link
  -->
      <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
      <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

      <script>
        function showoverlay() {
          document.querySelector("#ovrlay").classList.add("showOverlay");
          document.querySelector(".contactBox").classList.add("showBox");
        }
        function closeOverlay() {
          document.querySelector("#ovrlay").classList.remove("showOverlay");
          document.querySelector(".contactBox").classList.remove("showBox");
        }

        var contactBtn = document.querySelector("#contact");
        contactBtn.addEventListener("click", showoverlay);
        var talkBtn = document.querySelector("#talk");
        talkBtn.addEventListener("click", showoverlay);
        var cross = document.querySelector(".cross");
        cross.addEventListener("click", closeOverlay);
        var ocr = document.querySelector("#ovrlay");
        ocr.addEventListener("click", closeOverlay);
      </script>

</body>

</html>