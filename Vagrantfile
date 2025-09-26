# -*- mode: ruby -*-
# vi: set ft=ruby :

Vagrant.configure("2") do |config|
  # AlmaLinux9 for consistency. 

  config.vm.box = "almalinux/9"

  # Disable automatic box update checking. If you disable this, then
  # boxes will only be checked for updates when the user runs
  # `vagrant box outdated`. This is not recommended.
  # config.vm.box_check_update = false

  # Create a forwarded port mapping which allows access to a specific port
  # within the machine from a port on the host machine. In the example below,
  # accessing "localhost:8080" will access port 80 on the guest machine.
  # NOTE: This will enable public access to the opened port
  #config.vm.network "forwarded_port", guest: 80, host: 8080
  config.vm.network "private_network", ip: "192.168.56.10"  
  #config.vm.network "public_network"

  # Share an additional folder to the guest VM. The first argument is
  # the path on the host to the actual folder. The second argument is
  # the path on the guest to mount the folder. And the optional third
  # argument is a set of non-required options.
  # config.vm.synced_folder "../data", "/vagrant_data"

  config.vm.provider "virtualbox" do |vb|
    vb.gui = false 
    vb.cpus = 4
    vb.memory = "4096"
  end

  config.vm.provision "shell", inline: <<-SHELL
  
    # Enable dnf parralellism for faster downloads, set to 4 to enable one on each CPU core (ideally)
    # Appends the echo argument at the bottom of the conf file for dnf
    
    echo 'max_parallel_downloads=4' | sudo tee -a /etc/dnf/dnf.conf
    
    # Enable CRB and Docker repos.
    
    dnf config-manager --set-enabled crb
    dnf config-manager --add-repo=https://download.docker.com/linux/centos/docker-ce.repo
    
    dnf update -y
    dnf upgrade -y

    # Dependencies ....
    dnf install -y vim nano gcc openssl-devel bzip2-devel libffi-devel wget tar make mariadb mariadb-server mysql-devel pkgconfig
    
    # Install Python 3.12 with CPU parralellism 
    # Compiles this from source.. may take slightly longer to install compared to dnf installations
    # https://wiki.crowncloud.net/?How_to_Install_Python_3_12_on_AlmaLinux_9
    
    cd /tmp
    wget https://www.python.org/ftp/python/3.12.0/Python-3.12.0.tgz
    tar -xf Python-3.12.0.tgz
    
    cd Python-3.12.0
    ./configure --enable-optimizations
    make -j $(nproc)
    make altinstall
    
    cd

    # Install Docker
    
    dnf install -y docker-ce docker-ce-cli containerd.io
    systemctl enable --now docker
    usermod -aG docker vagrant

    # Install terraform
    # https://developer.hashicorp.com/terraform/install

    yum install -y yum-utils
    yum-config-manager --add-repo https://rpm.releases.hashicorp.com/RHEL/hashicorp.repo
    yum -y install terraform

    # Install Ansible
    # https://docs.ansible.com/ansible/latest/installation_guide/installation_distros.html#installing-ansible-on-fedora-linux
    
    dnf install -y https://dl.fedoraproject.org/pub/epel/epel-release-latest-9.noarch.rpm
    dnf install -y ansible

    # Setup MariaDB and set default root password
    
    systemctl enable --now mariadb
    /bin/mysqladmin -u root password 'root'
    /bin/mysqladmin -u root -p'root' create odissysconnect

     
   SHELL


  # Switch to Vagrant user to setup pip

  config.vm.provision "pip-install", type: "shell", privileged: false, inline: <<-SHELL
    # Setup venv as vagrant user

    cd ~/
    python3.12 -m venv .venv_odissys --upgrade-deps
    source .venv_odissys/bin/activate

    pip install -r /vagrant/odissys_connect/requirements.txt

    cd /vagrant/odissys_connect
    python manage.py migrate
    
    # Add ip to ALLOWED_HOSTS
    printf 's/ALLOWED_HOSTS = \\[/ALLOWED_HOSTS = ["192.168.56.10", /g' | sed -i -f - /vagrant/odissys_connect/config/settings.py


SHELL
end
