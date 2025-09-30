# Digital Maintenance Reporting 
Web application for reporting maintenance problems, made with Laravel and MongoDB.
 
## Prerequisites
To use this application you must install Xampp, I used Xampp for this project and the configuration are based on Xampp and Windows OS. For MongoDB I used cloud MongoDB Atlas but you can also install it locally(for that your on your own).
1. Install Xampp from [here](https://www.apachefriends.org/download.html)
2. Instal Composer from [here](https://getcomposer.org/doc/00-intro.md)
3. For using MongoDB with Laravel you need to install driver for MongoDB in PHP (FOR Windows OS) download the package from this [site](https://github.com/mongodb/mongo-php-driver/releases).<br>
  i. You have to download the same version as PHP, for this project we are using 8.2 so the latest package with the same vresion is `php_mongodb-2.1.1-8.2-ts-vs16-x86_64.zip`.<br>
  ii. And make sure the architecture is the same as your systems, 16 or 64, the one given above is for 64.
4. Then after extracting the zip folder, you have to copy one file named `php_mongodb-2.1.1-8.2-nts-vs16-x86_64.dll`, there may be two so you copy the the file with file type `Application extention`.
5. That file will be pasted in the php/ext folder, if yo uinstalled Xampp then the path would be `C:\xampp\php\ext`, there will be many dll files here and we will add a new one.
6. Then rename the file as `php_mongodb.dll`.
7. You then have to open the `C:\xampp\php\php.ini` file here you have to add to the extensions the following line:
```
extension=php_mongodb.dll
```
Tip: Search for extensions and add below.<br>
8. Then if you want to use MongoDB Atlas like me then make an account [here](https://account.mongodb.com/account/login).

9. Follow their steps to make a free cluster (name it whatever you want just make sure the name matches in the project .env) and save the `connection string` we need that.

Now you can clone the project.

## Setup Project
1. Clone the repo:
```
git clone git@github.com:Sangay-Lakshay/digital_maintenance_reporting.git
```
2. Do the initial install
```
npm i
```
3. Install the mongodb package using composer
```
composer require laravel/installer
```
If this doesnot work then you may have installed the wrong driver from step 3 in Prerequisites, go back and do 3-7 again with the correct file.

4. Then in the project root you will find a file named `.env` if its not there create a new one then delete all the database env and paste the following:
```
MONGODB_URI="connection_string_paste_here"
MONGODB_DATABASE="name_of_your_cluster"
```

5. Then run the following commands, if it throws an error then the connection string may be wrong.
```
// run migrations
php artisan migrate
// run seeders
php artisan db:seed
```
If this is successfully run, test user will be created which you can refer in `database\seeders\UsersTableSeeder.php` file, all the passwords are `password`. You can login with these users.

6. Run the following for the file link:
```
php artisan storage:link
```

7. After all these are done, you can start the servers for backend and frontend.<br>
For backend:
```
php artisan serve
```
For frontend:
```
npm run dev
```
The frontend will be accessable from this url most likely, `http://localhost:8000/login`, the port may be different.