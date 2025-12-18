# aMuleFresh

A modern, refreshed web interface template for aMule with a sleek dark theme and improved user experience.

![aMuleFresh](transfer.png)

## Overview

aMuleFresh is a complete modernization of the aMule web interface, transforming it from an outdated Bootstrap 3.1.1 design to a modern, responsive Bootstrap 5.3.2 interface with a beautiful dark theme and enhanced functionality.

## Features

### 🎨 Modern Design
- **Bootstrap 5.3.2**: Upgraded from Bootstrap 3.1.1 for better responsiveness and modern components
- **Dark Theme**: Custom dark color scheme with CSS variables for easy customization
- **Bootstrap Icons**: Replaced deprecated Glyphicons with modern Bootstrap Icons
- **HTML5**: Updated DOCTYPE and semantic structure throughout

### ⚡ Enhanced Functionality
- **Dynamic Updates**: Real-time table updates using JavaScript and Fetch API (no page reloads)
- **Progressive Refresh**: Smart refresh intervals for search results (5s → 10s → 20s → 40s → 60s → 120s)
- **Row Selection**: Modern click-to-select interface with visual feedback (green left border)
- **Keyboard Support**: Enter key support for search queries
- **Improved UX**: Hover effects, smooth transitions, and better visual feedback

### 🎯 Key Improvements

#### Transfer Page (Downloads & Uploads)
- Fixed 10-second refresh interval for download and upload tables
- Hidden checkboxes with modern row selection
- Visual selection indicators (green border)
- Dynamic table updates via `dload_api.php`

![Transfer Interface](transfer.png)

#### Search Page
- Real-time search with automatic result updates
- Progressive refresh intervals
- Enter key support for quick searches
- Dynamic result loading via `search_api.php`

![Search Interface](search.png)

#### Statistics Page
- Two-column responsive layout
- Bootstrap 5 carousel for graph navigation
- Improved graph display with proper sizing

![Statistics Interface](stats.png)

### 🎨 Color Scheme

The interface uses a modern dark theme with the following color palette:

```css
--bg-primary: #1a1d29      /* Main background */
--bg-secondary: #252836    /* Panel/table background */
--bg-navbar: #1e2028       /* Navbar background */
--accent-color: #076351    /* Accent color (green) */
--text-primary: #e4e6eb    /* Primary text */
--text-secondary: #b0b3b8  /* Secondary text */
--accent-hover: #00b894   /* Hover accent */
```

## Installation

### Prerequisites
- aMule installed and running
- aMuleWeb enabled and configured
- Web server (Apache, Nginx, etc.) with PHP support

### Download

Clone or download the repository:

```bash
git clone https://github.com/dcapape/amulefresh.git
```

Or download the zip from this repository

### Installation Steps

1. **Copy the template to your home directory (recommended)**
aMuleWeb searches templates first in `~/.aMule/webserver/` (per-user).[1][2]
```bash
mkdir -p ~/.aMule/webserver
cp -r amulefresh ~/.aMule/webserver/
```
Make sure the final path is `~/.aMule/webserver/amulefresh/` (the folder name must match the template name).[2][1]

2. **Set the template in `aMule.conf`**
Edit your config file:
- Linux/macOS (typical): `~/.aMule/amule.conf`[3]

Set this under the `[Webserver]` section:
```ini
[Webserver]
Template=amulefresh
```
That `Template=` setting is what tells aMuleWeb which skin to load.[4][3]

3. **Restart `amuleweb` (or your aMule daemon/service)**
Restart the process/service/container that runs `amuleweb` so it reloads the configuration and template.[2]

4. **If the home template is not picked up, install system-wide**
If your setup ignores `~/.aMule/webserver/` (common in some packaged/service/container setups), place the template in the system templates directory that `amuleweb` also searches:[1][2]
```bash
sudo cp -r amulefresh /usr/share/amule/webserver/
```
(If you compiled aMule with `/usr/local`, the equivalent path is usually `/usr/local/share/amule/webserver/`.)[5]

5. **Access the interface**
Open `http://your-server-ip:4711` (or your configured port).[2]


### Configuration

The template works with the default aMuleWeb configuration. No additional configuration is required. However, you can customize the color scheme by editing the CSS variables in each PHP file's `<style>` section.

## File Structure

```
amulefresh/
├── amuleweb-main-dload.php    # Downloads & Uploads page
├── amuleweb-main-search.php   # Search page
├── amuleweb-main-shared.php   # Shared files page
├── amuleweb-main-servers.php  # Servers page
├── amuleweb-main-stats.php    # Statistics page
├── amuleweb-main-kad.php      # KAD page
├── amuleweb-main-log.php      # Logs page
├── amuleweb-main-prefs.php    # Preferences page
├── login.php                  # Login page
├── dload_api.php              # API for download/upload updates
├── search_api.php             # API for search updates
├── stats_tree.php             # Statistics tree iframe
├── index.html                 # Redirect page
└── README.md                  # This file
```

## Technical Details

### Modernized Components
- **Bootstrap 3 → Bootstrap 5**: Complete migration of all components
- **Glyphicons → Bootstrap Icons**: All icons updated to modern equivalents
- **HTML 4.01 → HTML5**: Updated DOCTYPE and semantic HTML
- **jQuery → Vanilla JS**: Reduced dependencies, improved performance
- **Meta Refresh → Fetch API**: Dynamic updates without page reloads

### Browser Compatibility
- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- Opera (latest)

### Dependencies
- Bootstrap 5.3.2 (CDN)
- Bootstrap Icons 1.11.1 (CDN)
- Animate.css 4.1.1 (CDN)

All dependencies are loaded from CDN, so no local installation is required.

## Screenshots

### Transfer Page
![Transfer Interface](transfer.png)

### Search Page
![Search Interface](search.png)

### Statistics Page
![Statistics Interface](stats.png)

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is licensed under the same license as aMule. Please check the LICENSE file for details.

## Acknowledgments

- Built for the aMule project
- Based on the original aMuleWeb interface
- Uses Bootstrap 5 and Bootstrap Icons

## Support

For issues, questions, or suggestions, please open an issue on the [GitHub repository](https://github.com/dcapape/amulefresh/issues).

## Changelog

### Version 1.0.0
- Complete modernization from Bootstrap 3 to Bootstrap 5
- Dark theme implementation
- Dynamic table updates for Transfer and Search pages
- Modern row selection interface
- Progressive refresh intervals for search
- Enter key support for search
- Improved responsive design
- Updated all icons to Bootstrap Icons
- Removed meta refresh in favor of JavaScript updates

---

**Enjoy your modern aMule web interface!** 🚀

