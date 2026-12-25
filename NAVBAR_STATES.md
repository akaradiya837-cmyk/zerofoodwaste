# 🎭 Navbar State Diagrams & Examples

## Visual Navbar States

### STATE 1: Guest/Public Navbar (No Login)
```
┌────────────────────────────────────────────────────────────────────┐
│ 🌱 ZeroFoodWaste                                                    │
│                                                                     │
│ Home  [Navigation Menu]     How it Works | Features                │
│                            [Login] [Register]                      │
└────────────────────────────────────────────────────────────────────┘

Colors:
- Brand: #c9a8e8 (Light Purple)
- Links: #a996c9 (Medium Purple)  
- Buttons: #d4a5ff (Orchid - on hover)
```

**Routes Accessible:**
- ✅ GET  /
- ✅ GET  /register
- ✅ GET  /login
- ❌ GET  /restaurant-dashboard (redirects to /login)
- ❌ GET  /organization-dashboard (redirects to /login)

---

### STATE 2: Restaurant Navbar (After Login as Restaurant)
```
┌────────────────────────────────────────────────────────────────────┐
│ 🌱 ZeroFoodWaste  ┌─────────────────────────────────────────────┐ │
│                   │ Restaurant Portal                          │ │
│ [Hamburger]       └─────────────────────────────────────────────┘ │
│                                                                     │
│ Navigation Menu:                                                    │
│   • 📊 Dashboard                                                    │
│   • 🍽️ Food Portal                                                 │
│   • 👤 John Doe ▼ (Dropdown)                                       │
│       ├─ ⚙️ Profile Settings                                       │
│       ├─ ─────────────────────                                     │
│       └─ 🚪 Logout                                                 │
└────────────────────────────────────────────────────────────────────┘

Background:
- Navbar: rgba(14, 10, 23, 0.85) with blur effect
- Border: #3d2557 (Dark Purple)
- Backdrop Filter: blur(12px)
```

**Routes Accessible:**
- ✅ GET  /
- ✅ GET  /restaurant-dashboard
- ✅ GET  /restaurant-food-portal
- ✅ POST /restaurant-dashboard/verify
- ✅ POST /restaurant-dashboard/surplus
- ✅ POST /logout
- ❌ GET  /register (redirects to /)
- ❌ GET  /login (redirects to /)
- ❌ GET  /organization-dashboard (no access)
- ❌ GET  /admin/restaurants (no access)

---

### STATE 3: Organization Navbar (After Login as Organization)
```
┌────────────────────────────────────────────────────────────────────┐
│ 🌱 ZeroFoodWaste  ┌─────────────────────────────────────────────┐ │
│                   │ Organization Portal                        │ │
│ [Hamburger]       └─────────────────────────────────────────────┘ │
│                                                                     │
│ Navigation Menu:                                                    │
│   • 📊 Dashboard                                                    │
│   • 🔍 Browse Food                                                  │
│   • 📋 My Requests                                                  │
│   • 🏢 Green Hearts NGO ▼ (Dropdown)                               │
│       ├─ ⚙️ Organization Settings                                  │
│       ├─ 📈 Statistics                                              │
│       ├─ ─────────────────────                                     │
│       └─ 🚪 Logout                                                 │
└────────────────────────────────────────────────────────────────────┘
```

**Routes Accessible:**
- ✅ GET  /
- ✅ GET  /organization-dashboard
- ✅ GET  /organization-surplus
- ✅ GET  /organization-requests
- ✅ GET  /organization-profile
- ✅ POST /organization-profile/update
- ✅ GET  /organization-statistics
- ✅ POST /logout
- ❌ GET  /register (redirects to /)
- ❌ GET  /login (redirects to /)
- ❌ GET  /restaurant-dashboard (no access)
- ❌ GET  /admin/restaurants (no access)

---

### STATE 4: Admin Navbar (After Login as Admin)
```
┌────────────────────────────────────────────────────────────────────┐
│ 🌱 ZeroFoodWaste  ┌─────────────────────────────────────────────┐ │
│                   │ Admin Portal                               │ │
│ [Hamburger]       └─────────────────────────────────────────────┘ │
│                                                                     │
│ Navigation Menu:                                                    │
│   • 🏢 Restaurants                                                  │
│   • 🛡️ Admin User ▼ (Dropdown)                                     │
│       ├─ ⚙️ Settings                                                │
│       ├─ ─────────────────────                                     │
│       └─ 🚪 Logout                                                 │
└────────────────────────────────────────────────────────────────────┘
```

**Routes Accessible:**
- ✅ GET  /
- ✅ GET  /admin/restaurants
- ✅ POST /admin/restaurants/{user}/approve
- ✅ POST /admin/restaurants/{user}/reject
- ✅ POST /logout
- ❌ GET  /register (redirects to /)
- ❌ GET  /login (redirects to /)
- ❌ GET  /restaurant-dashboard (no access)
- ❌ GET  /organization-dashboard (no access)

---

## 📱 Mobile View

### Desktop → Mobile Breakpoint (< 992px)
```
┌─────────────────────────────────┐
│ 🌱 ZeroFoodWaste  [☰]           │
└─────────────────────────────────┘
   ↓ (Click hamburger to expand)
┌─────────────────────────────────┐
│ Dashboard                        │
│ Food Portal                      │
│ 👤 John Doe                      │
│   ⚙️ Profile Settings           │
│   ──────────────────────         │
│   🚪 Logout                     │
└─────────────────────────────────┘
```

All navigation options stack vertically in mobile view.

---

## 🔄 State Transitions

### Transition 1: Guest → Restaurant User
```
┌──────────────────┐
│  Visits App      │
│  (Guest Mode)    │
│  Login|Register  │
└────────┬─────────┘
         │ Clicks "Register"
         ↓
┌──────────────────┐
│ Registration     │
│ Form Displayed   │
│ (user_type set)  │
└────────┬─────────┘
         │ Submits Form
         ↓
┌──────────────────┐
│ Session Created  │
│ auth()->check()  │
│ = true           │
│ user_type =      │
│ 'restaurant'     │
└────────┬─────────┘
         │ Redirect to /restaurant-dashboard
         ↓
┌──────────────────┐
│ Navbar Updates   │
│ Shows:           │
│ Dashboard|Portal │
└──────────────────┘
```

---

### Transition 2: Any User → Logged Out
```
┌──────────────────┐
│ Restaurant/Org/  │
│ Admin User       │
│ Logged In        │
└────────┬─────────┘
         │ Clicks "Logout" in dropdown
         ↓
┌──────────────────┐
│ POST /logout     │
│ Receives Form    │
└────────┬─────────┘
         │ form submitted with @csrf token
         ↓
┌──────────────────┐
│ Logout Handler   │
│ - Destroy auth   │
│ - Invalidate     │
│   session        │
│ - Regenerate     │
│   token          │
└────────┬─────────┘
         │ Redirect to /
         ↓
┌──────────────────┐
│ Home Page        │
│ Navbar Reverts   │
│ to Guest Mode    │
└──────────────────┘
```

---

### Transition 3: Logged-in User Tries to Register
```
┌──────────────────┐
│ User is logged   │
│ in as Restaurant │
│ auth()->check()  │
│ = true           │
└────────┬─────────┘
         │ Manually visits /register
         ↓
┌──────────────────┐
│ 'guest'          │
│ Middleware       │
│ Checks Auth      │
└────────┬─────────┘
         │ auth()->check() = true (blocked)
         ↓
┌──────────────────┐
│ Middleware       │
│ Redirects to /   │
│ (Home Page)      │
└────────┬─────────┘
         │ User sees home page
         ↓
┌──────────────────┐
│ Navbar shows:    │
│ Dashboard|Portal │
│ (restaurant)     │
└──────────────────┘
```

---

### Transition 4: Guest Tries to Access Protected Route
```
┌──────────────────┐
│ User NOT logged  │
│ in (Guest)       │
│ auth()->check()  │
│ = false          │
└────────┬─────────┘
         │ Tries to visit /restaurant-dashboard
         ↓
┌──────────────────┐
│ 'auth'           │
│ Middleware       │
│ Checks Auth      │
└────────┬─────────┘
         │ auth()->check() = false (blocked)
         ↓
┌──────────────────┐
│ Middleware       │
│ Redirects to     │
│ /login           │
└────────┬─────────┘
         │ User sees login page
         ↓
┌──────────────────┐
│ Navbar shows:    │
│ Login|Register   │
│ (guest mode)     │
└──────────────────┘
```

---

## 🎯 Decision Tree: What Navbar to Show

```
START: User visits app
  │
  ├─ Is user authenticated?
  │  auth()->check()
  │
  ├─ YES
  │   │
  │   ├─ Check user_type field
  │   │  auth()->user()->user_type
  │   │
  │   ├─ 'restaurant'
  │   │   └─ Show: Dashboard | Food Portal | [User Dropdown]
  │   │
  │   ├─ 'organization'
  │   │   └─ Show: Dashboard | Browse Food | Requests | [Org Dropdown]
  │   │
  │   └─ 'admin'
  │       └─ Show: Restaurants | [Admin Dropdown]
  │
  └─ NO
      └─ Show: How it Works | Features | Login | Register
```

---

## 💾 Database Query for Navbar

The navbar uses this user data:

```sql
SELECT 
    id,
    name,              /* Used in dropdown display */
    user_type,         /* Determines navbar layout */
    restaurant_name,   /* For restaurant display */
    organization_name  /* For organization display */
FROM users
WHERE id = /* current auth user */
```

Example result:
```
id  | name      | user_type      | restaurant_name | organization_name
----|-----------|----------------|-----------------|-------------------
1   | John Doe  | restaurant     | Pizza Palace    | NULL
2   | Jane Smith| organization   | NULL            | Green Hearts NGO
3   | Admin     | admin          | NULL            | NULL
```

---

## 🎨 CSS Classes Used

### Navbar Classes
```css
.navbar                     /* Main navbar container */
.navbar-brand              /* Logo and brand */
.nav-link                  /* Navigation links */
.btn-orchid               /* Primary button style */
.btn-outline-orchid       /* Secondary button style */
.text-orchid              /* Orchid colored text */
.text-orchid-light        /* Light orchid text */
.register-card-icon       /* Icon styling */
.dropdown-menu-dark       /* Dark dropdown styling */
```

### Colors in Use
```scss
$orchid: #d4a5ff;          /* Primary accent */
$orchid-light: #a996c9;    /* Secondary accent */
$dark-bg: rgba(14, 10, 23, 0.85);  /* Navbar background */
$border: #3d2557;          /* Border color */
```

---

## ✅ Navbar Feature Checklist

- [x] Responsive design (mobile + desktop)
- [x] Conditional rendering based on auth status
- [x] Role-based navigation (restaurant/organization/admin)
- [x] Dropdown menus for user options
- [x] Portal badges showing current portal
- [x] Secure logout functionality
- [x] CSRF protection on logout form
- [x] Smooth transitions and hover effects
- [x] Mobile hamburger menu
- [x] Accessible links (aria labels)
- [x] Proper styling consistency
- [x] Performance optimized
- [x] No hardcoded route links (uses route() helpers)

---

**Last Updated:** 2026-08-16  
**Version:** 1.0  
**Status:** ✅ Complete
