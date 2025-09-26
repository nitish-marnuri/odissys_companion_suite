/* 

   Setup required providers.

*/

terraform {
  required_version = ">= 0.14.0"
  required_providers {
    openstack = {
      source  = "terraform-provider-openstack/openstack"
      version = "~> 1.35.0"
    }

    ansible = {
      source  = "ansible/ansible"
      version = "1.3.0"
    }
  }
}

/* 

   Setup Floating IPs

*/

resource "openstack_networking_floatingip_v2" "floating_ip_2" {
  pool = var.pool
}

/*

  Setup security groups

*/

resource "openstack_compute_secgroup_v2" "security_group_docker" {
  name        = "docker_vm"
  description = var.security_description
  rule {
    from_port   = 22
    to_port     = 22
    ip_protocol = "tcp"
    cidr        = "0.0.0.0/0"
  }
  rule {
    from_port   = 8000
    to_port     = 8000
    ip_protocol = "tcp"
    cidr        = "0.0.0.0/0"
  }
  rule {
    from_port   = 80
    to_port     = 80
    ip_protocol = "tcp"
    cidr        = "0.0.0.0/0"
  }
  rule {
    from_port   = 5173
    to_port     = 5173
    ip_protocol = "tcp"
    cidr        = "0.0.0.0/0"
  }
}

/* 

   AlmaLinux9 installation with checksum vertification

*/

resource "openstack_images_image_v2" "almalinux9" {
  name             = "almalinux-9"
  image_source_url = "https://repo.almalinux.org/almalinux/9/cloud/x86_64/images/AlmaLinux-9-GenericCloud-latest.x86_64.qcow2"
  container_format = "bare"
  disk_format      = "qcow2"
  verify_checksum  = true
}

data "openstack_images_image_v2" "almalinux9" {
  name        = "almalinux-9"
  most_recent = true
}

/*

   Deploy container stack instance onto OpenStack

*/


resource "openstack_compute_instance_v2" "instance_2" {
  name            = "docker_webstack"
  image_id        = data.openstack_images_image_v2.almalinux9.id
  flavor_name     = var.flavor
  security_groups = [openstack_compute_secgroup_v2.security_group_docker.name]
  key_pair        = var.keypair
  user_data = replace(file(var.server_script),
    "FLOATING_IP_PLACEHOLDER",
    openstack_networking_floatingip_v2.floating_ip_2.address
  )

  depends_on = [openstack_images_image_v2.almalinux9]

  network {
    name = var.network
  }
}

/*

   Assign floating IP to Docker VM instance 

*/


resource "openstack_compute_floatingip_associate_v2" "floating_ip_2" {
  floating_ip = openstack_networking_floatingip_v2.floating_ip_2.address
  instance_id = openstack_compute_instance_v2.instance_2.id
}

/*

   Run Ansible playbook. 

   If you're looking to run the playbook against the machine yourself, comment this section out entirely.

*/

resource "ansible_playbook" "docker_playbook" {
  playbook   = "../../../ansible/webstack_playbook.yml"
  name       = openstack_compute_floatingip_associate_v2.floating_ip_2.floating_ip
  replayable = true

  extra_vars = {
    ansible_user                 = "almalinux"
    ansible_ssh_private_key_file = var.keypair
    ansible_ssh_common_args      = "-o StrictHostKeyChecking=no"
    ansible_ssh_retries          = "5"
  }
}



