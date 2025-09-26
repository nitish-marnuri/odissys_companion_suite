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

resource "openstack_networking_floatingip_v2" "floating_ip_1" {
  pool = var.pool
}

/*

  Setup security groups

*/

resource "openstack_compute_secgroup_v2" "security_group" {
  name        = var.security_name
  description = var.security_description
  rule {
    from_port   = 22
    to_port     = 22
    ip_protocol = "tcp"
    cidr        = "0.0.0.0/0"
  }
  rule {
    from_port   = 8080
    to_port     = 8080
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

    Create Volumes for Jenkins

*/

resource "openstack_blockstorage_volume_v3" "jenkins_data" {
  name        = "jenkins-data"
  size        = 40
  description = "Persistant storage for jenkins"
}


/*

   Deploy pipeline container instances onto OpenStack

*/


resource "openstack_compute_instance_v2" "instance_1" {
  name            = "pipeline"
  image_id        = data.openstack_images_image_v2.almalinux9.id
  flavor_name     = var.flavor
  security_groups = [openstack_compute_secgroup_v2.security_group.name]
  key_pair        = var.keypair
  user_data       = file(var.server_script)

  depends_on = [openstack_images_image_v2.almalinux9]

  network {
    name = var.network
  }
}

/*

   Assign pipeline instance with floating up

*/

resource "openstack_compute_floatingip_associate_v2" "floating_ip_1" {
  floating_ip = openstack_networking_floatingip_v2.floating_ip_1.address
  instance_id = openstack_compute_instance_v2.instance_1.id
}


/*

 Assign volume to Jenkins instance

*/

resource "openstack_compute_volume_attach_v2" "jenkins_volume_attach" {
  instance_id = openstack_compute_instance_v2.instance_1.id
  volume_id   = openstack_blockstorage_volume_v3.jenkins_data.id
}

/*

   Run Ansible playbook. 

   If you're looking to run the playbook against the machine yourself, comment this section out entirely.

*/

resource "ansible_playbook" "pipeline_playbook" {
  playbook   = "../../../ansible/pipeline_playbook.yml"
  name       = openstack_compute_floatingip_associate_v2.floating_ip_1.floating_ip
  replayable = true

  extra_vars = {
    ansible_user                 = "almalinux"
    ansible_ssh_private_key_file = var.keypair
    ansible_ssh_common_args      = "-o StrictHostKeyChecking=no"
    ansible_ssh_retries          = "5"
  }
}



