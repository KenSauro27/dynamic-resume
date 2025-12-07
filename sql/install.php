<?php
// Database installation script
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'resume_portfolio';

try {
    // Create connection
    $conn = new mysqli($host, $user, $pass);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS $dbname";
    if ($conn->query($sql) === TRUE) {
        echo "Database created successfully<br>";
    } else {
        echo "Error creating database: " . $conn->error . "<br>";
    }
    
    // Select database
    $conn->select_db($dbname);
    
    // Users table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(100),
        role ENUM('admin', 'user') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Users table created successfully<br>";
    } else {
        echo "Error creating users table: " . $conn->error . "<br>";
    }
    
    // About table
    $sql = "CREATE TABLE IF NOT EXISTS about (
        id INT PRIMARY KEY DEFAULT 1,
        first_name VARCHAR(100) NOT NULL,
        last_name VARCHAR(100) NOT NULL,
        title VARCHAR(200),
        address TEXT,
        phone VARCHAR(50),
        email VARCHAR(100),
        description TEXT,
        linkedin VARCHAR(200),
        github VARCHAR(200),
        twitter VARCHAR(200),
        facebook VARCHAR(200),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "About table created successfully<br>";
    } else {
        echo "Error creating about table: " . $conn->error . "<br>";
    }
    
    // Experience table
    $sql = "CREATE TABLE IF NOT EXISTS experience (
        id INT PRIMARY KEY AUTO_INCREMENT,
        job_title VARCHAR(200) NOT NULL,
        company VARCHAR(200) NOT NULL,
        description TEXT,
        start_date DATE,
        end_date DATE NULL,
        display_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Experience table created successfully<br>";
    } else {
        echo "Error creating experience table: " . $conn->error . "<br>";
    }
    
    // Education table
    $sql = "CREATE TABLE IF NOT EXISTS education (
        id INT PRIMARY KEY AUTO_INCREMENT,
        institution VARCHAR(200) NOT NULL,
        degree VARCHAR(200),
        field_of_study VARCHAR(200),
        gpa VARCHAR(10),
        year VARCHAR(50),
        display_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Education table created successfully<br>";
    } else {
        echo "Error creating education table: " . $conn->error . "<br>";
    }
    
    // Skills table
    $sql = "CREATE TABLE IF NOT EXISTS skills (
        id INT PRIMARY KEY AUTO_INCREMENT,
        skill_name VARCHAR(100) NOT NULL,
        icon_class VARCHAR(100) DEFAULT 'fas fa-code',
        category VARCHAR(50) DEFAULT 'Programming',
        display_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Skills table created successfully<br>";
    } else {
        echo "Error creating skills table: " . $conn->error . "<br>";
    }
    
    // Workflow table
    $sql = "CREATE TABLE IF NOT EXISTS workflow (
        id INT PRIMARY KEY AUTO_INCREMENT,
        item VARCHAR(200) NOT NULL,
        display_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Workflow table created successfully<br>";
    } else {
        echo "Error creating workflow table: " . $conn->error . "<br>";
    }
    
    // Interests table
    $sql = "CREATE TABLE IF NOT EXISTS interests (
        id INT PRIMARY KEY DEFAULT 1,
        content TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Interests table created successfully<br>";
    } else {
        echo "Error creating interests table: " . $conn->error . "<br>";
    }
    
    // Awards table
    $sql = "CREATE TABLE IF NOT EXISTS awards (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(200) NOT NULL,
        year VARCHAR(50),
        display_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Awards table created successfully<br>";
    } else {
        echo "Error creating awards table: " . $conn->error . "<br>";
    }
    
    // Insert admin user with CORRECT password hash for "password123"
    $password_hash = password_hash('password123', PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, password, role, email) 
            VALUES ('admin', '$password_hash', 'admin', 'admin@example.com')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Admin user created successfully<br>";
    } else {
        // If user already exists, update the password
        if ($conn->errno == 1062) {
            $sql = "UPDATE users SET password = '$password_hash' WHERE username = 'admin'";
            if ($conn->query($sql) === TRUE) {
                echo "Admin password updated successfully<br>";
            } else {
                echo "Error updating admin password: " . $conn->error . "<br>";
            }
        } else {
            echo "Error creating admin user: " . $conn->error . "<br>";
        }
    }
    
    // Insert default about content
    $sql = "INSERT INTO about (first_name, last_name, title, address, phone, email, description) 
            VALUES ('Clarence', 'Taylor', 'Web Developer', 
                    '3542 Berry Street · Cheyenne Wells, CO 80810', 
                    '(317) 585-8468', 'name@email.com',
                    'I am experienced in leveraging agile frameworks to provide a robust synopsis for high level overviews. Iterative approaches to corporate strategy foster collaborative thinking to further the overall value proposition.')
            ON DUPLICATE KEY UPDATE 
            first_name = VALUES(first_name),
            last_name = VALUES(last_name),
            title = VALUES(title),
            address = VALUES(address),
            phone = VALUES(phone),
            email = VALUES(email),
            description = VALUES(description)";
    
    if ($conn->query($sql) === TRUE) {
        echo "Default about content inserted<br>";
    } else {
        echo "Error inserting about content: " . $conn->error . "<br>";
    }
    
    // Insert default experience
    $sql = "DELETE FROM experience";
    $conn->query($sql);
    
    $sql = "INSERT INTO experience (job_title, company, description, start_date, end_date) 
            VALUES 
            ('Senior Web Developer', 'Intelitec Solutions', 
             'Bring to the table win-win survival strategies to ensure proactive domination. At the end of the day, going forward, a new normal that has evolved from generation X is on the runway heading towards a streamlined cloud solution.',
             '2013-03-01', NULL),
            ('Web Developer', 'Intelitec Solutions',
             'Capitalize on low hanging fruit to identify a ballpark value added activity to beta test. Override the digital divide with additional clickthroughs from DevOps.',
             '2011-12-01', '2013-03-01')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Default experience inserted<br>";
    } else {
        echo "Error inserting experience: " . $conn->error . "<br>";
    }
    
    // Insert default education
    $sql = "DELETE FROM education";
    $conn->query($sql);
    
    $sql = "INSERT INTO education (institution, degree, field_of_study, gpa, year) 
            VALUES 
            ('University of Colorado Boulder', 'Bachelor of Science', 'Computer Science - Web Development Track', '3.23', '2006-2010'),
            ('James Buchanan High School', NULL, 'Technology Magnet Program', '3.56', '2002-2006')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Default education inserted<br>";
    } else {
        echo "Error inserting education: " . $conn->error . "<br>";
    }
    
    // Insert default skills
    $sql = "DELETE FROM skills";
    $conn->query($sql);
    
    $sql = "INSERT INTO skills (skill_name, icon_class, category) 
            VALUES 
            ('HTML5', 'fab fa-html5', 'Frontend'),
            ('CSS3', 'fab fa-css3-alt', 'Frontend'),
            ('JavaScript', 'fab fa-js-square', 'Frontend'),
            ('React', 'fab fa-react', 'Frontend'),
            ('Node.js', 'fab fa-node-js', 'Backend'),
            ('Sass', 'fab fa-sass', 'Frontend'),
            ('WordPress', 'fab fa-wordpress', 'CMS'),
            ('npm', 'fab fa-npm', 'Tools')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Default skills inserted<br>";
    } else {
        echo "Error inserting skills: " . $conn->error . "<br>";
    }
    
    // Insert default workflow
    $sql = "DELETE FROM workflow";
    $conn->query($sql);
    
    $sql = "INSERT INTO workflow (item) 
            VALUES 
            ('Mobile-First, Responsive Design'),
            ('Cross Browser Testing & Debugging'),
            ('Cross Functional Teams'),
            ('Agile Development & Scrum')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Default workflow inserted<br>";
    } else {
        echo "Error inserting workflow: " . $conn->error . "<br>";
    }
    
    // Insert default interests
    $sql = "INSERT INTO interests (content) 
            VALUES ('Apart from being a web developer, I enjoy most of my time being outdoors. In the winter, I am an avid skier and novice ice climber. During the warmer months here in Colorado, I enjoy mountain biking, free climbing, and kayaking.<br><br>When forced indoors, I follow a number of sci-fi and fantasy genre movies and television shows, I am an aspiring chef, and I spend a large amount of my free time exploring the latest technology advancements in the front-end web development world.')
            ON DUPLICATE KEY UPDATE content = VALUES(content)";
    
    if ($conn->query($sql) === TRUE) {
        echo "Default interests inserted<br>";
    } else {
        echo "Error inserting interests: " . $conn->error . "<br>";
    }
    
    // Insert default awards
    $sql = "DELETE FROM awards";
    $conn->query($sql);
    
    $sql = "INSERT INTO awards (title, year) 
            VALUES 
            ('Google Analytics Certified Developer', NULL),
            ('Mobile Web Specialist - Google Certification', NULL),
            ('1st Place - University of Colorado Boulder - Emerging Tech Competition 2009', '2009'),
            ('1st Place - University of Colorado Boulder - Adobe Creative Jam 2008', '2008'),
            ('2nd Place - University of Colorado Boulder - Emerging Tech Competition 2008', '2008')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Default awards inserted<br>";
    } else {
        echo "Error inserting awards: " . $conn->error . "<br>";
    }
    
    echo "<hr>";
    echo "<h3>Installation Complete!</h3>";
    echo "<p>You can now <a href='../login.php' style='color: blue; text-decoration: underline;'>login</a> with:</p>";
    echo "<ul>";
    echo "<li><strong>Username:</strong> admin</li>";
    echo "<li><strong>Password:</strong> password123</li>";
    echo "</ul>";
    echo "<p><a href='../index.php' style='color: blue; text-decoration: underline;'>View Your Resume</a></p>";
    echo "<p><a href='../admin/dashboard.php' style='color: blue; text-decoration: underline;'>Go to Admin Dashboard</a></p>";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>