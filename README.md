# Ayush Vishwakarma - Portfolio Website

A modern, responsive portfolio website that automatically fetches and displays information from GitHub and LinkedIn profiles. Built with PHP, HTML, CSS, and JavaScript.

## 🚀 Features

- **Dynamic Data Fetching**: Automatically pulls repositories, stats, and profile information from GitHub API
- **Responsive Design**: Mobile-first approach with beautiful animations and transitions
- **Modern UI/UX**: Clean, professional design with smooth scrolling and interactive elements
- **Fast Performance**: Optimized with caching, compression, and lazy loading
- **SEO Optimized**: Proper meta tags, structured data, and semantic HTML
- **Contact Form**: Functional contact form with validation
- **Admin Panel**: Simple admin interface for managing portfolio content
- **Security**: Implements security headers and input validation

## 📁 Project Structure

```
ayush-portfolio/
├── index.php                 # Main portfolio page
├── config/
│   ├── config.php           # Main configuration file
│   └── database.php         # Database configuration (optional)
├── api/
│   ├── github.php           # GitHub API handler
│   ├── linkedin.php         # LinkedIn data handler
│   └── data.php             # General data API
├── includes/
│   ├── header.php           # Header template
│   ├── footer.php           # Footer template
│   └── functions.php        # Helper functions
├── assets/
│   ├── css/
│   │   └── style.css        # Main stylesheet
│   ├── js/
│   │   └── main.js          # JavaScript functionality
│   └── images/              # Image assets
├── cache/                   # Cached API responses
├── data/
│   └── portfolio.json       # Portfolio data storage
├── admin/                   # Admin panel (optional)
├── .htaccess               # Apache configuration
├── composer.json           # PHP dependencies
└── README.md               # Project documentation
```

## 🛠️ Installation

### Prerequisites

- PHP 7.4 or higher
- Apache/Nginx web server
- Git (for version control)
- Composer (for PHP dependencies)

### Step-by-Step Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/ayush2462/portfolio.git
   cd portfolio
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Configure the application**
   - Open `config/config.php`
   - Update your GitHub username, LinkedIn profile ID, and other personal information
   - Set your email and contact details

4. **Set up web server**
   - For Apache: Ensure `.htaccess` is enabled
   - For Nginx: Configure URL rewriting rules
   - Point document root to the project directory

5. **Set permissions**
   ```bash
   chmod 755 cache/
   chmod 755 data/
   chmod 644 config/config.php
   ```

6. **Test the installation**
   - Visit your domain/localhost
   - Check that GitHub data is loading properly
   - Test the contact form functionality

## ⚙️ Configuration

### Personal Information

Edit `config/config.php` to update your personal details:

```php
$personal_info = [
    'name' => 'Your Name',
    'title' => 'Your Title',
    'bio' => 'Your Bio',
    'location' => 'Your Location',
    'education' => 'Your Education',
    // ... more fields
];
```

### GitHub Integration

Update the GitHub configuration:

```php
define('GITHUB_USERNAME', 'your-github-username');
```

### LinkedIn Integration

Set your LinkedIn profile ID:

```php
define('LINKEDIN_PROFILE_ID', 'your-linkedin-profile-id');
```

### Cache Settings

Adjust cache duration (default: 1 hour):

```php
define('CACHE_DURATION', 3600); // seconds
```

## 🎨 Customization

### Styling

The main stylesheet is located at `assets/css/style.css`. Key customization areas:

- **Colors**: Modify CSS custom properties in `:root`
- **Fonts**: Update font imports and font family variables
- **Layout**: Adjust grid layouts and spacing
- **Animations**: Modify transition and animation properties

### Content

Update portfolio content in `data/portfolio.json`:

- Projects and repositories
- Skills and technologies
- Education and experience
- Achievements and certifications

### Functionality

Extend functionality by modifying:

- `includes/functions.php`: Add new helper functions
- `api/github.php`: Customize GitHub data processing
- `assets/js/main.js`: Add new JavaScript features

## 📱 Responsive Design

The portfolio is designed mobile-first with breakpoints:

- Mobile: < 768px
- Tablet: 768px - 1024px
- Desktop: > 1024px

## 🔧 API Usage

### GitHub API

The portfolio uses GitHub's public API to fetch:

- User profile information
- Repository data and statistics
- Language statistics
- Recent activity (optional)

Rate limits: 60 requests per hour for unauthenticated requests.

### Caching System

API responses are cached to improve performance and avoid rate limits:

- Cache duration: 1 hour (configurable)
- Cache location: `cache/` directory
- Auto-refresh: Can be manually triggered

## 🚀 Deployment

### Shared Hosting

1. Upload files via FTP/cPanel File Manager
2. Ensure PHP 7.4+ is available
3. Set proper file permissions
4. Configure domain/subdomain

### VPS/Dedicated Server

1. Set up Apache/Nginx virtual host
2. Configure SSL certificate
3. Set up automatic backups
4. Monitor performance and logs

### Performance Optimization

- Enable gzip compression
- Use CDN for static assets
- Optimize images (WebP format)
- Minify CSS and JavaScript
- Implement browser caching

## 🔒 Security

Security measures implemented:

- Input validation and sanitization
- XSS protection headers
- CSRF protection for forms
- File access restrictions
- Rate limiting for API endpoints

## 📊 Analytics

Add analytics tracking:

1. Google Analytics 4
2. Facebook Pixel (optional)
3. Custom event tracking for interactions

## 🐛 Troubleshooting

### Common Issues

**GitHub data not loading:**
- Check internet connection
- Verify GitHub username in config
- Check cache permissions
- Review PHP error logs

**Styling issues:**
- Clear browser cache
- Check CSS file paths
- Verify web server configuration

**Performance issues:**
- Enable caching
- Optimize images
- Check server resources

### Debug Mode

Enable debug mode in `config/config.php`:

```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 📈 Future Enhancements

Planned features:

- [ ] Blog integration
- [ ] Project filtering and search
- [ ] Dark/light theme toggle
- [ ] Multi-language support
- [ ] Analytics dashboard
- [ ] Email newsletter signup
- [ ] Social media integration
- [ ] Progressive Web App (PWA)

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Author

**Ayush Vishwakarma**

- GitHub: [@ayush2462](https://github.com/ayush2462)
- LinkedIn: [Ayush Vishwakarma](https://www.linkedin.com/in/ayush-vishwakarma-294451226/)
- Email: ayush.vishwakarma@example.com

## 🙏 Acknowledgments

- Font Awesome for icons
- Google Fonts for typography
- GitHub API for repository data
- All open-source contributors

## 📞 Support

If you have any questions or need help with setup, please:

1. Check the troubleshooting section
2. Search existing GitHub issues
3. Create a new issue with detailed description
4. Contact via email for urgent matters

---

⭐ **Star this repository if you found it helpful!**