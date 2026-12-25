# 📖 Quick Reference Guide - Navbar & Authentication

## 🚀 Quick Start

### For Developers
1. **Check if user is logged in:**
   ```blade
   @if (auth()->check())
       User is logged in
   @else
       User is not logged in
   @endif
   ```

2. **Get current user:**
   ```blade
   {{ auth()->user()->name }}
   ```

3. **Get user type:**
   ```blade
   {{ auth()->user()->user_type }}  <!-- restaurant, organization, or admin -->
   ```

4. **Check if user is restaurant:**
   ```blade
   @if (auth()->user()?->user_type === 'restaurant')
   ```

5. **Protect a route:**
   ```php
   Route::middleware('auth')->get('/dashboard', ...);
   Route::middleware('guest')->get('/register', ...);
   ```

---

## 🎯 What Navbar Shows

| Status | Navbar Displays |
|--------|-----------------|
| **Not Logged In** | How it Works • Features • Login • Register |
| **Restaurant User** | Dashboard • Food Portal • Name ▼ |
| **Organization User** | Dashboard • Browse Food • Requests • Name ▼ |
| **Admin User** | Restaurants • Admin Name ▼ |

---

## 🔐 Route Access Rules

| Route | Guest | Restaurant | Organization | Admin | Notes |
|-------|-------|-----------|--------------|-------|-------|
| `/` | ✅ | ✅ | ✅ | ✅ | Always accessible |
| `/register` | ✅ | ❌ | ❌ | ❌ | Guest only |
| `/login` | ✅ | ❌ | ❌ | ❌ | Guest only |
| `/restaurant-dashboard` | ❌ | ✅ | ❌ | ❌ | Auth required |
| `/organization-dashboard` | ❌ | ❌ | ✅ | ❌ | Auth required |
| `/admin/restaurants` | ❌ | ❌ | ❌ | ✅ | Auth required |
| `/logout` | ❌ | ✅ | ✅ | ✅ | Auth required |

---

## 🔄 User Journey

```
1. Visit App
   ↓
2. Click Register
   ↓
3. Fill Form & Submit
   ↓
4. User Created with user_type
   ↓
5. Login Session Started
   ↓
6. Navbar Updates to Show Dashboard
   ↓
7. Access Protected Routes
   ↓
8. Click Logout
   ↓
9. Session Destroyed
   ↓
10. Back to Guest Navbar
```

---

## 📝 Logout Form

```html
<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>
```

**IMPORTANT:**
- Must use `POST` method (not GET)
- Must include `@csrf` token
- Only works if user is authenticated

---

## 🧪 Testing Checklist

- [ ] Not logged in: see Login/Register in navbar
- [ ] Click Register: can complete registration
- [ ] After registration: navbar shows role-specific links
- [ ] Click dashboard link: loads correctly
- [ ] Try to visit /register while logged in: redirected to home
- [ ] Click Logout: redirected to home, navbar shows Login/Register
- [ ] Not logged in: try to visit /restaurant-dashboard: redirected to login

---

## ⚙️ Configuration Files

### `routes/web.php`
```php
// Guest only
Route::middleware('guest')->get('/register', ...);

// Auth required
Route::middleware('auth')->get('/restaurant-dashboard', ...);

// Logout
Route::post('/logout', ...)->middleware('auth');
```

### `resources/views/nav.blade.php`
```blade
@if (!auth()->check())
    <!-- Show Login/Register -->
@elseif (auth()->user()->user_type === 'restaurant')
    <!-- Show Restaurant Links -->
@endif
```

---

## 🎨 Navbar HTML Structure

```html
<nav class="navbar navbar-expand-lg">
    <a class="navbar-brand">🌱 ZeroFoodWaste</a>
    
    <button class="navbar-toggler">☰</button>
    
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
            <!-- Conditional Links -->
            @if guest
                <li><a href="{{ route('register') }}">Register</a></li>
            @endif
        </ul>
    </div>
</nav>
```

---

## 🔐 Security Features

✅ **CSRF Protection** - @csrf in logout form  
✅ **Session Management** - Proper auth guard  
✅ **Middleware Protection** - auth/guest middleware  
✅ **Token Regeneration** - On logout  
✅ **Role-Based Access** - user_type checking  

---

## 🐛 Common Issues & Solutions

### Issue: User can register while logged in
**Solution:** Ensure `/register` has `middleware('guest')`

### Issue: Logout button doesn't appear
**Solution:** Check auth()->check() in navbar template

### Issue: Wrong navbar shows
**Solution:** Verify user_type in database (restaurant/organization/admin)

### Issue: Routes not found
**Solution:** Run `php artisan route:list`

### Issue: Dropdown not working
**Solution:** Ensure Bootstrap JS is included in layout

---

## 📚 File References

| File | Purpose |
|------|---------|
| `routes/web.php` | Route definitions with middleware |
| `resources/views/nav.blade.php` | Navbar template |
| `resources/views/layouts/app.blade.php` | Main layout |
| `app/Models/User.php` | User model |
| `database/migrations/...` | Database schema |

---

## 🎯 Key Variables

| Variable | Purpose | Example |
|----------|---------|---------|
| `auth()->user()` | Get current user | `User object` |
| `auth()->check()` | Is user logged in? | `true/false` |
| `auth()->user()->user_type` | User role | `'restaurant'` |
| `auth()->user()->name` | User name | `'John Doe'` |

---

## 🚀 Routes Summary

```
PUBLIC
  GET  /                          → Home

GUEST ONLY  
  GET  /register                  → Registration form
  GET  /login                     → Login form

AUTHENTICATED
  GET  /restaurant-dashboard      → Restaurant dashboard
  GET  /restaurant-food-portal    → Food portal
  GET  /organization-dashboard   → Organization dashboard
  GET  /organization-surplus     → Browse food
  GET  /admin/restaurants         → Admin panel
  POST /logout                    → Logout
```

---

## 💡 Tips

1. **Always use route() helper** - `route('register')` instead of hardcoding URLs
2. **Check auth() before using** - Use `auth()->user()?->field` to avoid errors
3. **Use middleware** - Let Laravel handle access control automatically
4. **CSRF tokens** - Always include `@csrf` on POST forms
5. **Session management** - Only one user session per browser

---

**Last Updated:** 2026-08-16  
**Quick Reference Version:** 1.0  
**Perfect for:** Copy-paste and quick lookup
