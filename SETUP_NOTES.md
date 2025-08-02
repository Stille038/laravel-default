# 📝 Setup Notes for Friends

## What This Project Includes

✅ **Laravel 12** - Latest PHP framework  
✅ **Tailwind CSS** - Utility-first CSS framework  
✅ **Custom CSS Variables** - Easy color/spacing customization  
✅ **Docker Setup** - One-command environment  
✅ **Hot Reload** - Instant updates during development  
✅ **Demo Page** - Examples of everything working  

## Prerequisites You Need

### Option 1: Docker (Easiest)
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) installed and running
- Git installed

### Option 2: Local Development  
- **PHP 8.3+** with extensions: `mbstring`, `xml`, `curl`, `zip`
- **Composer** (PHP package manager)
- **Node.js 18+** and npm
- Git installed

## Quick Setup (3 Minutes)

1. **Clone the project**
   ```bash
   git clone [YOUR_FRIEND_SHARES_URL]
   cd laravel-tailwind-default
   ```

2. **Copy environment file**
   ```bash
   cp .env.example .env    # Mac/Linux
   copy .env.example .env  # Windows
   ```

3. **Run the setup script**
   ```bash
   ./setup.sh     # Mac/Linux
   .\setup.bat    # Windows (or double-click)
   ```

4. **Open your browser**
   - Main site: http://localhost:8000
   - Demo page: http://localhost:8000/demo

## If Something Goes Wrong

### "Docker not found" or "Docker not running"
- Install Docker Desktop
- Make sure it's running (look for Docker icon in system tray/menu bar)
- The setup script will automatically try local development if Docker fails

### "PHP not found"
**Windows:**
- Download PHP from https://windows.php.net/download/
- Or use XAMPP: https://www.apachefriends.org/

**Mac:**
```bash
brew install php composer
```

**Ubuntu/Linux:**
```bash
sudo apt update
sudo apt install php8.3 php8.3-cli php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip composer
```

### "Node.js not found"
- Download from https://nodejs.org/ (choose LTS version)
- Or use node version manager (nvm)

### "Port 8000 already in use"
```bash
php artisan serve --port=8001
# Then visit http://localhost:8001
```

### "npm run dev fails"
```bash
# Delete node_modules and try again
rm -rf node_modules package-lock.json  # Mac/Linux
rmdir /s node_modules & del package-lock.json  # Windows

npm install
npm run dev
```

### "I don't see my changes"
- Make sure `npm run dev` is running in a separate terminal
- Hard refresh your browser: `Ctrl+F5` (Windows) or `Cmd+Shift+R` (Mac)

### "Tailwind classes not working"
- Check that `npm run dev` is running
- Verify files are in the right place (see project structure in README)
- Try `npm run build` and refresh browser

## Common File Locations

- **Edit homepage**: `resources/views/welcome.blade.php`
- **Add new pages**: Create in `resources/views/` and add route in `routes/web.php`
- **Change colors**: Edit `resources/css/variables.css`
- **Add CSS**: Edit `resources/css/app.css`

## Getting Help

1. **Check the main README.md** - Detailed documentation
2. **Look at QUICK_REFERENCE.md** - Common commands and classes
3. **Visit the demo page** - See working examples
4. **Laravel docs**: https://laravel.com/docs
5. **Tailwind docs**: https://tailwindcss.com/docs

## Still Stuck?

- Make sure Docker Desktop is running (if using Docker)
- Try running setup script again
- Check all prerequisites are installed
- Look at terminal output for specific error messages

---

**Happy coding! This setup should save you hours of configuration time! 🎉**
