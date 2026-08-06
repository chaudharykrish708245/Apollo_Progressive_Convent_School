<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "school_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM staff");

if (!$result) {
    die("Query Failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Members</title>
    <link rel="stylesheet" href="css/staff.css">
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
<!-- HERO SECTION -->
<section class="hero">
    <img src="images/staff.jpg" alt="">
</section>

<!-- STAFF SECTION -->
<section class="staff-section">
<div class="head">
    <h1>OUR STAFF</h1>
</div>
<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
?>
        <div class="staff-card">
            <!-- IMAGE -->
            <div class="staff-img">
                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="">
            </div>

            <!-- DETAILS -->
            <div class="staff-info">
                <h2>
                    <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                    <span class="post"><?php echo htmlspecialchars($row['post']); ?></span>
                </h2>
                <p class="qualification">
                    <?php echo htmlspecialchars($row['qualification']); ?>
                </p>
            </div>

        </div>
<?php
    }
} else {
    echo "<h2 style='text-align:center; color:red;'>No staff data found in database</h2>";
}
?>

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
<script src="staff.js"></script>
</body>
</html>