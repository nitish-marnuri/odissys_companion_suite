#!/usr/bin/bash


python3 -m venv /opt/pipeline/venv
source /opt/pipeline/venv/bin/activate

pip install --upgrade pip
pip install PyMySQL packaging

dnf install -y ansible-core
