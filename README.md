# ODISSYS Connect

Companion application for ODISSYS. 

## Quick Start Guides

- [Django Setup](odissys_connect/README.md) - Installation and development guide for the ODISSYS Connect backend

- [Docker Laravel Container](php/README.md) - Setup guide for containerised localhost ODISSYS Laravel application  

- [Infrastructure Deployment](terraform/README.md) - OpenStack deployment guide using Terraform/Ansible/Bash


## Repository Contents

### `odissys_connect/`

`odissys_connect/` contains backend `Django` code pertaining to ODISSYS Connect.

### `dashboard/`

`odissys_connect/` contains front-end `React` code pertaining to ODISSYS Connect. 


### `php/`

`php/` holds code pertaining to the Odissys Laravel application, the directories `README.md` provides a Docker setup guide. 

Docker code is stored inside `php/docker`

Due to this sub-repositories size, this may be moved to it's own repository space at a later point.  


### `terraform/`

`terraform/` contains the deployment plan for all OpenStack-related Infrastructure

Currently includes:

- Jenkins Pipeline
- Laravel ODISSYs Docker container


### `ansible/`

`ansible/` contains the Ansible playbooks/code for configuring the Jenkins pipeline (`ansible/pipeline/`)

Code exists for the Docker container configuration (`ansible/docker`), although this is  **not** currently in use. It's kept as a skeleton in case it's required at a later point. 

### `/Vagrantfile`

Vagrant script to setup an `AlmaLinux9` box for dev purposes. 

`ansible`, `terraform`,`mariadb` and `docker` installed/setup.

`.env` created for `Django` application located at `~/.venv_odissys`. All requirements installed. 

DB migration ran during installation process. 

Local repository on host machine mirrored to VM. Navigate to `/vagrant` to see repositories contents. 

To run Django server:

1. `source ~/.venv_odissys/bin/activate`
2. `cd /vagrant/odissys_connect/`
3. `python manage.py runserver 0.0.0.0:8000`

Access `Django` application on your host machines web-browser using `http://192.168.56.10:8000/`


