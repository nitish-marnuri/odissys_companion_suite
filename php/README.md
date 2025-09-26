# Working Localhost Container. The Baxter Project - Sonder :dog:

Rework of the LexisNexis container to spin up a localhost ODISSYS container


### Database 

Uses `mariadb` database. 

Database is spun up in a separate container, with the container name `laravel_db`.

### Run Setup script

The `setup` script get's the Docker container ready. It creates an administration account and serves the webpage at the end, on top of a few other setup procedures. 

To run it, please run: 

```
    ./setup
```

### Admin Account Details 

By default, the script inputs the following details for the admin account:

Email: `admin@admin.org`

First Name: `admin`
Last Name: `admin`

There shouldn't be any reason for these values to change for development purposes, hence these values being hardcoded. 

However, if you wish to modify them, please `vim` or `nano` into the script and modify them yourself. 

### Sign Up 

Copy the link outputted from the `Create a user` step into your browser to create a administration account. 

After this is completed, it should automatically sign you in. 

## Staff Hub + Gatekeeper test data

For manual testing of the Staff Hub outer shell and nested Gatekeeper shell, you can seed predictable users and a school:

- Admin (also GK): admin@odissys.test / password
- Gatekeeper (staff): gk@odissys.test / password
- Staff (non-GK): staff@odissys.test / password
- School: "Test School"

Run the following inside the PHP container or project root (Artisan available):

```
php artisan db:seed --class=DatabaseSeeder
```

This invokes RoleScenarioSeeder automatically. If you only want the scenario:

```
php artisan db:seed --class=Database\\Seeders\\RoleScenarioSeeder
```

Toggle a user's Gatekeeper flag for a given school ID at any time:

```
php artisan user:make-gatekeeper user@example.com 1
php artisan user:make-gatekeeper user@example.com 1 --unset
```

Alternatively, a convenience command also exists to create/update an admin user and attach a test school with GK/DSL flags:

```
php artisan gk:seed-test --email=admin@admin.org --password=admin@1234 --school="Test School"
```

