<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/index.css">
    <title>CV Generator</title>
</head>
<body>

<div class="form-wrapper">
    <div class="form-container">
        <div class="logo-section">
            <h3>Provide your Information</h3>
        </div>
        
        <form action="./view/output.php" method="POST" enctype="multipart/form-data">

        
            <div class="form-group">
                <label for="name">Full Name :</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label for="motto">Motto :</label>
                <input type="text" name="motto">
            </div>

            <div class="form-group">
                <label for="obj">Objectives :</label>
                <textarea name="obj" rows="3"></textarea>
            </div>

        <div>
            <h3 class="t">CONTACTS</h3>

            <div class="form-group">
                <label for="email">Email :</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="contact">Contact Number :</label>
                <input type="number" name="contact" required>
            </div>

            <div class="form-group">
                <label for="fb_name">Facebook Account :</label>
                <input type="text" name="fb_name">
            </div>

            <div class="form-group">
                <label for="address">Address :</label>
                <input type="text" name="address" required>
            </div>
    </div>

    <div>
        <h3 class="t">EDUCATIONAL BACKGROUND</h3>
            <div class="form-group">
                <label for="school">University/School :</label>
                <input type="text" name="school[]" required>
            </div>

            <div class="form-group">
                <label for="program">Degree / Program :</label>
                <input type="text" name="program[]" required>
            </div>

            <div class="form-group">
                <label for="year">Year (eg. 2024-2028) :</label>
                <input type="text" name="year[]" required>
            </div>
    </div>
           

    <div>
        <h3 class="t">PROJECTS</h3>
            <div class="form-group">
                <label for="p_title">Project Title :</label>
                <input type="text" name="project_title[]" required>
            </div>

            <div class="form-group">
                <label for="p_desc">Brief Description :</label>
                <textarea name="p_desc[]" rows="2" required></textarea>
            </div>

            <button type="button" id="add-project" class="add-btn"> + more project </button>
    </div>

    <div>
        <h3 class="t">SKILLS</h3>
            <div class="form-group">
                <label for="skill">Skill :</label>
                <input type="text" name="skills[]" placeholder="e.g. PHP, JavaScript, Problem Solving" required>
            </div>

            <button type="button" id="add-skill" class="add-btn"> + more skill </button>
    </div>

            <div class="form-group">
                <label for="profile">Upload Professional Photo:</label>
                <input type="file" name="profile" accept="image/*">
            </div>

            <button type="submit" name="submit" value="Generate CV" class="submit-btn">Generate CV</button>

        </form>
    </div>
</div>

</body>
<script src="./assets/js/index.js"></script>
</html>