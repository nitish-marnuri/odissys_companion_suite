# ODISSYS-Connect Docs

Following `README.md` explains how to setup the `Django` application

## Prerequisites

### Setup Pip Env

1. Create virtual environment: `python -m venv .venv`
2. Activate it: `source .venv/bin/activate` (Mac/Linux) or `.venv\Scripts\activate` (Windows)
3. Install dependencies: `pip install -r requirements.txt`

### MySQL Database

**Prerequisites:**
- MariaDB or MySQL installed and running on localhost
- Database administrator access (usually root user)

**Steps:**

Make sure you've got MariaDB/MySQL installed and enabled on localhost,

Then:

**Create the database:**
   ```
   # Connect to MySQL
   mysql -u root -p
   
   # Create database (replace 'your_db_name' with your preferred name)
   CREATE DATABASE your_db_name;
   
   # Exit MySQL
   exit;
   ```
Then...

1. Open the `.env` file in your project root `(/odissys_connect/.env)`
2. Update these values with your MySQL credentials

To run on localhost, e.g.,

```
DB_NAME=odissysconnect
DB_USER=root
DB_PASSWORD=password
DB_HOST=localhost
DB_PORT=3306
```


## Running Django

Navigate to the terminal and input the following commands:

```
    python manage.py makemigrations
    python manage.py migrate
    python manage.py runserver
```

If everything's worked, your server everything should be running and a similar output:


```
System check identified no issues (0 silenced).
July 08, 2025 - 01:01:54
Django version 5.2.4, using settings 'odissysconnect.settings'
Starting development server at http://127.0.0.1:8000/
Quit the server with CONTROL-C.

WARNING: This is a development server. Do not use it in a production setting. Use a production WSGI or ASGI server instead.
For more information on production servers see: https://docs.djangoproject.com/en/5.2/howto/deployment/
...
...
```

## Examples

Following example illistrates the benfits of `Django`. These may be removed at later point.


### Navigate to http://127.0.0.1:8000/index/

Go to http://127.0.0.1:8000/index/ to see some fun, very simple runtime server side data-analysis to act as an example for the benefits Django brings :)  

This example uses Odissys real questionnaire data. 

It's better explained by the code itself..... See the code in `core/views.py` or [click here instead](core/views.py)

The view links directly to a template file, located in `core/templates/dashboard.html`, [click here to go straight to the template file](core/templates/common/dashboard.html)
Here's a screenshot of the webpage itself :)

![My image](questionnaire_dashboard.png)

