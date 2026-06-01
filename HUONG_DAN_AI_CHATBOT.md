# 🤖 HƯỚNG DẪN CẤU HÌNH AI CHATBOT - GOOGLE GEMINI

## ✨ Tính Năng Mới

DuoPharma AI Chatbot giờ đây được tích hợp **Google Gemini AI** - có thể trả lời **MỌI câu hỏi** như ChatGPT!

### **Chế độ hoạt động:**

1. **🚀 Gemini AI Mode** (Nếu có API key)
   - Trả lời MỌI câu hỏi: kiến thức tổng quát, tư vấn, hướng dẫn...
   - Hiểu ngữ cảnh phức tạp
   - Tự động phân tích dữ liệu hệ thống
   - Trả lời thông minh như ChatGPT

2. **📋 Rule-based Mode** (Fallback - không cần API key)
   - Trả lời các câu hỏi về thuốc, tồn kho, doanh thu
   - Phân tích thống kê: top thuốc đắt/rẻ nhất
   - Tư vấn đơn thuốc theo triệu chứng

---

## 🔑 CÁCH LẤY GEMINI API KEY (MIỄN PHÍ)

### **Bước 1: Truy cập Google AI Studio**
Mở trình duyệt và vào: **https://makersuite.google.com/app/apikey**

### **Bước 2: Đăng nhập Google**
- Đăng nhập bằng tài khoản Google của bạn
- Chấp nhận điều khoản sử dụng

### **Bước 3: Tạo API Key**
1. Click nút **"Create API Key"** hoặc **"Get API Key"**
2. Chọn project (hoặc tạo project mới)
3. Copy API key (dạng: `AIzaSy...`)

### **Bước 4: Cấu hình vào hệ thống**
Mở file `.env` trong thư mục gốc và thêm:

```env
# AI Chatbot Configuration
GEMINI_API_KEY=AIzaSyXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
```

**Thay `AIzaSyXXX...` bằng API key bạn vừa copy**

### **Bước 5: Khởi động lại server**
- Nếu dùng XAMPP: Restart Apache
- Refresh trang web
- Mở chatbot và thử hỏi!

---

## 💬 CÁC CÂU HỎI AI CÓ THỂ TRẢ LỜI

### **1. Về Hệ Thống Nhà Thuốc**
✅ "Thuốc nào đắt nhất trong kho?"  
✅ "Top 10 thuốc rẻ nhất"  
✅ "Thuốc nào tồn kho nhiều nhất?"  
✅ "Kiểm tra tồn kho Paracetamol"  
✅ "Doanh thu hôm nay bao nhiêu?"  
✅ "Có thuốc nào sắp hết hạn không?"  

### **2. Tư Vấn Y Tế**
✅ "Tôi bị đau đầu nên uống thuốc gì?"  
✅ "Paracetamol và Ibuprofen khác nhau thế nào?"  
✅ "Cách sử dụng thuốc kháng sinh đúng cách"  
✅ "Tác dụng phụ của Aspirin"  

### **3. Kiến Thức Tổng Quát**
✅ "Vitamin C có tác dụng gì?"  
✅ "Cách bảo quản thuốc đúng cách"  
✅ "Thuốc kê đơn và không kê đơn khác nhau như thế nào?"  
✅ "Giải thích về kháng sinh"  

### **4. Hướng Dẫn Sử Dụng**
✅ "Làm sao để tạo đơn thuốc?"  
✅ "Hướng dẫn bán hàng"  
✅ "Cách quét mã QR"  
✅ "Xuất báo cáo doanh thu"  

### **5. Bất Kỳ Câu Hỏi Nào Khác!**
✅ "Thời tiết hôm nay thế nào?"  
✅ "Giải thích về AI"  
✅ "Lịch sử của ngành dược"  
✅ "Cách quản lý thời gian hiệu quả"  

---

## 🎯 ƯU ĐIỂM CỦA GEMINI AI

### **1. Miễn Phí**
- Google cung cấp miễn phí
- Giới hạn: 60 requests/phút (đủ dùng)

### **2. Thông Minh**
- Hiểu ngữ cảnh phức tạp
- Trả lời tự nhiên như con người
- Tích hợp dữ liệu hệ thống

### **3. Đa Năng**
- Trả lời mọi câu hỏi
- Tư vấn chuyên môn
- Hướng dẫn sử dụng

### **4. An Toàn**
- Không lưu trữ dữ liệu nhạy cảm
- Chỉ gửi thông tin cần thiết
- Có fallback nếu API lỗi

---

## 🔧 TROUBLESHOOTING

### **Lỗi: "API key not valid"**
- Kiểm tra lại API key trong file `.env`
- Đảm bảo không có khoảng trắng thừa
- API key phải bắt đầu bằng `AIzaSy`

### **Lỗi: "Quota exceeded"**
- Bạn đã vượt quá 60 requests/phút
- Đợi 1 phút rồi thử lại
- Hoặc tạo API key mới

### **AI không trả lời**
- Kiểm tra kết nối internet
- Xem log lỗi trong `logs/data.log`
- Hệ thống sẽ tự động chuyển sang Rule-based mode

### **Muốn tắt Gemini AI**
Xóa hoặc comment dòng trong `.env`:
```env
# GEMINI_API_KEY=AIzaSyXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
```

---

## 📊 SO SÁNH 2 CHẾ ĐỘ

| Tính năng | Gemini AI | Rule-based |
|-----------|-----------|------------|
| Trả lời câu hỏi tổng quát | ✅ | ❌ |
| Tư vấn y tế | ✅ | ⚠️ Giới hạn |
| Phân tích dữ liệu | ✅ | ✅ |
| Hiểu ngữ cảnh | ✅ | ⚠️ Cơ bản |
| Tốc độ | ⚠️ 1-3s | ✅ Tức thì |
| Cần internet | ✅ | ❌ |
| Chi phí | 🆓 Miễn phí | 🆓 Miễn phí |

---

## 🚀 DEMO

### **Với Gemini AI:**
```
👤 Thuốc nào đắt nhất trong kho?

🤖 Dựa trên dữ liệu hệ thống, đây là TOP 10 thuốc đắt nhất:

🥇 Insulin Glargine
   💵 Giá: 1,500,000đ
   📦 Tồn kho: 50
   🏷️ Danh mục: Thuốc tiểu đường

🥈 Adalimumab
   💵 Giá: 1,200,000đ
   📦 Tồn kho: 20
   ...
```

### **Câu hỏi tổng quát:**
```
👤 Vitamin C có tác dụng gì?

🤖 Vitamin C (Acid ascorbic) có nhiều tác dụng quan trọng:

💊 Tác dụng chính:
• Tăng cường hệ miễn dịch
• Chống oxy hóa, bảo vệ tế bào
• Hỗ trợ sản xuất collagen
• Giúp hấp thu sắt tốt hơn

⚠️ Liều dùng:
• Người lớn: 75-90mg/ngày
• Có thể dùng đến 2000mg/ngày

Bạn muốn tìm thuốc Vitamin C trong kho không? 😊
```

---

## 📝 LƯU Ý

1. **Bảo mật API Key:**
   - Không chia sẻ API key
   - Không commit file `.env` lên Git
   - Tạo API key mới nếu bị lộ

2. **Giới hạn sử dụng:**
   - 60 requests/phút
   - Đủ cho 1 nhà thuốc nhỏ
   - Nếu cần nhiều hơn → Nâng cấp plan

3. **Dữ liệu gửi đi:**
   - Chỉ gửi thống kê tổng quan
   - KHÔNG gửi thông tin khách hàng
   - KHÔNG gửi dữ liệu nhạy cảm

---

## 🎉 KẾT LUẬN

Với **Google Gemini AI**, DuoPharma Chatbot giờ đây:
- ✅ Trả lời được MỌI câu hỏi
- ✅ Thông minh như ChatGPT
- ✅ Hoàn toàn MIỄN PHÍ
- ✅ Dễ dàng cấu hình

**Hãy thử ngay!** 🚀
