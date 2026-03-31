<?php
    if(isset($_POST['submit'])){
        $folder = "../assets/uploads/";

        $filename = $_FILES['profile']['name'];
        $temp_file = $_FILES['profile']['tmp_name'];

        $path = $folder . $filename;

        move_uploaded_file($temp_file, $path);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/output.css">
    <title></title>
</head>
<body>
<div class="cv-container">
    <div class="left-column">
        <?php if(!empty($filename)): ?>
            <div class="profile-pic">
                <img src="<?= $path ?>" alt="Profile">
            </div>
        <?php endif; ?>

        <h2>Contact</h2>
        <ul class="contact-list">
            <li>Contact Number: <?= $_POST['contact'] ?></li>
            <li>Email: <?= $_POST['email'] ?></li>
            <?php if(!empty($_POST['fb_name'])): ?>
                <li>Facebook: <?= $_POST['fb_name'] ?></li>
            <?php endif; ?>
            <li>Address: <?= $_POST['address'] ?></li>
        </ul>

        <?php if(!empty($_POST['obj'])): ?>
            <h2>Objective</h2>
            <p><?= $_POST['obj'] ?></p>
        <?php endif; ?>
    </div>

    <div class="right-column">
        <div class="header-section">
            <h1><?= $_POST['name'] ?></h1>
            <?php if(!empty($_POST['motto'])): ?>
                <p class="motto"><?= $_POST['motto'] ?></p>
            <?php endif; ?>
        </div>

        <div class="section">
            <h2>Educational Background</h2>
            <div class="section-content">
                <?php 
                    $schools = $_POST['school'] ?? [];
                    $programs = $_POST['program'] ?? [];
                    $years = $_POST['year'] ?? [];
                    
                    for($i = 0; $i < count($schools); $i++){
                        echo "<div class='edu-item'>";
                        echo "<p><strong>" . $schools[$i] . "</strong></p>";
                        echo "<p>" . $programs[$i] . " (" . $years[$i] . ")</p>";
                        echo "</div>";
                    }
                ?>
            </div>
        </div>

        <div class="section">
            <h2>Projects</h2>
            <div class="section-content">
                <?php 
                    $project_titles = $_POST['project_title'] ?? [];
                    
                    foreach($project_titles as $index => $title){
                        echo "<div class='project-item'>";
                        echo "<p><strong>" . $title . "</strong></p>";
                        echo "<p>" . ($_POST['p_desc'][$index] ?? "") . "</p>";
                        echo "</div>";
                    }
                ?>
            </div>
        </div>

        <div class="section">
            <h2>Skills</h2>
            <div class="section-content">
                <ul class="skills-list">
                    <?php 
                        $skills = $_POST['skills'] ?? [];
                        
                        foreach($skills as $skill){
                            if(!empty($skill)){
                                echo "<li>" . htmlspecialchars($skill) . "</li>";
                            }
                        }
                    ?>
                </ul>
            </div>
        </div>
    </div>
</div>
    
</body>
</html>


<?php
    }
?>