variable "flavor" { default = "m1.medium" }

variable "keypair" {
  description = "SSH keypair for OpenStack access. To set a value, reference this variable inside the terraform.tfvars file"
  type        = string
}

variable "network" {
  description = "Network name as set on OpenStack. To set a value, reference this variable inside the terraform.tfvars file"
  type        = string
}

variable "pool" { default = "cscloud_private_floating" }
variable "security_description" { default = "Pipeline security group" }
variable "security_name" { default = "pipeline_security" }
variable "server_script" { default = "./server.sh" }
