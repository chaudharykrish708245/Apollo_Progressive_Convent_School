<?php
$conn = new mysqli("localhost", "root", "", "school_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM annual_images");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Annual Function</title>
    <link rel="stylesheet" href="css/facilities.css">
</head>
<body>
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

<h1 class="title">Our Facilities</h1>

<section class="facilities">

    <!-- 1 -->


    <!-- 2 -->
    <div class="facility reverse">
        <div class="text">
            <h2>Physics Laboratory</h2>
            <p>
                The Physics lab is well-equipped with modern instruments that help students
                understand scientific concepts through practical experiments and hands-on learning.
            </p>
        </div>
        <div class="image">
            <img src="images/physicslab.jpg">
        </div>
    </div>

    <!-- 3 -->
    <div class="facility">
        <div class="text">
            <h2>Chemistry Laboratory</h2>
            <p>
                Our Chemistry lab ensures a safe environment where students can explore
                chemical reactions and develop analytical skills under expert supervision.
            </p>
        </div>
        <div class="image">
            <img src="images/chemistrylab.jpg">
        </div>
    </div>

    <!-- 4 -->
    <div class="facility reverse">
        <div class="text">
            <h2>Biology Laboratory</h2>
            <p>
                The Biology lab provides students with real-life exposure to biological specimens,
                enhancing their understanding of life sciences and natural processes.
            </p>
        </div>
        <div class="image">
            <img src="images/biologylab.jpg">
        </div>
    </div>

    <!-- 5 -->
    <div class="facility">
        <div class="text">
            <h2>Computer Labs</h2>
            <p>
                Our advanced computer labs are equipped with modern systems and internet access,
                helping students develop essential digital skills for the future.
            </p>
        </div>
        <div class="image">
            <img src="images/computer.jpg">
        </div>
    </div>

    <!-- 6 -->
    <div class="facility reverse">
        <div class="text">
            <h2>Art & Craft Room</h2>
            <p>
                Creativity flourishes in our Art & Craft room where students express themselves
                through colors, designs, and innovative ideas.
            </p>
        </div>
        <div class="image">
            <img src="images/artroom.jpg">
        </div>
    </div>

    <!-- 7 -->
    <div class="facility">
        <div class="text">
            <h2>Reception</h2>
            <p>
                Our reception area provides a welcoming environment for visitors,
                ensuring smooth communication and assistance at all times.
            </p>
        </div>
        <div class="image">
            <img src="images/reception1.jpg">
        </div>
    </div>

    <!-- 8 -->
    <div class="facility reverse">
        <div class="text">
            <h2>Library</h2>
            <p>
                Our library is a hub of knowledge with a vast collection of books,
                encouraging students to develop reading habits and expand their horizons.
            </p>
        </div>
        <div class="image">
            <img src="images/library1.jpg">
        </div>
    </div>

    <!-- 9 -->
    <div class="facility">
        <div class="text">
            <h2>Dance & Music Room</h2>
            <p>
                Students explore their artistic talents in our dance and music rooms,
                where creativity and rhythm come alive.
            </p>
        </div>
        <div class="image">
            <img src="images/activity.jpg">
        </div>
    </div>

    <!-- 10 -->
    

</section>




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