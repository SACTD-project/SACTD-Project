CREATE TABLE IF NOT EXISTS labs (
 id INT AUTO_INCREMENT PRIMARY KEY,
 lab_code VARCHAR(20) NOT NULL UNIQUE,
 lab_name VARCHAR(100) NOT NULL,
 location VARCHAR(150) DEFAULT NULL,
 description TEXT DEFAULT NULL,
 status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS equipment_types (
 id INT AUTO_INCREMENT PRIMARY KEY,
 type_code VARCHAR(20) NOT NULL UNIQUE,
 type_name VARCHAR(100) NOT NULL,
 description TEXT DEFAULT NULL,
 status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO labs (lab_code, lab_name, location) VALUES
('SD','Software Developer Lab','NVTI Baddegama'),
('ICT','ICT Lab','NVTI Baddegama'),
('HN','Hardware & Networking Lab','NVTI Baddegama'),
('MM','Multimedia Lab','NVTI Baddegama');

INSERT IGNORE INTO equipment_types (type_code, type_name) VALUES
('PC','Desktop PC'),('MON','Monitor'),('KB','Keyboard'),('MS','Mouse'),('UPS','UPS'),
('PRN','Printer'),('PRJ','Multimedia Projector'),('SW','Network Switch'),('WAP','Wireless Access Point'),
('RTR','Router'),('RACK','Network Rack'),('SRV','Server'),('LAP','Laptop');
