# AI Chatbot Setup Guide

## Overview
Your website now has an intelligent AI-powered chatbot using Google's Gemini Pro API. The chatbot provides 24/7 customer assistance for product inquiries, order tracking, repair services, and general support.

## Features ✨

### Customer-Facing Features:
- **Intelligent Responses**: Powered by Gemini Pro AI
- **Product Recommendations**: Suggests products based on customer needs
- **Order Tracking Assistance**: Helps customers track their orders
- **Repair Service Information**: Provides details about repair services
- **24/7 Availability**: Always available to assist customers
- **Mobile Responsive**: Works perfectly on all devices
- **Beautiful UI**: Modern, professional chat interface

### Technical Features:
- **Context-Aware**: Knows about your store, products, and services
- **Real-time Communication**: Instant responses via AJAX
- **Secure API Integration**: Safely communicates with Gemini API
- **Error Handling**: Graceful fallbacks if API is unavailable
- **Typing Indicators**: Shows when bot is processing
- **Quick Reply Buttons**: Common questions for easy access

## Setup Instructions 🚀

### Step 1: Get Your Gemini API Key

1. Visit: https://makersuite.google.com/app/apikey
2. Sign in with your Google account (the one with Gemini Pro access)
3. Click "Create API Key" or "Get API Key"
4. Copy your API key (it will look like: `AIzaSyXXXXXXXXXXXXXXXXXXXXXXXXXXXXX`)

### Step 2: Configure the API Key

1. Open the file: `config/config.php`
2. Find this line:
   ```php
   define('GEMINI_API_KEY', 'YOUR_GEMINI_API_KEY_HERE');
   ```
3. Replace `YOUR_GEMINI_API_KEY_HERE` with your actual API key:
   ```php
   define('GEMINI_API_KEY', 'AIzaSyXXXXXXXXXXXXXXXXXXXXXXXXXXXXX');
   ```
4. Save the file

### Step 3: Test the Chatbot

1. Open your website in a browser: http://localhost/phone%20ecom/
2. Look for the purple chat button in the bottom-right corner
3. Click the button to open the chatbot
4. Try asking questions like:
   - "Show me your latest products"
   - "What repair services do you offer?"
   - "I need a phone case for iPhone 14"
   - "How can I track my order?"

## Chatbot Capabilities 🤖

The chatbot can help customers with:

### 1. Product Inquiries
- Product recommendations
- Price information
- Product availability
- Category browsing

### 2. Order Support
- Order tracking guidance
- Order status inquiries
- Shipping information
- Return policies

### 3. Repair Services
- Service descriptions
- Pricing estimates
- Booking guidance
- Repair timelines

### 4. General Support
- Store information
- Contact details
- Business hours
- Location/directions

## Customization Options 🎨

### Change Chatbot Colors

Edit `assets/css/chatbot.css` and modify these lines:

```css
/* Main gradient color */
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

/* Change to your brand colors, for example: */
background: linear-gradient(135deg, #FF6B6B 0%, #4ECDC4 100%);
```

### Modify Quick Reply Buttons

Edit `assets/js/chatbot.js` and find the quick replies section:

```javascript
<button class="quick-reply-btn" data-message="Show me latest products">Latest Products</button>
<button class="quick-reply-btn" data-message="Track my order">Track Order</button>
<button class="quick-reply-btn" data-message="Repair services">Repair Services</button>
```

Add or modify buttons as needed.

### Customize Bot Personality

Edit `ajax/chatbot.php` and modify the system prompt in the `buildSystemPrompt()` function to change how the bot responds.

## File Structure 📁

```
phone ecom/
├── ajax/
│   └── chatbot.php              # Backend API endpoint
├── assets/
│   ├── css/
│   │   └── chatbot.css          # Chatbot styling
│   └── js/
│       └── chatbot.js           # Chatbot frontend logic
├── config/
│   └── config.php               # Configuration (API key here)
└── includes/
    └── footer.php               # Chatbot integration point
```

## Troubleshooting 🔧

### Chatbot doesn't appear
- Clear your browser cache
- Check if footer.php is included in your pages
- Verify the CSS and JS files exist in assets folder

### "AI service is not configured" message
- Check if you've added your Gemini API key in config.php
- Ensure the API key is correct and not expired
- Verify you have Gemini Pro access

### API errors
- Check your internet connection
- Verify your API key is valid
- Check if you've exceeded API quota
- Look at browser console (F12) for error messages

### Responses are slow
- This is normal for AI processing (usually 2-5 seconds)
- Check your internet speed
- Gemini API might be experiencing high traffic

## API Usage & Costs 💰

### Gemini Pro Pricing (as of 2024):
- **Free Tier**: 60 requests per minute
- **Your Plan**: Gemini Pro for 1 year (check your quota limits)

### Monitoring Usage:
- Visit: https://console.cloud.google.com/
- Navigate to your project
- Check API usage dashboard

## Security Best Practices 🔒

1. **Never commit API keys to Git**
   - Add `config/config.php` to `.gitignore` if using version control
   - Use environment variables in production

2. **Restrict API Key**
   - In Google Cloud Console, restrict your API key to:
     - Specific domains (your website URL)
     - Specific APIs (Generative Language API)

3. **Monitor Usage**
   - Regularly check API usage to detect abuse
   - Set up billing alerts

## Advanced Features (Optional) 🚀

### Add Chat History
Store conversations in database for analytics:
1. Create a `chat_logs` table
2. Log messages in `ajax/chatbot.php`
3. Create admin dashboard to view conversations

### Add User Context
Make chatbot aware of logged-in users:
1. Pass user ID in AJAX request
2. Fetch user's order history
3. Provide personalized responses

### Add Product Search Integration
Let chatbot search products directly:
1. Add product search function
2. Return formatted product cards
3. Include "Add to Cart" buttons

### Multi-language Support
Support multiple languages:
1. Detect user language
2. Translate prompts
3. Gemini supports 100+ languages

## Support & Maintenance 🛠️

### Regular Maintenance:
- Monitor API usage monthly
- Update system prompts based on common questions
- Review chat logs for improvement opportunities
- Keep Gemini API library updated

### Getting Help:
- Gemini API Documentation: https://ai.google.dev/docs
- Google AI Studio: https://makersuite.google.com/
- Stack Overflow: Tag `google-gemini`

## Next Steps 📈

1. **Set up your API key** (most important!)
2. **Test thoroughly** with various questions
3. **Customize** the appearance to match your brand
4. **Monitor** customer interactions
5. **Iterate** based on feedback

---

## Quick Start Checklist ✅

- [ ] Get Gemini API key from Google AI Studio
- [ ] Add API key to `config/config.php`
- [ ] Test chatbot on your website
- [ ] Customize colors and branding
- [ ] Modify quick reply buttons
- [ ] Test on mobile devices
- [ ] Monitor initial usage
- [ ] Gather customer feedback

---

**Congratulations!** 🎉 Your AI-powered customer assistance chatbot is ready to help your customers 24/7!

For questions or issues, refer to the troubleshooting section above or check the Gemini API documentation.
