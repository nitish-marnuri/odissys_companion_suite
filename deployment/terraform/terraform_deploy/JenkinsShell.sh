#!/usr/bin/env bash

cd deployment/terraform
 
cd terraform_deploy
 
export OS_AUTH_URL=https://cscloud.cf.ac.uk:5000
export OS_PROJECT_ID=88c2f11406a74848a9276039c0218d9e
export OS_PROJECT_NAME="c24087136"
export OS_USER_DOMAIN_NAME="cardiff.ac.uk"
if [ -z "$OS_USER_DOMAIN_NAME" ]; then unset OS_USER_DOMAIN_NAME; fi
export OS_PROJECT_DOMAIN_ID="3693afdd0603423a9e8984fd32df7a0c"
if [ -z "$OS_PROJECT_DOMAIN_ID" ]; then unset OS_PROJECT_DOMAIN_ID; fi
 
unset OS_TENANT_ID
unset OS_TENANT_NAME
 
export OS_USERNAME="c24087136"
export OS_PASSWORD=$pass_c24087136
 
export OS_REGION_NAME="RegionOne"
 
if [ -z "$OS_REGION_NAME" ]; then unset OS_REGION_NAME; fi
export OS_INTERFACE=public
export OS_IDENTITY_API_VERSION=3
 
/usr/local/bin/terraform destroy -var="keypair=docker_full" -var="network=terraformNetwork" -auto-approve
 
/usr/local/bin/terraform init
 
export OS_AUTH_URL=https://cscloud.cf.ac.uk:5000
 
export OS_PROJECT_ID=88c2f11406a74848a9276039c0218d9e
export OS_PROJECT_NAME="c24087136"
export OS_USER_DOMAIN_NAME="cardiff.ac.uk"
if [ -z "$OS_USER_DOMAIN_NAME" ]; then unset OS_USER_DOMAIN_NAME; fi
export OS_PROJECT_DOMAIN_ID="3693afdd0603423a9e8984fd32df7a0c"
if [ -z "$OS_PROJECT_DOMAIN_ID" ]; then unset OS_PROJECT_DOMAIN_ID; fi
 
unset OS_TENANT_ID
unset OS_TENANT_NAME
 
export OS_USERNAME="c24087136"
export OS_PASSWORD=$pass_c24087136
 
export OS_REGION_NAME="RegionOne"
 
if [ -z "$OS_REGION_NAME" ]; then unset OS_REGION_NAME; fi
export OS_INTERFACE=public
export OS_IDENTITY_API_VERSION=3
 
/usr/local/bin/terraform plan -var="keypair=docker_full" -var="network=terraformNetwork"
/usr/local/bin/terraform apply -var="keypair=docker_full" -var="network=terraformNetwork" -auto-approve