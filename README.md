# بلیند - Lavin Movie Website

A simple and beautiful movie streaming website built with PHP, CSS, and JavaScript. Features Kurdish (Sorani) language support and supports multiple video hosting platforms.

## Features

- 🎬 **Beautiful Design** - Modern UI with custom color scheme (#393E46, #169976)
- 🌐 **Multi-Platform Support** - Google Drive, YouTube, Vimeo, Dailymotion
- 📱 **Responsive Design** - Works on all devices
- 🎭 **Kurdish Language** - Full Kurdish (Sorani) interface support
- ⚡ **No Database Required** - Uses JSON file storage
- 🔧 **Easy Admin Panel** - Simple episode management
- 🎥 **24 Episodes Ready** - Pre-configured for TV series

## Installation

1. **Requirements:**
   - XAMPP/WAMP/LAMP server
   - PHP 7.0+
   - Web browser

2. **Setup:**
   ```bash
   # Clone the repository
   git clone https://github.com/blnd234/lavinmovie.git

   # Move to your web server directory
   # For XAMPP: Copy to C:\xampp\htdocs\

   # Start your web server (Apache)
   ```

3. **Access:**
   - Main site: `http://localhost/lavinmovie/`
   - Admin panel: `http://localhost/lavinmovie/admin.php`

## Usage

### Adding Episodes

1. Go to the **Admin Panel**
2. Select episode number
3. Add episode title
4. Paste video link (supports multiple platforms)
5. Click "Update Episode"

### Supported Video Platforms

- **Google Drive** - Direct file links
- **YouTube** - Regular or unlisted videos
- **Vimeo** - Public or private videos
- **Dailymotion** - Public videos
- **Direct MP4** - Direct video file URLs

### Best Practices

- **For Best Streaming:** Upload to YouTube as "Unlisted"
- **Google Drive:** Works but has limitations for large files (>100MB)
- **File Organization:** Use consistent naming for episodes

## File Structure

```
lavinmovie/
├── index.php              # Main website page
├── admin.php              # Admin panel for managing episodes
├── movie_data.php         # Data management and video link processing
├── style.css              # Styling with Kurdish font support
├── script.js              # JavaScript functionality
├── youtube_guide.php      # YouTube upload instructions
├── quick_add_episode.php  # Quick episode addition tool
├── data.json              # Episode data storage (auto-generated)
└── README.md              # This file
```

## Customization

### Changing Colors
Edit `style.css` and update the color variables:
- Primary: `#393E46` (Dark Gray)
- Accent: `#169976` (Green)

### Adding More Episodes
Modify `movie_data.php` to increase episode count from 24 to your desired number.

### Language Support
The website includes Kurdish (Sorani) text. To change language, edit the text in:
- `index.php` (main interface)
- `admin.php` (admin interface)
- `script.js` (JavaScript messages)

## Features

### Video Player
- **Smart Detection** - Automatically detects video platform
- **Error Handling** - Graceful fallbacks for streaming issues
- **Keyboard Shortcuts** - Arrow keys for navigation, Escape to close
- **Mobile Optimized** - Touch-friendly controls

### Admin Panel
- **Easy Episode Management** - Simple form interface
- **Status Tracking** - Shows which episodes have links
- **Platform Flexibility** - Supports multiple video hosts
- **Upload Instructions** - Built-in YouTube guide

## Troubleshooting

### Google Drive Issues
- **403 Errors:** Ensure file sharing is set to "Anyone with the link"
- **Large Files:** Files >100MB may not stream directly
- **Virus Warnings:** Use YouTube for better compatibility

### Performance
- **Slow Loading:** Consider using YouTube for faster streaming
- **Mobile Issues:** Ensure video links are mobile-compatible

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is open source and available under the [MIT License](LICENSE).

## Credits

- **Design:** Custom CSS with modern gradients and animations
- **Icons:** Font Awesome
- **Fonts:** Noto Kufi Arabic for Kurdish language support
- **Video Handling:** Multi-platform video embedding

---

**Built with ❤️ for the Kurdish community**

For support or questions, please open an issue on GitHub.