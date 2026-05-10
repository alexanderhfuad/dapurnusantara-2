# Dapur Nusantara - Indonesian Restaurant Website

A modern, responsive landing page for Dapur Nusantara, showcasing authentic Indonesian cuisine with a contemporary design.

## Features

- 🌐 **Dual Language Support**: Indonesian & English
- 🌙 **Dark/Light Mode Toggle**: Modern theme switching
- 📱 **Fully Responsive**: Optimized for all devices
- ⚡ **Modern UI/UX**: Clean, professional design
- 🔍 **SEO Optimized**: Meta tags and structured content
- 📧 **Contact Form**: Functional contact form with validation
- 🖼️ **Gallery Section**: Showcase restaurant images
- 🍽️ **Interactive Menu**: Tabbed menu with categories
- 📞 **WhatsApp Integration**: Floating WhatsApp button
- ♿ **Accessibility**: WCAG compliant features

## Tech Stack

- **Backend**: Laravel 10.x
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Styling**: Custom CSS with CSS Variables
- **Fonts**: Google Fonts (Poppins, Dancing Script)
- **Icons**: Font Awesome 6

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd dapurnusantara
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies** (if using asset compilation)
   ```bash
   npm install
   npm run build
   ```

4. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database Setup** (optional, for contact form storage)
   ```bash
   php artisan migrate
   ```

6. **Serve the application**
   ```bash
   php artisan serve
   ```

## Project Structure

```
dapurnusantara/
├── laravel/                    # Laravel application
│   ├── app/
│   │   ├── Http/Controllers/
│   │       └── PageController.php
│   ├── config/
│   │   └── app.php
│   ├── resources/
│   │   ├── lang/              # Language files
│   │   │   ├── en/
│   │   │   └── id/
│   │   └── views/
│   │       └── index.blade.php
│   └── routes/
│       └── web.php
├── public/                     # Public assets
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── main.js
│   └── images/                 # Image assets
│       ├── menu/
│       └── gallery/
└── README.md
```

## Key Features Explained

### Language Switching
- Automatic language detection based on browser settings
- Manual language switching via dropdown
- Session-based language persistence

### Dark Mode
- System preference detection
- Manual toggle with localStorage persistence
- Smooth transitions between themes

### Contact Form
- Client-side validation
- AJAX submission
- Success/error feedback
- CSRF protection

### Responsive Design
- Mobile-first approach
- Flexible grid system
- Optimized touch targets

### SEO Optimization
- Meta tags for social sharing
- Structured data markup
- Semantic HTML
- Fast loading times

## Customization

### Colors
Edit CSS variables in `public/css/style.css`:
```css
:root {
    --primary-color: #D4A574;
    --secondary-color: #2C1810;
    --accent-color: #E8C547;
}
```

### Content
Update language files in `laravel/resources/lang/`:
- `en/messages.php` - English translations
- `id/messages.php` - Indonesian translations

### Images
Replace placeholder images in `public/images/`:
- `logo.png` - Restaurant logo
- `menu/` - Food item images
- `gallery/` - Restaurant/gallery photos

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

© 2026 Dapur Nusantara. All rights reserved.

## Contact

For questions or support:
- Email: info@dapurnusantara.com
- WhatsApp: +62 812-3456-7890