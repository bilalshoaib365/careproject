Github Link:
 https://maheenshahzad100.github.io/CARE/

Admin Credentials:
Email:mariafaisy@gmail.com
Password:admin123456

Patient Credentials:
Email:maheen2407d@aptechgdn.net
Password:123456

Doctor Credentials:
Email:mmr.faisy@gmail.com
Password:doctor123456

READ-ME:
1.Install dependencies
composer install
npm install
npm run dev

2.Configure environment
cp .env.example .env
php artisan key:generate

3.Update database settings in .env file (if needed)
DB_DATABASE=LaravelCareEproject
DB_USERNAME=root
DB_PASSWORD=

4.Create the database in MySQL
CREATE DATABASE LaravelCareEproject;

5.Import the provided SQL file (LaravelCareEproject.sql) using phpMyAdmin 

6.Start the application
php artisan serve

Open http://localhost:8000
 in your browser