<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAFFORY Chatbot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chat-container {
            width: 400px;
            height: 600px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
        }

        .chat-header {
            background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
            color: white;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .chat-header h4 {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .chat-status {
            width: 10px;
            height: 10px;
            background: #4CAF50;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(76, 175, 80, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(76, 175, 80, 0); }
            100% { box-shadow: 0 0 0 0 rgba(76, 175, 80, 0); }
        }

        .chat-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: #f8f9fa;
        }

        .message {
            margin-bottom: 15px;
            display: flex;
            gap: 10px;
        }

        .message.user {
            justify-content: flex-end;
        }

        .message.bot {
            justify-content: flex-start;
        }

        .message-content {
            max-width: 70%;
            padding: 12px 16px;
            border-radius: 18px;
            word-wrap: break-word;
        }

        .message.user .message-content {
            background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
            color: white;
            border-bottom-right-radius: 4px;
        }

        .message.bot .message-content {
            background: white;
            color: #333;
            border: 1px solid #e9ecef;
            border-bottom-left-radius: 4px;
        }

        .message-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: white;
            flex-shrink: 0;
        }

        .message.user .message-avatar {
            background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
        }

        .message.bot .message-avatar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .chat-input-container {
            padding: 20px;
            background: white;
            border-top: 1px solid #e9ecef;
        }

        .chat-input-group {
            display: flex;
            gap: 10px;
        }

        .chat-input {
            flex: 1;
            border: 1px solid #e9ecef;
            border-radius: 25px;
            padding: 12px 20px;
            outline: none;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .chat-input:focus {
            border-color: #6F4E37;
        }

        .chat-send-btn {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: none;
            background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease;
        }

        .chat-send-btn:hover {
            transform: scale(1.1);
        }

        .chat-send-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .typing-indicator {
            display: none;
            align-items: center;
            gap: 5px;
            padding: 10px 15px;
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 18px;
            border-bottom-left-radius: 4px;
            width: fit-content;
        }

        .typing-indicator.show {
            display: flex;
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            background: #6c757d;
            border-radius: 50%;
            animation: typing 1.4s infinite ease-in-out;
        }

        .typing-dot:nth-child(1) { animation-delay: -0.32s; }
        .typing-dot:nth-child(2) { animation-delay: -0.16s; }

        @keyframes typing {
            0%, 80%, 100% { transform: scale(0.8); opacity: 0.5; }
            40% { transform: scale(1); opacity: 1; }
        }

        .quick-actions {
            padding: 10px 20px;
            background: white;
            border-top: 1px solid #e9ecef;
        }

        .quick-action-btn {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 15px;
            padding: 8px 15px;
            margin: 5px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quick-action-btn:hover {
            background: #6F4E37;
            color: white;
            border-color: #6F4E37;
        }

        @media (max-width: 480px) {
            .chat-container {
                width: 100%;
                height: 100vh;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    <div class="chat-container">
        <div class="chat-header">
            <i class="fas fa-coffee"></i>
            <div>
                <h4>CAFFORY Assistant</h4>
                <small>Always here to help</small>
            </div>
            <div class="chat-status"></div>
        </div>

        <div class="chat-messages" id="chatMessages">
            <div class="message bot">
                <div class="message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="message-content">
                    👋 Hello! Welcome to CAFFORY! I'm your virtual assistant. I can help you with:
                    <br><br>
                    🛒 Shopping and orders<br>
                    💳 Payment methods<br>
                    🚚 Delivery information<br>
                    ☕ Product details<br>
                    📦 Returns and refunds<br>
                    🔧 Account management<br>
                    <br>
                    How can I help you today?
                </div>
            </div>
        </div>

        <div class="typing-indicator" id="typingIndicator">
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
        </div>

        <div class="quick-actions">
            <button class="quick-action-btn" onclick="sendQuickMessage('How do I place an order?')">🛒 How to order</button>
            <button class="quick-action-btn" onclick="sendQuickMessage('What payment methods do you accept?')">💳 Payment methods</button>
            <button class="quick-action-btn" onclick="sendQuickMessage('How long does delivery take?')">🚚 Delivery time</button>
            <button class="quick-action-btn" onclick="sendQuickMessage('How do I track my order?')">📦 Track order</button>
        </div>

        <div class="chat-input-container">
            <div class="chat-input-group">
                <input type="text" class="chat-input" id="chatInput" placeholder="Type your message..." onkeypress="handleKeyPress(event)">
                <button class="chat-send-btn" id="sendBtn" onclick="sendMessage()">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>

    <script>
        const chatResponses = {
            // Order related - Enhanced with specific details
            'order': 'To place an order on CAFFORY: 1) Browse our premium coffee selection at Products page 2) Click "Add to Cart" on desired items 3) Review your cart by clicking the cart icon 4) Click "Proceed to Checkout" 5) Fill in your delivery information (name, email, phone, address) 6) Choose payment method (Cash on Delivery, bKash, or Nagad) 7) Review your order summary 8) Click "Place Order" to confirm. Need help with any specific step?',
            'place order': 'To place an order on CAFFORY: 1) Browse our premium coffee selection at Products page 2) Click "Add to Cart" on desired items 3) Review your cart by clicking the cart icon 4) Click "Proceed to Checkout" 5) Fill in your delivery information (name, email, phone, address) 6) Choose payment method (Cash on Delivery, bKash, or Nagad) 7) Review your order summary 8) Click "Place Order" to confirm. Need help with any specific step?',
            'how to order': 'To place an order on CAFFORY: 1) Browse our premium coffee selection at Products page 2) Click "Add to Cart" on desired items 3) Review your cart by clicking the cart icon 4) Click "Proceed to Checkout" 5) Fill in your delivery information (name, email, phone, address) 6) Choose payment method (Cash on Delivery, bKash, or Nagad) 7) Review your order summary 8) Click "Place Order" to confirm. Need help with any specific step?',
            'checkout': 'For checkout: 1) Add items to cart 2) Click cart icon 3) Review items and quantities 4) Click "Checkout" button 5) Fill delivery form (name, email, phone, address, city) 6) Select payment method 7) Confirm order details 8) Click "Place Order". You\'ll receive order confirmation via email. Need help with any step?',
            
            // Payment related - Enhanced with specific details
            'payment': 'CAFFORY accepts multiple payment methods: 💳 Cash on Delivery (pay when order arrives), 📱 bKash (send payment to 017XXXXXXXX), 📱 Nagad (send payment to 017XXXXXXXX). For bKash/Nagad: 1) Select payment method at checkout 2) Complete your order 3) You\'ll receive payment instructions via SMS 4) Pay within 24 hours 5) Order processed after payment verification. All transactions are secure and encrypted.',
            'payment methods': 'CAFFORY accepts multiple payment methods: 💳 Cash on Delivery (pay when order arrives), 📱 bKash (send payment to 017XXXXXXXX), 📱 Nagad (send payment to 017XXXXXXXX). For bKash/Nagad: 1) Select payment method at checkout 2) Complete your order 3) You\'ll receive payment instructions via SMS 4) Pay within 24 hours 5) Order processed after payment verification. All transactions are secure and encrypted.',
            'bkash': 'For bKash payment on CAFFORY: 1) Add items to cart and proceed to checkout 2) Select "bKash" as payment method 3) Complete your order 4) You\'ll receive an SMS with payment details (bKash number: 017XXXXXXXX) 5) Send payment via bKash within 24 hours 6) Order will be processed after payment verification 7) You\'ll receive confirmation when order is shipped. Payment reference: Your order ID.',
            'nagad': 'For Nagad payment on CAFFORY: 1) Add items to cart and proceed to checkout 2) Select "Nagad" as payment method 3) Complete your order 4) You\'ll receive an SMS with payment details (Nagad number: 017XXXXXXXX) 5) Send payment via Nagad within 24 hours 6) Order will be processed after payment verification 7) You\'ll receive confirmation when order is shipped. Payment reference: Your order ID.',
            'cash on delivery': 'Cash on Delivery (COD) with CAFFORY: 1) Available nationwide across Bangladesh 2) No additional charges for COD 3) Pay exact amount when order arrives 4. Our delivery agent will provide receipt 5) You can inspect items before paying 6) Available for orders up to ৳10,000. For larger orders, advance payment may be required.',
            
            // Delivery related - Enhanced with specific details
            'delivery': 'CAFFORY delivery information: 📍 Dhaka City: 1-2 working days, 🚚 Outside Dhaka: 3-5 working days, ⚡ Express Delivery (Dhaka only): Same day for orders before 12 PM (additional ৳100 charge). Delivery charges: Free for orders over ৳1000, otherwise ৳100. We deliver via courier service with tracking. You\'ll receive SMS with tracking number when shipped.',
            'delivery time': 'CAFFORY delivery times: 📍 Dhaka Metropolitan Area: 1-2 working days, 🚚 Major Cities (Chattogram, Khulna, Rajshahi, Sylhet, Barishal): 2-3 working days, 🌍 Other Areas: 3-5 working days, ⚡ Express (Dhaka only): Same day for orders before 12 PM. Orders placed after 6 PM processed next business day.',
            'shipping': 'CAFFORY shipping policy: 🚚 Free shipping on orders over ৳1000, 💰 Standard shipping fee: ৳100 for orders below ৳1000, ⚡ Express shipping (Dhaka only): ৳200 additional, 📦 All orders are carefully packaged to preserve freshness, 🕐 Delivery time: 1-5 days depending on location, 📱 Tracking available for all orders.',
            'track order': 'To track your CAFFORY order: 1) Go to "My Orders" in your account dashboard 2) Find your order and click "Track Order" 3) See real-time status updates (Processing → Shipped → Out for Delivery → Delivered) 4) You can also track via the link in your order confirmation email 5) SMS updates sent at each delivery stage. Need your order ID for tracking assistance.',
            'shipping charge': 'CAFFORY shipping charges: 🆓 FREE shipping on orders over ৳1000, 💰 Standard shipping: ৳100 for orders below ৳1000, ⚡ Express delivery (Dhaka only): Additional ৳100, 📦 Package insurance included for orders over ৳2000. No hidden charges - what you see is what you pay!',
            
            // Product related - Enhanced with specific details
            'product': 'CAFFORY premium coffee selection: 🌍 Colombian Supremo (৳1200/250g) - Rich, chocolatey notes with nutty finish, 🌍 Ethiopian Yirgacheffe (৳1500/250g) - Bright, floral with citrus hints, 🌍 Brazilian Santos (৳1000/250g) - Smooth, nutty with mild acidity, 🌍 Guatemala Antigua (৳1800/250g) - Complex, spicy with chocolate undertones, 🌍 Sumatra Mandheling (৳2000/250g) - Earthy, full-bodied with low acidity. All beans are freshly roasted and packed within 24 hours of shipping.',
            'coffee': 'CAFFORY coffee varieties: ☕ Colombian Supremo - Medium roast, perfect for espresso, notes of caramel and chocolate, ☕ Ethiopian Yirgacheffe - Light roast, fruity with blueberry and lemon notes, ☕ Brazilian Santos - Medium-dark roast, smooth with peanut and almond notes, ☕ Guatemala Antigua - Medium roast, bright with apple and cinnamon notes, ☕ Sumatra Mandheling - Dark roast, earthy with cedar and tobacco notes. All available in 250g bags.',
            'price': 'CAFFORY coffee prices: 💰 Colombian Supremo: ৳1200/250g bag, 💰 Ethiopian Yirgacheffe: ৳1500/250g bag, 💰 Brazilian Santos: ৳1000/250g bag, 💰 Guatemala Antigua: ৳1800/250g bag, 💰 Sumatra Mandheling: ৳2000/250g bag. 🎁 Special offers: 10% off on Colombian Supremo this month, Buy 2 get 1 free on Brazilian Santos. Bulk discounts available for orders over 5 bags.',
            'coffee types': 'CAFFORY coffee types by roast level: 🟢 Light Roast: Ethiopian Yirgacheffe (bright, acidic, fruity), 🟡 Medium Roast: Colombian Supremo, Brazilian Santos (balanced, smooth), 🟠 Medium-Dark Roast: Guatemala Antigua (rich, chocolatey), 🔴 Dark Roast: Sumatra Mandheling (bold, earthy). Each 250g bag makes approximately 20-25 cups of coffee. Recommended brewing methods included with each order.',
            'freshness': 'CAFFORY freshness guarantee: ✅ All coffee beans are roasted within 48 hours of shipping, ✅ Packed in special one-way valve bags to preserve freshness, ✅ Best consumed within 3 months of opening, ✅ Store in airtight container away from heat and light, ✅ We never sell beans older than 30 days from roast date. Freshness date printed on every bag.',
            
            // Account related - Enhanced with specific details
            'account': 'CAFFORY account benefits: 📊 Track all your orders in one place, 🚀 Express checkout with saved addresses, 💾 Save multiple delivery addresses, 📧 Email notifications for order updates, 🎁 Exclusive member discounts and early access to new arrivals, 📋 Order history and reordering options, 🎯 Personalized coffee recommendations. Creating an account is free and takes just 2 minutes.',
            'register': 'To register on CAFFORY: 1) Click "Register" in the top menu 2) Fill in your details (name, email, phone, password) 3) Verify your email (check inbox for verification link) 4) Login and start shopping 5) Complete your profile for personalized recommendations. Benefits: Order tracking, saved addresses, exclusive discounts, reward points. Need help with registration?',
            'login': 'To login to CAFFORY: 1) Click "Login" in the top menu 2) Enter your email and password 3) Click "Sign In" 4) You\'ll be redirected to your dashboard. Forgot password? Click "Forgot Password" - enter your email - we\'ll send reset link - create new password - login with new password. For security, passwords must be at least 8 characters with letters and numbers.',
            'profile': 'Your CAFFORY profile includes: 👤 Personal information (name, email, phone), 📍 Saved delivery addresses (add up to 5 addresses), 📊 Order history (view all past orders), 💳 Payment preferences, 🎯 Coffee preferences and recommendations, 🎫 Reward points balance. Update your profile anytime by clicking "My Account" → "Edit Profile".',
            
            // Returns and refunds - Enhanced with specific details
            'return': 'CAFFORY return policy: 📦 7-day return policy for unused products in original packaging, 🚚 Free pickup for returns within Dhaka, 💰 Full refund processed within 5-7 business days, 📞 Contact us at support@caffory.com or call +8801234567890, 📋 Include order ID and reason for return, ✅ Products must be unopened and in resalable condition. Coffee beans cannot be returned once opened due to freshness standards.',
            'refund': 'CAFFORY refund process: 1) Contact us within 7 days of delivery 2) Provide order ID and reason for refund 3) We arrange pickup (free within Dhaka) 4) Quality check takes 1-2 business days 5) Refund processed to original payment method within 5-7 business days 6) You\'ll receive confirmation via email and SMS. For urgent issues, call our hotline: +8801234567890.',
            'exchange': 'CAFFORY exchange policy: 🔄 Exchange within 7 days for different coffee variety, 📦 Product must be unopened and in original packaging, 🚚 Exchange delivery fee: ৳50 within Dhaka, 💰 Price difference will be charged or refunded, 📞 Contact support@caffory.com to arrange exchange. Cannot exchange opened coffee bags due to freshness standards.',
            
            // General - Enhanced with specific details
            'hello': '👋 Welcome to CAFFORY! I\'m your virtual coffee assistant. I can help you with: 🛒 Placing orders, 💳 Payment options (bKash, Nagad, COD), 🚚 Delivery tracking and times, ☕ Our premium coffee selection, 🔧 Account management, 📦 Returns and refunds. What would you like to know about our premium coffee service?',
            'hi': '☕ Hello and welcome to CAFFORY! Bangladesh\'s premium coffee destination since 2020. I\'m here to help you discover our world-class coffee selection and assist with your shopping experience. Ask me anything about our products, ordering process, or coffee expertise!',
            'help': 'I can help you with CAFFORY: 🛒 Shopping (how to order, product details), 💳 Payments (bKash, Nagad, COD process), 🚚 Delivery (times, tracking, charges), ☕ Products (coffee types, prices, freshness), 🔧 Account (registration, login, profile), 📦 Orders (tracking, returns, refunds), 📞 Contact (support, business hours). What specific help do you need?',
            'contact': 'Contact CAFFORY: 📞 Hotline: +8801234567890 (9 AM - 9 PM, 7 days), 📧 Email: support@caffory.com (24/7 response), 📍 Address: House 12, Road 5, Dhanmondi, Dhaka-1205, 📱 WhatsApp: +8801234567890, 💬 Live chat: Available on website 24/7, 🐦 Facebook: @cafforybd, 📷 Instagram: @caffory.coffee. Average response time: 2 hours during business hours.',
            'about': 'About CAFFORY: 🏢 Established in 2020, we\'re Bangladesh\'s premier premium coffee destination. 🌍 We source directly from coffee farms in Colombia, Ethiopia, Brazil, Guatemala, and Sumatra. ☕ All beans are locally roasted in small batches for maximum freshness. 🎯 Mission: Make world-class coffee accessible to every Bangladeshi home. 🏆 Awards: Best Coffee Shop Bangladesh 2022, Customer Choice Award 2023. 📊 Served 50,000+ happy customers nationwide.',
            'company': 'CAFFORY Bangladesh: 🏢 Founded 2020 by coffee enthusiasts, 📍 Headquarters: Dhanmondi, Dhaka, 👥 Team: 25+ coffee experts and baristas, 🌍 Sourcing: Direct relationships with 15+ coffee farms, ☕ Roasting: Small-batch roasting facility in Dhaka, 🚚 Delivery: Nationwide coverage with 5 courier partners, 🎯 Values: Quality, freshness, customer satisfaction, sustainability. We\'re committed to bringing the world\'s finest coffee to your doorstep.',
            'location': 'CAFFORY locations: 🏢 Main Store: House 12, Road 5, Dhanmondi, Dhaka-1205 (Open: 9 AM - 9 PM), 📍 Pickup Points: Gulshan, Banani, Uttara (for online orders), 🚚 Delivery: Nationwide across all 64 districts, 📱 Online: Available 24/7 at www.caffory.com, 📞 Phone: +8801234567890 for orders and inquiries. Visit our main store for coffee tasting sessions every weekend!',
            'hours': 'CAFFORY business hours: 🕐 Customer Service: 9 AM - 9 PM (7 days a week), 🕐 Phone Support: 9 AM - 9 PM (7 days), 📧 Email Support: 24/7 (response within 2 hours), 🏢 Physical Store: 10 AM - 8 PM (Monday-Saturday), 2 PM - 8 PM (Sunday), 🚚 Last order for same-day delivery: 6 PM, 📱 Live Chat: 24/7 available. We\'re here to help you with your coffee needs!',
            
            // Coffee expertise - New detailed responses
            'brewing': 'CAFFORY brewing recommendations: ☕ Colombian Supremo: Best for espresso, French press (1:15 ratio, 92°C water), ☕ Ethiopian Yirgacheffe: Perfect for pour-over, AeroPress (1:16 ratio, 90°C water), ☕ Brazilian Santos: Great for drip coffee, cold brew (1:8 ratio for cold brew), ☕ Guatemala Antigua: Excellent for Moka pot, Chemex (1:17 ratio, 94°C water), ☕ Sumatra Mandheling: Ideal for French press, cold brew (1:14 ratio). Detailed brewing guide included with each order.',
            'storage': 'CAFFORY coffee storage tips: 🌡️ Store in airtight container away from heat and light, ❌ Don\'t store in refrigerator (moisture affects flavor), 🕐 Use within 3 months of opening for best taste, 📅 Check roast date on bag (consume within 6 months), 🚫 Avoid strong odors (coffee absorbs smells), 📍 Keep in cool, dark place like pantry. Our bags have one-way valves to release CO2 while keeping oxygen out.',
            'grind': 'CAFFORY grind recommendations: 🔪 Fine grind: Espresso, Moka pot (25-30 seconds extraction), 🔪 Medium-fine grind: Pour-over, drip coffee (3-4 minutes extraction), 🔪 Medium grind: French press, AeroPress (3-4 minutes extraction), 🔪 Coarse grind: Cold brew (12-24 hours steeping). We offer grinding service - specify your brewing method at checkout. For best flavor, grind just before brewing.',
            
            // Business specific - New detailed responses
            'wholesale': 'CAFFORY wholesale program: 🏢 Minimum order: 5kg per variety, 💰 Wholesale pricing: 20% off retail prices, 🚚 Free delivery on orders over 10kg, 📞 Contact: wholesale@caffory.com or call +8801234567890 ext. 2, 📋 Custom packaging available for cafes and restaurants, 🔄 Monthly subscription available, 🎯 Bulk discounts: 20% (5kg+), 30% (10kg+), 40% (25kg+). Perfect for cafes, restaurants, offices.',
            'subscription': 'CAFFORY coffee subscription: ☕ Monthly delivery of fresh coffee, 📦 Choose 1-3 bags per month, 🎯 15% discount on subscription prices, 🚚 Free delivery nationwide, 🔄 Can pause or cancel anytime, 🎁 Free sample with every 3rd delivery, 📱 SMS reminders before delivery, 💰 Payment: Monthly auto-bill or manual. Plans start at ৳850/month for one 250g bag.',
            'gift': 'CAFFORY gift options: 🎁 Gift cards available from ৳500 to ৳5000, 📦 Gift boxes with 3-5 coffee varieties, 🎀 Custom gift wrapping available, 📝 Personalized messages included, 🚚 Free gift delivery in Dhaka, 📧 Email gift cards sent instantly, 🎯 Corporate gift packages available for businesses. Perfect for coffee lovers, special occasions, and corporate gifts!',
            
            // Technical support - New detailed responses
            'website': 'CAFFORY website features: 🛒 Easy ordering system with real-time stock updates, 💳 Secure payment processing, 📱 Mobile-responsive design, 🚚 Real-time order tracking, 👤 Customer account dashboard, 🔍 Advanced search and filtering, 🛒 Wishlist functionality, 📧 Email notifications, 📱 SMS order updates. For technical issues: tech@caffory.com or call +8801234567890 ext. 3.',
            'mobile app': 'CAFFORY mobile app: 📱 Available on Android (iOS coming soon), 🚀 Faster ordering with saved preferences, 🔔 Push notifications for order updates, 📍 GPS-based delivery tracking, 💳 One-tap reordering, 🎁 Exclusive app-only discounts, 📱 Offline mode for browsing, 🔐 Biometric login support. Download from Google Play Store: "CAFFORY Coffee". Features all website functionality plus mobile-exclusive benefits.',
            
            // Default response - Enhanced
            'default': 'I\'m here to help with CAFFORY! I can provide detailed information about: 🛒 Ordering process and checkout, 💳 Payment methods (bKash, Nagad, COD), 🚚 Delivery times and tracking, ☕ Our premium coffee selection and prices, 🔧 Account management, 📦 Returns and refunds, 📍 Store locations and hours, 🎁 Gifts and subscriptions. Try asking: "How do I place an order?" "What are your delivery times?" or "Tell me about your coffee types".'
        };

        function sendMessage() {
            const input = document.getElementById('chatInput');
            const message = input.value.trim();
            
            if (message === '') return;
            
            addUserMessage(message);
            input.value = '';
            
            showTypingIndicator();
            
            setTimeout(() => {
                hideTypingIndicator();
                const response = getBotResponse(message);
                addBotMessage(response);
            }, 1000 + Math.random() * 1000);
        }

        function sendQuickMessage(message) {
            addUserMessage(message);
            showTypingIndicator();
            
            setTimeout(() => {
                hideTypingIndicator();
                const response = getBotResponse(message);
                addBotMessage(response);
            }, 1000 + Math.random() * 1000);
        }

        function addUserMessage(message) {
            const messagesContainer = document.getElementById('chatMessages');
            const messageDiv = document.createElement('div');
            messageDiv.className = 'message user';
            messageDiv.innerHTML = `
                <div class="message-content">${escapeHtml(message)}</div>
                <div class="message-avatar">
                    <i class="fas fa-user"></i>
                </div>
            `;
            messagesContainer.appendChild(messageDiv);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        function addBotMessage(message) {
            const messagesContainer = document.getElementById('chatMessages');
            const messageDiv = document.createElement('div');
            messageDiv.className = 'message bot';
            messageDiv.innerHTML = `
                <div class="message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="message-content">${message}</div>
            `;
            messagesContainer.appendChild(messageDiv);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        function getBotResponse(userMessage) {
            const message = userMessage.toLowerCase();
            
            // Check for exact matches first
            for (const [key, response] of Object.entries(chatResponses)) {
                if (key === 'default') continue;
                if (message.includes(key)) {
                    return response;
                }
            }
            
            // Check for partial matches
            if (message.includes('order') || message.includes('buy') || message.includes('purchase')) {
                return chatResponses['order'];
            }
            if (message.includes('payment') || message.includes('pay') || message.includes('card')) {
                return chatResponses['payment'];
            }
            if (message.includes('delivery') || message.includes('ship') || message.includes('deliver')) {
                return chatResponses['delivery'];
            }
            if (message.includes('track') || message.includes('tracking')) {
                return chatResponses['track order'];
            }
            if (message.includes('product') || message.includes('coffee') || message.includes('bean')) {
                return chatResponses['product'];
            }
            if (message.includes('price') || message.includes('cost') || message.includes('fee')) {
                return chatResponses['price'];
            }
            if (message.includes('account') || message.includes('register') || message.includes('login')) {
                return chatResponses['account'];
            }
            if (message.includes('return') || message.includes('refund') || message.includes('money back')) {
                return chatResponses['return'];
            }
            if (message.includes('contact') || message.includes('phone') || message.includes('email')) {
                return chatResponses['contact'];
            }
            if (message.includes('about') || message.includes('company') || message.includes('caffory')) {
                return chatResponses['about'];
            }
            if (message.includes('hello') || message.includes('hi') || message.includes('hey')) {
                return chatResponses['hello'];
            }
            if (message.includes('help') || message.includes('assist') || message.includes('support')) {
                return chatResponses['help'];
            }
            
            // Default response
            return chatResponses['default'].replace('{query}', userMessage);
        }

        function showTypingIndicator() {
            document.getElementById('typingIndicator').classList.add('show');
        }

        function hideTypingIndicator() {
            document.getElementById('typingIndicator').classList.remove('show');
        }

        function handleKeyPress(event) {
            if (event.key === 'Enter') {
                sendMessage();
            }
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Focus input on load
        document.getElementById('chatInput').focus();
    </script>
</body>
</html>
