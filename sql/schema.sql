-- Create database
CREATE DATABASE IF NOT EXISTS resume_portfolio;
USE resume_portfolio;

-- Users table for authentication
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- About section
CREATE TABLE IF NOT EXISTS about (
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
);

-- Experience section
CREATE TABLE IF NOT EXISTS experience (
    id INT PRIMARY KEY AUTO_INCREMENT,
    job_title VARCHAR(200) NOT NULL,
    company VARCHAR(200) NOT NULL,
    description TEXT,
    start_date DATE,
    end_date DATE NULL,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Education section
CREATE TABLE IF NOT EXISTS education (
    id INT PRIMARY KEY AUTO_INCREMENT,
    institution VARCHAR(200) NOT NULL,
    degree VARCHAR(200),
    field_of_study VARCHAR(200),
    gpa VARCHAR(10),
    year VARCHAR(50),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Skills section
CREATE TABLE IF NOT EXISTS skills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    skill_name VARCHAR(100) NOT NULL,
    icon_class VARCHAR(100) DEFAULT 'fas fa-code',
    category VARCHAR(50) DEFAULT 'Programming',
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Workflow items
CREATE TABLE IF NOT EXISTS workflow (
    id INT PRIMARY KEY AUTO_INCREMENT,
    item VARCHAR(200) NOT NULL,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Interests section
CREATE TABLE IF NOT EXISTS interests (
    id INT PRIMARY KEY DEFAULT 1,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Awards section
CREATE TABLE IF NOT EXISTS awards (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    year VARCHAR(50),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin user (password: password123)
INSERT INTO users (username, password, role) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert default about content
INSERT INTO about (first_name, last_name, title, address, phone, email, description) 
VALUES ('Clarence', 'Taylor', 'Web Developer', 
        '3542 Berry Street · Cheyenne Wells, CO 80810', 
        '(317) 585-8468', 'name@email.com',
        'I am experienced in leveraging agile frameworks to provide a robust synopsis for high level overviews. Iterative approaches to corporate strategy foster collaborative thinking to further the overall value proposition.');

-- Insert default experience
INSERT INTO experience (job_title, company, description, start_date, end_date) 
VALUES 
('Senior Web Developer', 'Intelitec Solutions', 
 'Bring to the table win-win survival strategies to ensure proactive domination. At the end of the day, going forward, a new normal that has evolved from generation X is on the runway heading towards a streamlined cloud solution.',
 '2013-03-01', NULL),
('Web Developer', 'Intelitec Solutions',
 'Capitalize on low hanging fruit to identify a ballpark value added activity to beta test. Override the digital divide with additional clickthroughs from DevOps.',
 '2011-12-01', '2013-03-01');

-- Insert default education
INSERT INTO education (institution, degree, field_of_study, gpa, year) 
VALUES 
('University of Colorado Boulder', 'Bachelor of Science', 'Computer Science - Web Development Track', '3.23', '2006-2010'),
('James Buchanan High School', NULL, 'Technology Magnet Program', '3.56', '2002-2006');

-- Insert default skills
INSERT INTO skills (skill_name, icon_class, category) 
VALUES 
('HTML5', 'fab fa-html5', 'Frontend'),
('CSS3', 'fab fa-css3-alt', 'Frontend'),
('JavaScript', 'fab fa-js-square', 'Frontend'),
('React', 'fab fa-react', 'Frontend'),
('Node.js', 'fab fa-node-js', 'Backend'),
('Sass', 'fab fa-sass', 'Frontend'),
('WordPress', 'fab fa-wordpress', 'CMS'),
('npm', 'fab fa-npm', 'Tools');

-- Insert default workflow
INSERT INTO workflow (item) 
VALUES 
('Mobile-First, Responsive Design'),
('Cross Browser Testing & Debugging'),
('Cross Functional Teams'),
('Agile Development & Scrum');

-- Insert default interests
INSERT INTO interests (content) 
VALUES ('Apart from being a web developer, I enjoy most of my time being outdoors. In the winter, I am an avid skier and novice ice climber. During the warmer months here in Colorado, I enjoy mountain biking, free climbing, and kayaking.<br><br>When forced indoors, I follow a number of sci-fi and fantasy genre movies and television shows, I am an aspiring chef, and I spend a large amount of my free time exploring the latest technology advancements in the front-end web development world.');

-- Insert default awards
INSERT INTO awards (title, year) 
VALUES 
('Google Analytics Certified Developer', NULL),
('Mobile Web Specialist - Google Certification', NULL),
('1st Place - University of Colorado Boulder - Emerging Tech Competition 2009', '2009'),
('1st Place - University of Colorado Boulder - Adobe Creative Jam 2008', '2008'),
('2nd Place - University of Colorado Boulder - Emerging Tech Competition 2008', '2008');