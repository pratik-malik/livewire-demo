# 🚀 Livewire Demo Project  

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?logo=laravel&logoColor=white)  
![Livewire](https://img.shields.io/badge/Livewire-3.x-4E56A6?logo=livewire&logoColor=white)  
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3.x-38B2AC?logo=tailwind-css&logoColor=white)  
![PHP](https://img.shields.io/badge/PHP-^8.1-777BB4?logo=php&logoColor=white)  
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?logo=mysql&logoColor=white)  
![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)  


A demo application built with the **TALL Stack (Tailwind, Alpine.js, Laravel, Livewire)**.  
This project demonstrates:  

✅ A full **Admin Panel**  
✅ A small **E-Commerce Module** (Products, Cart, Checkout flow)  

<img width="1899" height="1079" alt="image" src="https://github.com/user-attachments/assets/b806a42c-9c95-4322-ba2d-780d6bb5d176" />


Perfect for exploring how Laravel + Livewire can power modern web apps with minimal effort.  

---

## ⚡ Features  

- **Admin Panel**  
  - Manage Products  
  - Manage Users  
  - Manage Orders  

- **E-Commerce**  
  - Product listing & detail page  
  - Add to cart & checkout  
  - Basic order flow  

---

## 🛠️ Setup Instructions  

Follow these steps to get the project running locally:  

1. **Install PHP dependencies**  
   ```bash
   composer install

2. **Install Node dependencies**
   ```
   npm install
   ```
3. **Copy the .env file**
    ```
    cp .env.example .env
    ```
    Don’t forget to update your DB credentials and other environment settings inside .env.

4. **Run database migrations**
   ```
   php artisan migrate
   ```

5. **Run database seeders**
   ```
   php artisan db:seed
   ```

6. **Create build**
   ```
   npm run build
   ```

7. **Serve the project**
   ```
   php artisan serve
   ```

8. **Install product images**
    Unzip the photos.zip file int your storage folder inside `\storage\app\public` folder, and run following command
    ```
    php artisan storage:link
    ```

## Admin User Credentials

- **Email:** admin@mail.com  
- **Password:** Admin@123

Your application should now be ready to use!

---
# Contributing

Pull requests are welcome. For major changes, please open an issue first to discuss what you’d like to change..
