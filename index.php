<?php
$name = $about = $education = $experience = $phone = $address = $email = $photoPath = "";
$soft_skills = array();
$technical_skills = array();
$showCV = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : "";
    $about = isset($_POST['about']) ? htmlspecialchars($_POST['about']) : "";
    $education = isset($_POST['education']) ? htmlspecialchars($_POST['education']) : "";
    $experience = isset($_POST['experience']) ? htmlspecialchars($_POST['experience']) : "";
    $soft_skills = isset($_POST['soft_skills']) ? array_map('trim', explode(",", $_POST['soft_skills'])) : array();
    $technical_skills = isset($_POST['technical_skills']) ? array_map('trim', explode(",", $_POST['technical_skills'])) : array();
    $phone = isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : "";
    $address = isset($_POST['address']) ? htmlspecialchars($_POST['address']) : "";
    $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : "";


    $photoPath = "";
    if (isset($_FILES["photo"]) && $_FILES["photo"]["size"] > 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir);
        }

        $fileName = basename($_FILES["photo"]["name"]);
        $targetFile = $targetDir . time() . "_" . $fileName;

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
            $photoPath = $targetFile;
        }
    }
    
    $showCV = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="index.css">
    <title><?php echo $showCV ? "My CV - " . $name : "CV Generator"; ?></title>
</head>
<body>

<?php if ($showCV): ?>
    <!-- CV DISPLAY -->
    <div class="cv-container">
        
        <div class="left">

            <?php if($photoPath != "") { ?>
                <img src="<?php echo $photoPath; ?>" alt="Profile Photo">
            <?php } ?>

            <div class="section">
                <h3>CONTACT</h3>
                <p><strong>Phone:</strong> <?php echo $phone; ?></p>
                <p><strong>Email:</strong> <?php echo $email; ?></p>
                <p><strong>Address:</strong> <?php echo $address; ?></p>
            </div>

            <div class="section">
                <h3>SOFT SKILLS</h3>
                <ul>
                    <?php foreach($soft_skills as $skill) {
                        if (trim($skill) != "") {
                            echo "<li>" . htmlspecialchars($skill) . "</li>";
                        }
                    } ?>
                </ul>
            </div>

            <div class="section">
                <h3>TECHNICAL SKILLS</h3>
                <ul>
                    <?php foreach($technical_skills as $skill) {
                        if (trim($skill) != "") {
                            echo "<li>" . htmlspecialchars($skill) . "</li>";
                        }
                    } ?>
                </ul>
            </div>

        </div>

        <div class="right">
            <h1><?php echo $name; ?></h1>

            <div class="section">
                <h2>ABOUT ME</h2>
                <p><?php echo nl2br($about); ?></p>
            </div>

            <div class="section">
                <h2>EDUCATION</h2>
                <p><?php echo nl2br($education); ?></p>
            </div>

            <div class="section">
                <h2>ACADEMIC EXPERIENCE</h2>
                <p><?php echo nl2br($experience); ?></p>
            </div>
        </div>

    </div>

    <div class="cv-actions">
        <button onclick="window.print()" class="print-btn">Print CV</button>
        <a href="index.php" class="create-new-btn">Create New CV</a>
    </div>

<?php else: ?>
    <!-- FORM -->
    <div class="form-container">
        <h1>Create Your Professional CV</h1>
        <p class="form-subtitle">Fill in your details below to generate your CV</p>

        <form action="index.php" method="POST" enctype="multipart/form-data" class="cv-form">
            
            <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" id="name" name="name" placeholder="John Doe" required>
            </div>

            <div class="form-group">
                <label for="about">About Me</label>
                <textarea id="about" name="about" placeholder="Tell us about yourself..." rows="4"></textarea>
            </div>

            <div class="form-group">
                <label for="education">Education</label>
                <textarea id="education" name="education" placeholder="List your educational background (one per line)" rows="4"></textarea>
            </div>

            <div class="form-group">
                <label for="experience">Academic Experience</label>
                <textarea id="experience" name="experience" placeholder="Describe your academic experience (one per line)" rows="4"></textarea>
            </div>

            <div class="form-group">
                <label for="soft_skills">Soft Skills</label>
                <input type="text" id="soft_skills" name="soft_skills" placeholder="e.g., Communication, Leadership, Team Work">
            </div>

            <div class="form-group">
                <label for="technical_skills">Technical Skills *</label>
                <input type="text" id="technical_skills" name="technical_skills" placeholder="e.g., JavaScript, PHP, HTML, CSS" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" placeholder="+1 212 9999 999">
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" placeholder="your.email@example.com" required>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" placeholder="City, Country">
            </div>

            <div class="form-group">
                <label for="photo">Upload Photo</label>
                <input type="file" id="photo" name="photo" accept="image/*" class="file-input">
                <p class="form-help">Upload a professional photo (JPG, PNG, GIF)</p>
            </div>

            <button type="submit" class="submit-btn">Generate CV</button>
        </form>
    </div>

<?php endif; ?>

</body>
</html>