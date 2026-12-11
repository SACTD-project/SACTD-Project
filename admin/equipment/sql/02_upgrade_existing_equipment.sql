/* Run this AFTER 01_create_labs_types.sql.
   This is for your EXISTING equipment table that already contains:
   id, itemno, description_model, ib_no, serial_no, hdd, ram, processor
*/

ALTER TABLE equipment
    ADD COLUMN lab_id INT NULL AFTER itemno,
    ADD COLUMN equipment_type_id INT NULL AFTER lab_id,
    ADD COLUMN location VARCHAR(150) NULL AFTER processor,
    ADD COLUMN purchase_date DATE NULL AFTER location,
    ADD COLUMN warranty_expiry DATE NULL AFTER purchase_date,
    ADD COLUMN status ENUM('Active','Under Maintenance','Damaged','Disposed','Missing') NOT NULL DEFAULT 'Active' AFTER warranty_expiry,
    ADD COLUMN notes TEXT NULL AFTER status,
    ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER notes,
    ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at;

ALTER TABLE equipment
    ADD INDEX idx_equipment_lab (lab_id),
    ADD INDEX idx_equipment_type (equipment_type_id),
    ADD INDEX idx_equipment_serial (serial_no);

ALTER TABLE equipment
    ADD CONSTRAINT fk_equipment_lab FOREIGN KEY (lab_id) REFERENCES labs(id),
    ADD CONSTRAINT fk_equipment_type FOREIGN KEY (equipment_type_id) REFERENCES equipment_types(id);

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
