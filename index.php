<?php 
include 'db.php'; 
// جلب البيانات من الجداول
$res_info = mysqli_query($conn, "SELECT * FROM personal_info LIMIT 1");
$row_info = mysqli_fetch_assoc($res_info);
$res_proj = mysqli_query($conn, "SELECT * FROM projects");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khaled Al-Jameel | Software Engineering</title>
    <style>
        /* التنسيق الأساسي */
        body { font-family: Arial, sans-serif; line-height: 1.6; margin: 0; background-color: #f4f4f4; color: #333; transition: 0.3s; }
        header { background: #004a99; color: white; padding: 20px; text-align: center; }
        section { background: white; margin: 20px auto; padding: 20px; max-width: 800px; border: 1px solid #ddd; border-radius: 8px; }
        
        /* جعل الماوس شكل يد */
        button, a { cursor: pointer !important; }
        
        button { padding: 10px 20px; background: #ffcc00; border: none; font-weight: bold; border-radius: 5px; }
        img { max-width: 100%; height: auto; border: 1px solid #ccc; margin-top: 10px; border-radius: 5px; }

        /* تنسيق الوضع الليلي */
        .dark-mode { background-color: #1a1a1a !important; color: #ffffff !important; }
        .dark-mode section { background-color: #333 !important; color: #ffffff !important; border-color: #555; }
        .dark-mode a { color: #64ffda !important; }

        /* تنسيق مربعات المرفقات */
        .attach-grid { display: flex; gap: 20px; flex-wrap: wrap; justify-content: center; margin-top: 20px; }
        .attach-item { border: 1px solid #004a99; padding: 15px; border-radius: 8px; text-align: center; flex: 1; min-width: 200px; }
        .btn-download { display: inline-block; padding: 8px 15px; background: #004a99; color: white !important; text-decoration: none; border-radius: 5px; margin-top: 10px; }
    </style>
</head>
<body>

    <header>
        <h1>Khaled Al-Jameel</h1>
        <p>Software Engineering Student</p>
        <nav>
            <a href="#about" style="color:white; text-decoration:none;">About</a> | 
            <a href="#projects" style="color:white; text-decoration:none;">Projects</a> | 
            <a href="#attachments" style="color:white; text-decoration:none;">Files</a> | 
            <a href="#contact" style="color:white; text-decoration:none;">Contact</a>
            <button onclick="toggleTheme()" style="margin-left:20px;">Dark Mode</button>
        </nav>
    </header>

    <section id="about">
        <h2>About Me</h2>
        <p><?php echo $row_info['description'] ?? 'Aspiring Software Engineer focused on UI/UX and Web Development.'; ?></p>
    </section>

    <section id="projects">
        <h2>My Projects</h2>
        <?php while($row = mysqli_fetch_assoc($res_proj)) { ?>
            <div style="border-bottom:1px solid #eee; padding:15px 0;">
                <h3><?php echo $row['title']; ?></h3>
                <p><?php echo $row['description']; ?></p>
                <?php if(!empty($row['image_path'])) { ?>
                    <img src="<?php echo $row['image_path']; ?>" alt="Project Diagram">
                <?php } ?>
            </div>
        <?php } ?>
    </section>

    <section id="attachments">
        <h2>the biography</h2>
        <div class="attach-grid">
            <div class="attach-item">
                <p><strong> (CV)</strong></p>
                <a href="CV.pdf" download class="btn-download">Download CV</a>
            </div>
                    </div>
    </section>

    <section id="contact">
        <h2>Contact Me</h2>
        <div style="margin-bottom: 20px;">
            <p><strong>Phone:</strong> 0507031510</p>
            <p><strong>Email:</strong> <a href="mailto:khalaljmyl90@icloud.com">khalaljmyl90@icloud.com</a></p>
            <p><strong>LinkedIn:</strong> <a href="http://linkedin.com/in/khaled-aljmeel" target="_blank">LinkedIn Profile</a></p>
        </div>
        
        <h3>Send Message</h3>
        <form action="mailto:khalaljmyl90@icloud.com" method="post" enctype="text/plain">
            <input type="text" name="name" placeholder="Name" required style="width:100%; padding:10px; margin-bottom:10px;"><br>
            <textarea name="message" placeholder="Message" required style="width:100%; padding:10px; height:80px;"></textarea><br>
            <button type="submit" style="width:100%; margin-top:10px;">Send Email</button>
        </form>
    </section>

    <footer style="text-align:center; padding:20px; color:#888;">
        <p>&copy; 2026 Khaled Al-Jameel - UOH Project</p>
    </footer>

    <script>
        function toggleTheme() {
            var body = document.body;
            body.classList.toggle("dark-mode");
            
            var btn = document.querySelector("nav button");
            if (body.classList.contains("dark-mode")) {
                btn.innerText = "Light Mode";
            } else {
                btn.innerText = "Dark Mode";
            }
        }
    </script>

</body>
</html>