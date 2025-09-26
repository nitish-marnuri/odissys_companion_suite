#!/usr/bin/bash

echo "export FLOATING_IP=${floating_ip}" >>/etc/environment
echo "export FLOATING_IP=${floating_ip}" >>/home/almalinux/.bashrc
echo "FLOATING_IP=${floating_ip}" >>/etc/environment

source /etc/environment

python3 -m venv /opt/pipeline/venv
source /opt/pipeline/venv/bin/activate

pip install --upgrade pip
pip install PyMySQL packaging

dnf install -y ansible-core
