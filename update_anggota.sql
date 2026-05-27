USE db_lectorium;

UPDATE anggota 
SET nim = '230182001'
WHERE nama = 'Anna Yamada';

INSERT INTO anggota (nama, nim, prodi, no_hp)
SELECT 'Lee Je-Hoon', '230741984', 'Bisnis Digital', '081234567892'
WHERE NOT EXISTS (
    SELECT 1 FROM anggota WHERE nim = '230741984'
);
