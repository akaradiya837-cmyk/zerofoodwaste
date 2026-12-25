## 🔐 Authentication & Navigation Flow Diagram

```
                              START (User Visits App)
                                      |
                                      ↓
                    ┌─────────────────────────────────┐
                    │   Is User Authenticated?        │
                    └─────────────────────────────────┘
                            /                \
                           /                  \
                        YES                    NO
                        /                        \
                       ↓                          ↓
        ┌──────────────────────────┐  ┌──────────────────────────┐
        │ Check user_type          │  │  Show GUEST NAVBAR       │
        │ in users.user_type       │  └──────────────────────────┘
        └──────────────────────────┘          |
                    |                         |
        ┌───────────┼───────────┐             |
        |           |           |             |
       ↓           ↓           ↓              |
   'restaurant' 'organization' 'admin'        |
       |           |           |              |
       ↓           ↓           ↓              ↓
  [Show Dshboard] [Browse] [Manage]  [Only Show]
  [Food Portal] [Requests] [Restaurants]  Login | Register
  [Settings]     [Stats]                   |
       |           |           |           ↓
       └───────────┼───────────┘    ┌─────────────┐
                   |                │ User Clicks:│
                   ↓                ├─────────────┤
        ┌──────────────────────┐    │ Login or    │
        │  Show LOGOUT Button  │    │ Register    │
        └──────────────────────┘    └─────────────┘
                   |                      |
                   ↓                      ↓
        ┌──────────────────────┐    ┌─────────────┐
        │ User Clicks Logout   │    │ Authenticate
        └──────────────────────┘    │ User & Assign
                   |                │ user_type
                   ↓                └─────────────┘
        ┌──────────────────────┐        |
        │ POST /logout         │        ↓
        │ - Destroy session    │    ┌──────────────┐
        │ - Regenerate token   │    │ user_type set
        │ - Redirect to home   │    │ (restaurant/
        └──────────────────────┘    │  organization/
                   |                │  admin)
                   ↓                └──────────────┘
        ┌──────────────────────┐        |
        │ Back to GUEST NAVBAR │        ↓
        └──────────────────────┘    [Go back to top]
```

---

## 📋 Route Protection Summary

### Public Routes (No Authentication Required)
```
GET  /                    ✅ Homepage (always accessible)
GET  /logout              ✅ Logout (only if authenticated)
```

### Guest-Only Routes (Accessible ONLY if NOT logged in)
```
GET  /register            🔒 Guest Middleware
GET  /login               🔒 Guest Middleware
```

**Effect:** If logged-in user tries to access `/register` or `/login`, they are redirected to `/`

---

### Protected Routes (Require Authentication)

#### Restaurant Routes
```
GET  /restaurant-dashboard              🔐 Auth Required
GET  /restaurant-food-portal            🔐 Auth Required
POST /restaurant-dashboard/verify       🔐 Auth Required
POST /restaurant-dashboard/surplus      🔐 Auth Required
```

#### Organization Routes
```
GET  /organization-dashboard            🔐 Auth Required
GET  /organization-surplus              🔐 Auth Required
GET  /organization-requests             🔐 Auth Required
GET  /organization-profile              🔐 Auth Required
POST /organization-profile/update       🔐 Auth Required
GET  /organization-statistics           🔐 Auth Required
```

#### Admin Routes
```
GET  /admin/restaurants                 🔐 Auth Required
POST /admin/restaurants/{user}/approve  🔐 Auth Required
POST /admin/restaurants/{user}/reject   🔐 Auth Required
```

**Effect:** If guest user tries to access these routes, they are redirected to `/login`

---

## 🎭 Navbar States & Content

### STATE 1: Guest User (Not Authenticated)
```
Condition: auth()->check() === false

Navbar Shows:
├─ Brand: 🌱 ZeroFoodWaste
├─ Nav Links:
│  ├─ 📖 How it Works (anchor link to #how-it-works)
│  ├─ ⭐ Features (anchor link to #features)
│  ├─ 🔐 Login Button (→ /login)
│  └─ 📝 Register Button (→ /register)
└─ Mobile: Hamburger menu
```

**Routes Accessible:** `/`, `/register`, `/login` only

---

### STATE 2: Restaurant User (Authenticated)
```
Condition: auth()->check() === true && user_type === 'restaurant'

Navbar Shows:
├─ Brand: 🌱 ZeroFoodWaste
├─ Portal Badge: "Restaurant Portal"
├─ Nav Links:
│  ├─ 📊 Dashboard (→ /restaurant-dashboard)
│  ├─ 🍽️ Food Portal (→ /restaurant-food-portal)
│  └─ 👤 User Dropdown:
│     ├─ ⚙️ Profile Settings
│     ├─ ─────────────── (divider)
│     └─ 🚪 Logout (POST /logout)
└─ Mobile: Hamburger menu
```

**Routes Accessible:** All restaurant routes + `/` + `/logout`

---

### STATE 3: Organization User (Authenticated)
```
Condition: auth()->check() === true && user_type === 'organization'

Navbar Shows:
├─ Brand: 🌱 ZeroFoodWaste
├─ Portal Badge: "Organization Portal"
├─ Nav Links:
│  ├─ 📊 Dashboard (→ /organization-dashboard)
│  ├─ 🔍 Browse Food (→ /organization-surplus)
│  ├─ 📋 My Requests (→ /organization-requests)
│  └─ 🏢 Organization Dropdown:
│     ├─ ⚙️ Organization Settings (→ /organization-profile)
│     ├─ 📈 Statistics (→ /organization-statistics)
│     ├─ ─────────────── (divider)
│     └─ 🚪 Logout (POST /logout)
└─ Mobile: Hamburger menu
```

**Routes Accessible:** All organization routes + `/` + `/logout`

---

### STATE 4: Admin User (Authenticated)
```
Condition: auth()->check() === true && user_type === 'admin'

Navbar Shows:
├─ Brand: 🌱 ZeroFoodWaste
├─ Portal Badge: "Admin Portal"
├─ Nav Links:
│  ├─ 🏢 Restaurants (→ /admin/restaurants)
│  └─ 🛡️ Admin Dropdown:
│     ├─ ⚙️ Settings
│     ├─ ─────────────── (divider)
│     └─ 🚪 Logout (POST /logout)
└─ Mobile: Hamburger menu
```

**Routes Accessible:** All admin routes + `/` + `/logout`

---

## 🔄 User Journey Example

### Journey 1: New User Registration
```
1. User visits app
   → Navbar shows: Login | Register

2. User clicks "Register"
   → Routes to /register (allowed by 'guest' middleware)
   
3. User completes registration as "restaurant"
   → Session created with auth()->user()->user_type = 'restaurant'
   
4. User is redirected to /restaurant-dashboard
   → Navbar changes to: Dashboard | Food Portal | Logout
   
5. User explores restaurant features
   → All restaurant routes accessible
   
6. User clicks "Logout"
   → POST /logout → session destroyed
   → Redirected to home
   → Navbar reverts to: Login | Register
```

### Journey 2: Existing User Login
```
1. User visits app
   → Navbar shows: Login | Register

2. User clicks "Login"
   → Routes to /login (allowed by 'guest' middleware)
   
3. User enters credentials and logs in
   → Session created with user_type loaded from database
   
4. User is redirected based on user_type
   → if restaurant → /restaurant-dashboard
   → if organization → /organization-dashboard
   → if admin → /admin/restaurants
   
5. Navbar automatically updates to show role-specific links
   
6. User accesses different sections
   → Protected by 'auth' middleware
```

### Journey 3: Logged-in User Tries to Register
```
1. User is already logged in
   → Session exists, auth()->check() = true

2. User manually visits /register URL
   → 'guest' middleware intercepts
   → Redirects to / (home page)
   
3. Navbar displays their portal (restaurant/organization/admin)
   → User cannot access registration page
```

---

## 🛡️ Security Features

| Feature | Implementation | Benefit |
|---------|-----------------|---------|
| **Session Management** | Laravel's auth() helper | Secure user tracking |
| **CSRF Protection** | @csrf in logout form | Prevents cross-site attacks |
| **Session Regeneration** | session()->regenerateToken() | Prevents session fixation attacks |
| **Middleware Checks** | 'auth' and 'guest' middleware | Route-level protection |
| **User Type Detection** | user_type in database | Role-based access control |
| **Secure Logout** | Session invalidation | Prevents unauthorized access |

---

## 📝 Implementation Files Modified

✅ **routes/web.php**
- Added 'guest' middleware to /register and /login
- Added 'auth' middleware to protected routes
- Created POST /logout route with session cleanup

✅ **resources/views/nav.blade.php**
- Dynamic navbar based on auth()->check()
- Role-based menu items (restaurant/organization/admin)
- Dropdown menus with logout functionality
- Mobile responsive hamburger menu

✅ **app/Models/User.php**
- Added user_type field to fillable attributes
- Updated casts for authentication timestamps

✅ **database/migrations/**
- Added user_type enum field to users table

---

## ✅ Testing Checklist

- [ ] Visit app without login → see "Login | Register" buttons
- [ ] Click Register → can access form
- [ ] Register as restaurant → redirected to dashboard
- [ ] Navbar shows "Dashboard | Food Portal | Logout"
- [ ] Click on dashboard links → all work
- [ ] Try to visit /register while logged in → redirected to home
- [ ] Click Logout → session destroyed, back to guest navbar
- [ ] Visit /organization-dashboard without login → redirected to login
- [ ] Login as organization → navbar shows organization links
- [ ] Admin user shows admin links

---

**Last Updated:** 2026-08-16  
**Version:** 1.0  
**Status:** ✅ Complete
