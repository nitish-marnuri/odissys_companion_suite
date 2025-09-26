#!/usr/bin/bash

sudo yum upgrade -y
sudo python3 -m venv /opt/pipeline/venv
source /opt/pipeline/venv/bin/activate

pip install --upgrade pip
pip install PyMySQL packaging

sudo dnf install -y ansible-core

sudo dnf install mariadb-server -y
sudo systemctl start mariadb

sudo systemctl enable mariadb

cat << `EOF` >> mysql_secure_installation.txt

n
Y
comsc
comsc
Y
Y
Y
Y
Y
`EOF`

sudo mysql_secure_installation < mysql_secure_installation.txt

cat << `EOF` >> docker_full.key
-----BEGIN OPENSSH PRIVATE KEY-----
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
-----END OPENSSH PRIVATE KEY-----
`EOF`

sudo chmod 400 docker_full.key

touch ~/.ssh/known_hosts
ssh-keyscan git.cardiff.ac.uk >> ~/.ssh/known_hosts
sudo chmod 644 ~/.ssh/known_hosts

sudo yum install git -y

ssh-agent bash -c 'ssh-add docker_full.key; git clone git@git.cardiff.ac.uk:d1656298/odissys.git'

sudo yum install wget -y
sudo yum install unzip -y

sudo yum install nodejs -y

sudo dnf install yum-utils -y

sudo yum-config-manager --add-repo https://download.docker.com/linux/centos/docker-ce.repo
 
sudo dnf install docker-ce docker-ce-cli containerd.io docker-compose-plugin -y

sudo systemctl start docker
sudo systemctl enable docker

cd odissys

cd deployment/applications/webstack/

export FLOATING_IP=172.17.0.1
docker compose up --build -d