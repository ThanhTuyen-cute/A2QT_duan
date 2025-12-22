import google.generativeai as genai

# API Key của bạn
MY_API_KEY = "AIzaSyDn_7L3-lw5_s_9gpOJYk2hgh76LdfQOXM"

# Cấu hình
genai.configure(api_key=MY_API_KEY)

print("🔍 Đang kiểm tra các model khả dụng...\n")

try:
    # Lấy danh sách model
    models = genai.list_models()
    
    print("✅ CÁC MODEL KHẢ DỤNG:")
    print("=" * 60)
    
    for model in models:
        # Chỉ lấy model hỗ trợ generateContent
        if 'generateContent' in model.supported_generation_methods:
            print(f"📌 {model.name}")
            print(f"   Display: {model.display_name}")
            print(f"   Methods: {', '.join(model.supported_generation_methods)}")
            print()
    
    print("=" * 60)
    print("\n💡 Dùng tên trong 'name' để thay vào code chatbot.py")
    print("   Ví dụ: model = genai.GenerativeModel('models/gemini-pro')")
    
except Exception as e:
    print(f"❌ LỖI: {e}")
    print("\n🔧 KHẢ NĂNG:")
    print("1. API Key không hợp lệ hoặc hết hạn")
    print("2. Chưa enable Gemini API trong Google Cloud Console")
    print("3. API Key không có quyền truy cập Gemini API")
    print("\n🔗 Tạo API key mới tại: https://aistudio.google.com/app/apikey")