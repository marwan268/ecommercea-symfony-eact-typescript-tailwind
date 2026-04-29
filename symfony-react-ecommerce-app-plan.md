# 🛒 Mini E-commerce (Symfony API + React)

---

# 🗄️ Tables & Champs

## 🟢 user
- id  
- email  
- password  
- roles (json)  
- created_at  

## 🟢 category
- id  
- name  
- created_at  

## 🟢 product
- id  
- name  
- description  
- price  
- image  
- stock  
- category_id  
- created_at  

## 🟢 order
- id  
- user_id  
- total  
- status (pending, paid, shipped)  
- created_at  

## 🟢 order_item
- id  
- order_id  
- product_id  
- quantity  
- price  

---

# 🔗 Relations

- User 1 → * Order  
- Order 1 → * OrderItem  
- OrderItem * → 1 Product  
- Product * → 1 Category  

---

# 🗺️ Plan de développement

## 🟢 Phase 1 — Setup
1. Créer projet Symfony  
2. Config DB  
3. Installer Doctrine  

## 🟢 Phase 2 — Entities
4. Créer User  
5. Créer Category  
6. Créer Product  
7. Créer Order  
8. Créer OrderItem  
9. Faire relations  

## 🔐 Phase 3 — Auth
10. JWT install  
11. Register API  
12. Login API  
13. Roles (USER / ADMIN)  
14. Sécuriser routes  

## 🧱 Phase 4 — CRUD API
15. CRUD Product  
16. CRUD Category  
17. Get products (public)  

## 🔎 Phase 5 — Features
18. Pagination  
19. Search  
20. Filter (category)  
21. Upload image  

## 🛒 Phase 6 — Orders
22. Create order  
23. Add order items  
24. Lier user  

## 🎨 Phase 7 — React
25. Setup React  
26. Login/Register UI  
27. Store JWT  
28. Protected routes  

## 🧾 Phase 8 — UI
29. Product list  
30. Product details  
31. Pagination UI  
32. Search/filter UI  

## 🛠️ Phase 9 — Admin
33. CRUD products  
34. Upload image UI  
35. Manage categories  

## 🧪 Phase 10 — Final
36. Error handling  
37. Messages  
38. Cleanup  

---

# 📁 Structure des dossiers backend

src/
├── Controller/
│ ├── Api/
│ │ ├── AuthController.php
│ │ ├── ProductController.php
│ │ ├── CategoryController.php
│ │ ├── OrderController.php
│ │ └── UserController.php
│
├── Entity/
│ ├── User.php
│ ├── Product.php
│ ├── Category.php
│ ├── Order.php
│ └── OrderItem.php
│
├── Repository/
│ ├── UserRepository.php
│ ├── ProductRepository.php
│ ├── CategoryRepository.php
│ ├── OrderRepository.php
│ └── OrderItemRepository.php
│
├── DataFixtures/
│ └── AppFixtures.php
│
├── Service/
│ ├── JwtService.php
│ ├── FileUploader.php
│ └── OrderService.php
│
├── Security/
│ ├── JwtAuthenticator.php
│ └── UserAuthenticator.php
│
├── DTO/
│ ├── Auth/
│ │ ├── LoginRequest.php
│ │ └── RegisterRequest.php
│ ├── Product/
│ │ ├── ProductRequest.php
│ │ └── ProductResponse.php
│
├── EventListener/
│ └── ExceptionListener.php
│
├── Enum/
│ └── OrderStatus.php
│
└── Kernel.php

# 📁 Structure des dossiers frontend 

src/
├── api/
│ ├── axios.ts
│ ├── authApi.ts
│ ├── productApi.ts
│ ├── categoryApi.ts
│ └── orderApi.ts
│
├── app/
│ ├── store.ts
│ └── hooks.ts
│
├── features/
│ ├── auth/
│ │ ├── LoginPage.tsx
│ │ ├── RegisterPage.tsx
│ │ ├── authSlice.ts
│ │
│ ├── product/
│ │ ├── ProductListPage.tsx
│ │ ├── ProductDetailsPage.tsx
│ │ ├── productSlice.ts
│ │
│ ├── cart/
│ │ ├── CartPage.tsx
│ │ ├── cartSlice.ts
│ │
│ ├── order/
│ │ ├── OrderPage.tsx
│ │ ├── orderSlice.ts
│ │
│ ├── admin/
│ │ ├── AdminDashboard.tsx
│ │ ├── ProductForm.tsx
│ │ ├── CategoryManager.tsx
│
├── components/
│ ├── layout/
│ │ ├── Navbar.tsx
│ │ ├── Footer.tsx
│ │
│ ├── common/
│ │ ├── Button.tsx
│ │ ├── Input.tsx
│ │ ├── Loader.tsx
│ │ ├── Pagination.tsx
│
│ ├── product/
│ │ ├── ProductCard.tsx
│ │ ├── ProductList.tsx
│
│ ├── cart/
│ │ ├── CartItem.tsx
│
├── routes/
│ ├── AppRouter.tsx
│ ├── PrivateRoute.tsx
│ └── AdminRoute.tsx
│
├── context/
│ └── AuthContext.tsx
│
├── hooks/
│ ├── useAuth.ts
│ ├── useFetch.ts
│
├── utils/
│ ├── formatPrice.ts
│ ├── constants.ts
│
├── styles/
│ └── global.css
│
├── App.tsx
├── main.tsx