-- TỰ ĐỘNG TẠO BARCODE CHO TẤT CẢ THUỐC
-- Mã barcode theo chuẩn EAN-13 (13 số)
-- Format: 893 + medicine_id (10 số) = 13 số

-- Cập nhật barcode cho tất cả thuốc chưa có mã
UPDATE medicines 
SET barcode = CONCAT('893', LPAD(medicine_id, 10, '0'))
WHERE barcode IS NULL OR barcode = '';

-- Ví dụ kết quả:
-- medicine_id = 1 → barcode = 8930000000001
-- medicine_id = 25 → barcode = 8930000000025
-- medicine_id = 123 → barcode = 8930000000123

-- Kiểm tra kết quả
SELECT 
    medicine_id,
    medicine_name,
    barcode,
    CASE 
        WHEN barcode IS NOT NULL THEN '✅ Có mã'
        ELSE '❌ Chưa có mã'
    END as status
FROM medicines
ORDER BY medicine_id
LIMIT 20;

-- Đếm số thuốc đã có barcode
SELECT 
    COUNT(*) as total_medicines,
    SUM(CASE WHEN barcode IS NOT NULL AND barcode != '' THEN 1 ELSE 0 END) as with_barcode,
    SUM(CASE WHEN barcode IS NULL OR barcode = '' THEN 1 ELSE 0 END) as without_barcode
FROM medicines;
