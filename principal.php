<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Principal Message</title>
    <link rel="stylesheet" href="css/principal.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">

    <!-- LOGO -->
    <div class="logo">
        <img src="images/logo.png" alt="">
    </div>

    <!-- CENTER MENU -->
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>

        <li class="dropdown">
            <a href="about.php">About▾</a>
            <ul class="dropdown-menu">
                <li><a href="chairman.php">Chairman</a></li>
                <li><a href="director.php">Director</a></li>
                <li><a href="principal.php">Principal</a></li>
                <li><a href="viceprincipal.php">Vice Principal</a></li>
                <li><a href="staff.php">Staff</a></li>
                <li><a href="mission.php">Our Mission</a></li>
            </ul>
        </li>

    <li class="dropdown">
    <a href="gallery.php">Gallery ▾</a>

    <ul class="dropdown-menu">
        <!-- SUB DROPDOWN -->
        <li class="sub-dropdown">
            <ul class="sub-menu">
                <li><a href="annual.php">Annual Day</a></li>
                <li><a href="sports.php">Sports Day</a></li>
                <li><a href="event.php">Events</a></li>
                <li><a href="pride.php">Our Pride</a></li>
            </ul>
        </li>
    </ul>
</li>
        <li><a href="facilities.php">Facilities</a></li>
        <li><a href="stars.php">Our Stars</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li class="dropdown">
    <a href="certificate.php">Certificates ▾</a>

    <ul class="dropdown-menu">
        <!-- SUB DROPDOWN -->
        <li class="sub-dropdown">
            <ul class="sub-menu">
                <li><a href="pdf/Registration.pdf">Registration Of Society</a></li>
                <li><a href="pdf/Recognition.pdf">Recognition Certificate</a></li>                
                <li><a href="images/affiliation.jpg">Affiliation Certificate</a></li>                
                <li><a href="pdf/Fire.pdf">Fire Safety Certificate</a></li>
                <li><a href="pdf/Building.pdf">Building Safety Certificate</a></li>
                <li><a href="pdf/Water_health.pdf">Water , Health , and Sanitation Certificates</a></li>
                <li><a href="pdf/NOC.pdf">NOC Certificate</a></li>
                <li><a href="pdf/Management.pdf">Management Committee Members</a></li>
                <li><a href="pdf/PTA.pdf">PTA Members</a></li>
                <li><a href="pdf/Self-Certification.pdf">Self Certification Proforma</a></li>
                <li><a href="pdf/Land.pdf">Land Ownership Certificate</a></li>
                <li><a href="pdf/Change-of-land.pdf">Change of Land use Certificate</a></li>
                <li><a href="pdf/DEO.pdf">Format of Certificate issued by DEO</a></li>
                <li><a href="images/infrastructure.png">Infrastructure Details</a></li>
            </ul>
        </li>
    </ul>
</li>
    </ul>

    <!-- RIGHT BUTTONS -->
    <div class="nav-buttons">
        <a href="career.php" class="btn career">Career</a>
        <a href="admission.php" class="btn admission">Admission</a>
    </div>

    <!-- MOBILE MENU -->
    <div class="menu-toggle">☰
        <div><ul class="nav-links">
        <li><a href="index.php">Home</a></li>

        <li class="dropdown">
            <a href="about.php">About▾</a>
            <ul class="dropdown-menu">
                <li><a href="chairman.php">Chairman</a></li>
                <li><a href="director.php">Director</a></li>
                <li><a href="principal.php">Principal</a></li>
                <li><a href="viceprincipal.php">Vice Principal</a></li>
                <li><a href="staff.php">Staff</a></li>
                <li><a href="mission.php">Our Mission</a></li>
            </ul>
        </li>

    <li class="dropdown">
    <a href="gallery.php">Gallery ▾</a>

    <ul class="dropdown-menu">
        <!-- SUB DROPDOWN -->
        <li class="sub-dropdown">
            <ul class="sub-menu">
                <li><a href="annual.php">Annual Day</a></li>
                <li><a href="sports.php">Sports Day</a></li>
                <li><a href="event.php">Events</a></li>
                <li><a href="competition">Competition</a></li>
                <li><a href="pride.php">Our Pride</a></li>
            </ul>
        </li>
    </ul>
</li>
<li><a href="facilities.php">Facilities</a></li>
<li><a href="admission.php">admission</a></li>
        <li><a href="stars.php">Our Stars</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="career.php">career</a></li>
    </ul></div>
    </div>

</nav>

<!-- PRINCIPAL SECTION -->
<section class="principal-section">

    <div class="principal-container">

        <!-- TEXT -->
        <div class="principal-text">
            <h1>Mr. Prabhakar Kaushik</h1>

            <p>
                Dear Students, Parents, and Visitors,<br><br>

                It is my privilege to welcome you to our school, a place where 
                learning is encouraged, values are nurtured, and dreams are shaped.

                <br><br>

                As the Principal, I strongly believe that every child is unique 
                and possesses immense potential. Our goal is to provide an 
                environment that supports academic excellence while also focusing 
                on character building and personal growth.

                <br><br>

                Our school is committed to creating a safe, positive, and inspiring 
                atmosphere where students can explore their abilities and develop 
                confidence. We emphasize discipline, responsibility, and respect 
                for others as the foundation of success.

                <br><br>

                With the support of dedicated teachers and cooperative parents, 
                we ensure that every student receives the guidance needed to 
                achieve their goals.

                <br><br>

                We encourage students to actively participate in academics, sports, 
                and cultural activities to achieve overall development and become 
                responsible citizens of the future.

                <br><br>

                I am confident that together we can build a strong future for our children.

                <br><br>

                <strong>Warm regards,<br>Principal</strong>
            </p>
        </div>

        <!-- IMAGE -->
        <div class="principal-image">
            <img src="uploads/staff2.jpeg" alt="Principal">
        </div>

    </div>

</section>

<!-- FOOTER -->
<footer class="footer">
    <!-- keep same footer -->
</footer>

<!-- JS -->
<script>
const toggle = document.querySelector(".menu-toggle");
const nav = document.querySelector(".nav-links");

toggle.addEventListener("click", () => {
    nav.classList.toggle("active");
});
</script>
<footer class="footer">

    <div class="footer-container">

      <!-- LEFT: SCHOOL INFO -->
        <div class="footer-section">
            <img src="images/logo.png" alt="School Logo">
            <p>Affilated to CBSE </p>
            <p>Affiliation No. - 532193 </p>
            <p>Runija , Palwal - Haryana </p>
            
            <div class="contact">
              <p>📞 +91 8307812581</p>
                <p>📞 +91 9350202261</p>
              </div>
            </div>

        <!-- CENTER: QUICK LINKS -->
        <div class="footer-section">
          <h2>Quick Links</h2>
          <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="certificate.php">Certificates</a></li>
                <li><a href="career.php">Careers</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>
        </div>

        <!-- RIGHT: BRANCHES -->
        <div class="footer-section">
            <h2>Our Branches</h2>

            <div class="branch">
              <p>Apollo Progressive Convent School - Adarsh Colony , Palwal</p>
              <p>Apollo Play School - Adarsh Colony , Palwal</p>
              <p></p>
            </div>
            
            <div class="branch">
                <p>📞 +91-8307812581</p>
                <p></p>
            </div>
            
        </div>

    </div>
    
    <!-- COPYRIGHT -->
    <div class="footer-bottom">
      <p>Copyright © Apollo Progressive Convent School - Runija, Palwal | Design by - Chaudhary Krish</p>
    </div>
    
</footer>
</body>
</html>