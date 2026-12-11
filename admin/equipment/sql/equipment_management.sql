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

CREATE TABLE IF NOT EXISTS equipment (
 id INT AUTO_INCREMENT PRIMARY KEY,
 itemno VARCHAR(50) NOT NULL UNIQUE,
 lab_id INT NOT NULL,
 equipment_type_id INT NOT NULL,
 description_model VARCHAR(150) DEFAULT NULL,
 ib_no VARCHAR(100) DEFAULT NULL,
 serial_no VARCHAR(100) DEFAULT NULL,
 hdd VARCHAR(50) DEFAULT NULL,
 ram VARCHAR(50) DEFAULT NULL,
 processor VARCHAR(100) DEFAULT NULL,
 location VARCHAR(150) DEFAULT NULL,
 purchase_date DATE DEFAULT NULL,
 warranty_expiry DATE DEFAULT NULL,
 status ENUM('Active','Under Maintenance','Damaged','Disposed','Missing') NOT NULL DEFAULT 'Active',
 notes TEXT DEFAULT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_equipment_lab FOREIGN KEY (lab_id) REFERENCES labs(id),
 CONSTRAINT fk_equipment_type FOREIGN KEY (equipment_type_id) REFERENCES equipment_types(id),
 INDEX idx_equipment_lab (lab_id),
 INDEX idx_equipment_type (equipment_type_id),
 INDEX idx_equipment_serial (serial_no)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS equipment_maintenance (
 id INT AUTO_INCREMENT PRIMARY KEY,
 equipment_id INT NOT NULL,
 maintenance_date DATE NOT NULL,
 issue_observation TEXT DEFAULT NULL,
 action_taken TEXT DEFAULT NULL,
 parts_software VARCHAR(255) DEFAULT NULL,
 technician VARCHAR(150) DEFAULT NULL,
 status ENUM('Completed','Pending','Follow-up Required','Out of Service') NOT NULL DEFAULT 'Completed',
 remarks TEXT DEFAULT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_maintenance_equipment FOREIGN KEY (equipment_id) REFERENCES equipment(id) ON DELETE CASCADE,
 INDEX idx_maintenance_equipment (equipment_id),
 INDEX idx_maintenance_date (maintenance_date)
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
