# ZeroFoodWaste Navigation Bar Guide

## 📱 Navigation Bar Overview

The navigation bar is **context-aware** and changes based on your authentication status and user role.

---

## 🔄 Navbar Flow & Authentication

### 1️⃣ **BEFORE LOGIN** - Guest User
When a user is **NOT logged in**, the navbar displays:

```
┌─────────────────────────────────────────────────────────────┐
│  🌱 ZeroFoodWaste                      How it Works | Features│
│                                        Login | Register       │
└─────────────────────────────────────────────────────────────┘
```

**Available Options:**
- 🏠 How it Works - Link to features section
- ⭐ Features - Application features  
- 🔐 Login - Access login page (protected by `guest` middleware)
- 📝 Register - Access registration page (protected by `guest` middleware)

**Routes Protected by `guest` Middleware:**
- `/register` - Only accessible if NOT logged in
- `/login` - Only accessible if NOT logged in

---

### 2️⃣ **AFTER SUCCESSFUL REGISTRATION & LOGIN**

Once a user registers and logs in, the navbar changes based on their **user_type**:

#### **Option A: Restaurant User**
```
┌─────────────────────────────────────────────────────────────┐
│  🌱 ZeroFoodWaste    Restaurant Portal                       │
│                      Dashboard | Food Portal | 👤 Name ▼    │
└─────────────────────────────────────────────────────────────┘
```

**Available Options:**
- 📊 Dashboard - Restaurant dashboard
- 🍽️ Food Portal - Upload surplus food
- 👤 **[User Dropdown Menu]**
  - ⚙️ Profile Settings
  - 🚪 Logout

**Routes Protected by `auth` Middleware:**
- `/restaurant-dashboard`
- `/restaurant-food-portal`
- All restaurant-related POST routes

---

#### **Option B: Organization User**
```
┌─────────────────────────────────────────────────────────────┐
│  🌱 ZeroFoodWaste    Organization Portal                    │
│                      Dashboard | Browse Food | My Requests   │
│                      🏢 Organization Name ▼                   │
└─────────────────────────────────────────────────────────────┘
```

**Available Options:**
- 📊 Dashboard - Organization dashboard
- 🔍 Browse Food - View available surplus food
- 📋 My Requests - Manage food requests
- 🏢 **[Organization Dropdown Menu]**
  - ⚙️ Organization Settings
  - 📈 Statistics
  - 🚪 Logout

**Routes Protected by `auth` Middleware:**
- `/organization-dashboard`
- `/organization-surplus`
- `/organization-requests`
- `/organization-profile`
- All organization-related routes

---

#### **Option C: Admin User**
```
┌─────────────────────────────────────────────────────────────┐
│  🌱 ZeroFoodWaste    Admin Portal                            │
│                      Restaurants | 🛡️ Admin Name ▼           │
└─────────────────────────────────────────────────────────────┘
```

**Available Options:**
- 🏢 Restaurants - Manage restaurant approvals
- 🛡️ **[Admin Dropdown Menu]**
  - ⚙️ Settings
  - 🚪 Logout

**Routes Protected by `auth` Middleware:**
- `/admin/restaurants`
- All admin routes

---

## 🔐 Authentication & Middleware

### Guest Middleware (For Public Routes)
```php
// Users MUST NOT be logged in to access
Route::middleware('guest')->group(function () {
    Route::view('/register', 'register')->name('register');
    Route::view('/login', 'login')->name('login');
});
```

**Behavior:** If a logged-in user tries to access `/register` or `/login`, they will be redirected to home.

### Auth Middleware (For Protected Routes)
```php
// Users MUST be logged in to access
Route::middleware('auth')->group(function () {
    Route::get('/restaurant-dashboard', ...)->name('restaurant.dashboard');
    Route::get('/organization-dashboard', ...)->name('organization.dashboard');
    // ... other protected routes
});
```

**Behavior:** If a guest user tries to access protected routes, they will be redirected to login.

---

## 🚪 Logout Flow

**Logout Route:**
```php
POST /logout
```

**What Happens:**
1. ✅ User authentication is destroyed
2. ✅ Session is invalidated
3. ✅ Session token is regenerated (CSRF protection)
4. ✅ User is redirected to home page with success message

**Example in Navbar:**
```blade
<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit" class="dropdown-item">
        🚪 Logout
    </button>
</form>
```

---

## 📊 User Type Detection

The navbar determines what to show based on `auth()->user()->user_type`:

| user_type | Portal | Dashboard Routes |
|-----------|--------|------------------|
| `restaurant` | Restaurant Portal | `/restaurant-dashboard`, `/restaurant-food-portal` |
| `organization` | Organization Portal | `/organization-dashboard`, `/organization-surplus`, etc. |
| `admin` | Admin Portal | `/admin/restaurants` |

---

## 🎨 Navbar Styling

The navbar includes:
- **Responsive Design** - Mobile hamburger menu
- **Dropdown Menus** - For user account options
- **Hover Effects** - Smooth transitions on links
- **Portal Badges** - Indicates current portal type
- **Dark Theme** - Consistent with app design
- **Orchid Color Scheme** - #d4a5ff accent color

---

## ✨ Key Features

✅ **Automatic Context Switching** - Shows different links based on authentication status  
✅ **Role-Based Navigation** - Different dashboards for restaurants, organizations, and admins  
✅ **Protected Routes** - Guest middleware prevents logged-in users from registering again  
✅ **Secure Logout** - CSRF-protected logout with session regeneration  
✅ **Mobile Responsive** - Hamburger menu for small screens  
✅ **User Dropdowns** - Quick access to settings and logout  

---

## 🔍 Testing the Navbar

### Test 1: Guest User
1. Open app in incognito window (no auth)
2. Navbar should show: `How it Works | Features | Login | Register`
3. Click Login/Register - should redirect to those pages
4. ✅ **Expected:** Guest middleware working

### Test 2: After Registration
1. Register as a Restaurant user
2. Navbar should change to show Restaurant Portal options
3. Logout button should appear in dropdown
4. ✅ **Expected:** Auth status detected, restaurant routes visible

### Test 3: Logout Flow
1. Click user dropdown menu
2. Click "Logout" button
3. Session should be destroyed
4. Should redirect to home with success message
5. Navbar should return to guest mode
6. ✅ **Expected:** Logout working correctly

---

## 📝 Database Fields Related to Navbar

The `users` table includes:
- `user_type` (enum: 'restaurant', 'organization', 'admin') - Determines navbar content
- `name` - Displayed in user dropdown
- `email` - User email
- Other role-specific fields (restaurant_name, organization_name, etc.)

---

## 🎯 Summary

| Scenario | Navbar Shows | Routes Accessible |
|----------|--------------|-------------------|
| Before Registration | Login/Register/Info | `/`, `/register`, `/login` |
| After Registration (Restaurant) | Dashboard, Food Portal, Logout | Restaurant routes + `/` |
| After Registration (Organization) | Dashboard, Browse Food, Logout | Organization routes + `/` |
| After Registration (Admin) | Restaurants, Logout | Admin routes + `/` |
| After Logout | Login/Register/Info | `/`, `/register`, `/login` |

---

**Last Updated:** 2026-08-16  
**Version:** 1.0
