import streamlit as st                  # Thư viện tạo giao diện web chatbot
import google.generativeai as genai     # Thư viện kết nối với AI Gemini của Google để chatbot trả lời thông minh

# === CẤU HÌNH API KEY  (GEMINI) ===
MY_API_KEY = "AIzaSyDn_7L3-lw5_s_9gpOJYk2hgh76LdfQOXM"
genai.configure(api_key=MY_API_KEY)

# === DỮ LIỆU SHOP (SẢN PHẨM + KỊCH BẢN + TỪ KHÓA) ===
DU_LIEU_SHOP = """
THÔNG TIN CƠ BẢN:
- Tên Shop: A2QT
- Phong cách: Daily (Thường ngày), Thoải mái, Năng động.
- Hotline: 000 2222 6666
- Kênh bán: Chỉ bán Online.

PHẦN 1: TỪ ĐIỂN ĐỒNG NGHĨA (KEYWORDS)
(Bot hãy dùng bảng này để hiểu ý khách nếu khách dùng từ khác)
- Áo thun = Áo phông, Áo T-shirt, Tee, Áo cộc tay.
- Quần Short = Quần đùi, Quần lửng, Quần ngắn.
- Váy = Đầm, Dress.
- Áo khoác = Jacket, Bomber, Cardigan, Khoác ngoài.
- Quần tây = Quần âu, Quần vải, Quần đi làm.
- Size lớn = Big size, Ngoại cỡ, Mập, Béo, Đô con, Tròn người.
- Ship = Giao hàng, Vận chuyển, Cước phí.
- Giá = Bao nhiêu, Nhiêu tiền, Mắc rẻ.

PHẦN 2: CÂU HỎI THƯỜNG GẶP (FAQ)
1. Shop bán những gì?
   - Trả lời: "Dạ A2QT có đầy đủ thời trang Nam/Nữ (Áo thun, Sơ mi, Quần tây, Váy, Short...). Phong cách năng động, dễ mặc hàng ngày ạ."
2. Có Size lớn (Big Size) không?
   - Trả lời: "Dạ shop có size Nữ đến L (65kg), Nam đến 2XL (85kg). Tuy chưa có dòng Bigsize chuyên dụng (90-100kg) nhưng shop có nhiều mẫu Oversize (Form rộng) mặc rất thoải mái, che bụng tốt ạ."
3. Chất liệu?
   - Trả lời: "Ưu tiên Cotton 100%, vải Kaki mềm, Jean wash mềm. Cam kết mặc mát, không bị dặm ngứa."

PHẦN 3: SẢN PHẨM CHI TIẾT
*** ĐỒ NỮ ***
1. Quần Short Nữ Kaki Basic (Trắng/Đen): 196k (Giảm từ 280k)
   - Chất liệu: Kaki thun dày dặn, co giãn nhẹ, thấm hút mồ hôi tốt
   - Thiết kế: Cạp cao tôn dáng, ống rộng thoải mái, che khuyết điểm đùi
   - Size: S, M, L
   - Màu: Trắng thanh lịch và Đen cá tính
   - Phù hợp: Đi chơi, dạo phố, đi biển hoặc mặc nhà

2. Váy Jean Dài Nữ Xẻ Tà (Đen): 315k (Giảm từ 450k)
   - Chất liệu: Denim cotton cao cấp, giữ form tốt, không bai dão
   - Thiết kế: Dáng dài qua gối (Midi), xẻ tà sau tạo sự thuận tiện và nét quyến rũ
   - Size: S, M, L
   - Phong cách: Vintage pha lẫn hiện đại
   - Thích hợp: Đi làm, đi học, hẹn hò cafe

3. Váy Jean Ngắn Chữ A (Đen): 350k
   - Chất liệu: Jean giấy mềm mại, thoáng mát
   - Thiết kế: Form chữ A giúp eo thon gọn và tạo hiệu ứng kéo dài chân
   - Tiện ích: Có quần lót bảo hộ bên trong, an toàn khi vận động
   - Size: S, M, L
   - Mix & Match: Hoàn hảo với áo croptop, áo thun oversized

4. Áo Khoác Cardigan Len Mỏng (Trắng/Xanh dương): 280k (Giảm từ 320k)
   - Chất liệu: Len dệt kim mỏng nhẹ, bề mặt mềm mịn, không gây ngứa
   - Size: Free Size
   - Màu sắc: Trắng tinh khôi và Xanh dương pastel ngọt ngào
   - Công dụng: Chống nắng nhẹ hoặc giữ ấm trong phòng máy lạnh
   - Phong cách: Nữ tính, tiểu thư

5. Áo Thun Nữ Tay Ngắn Pinky (Hồng): 180k
   - Chất liệu: 100% Cotton 2 chiều, thoáng mát, thấm hút mồ hôi tuyệt đối
   - Họa tiết: In hình graphic sắc nét, không bong tróc khi giặt
   - Form dáng: Regular fit vừa vặn
   - Size: S, M, L
   - Màu sắc: Hồng phấn tôn da, mang lại vẻ ngoài tươi trẻ

6. Váy Yếm Jean Nữ Túi Hộp (Xanh dương): 380k
   - Chất liệu: Jean dày dặn, đứng form
   - Thiết kế: Dạng yếm váy ngắn, có túi hộp phía trước tiện lợi và cá tính
   - Size: S, M, L
   - Phối đồ: "Cặp bài trùng" với áo phông trắng hoặc áo croptop
   - Phù hợp: Đi dã ngoại, chụp ảnh kỷ yếu, đi chơi cuối tuần

7. Áo Polo Nữ Kẻ Sọc Cổ Hồng: 220k
   - Chất liệu: Thun cá sấu (Lacoste) mềm mại, co giãn 4 chiều
   - Thiết kế: Kẻ sọc ngang classic phối cổ bẻ màu hồng nổi bật
   - Size: S, M, L
   - Phong cách: Preppy style (nữ sinh), trẻ trung và năng động
   - Ứng dụng: Mặc đi học, đi làm thêm đều lịch sự và thoải mái

8. Váy Tiệc Trắng Tiểu Thư: 450k (Giảm từ 550k)
   - Chất liệu: Tơ oganza 2 lớp, lớp lót lụa mềm mại bên trong
   - Thiết kế: Tay bồng, chiết eo nhẹ nhàng, tùng váy xòe tự nhiên
   - Size: S, M, L
   - Màu sắc: Trắng tinh khôi, mang lại vẻ đẹp thuần khiết
   - Dịp sử dụng: Tiệc sinh nhật, kỷ niệm, đám cưới, chụp hình nàng thơ

9. Áo Thun Dài Tay Kẻ Sọc Hồng: 240k
   - Chất liệu: Thun cotton da cá mỏng, thích hợp tiết trời thu đông
   - Thiết kế: Tay dài, form rộng (oversize), họa tiết kẻ sọc không bao giờ lỗi mốt
   - Size: S, M, L
   - Màu sắc: Phối màu Trắng - Hồng ngọt ngào
   - Mix match: Quần short, quần jean dài hay chân váy xếp ly đều đẹp

10. Áo Kiểu Hoa Nhí Vintage (Be): 290k
    - Chất liệu: Voan tơ cao cấp, nhẹ, bay bổng, không nhăn
    - Họa tiết: Hoa nhí (floral) màu be vintage, cực kỳ tôn da
    - Size: S, M, L
    - Kiểu dáng: Cổ bèo, tay loe nhẹ, mang đậm phong cách cổ điển
    - Phù hợp: Môi trường công sở, đi chơi nhẹ nhàng

11. Áo Croptop Polo Kẻ Xanh: 180k (Giảm từ 210k)
    - Chất liệu: Thun gân (rib) co giãn ôm sát body
    - Thiết kế: Dáng croptop ngắn khoe eo, cổ polo thể thao
    - Size: S, M
    - Màu sắc: Kẻ sọc xanh dương tươi mát, bắt mắt
    - Gợi ý phối đồ: Quần cạp cao là lựa chọn hoàn hảo để hack dáng

12. Áo Sơ Mi Nữ Basic Oxford (Trắng): 260k
    - Chất liệu: Vải Oxford đứng form, ít nhăn, độ bền cao
    - Thiết kế: Form Basic rộng rãi (Relaxed fit), túi ngực trái
    - Size: S, M, L
    - Màu sắc: Trắng chuẩn (White), dễ dàng phối với mọi trang phục
    - Ứng dụng: Mặc đi học, đi làm, khoác ngoài áo thun đều đẹp

13. Áo Thun Nâu In Hình Retro: 200k
    - Chất liệu: Cotton 100% wash mềm
    - Màu sắc: Nâu tây (Brown) lạ mắt, tôn da trắng
    - Size: S, M, L
    - Họa tiết: In hình nghệ thuật phong cách Retro/Vintage
    - Phong cách: Bụi bặm, cá tính, thích hợp cho các buổi dạo phố, cà phê

14. Áo Khoác Kaki Nữ Cream: 380k
    - Chất liệu: Kaki thô mềm, một lớp thoáng mát
    - Màu sắc: Màu kem (Cream/Off-white) nhẹ nhàng
    - Size: S, M, L
    - Thiết kế: Dáng lửng (Crop jacket), cổ bẻ, cúc cài to bản
    - Phù hợp: Khoác ngoài váy hoa, áo dây, tạo layer đẹp mắt cho trang phục

15. Áo Khoác Jean Nữ Form Rộng: 380k (Giảm từ 420k)
    - Chất liệu: Jean cotton dày dặn, wash màu tự nhiên
    - Thiết kế: Form Oversize rộng rãi, túi ngực lớn, phong cách boyfriend
    - Size: S, M, L
    - Màu sắc: Xanh Jean cổ điển (Blue Denim)
    - Độ bền: Càng mặc càng đẹp, không lỗi mốt theo thời gian

*** ĐỒ NAM ***
1. Áo Thun Nam Premium (Trắng/Đen/Xám): 190k. Dày dặn, không lộ.
2. Sơ Mi Nam Oxford: 320k. Lịch sự, form vừa.
3. Quần Tây Ống Đứng: 350k. Vải tuyết mưa, không nhăn.
4. Quần Short Kaki Nam: 250k.
5. Áo Khoác Bomber: 450k. Chống nước nhẹ.
"""
# ===============================================

st.set_page_config(page_title="A2QT Fashion Chatbot", page_icon="🛍️")  # Đặt tên tab trình duyệt + icon 🛍️
st.title("A2QT Fashion - Trợ lý ảo")                                    # Tiêu đề to đùng trên chatbot
st.caption("🚀 Daily Style - Năng động & Thoải mái")                    # Dòng chữ nhỏ phía dưới tiêu đề

if "messages" not in st.session_state:
    st.session_state.messages = [  
        # st.session_state:  Nơi lưu dữ liệu tạm (như RAM), khi reload trang sẽ mất
        # message: Mảng chứa toàn bộ tin nhắn (khách + bot)
        {"role": "assistant", "content": "A2QT xin chào! 👋\nBạn đang tìm áo phông, quần đùi hay đồ đi làm nhỉ? Nhắn mình tư vấn nha ^^"}
        # Lần đầu chạy → Tạo tin nhắn chào đầu tiên
    ]

for message in st.session_state.messages:
    with st.chat_message(message["role"]):
        st.markdown(message["content"])

# **Giải thích:**
#- Duyệt qua từng tin nhắn đã lưu
#- `chat_message()`: Tạo bong bóng chat (màu xanh = bot, màu xám = khách)
#- `markdown()`: Hiển thị nội dung tin nhắn (hỗ trợ emoji, in đậm...)

# KẾT QUẢ: 
#  ChatBot: A2QT xin chào!
#  Bạn: Có áo thun không?
#  ChatBot: Dạ có ạ, giá 190k...

if prompt := st.chat_input("VD: Có áo thun tay ngắn không?"):  # Tạo ô nhập ở dưới cùng
    st.session_state.messages.append({"role": "user", "content": prompt})
    with st.chat_message("user"):
        st.markdown(prompt)

# `prompt :=`: Khi khách gõ xong nhấn Enter → Lưu vào biến `prompt`
# `append()`: Thêm tin nhắn khách vào lịch sử
# - Hiển thị tin nhắn khách vừa gửi lên màn hình

# Ví dụ: Khách gõ: "Có quần đùi không?" 
        # → Lưu vào messages
        # → Hiển thị bong bóng chat màu xám


    # THẦN CHÚ THÔNG MINH (SYSTEM PROMPT)
    system_instruction = f"""
    Bạn là nhân viên A2QT. Dữ liệu shop:
    ---
    {DU_LIEU_SHOP}
    ---
    YÊU CẦU QUAN TRỌNG:
    1. **Hiểu ý linh hoạt:** Dựa vào 'PHẦN 1' để hiểu từ lóng. Ví dụ khách hỏi "Quần đùi" -> Tự hiểu là "Quần Short". Khách hỏi "Áo phông" -> Hiểu là "Áo thun". Đừng trả lời là không có.
    2. **Tư vấn khéo léo:** - Nếu khách hỏi sản phẩm shop có -> Báo giá và mời mua.
       - Nếu khách hỏi sản phẩm shop KHÔNG có (Giày tây, Vest cưới, Đồ bơi...) -> Trả lời: "Dạ hiện tại A2QT chưa kinh doanh mẫu này, bạn tham khảo sang Áo thun/Sơ mi bên mình nhé ^^".
    3. **Tone giọng:** Thân thiện, ngắn gọn.
    """

    try:
        # Khởi tạo model với model mới nhất
        model = genai.GenerativeModel('models/gemini-2.5-flash')
        
        # Tạo lịch sử chat
        chat_history_text = "\n".join([f"{msg['role']}: {msg['content']}" for msg in st.session_state.messages[-6:]])
        full_prompt = system_instruction + "\n\nLỊCH SỬ CHAT:\n" + chat_history_text + "\n\nKHÁCH: " + prompt

        # - Lấy 6 tin nhắn gần nhất từ lịch sử
        # - Ghép thành 1 đoạn text

        # Gọi API
        response = model.generate_content(full_prompt)
        bot_reply = response.text
        
    except Exception as e:
        st.error(f"⚠️ LỖI KỸ THUẬT: {e}") 
        bot_reply = "Hệ thống đang gặp lỗi, bạn chụp lại dòng lỗi màu đỏ ở trên gửi cho mình xem nhé!"

    st.session_state.messages.append({"role": "assistant", "content": bot_reply})
    with st.chat_message("assistant"):
        st.markdown(bot_reply)