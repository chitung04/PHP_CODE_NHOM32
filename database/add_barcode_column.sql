-- Thêm cột barcode vào bảng medicines
ALTER TABLE medicines 
ADD COLUMN barcode VARCHAR(100) NULL AFTER medicine_name,
ADD INDEX idx_barcode (barcode);

-- Cập nhật một số mã barcode mẫu (tùy chọn)
-- UPDATE medicines SET barcode = '8934567890123' WHERE medicine_id = 1;
