<?php
session_start();

// Session timeout logic
$timeout_duration = 900; // 15 minutes (in seconds)
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    session_unset();     // Unset session variables
    session_destroy();   // Destroy session
    header("Location: student_login.php"); // Redirect to login page
    exit();
}

// Update the last activity time
$_SESSION['last_activity'] = time();

// If the user is not logged in, redirect to the login page
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: student_login.php");
    exit();
}

// Continue with your page logic (e.g., displaying dashboard, etc.)
?>


<!DOCTYPE html>
<html>

<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>UTHM Events- About Us</title>
<?php require 'utils/styles.php'; ?>
</head>
<style>
hr.blueline {
  border: 10px solid black;
  border-radius: 5px;
}

#bj {
  font-size: 22px;
}

.location-panel {
  margin: 20px auto;
  padding: 15px;
  border: 1px solid black;
  border-radius: 5px;
  background-color: #f9f9f9;
  width: 80%;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.location-title {
  font-size: 24px;
  font-weight: bold;
  text-align: center;
  margin-bottom: 15px;
}

.map-container {
  text-align: center;
}
iframe {
  width: 100%;
  height: 400px;
  border: none;
  border-radius: 5px;
}
</style>

<body style="background-color:white ">

  <?php require 'utils/header.php'; ?>
  <hr class="blueline">
  <div class="col-md-12">

<h1>About Us</h1>
<p id="bj">
    University Tun Hussein Onn Malaysia (UTHM) was established with the mission of providing high-quality education and research that aligns with international standards. UTHM is committed to fostering a conducive learning environment that inspires academic excellence and innovation. The university thrives on its multicultural campus with students from various parts of Malaysia and beyond. UTHM encourages its students and faculty to pursue cutting-edge research, providing numerous opportunities for intellectual growth. 
    The collaborative relationships UTHM has established with universities around the world are integral to our success. These partnerships facilitate student exchanges, joint research initiatives, and the sharing of knowledge. UTHM students have consistently demonstrated their talent and drive through successful research and projects, both locally and internationally. With a firm focus on quality and sustainability, UTHM continues to build on its legacy of excellence and looks forward to welcoming students, researchers, and partners to join in this journey.
</p><br>

<h1>Quick Facts</h1>
<p>
  <ul>
    <li id="bj">UTHM is ranked among the top universities in Malaysia for teaching and learning.</li>
    <li id="bj">Campus Area: 1,000 acres.</li>
    <li id="bj">UTHM has approximately 13,000 students from various countries.</li>
    <li id="bj">Students come from all over Malaysia and around the globe.</li>
    <li id="bj">More than 1,000 academic and support staff contribute to the university's success.</li>
    <li id="bj">UTHM has strong industry collaborations with organizations like Petronas, Huawei, and TNB, offering vast opportunities for students.</li>
    <li id="bj">UTHM is recognized for its focus on applied research and innovative solutions to address global challenges.</li>
  </ul>
</p><br><br>

<div class="location-panel">
  <div class="location-title">Our Location</div>
  <div class="map-container">
    <iframe 
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31871.434569201547!2d103.13986190520886!3d1.8608248195702344!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31bfa1e8a126d8d7%3A0x5c28b0b807a634ec!2sUniversiti%20Tun%20Hussein%20Onn%20Malaysia!5e0!3m2!1sen!2smy!4v1697633951501!5m2!1sen!2smy" 
      allowfullscreen="" 
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade">
    </iframe>
  </div>
</div>

</div>
<hr class="blueline">
</body>

 <?php require 'utils/footer.php'; ?>

</html>
