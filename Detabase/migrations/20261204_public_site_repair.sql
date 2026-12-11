-- Local public-site repair; every seeded record is explicitly marked demo/preview.

CREATE TABLE IF NOT EXISTS events (
 id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,title VARCHAR(255) NOT NULL,event_date DATE NOT NULL,
 description TEXT NOT NULL,main_image VARCHAR(255) NOT NULL,sub_image1 VARCHAR(255) NULL,
 sub_image2 VARCHAR(255) NULL,sub_image3 VARCHAR(255) NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,is_visible TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS feedback (
 id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,user_name VARCHAR(50) NOT NULL,
 feedback VARCHAR(700) NOT NULL,rating INT NOT NULL,approve TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS instructor_courses (
 id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,staff_id VARCHAR(20) NOT NULL,
 course_no VARCHAR(12) NOT NULL,assigned_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS success_stories (
 id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,name VARCHAR(255) NOT NULL,position VARCHAR(255) NULL,
 company_name VARCHAR(255) NULL,description TEXT NULL,image_path VARCHAR(255) NULL,
 contact_details VARCHAR(255) NULL,youtube_url VARCHAR(255) NULL,course_id INT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;CREATE TABLE IF NOT EXISTS mail_settings (
 id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,send_mail VARCHAR(255) NULL,cc_mail VARCHAR(255) NULL,bcc_mail VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS modules (
 id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,course_id INT NOT NULL,module_name VARCHAR(150) NOT NULL,
 module_description TEXT NULL,order_no VARCHAR(20) NULL,created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
 updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO events(title,event_date,description,main_image,is_visible)
SELECT '[DEMO PREVIEW] Sample event placeholder  replace before publishing','2030-01-01',
 'Local preview data only. This is not a real NVTI event. Replace or remove before publishing.',
 '../images/image/about_main.png',1 WHERE NOT EXISTS(SELECT 1 FROM events);
INSERT INTO feedback(user_name,feedback,rating,approve)
SELECT '[DEMO PREVIEW]','Local preview only  this is not a real student review. Replace or remove before publishing.',5,1
WHERE NOT EXISTS(SELECT 1 FROM feedback);
INSERT INTO success_stories(name,position,company_name,description,image_path,is_active)
SELECT '[DEMO PREVIEW] Sample profile  not a real graduate','Preview profile only','Not a real employer',
 'Local preview only. This is not a real graduate story. Replace or remove before publishing.',
 'images/image/about_main.png',1 WHERE NOT EXISTS(SELECT 1 FROM success_stories);
INSERT INTO modules(course_id,module_name,module_description,order_no)
SELECT c.id,'[DEMO] Syllabus placeholder  replace with verified units',
 'Preview only. This is not a verified syllabus or qualification unit.','DEMO'
FROM course c WHERE NOT EXISTS(SELECT 1 FROM modules m WHERE m.course_id=c.id);
UPDATE gallery SET image_name=CONCAT('NVTI Gallery Photo ',LPAD(id,2,'0'))
WHERE LOWER(TRIM(image_name)) LIKE 'test%'
 OR LOWER(TRIM(image_name)) IN('frtgb','fth','tyyhj','ftghff','vfgh');
UPDATE course SET course_description='[DEMO PREVIEW] Description placeholder. Replace with verified course information before publishing.'
WHERE LOWER(TRIM(course_description))='hjhkdjflkf';