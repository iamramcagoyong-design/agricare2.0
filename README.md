# AgriCare (HTML, CSS, JavaScript, PHP)
Crop disease catalog + farmer reports + specialist verification. Data is stored in JSON files (data/).

## Run (PHP 8+; enable extensions fileinfo and openssl)
XAMPP: copy this folder to C:\xampp\htdocs\agricare, start Apache, open http://localhost/agricare/setup.php
or PHP only: php -S localhost:8000 router.php  then open http://localhost:8000/setup.php
setup.php creates the first Extension Specialist. Delete setup.php afterwards. Farmers sign up on the login page.

## Roles
Guest: browse the catalog. Farmer: submit reports, track status. Specialist: review reports, manage the catalog.

## MVC
app/models (DiseaseModel, ReportModel, UserModel) · app/controllers · app/views · app/core (helpers, auth/CSRF, storage, upload)
Root files and api/*.php only call a controller.

## Your 45 diseases
Paste your old diseases.json into data/diseases.json. Missing fields (crop group, severity, scientific name, climate, vector) get defaults; edit them in Manage Catalog.
If photo upload fails, raise upload_max_filesize and post_max_size in php.ini (photos are limited to 2 MB by default).
