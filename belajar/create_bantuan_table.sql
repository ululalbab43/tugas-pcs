-- Create bantuan_sosial table for social assistance data
CREATE TABLE IF NOT EXISTS bantuan_sosial (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(16) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    rt VARCHAR(2) NOT NULL,
    rw VARCHAR(2) NOT NULL,
    tempat_lahir VARCHAR(100) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    golongan ENUM('1', '2', '3', '4', '5') NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_nik (nik),
    INDEX idx_golongan (golongan),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
);

-- Insert sample data (optional)
INSERT INTO bantuan_sosial (nik, nama, rt, rw, tempat_lahir, tanggal_lahir, golongan) VALUES
('3273010101010001', 'Ahmad Budiman', '01', '05', 'Jakarta', '1990-01-01', '1'),
('3273010101010002', 'Siti Nurhaliza', '02', '05', 'Bandung', '1985-05-15', '2'),
('3273010101010003', 'Budi Santoso', '03', '06', 'Surabaya', '1992-12-20', '3')
ON DUPLICATE KEY UPDATE nama=nama;
