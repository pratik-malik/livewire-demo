# Livewire Demo Setup

Follow these steps to set up the project:

1. **Install PHP dependencies**
   ```
   composer install
   ```

2. **Install Node.js dependencies**
   ```
   npm install
   ```

3. **Run database migrations**
   ```
   php artisan migrate
   ```

4. **Run database seeders**
   ```
   php artisan db:seed
   ```

5. **Create build**
   ```
   npm run build
   ```

6. **Serve the project**
   ```
   php artisan serve
   ```

7. **Enable Broadcasting (For chat)**

    ```
    php artisan install:broadcasting
    ```


## Admin User Credentials

- **Email:** admin@mail.com  
- **Password:** Admin@123

Your application should now be ready to use!

---

# Make the chat working

This chat is a simple yet robust chat package built with the TALL Stack, making it easy to integrate into your Laravel app with just a few commands.


- Step 1: Start your Reverb server:

    ```
    php artisan reverb:start
    ```

- Step 2: Start Your Queue Worker

    ```
    php artisan queue:work --queue=messages,default
    ```

---

# Bonus Tip - Development Server

To start your development server, run:

```
composer run dev
```

If you're not running the latest Laravel version, you can run: ```php artisan serve``` && ```npm run dev``` seperately
