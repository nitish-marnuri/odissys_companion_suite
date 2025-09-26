## Deployment Docs 

## Mermaid
``` mermaid

graph TD
    A[Terraform] -->|Deploys VM + 40GB Volume| B[OpenStack VM]
    B -->|Persistent Storage| C[40GB Volume]
    
    D[Ansible] -->|Configures Dependencies| B
    D -->|Triggers| E[Docker-Compose Script]
    E -->|Sets up| F[Jenkins Container]
    E -->|Sets up| G[Test Database]
    
    F -->|GitLab Jenkins Integration| H[GitLab Instance]
    
    H -->|Push/Merge Request| I[Build Script Trigger]
    I -->|Executes| J[Frontend Bash Script]
    I -->|Executes| K[Backend Bash Script] 
    I -->|Executes| L[PHP Bash Script]
    
    J -->|Check React Directory| M{Files Changed?}
    K -->|Check Django Directory| N{Files Changed?}
    L -->|Check PHP Directory| O{Files Changed?}
    
    M -->|Yes| P[Execute React Build]
    M -->|No| Q[Skip Build]
    
    N -->|Yes| R[Execute Django Build]
    N -->|No| S[Skip Build]
    
    O -->|Yes| T[Execute PHP Build]
    O -->|No| U[Skip Build]
    
    P --> V[Deploy/Test React]
    R --> W[Deploy/Test Django]
    T --> X[Deploy/Test PHP]
    
    style A fill:#ff9999
    style D fill:#99ccff
    style F fill:#99ff99
    style H fill:#ffcc99
    style P fill:#cc99ff
    style R fill:#cc99ff
    style T fill:#cc99ff

```    

``` mermaid

flowchart TD
    subgraph net["Docker Network (bridge)"]
        direction TB
        
        subgraph frontend["Frontend Layer"]
            react["react_app<br/>React Application"]
        end
        
        subgraph backend["Backend Services"]
            laravel["laravel_web<br/>Laravel Web Service"]
            django["django_web<br/>Django Web Service"]
        end
        
        subgraph data["Database Layer"]
            laraveldb["laravel_db<br/>Laravel Database"]
            djangodb["django_db<br/>Django Database"]
        end
    end
    
    react -.-> laravel
    react -.-> django
    laravel --> laraveldb
    django --> djangodb
    
    classDef frontend fill:#e3f2fd,stroke:#1976d2,stroke-width:2px
    classDef backend fill:#e8f5e8,stroke:#388e3c,stroke-width:2px
    classDef database fill:#fff3e0,stroke:#f57c00,stroke-width:2px
    classDef network fill:#f3e5f5,stroke:#7b1fa2,stroke-width:3px
    
    class react frontend
    class laravel,django backend
    class laraveldb,djangodb database
    class net network



```


### Overview

Complete deployment strategy for all OpenStack-related infrastructure. 

Currently includes: 

- Jenkins Pipeline
- Laravel ODISSYs Docker container

#### Docker

Docker deployment is configured with a `Bash` script called `docker.sh`, which pulls a pre-built image from a repository located on our GitLab and runs it. 

#### Pipeline

Reproducible pipeline provisioned with Terraform and configured with Ansible, future development encouraged.

Terraform executes the Ansible playbook automatically without manual intervention.

Ideally, it would be best to keep provisioning and configuration seperate from one another but combining them simplifies the initial build to help future development. 

#### Why Ansible?

##### Please note, Ansible is only used to setup the pipeline currently, not the Docker container. 

Ansible is an automation tool using YAML syntax (https://www.redhat.com/en/topics/automation/what-is-yaml), a syntax style which aims to be human-readable and easily digestible.  

e.g.,

```

The following example automates the Jenkins installation process on a Linux VM. 

---
- name: Download Jenkins 
  ansible.builtin.get_url:
    url: https://pkg.jenkins.io/redhat-stable/jenkins.repo
    dest: /etc/yum.repos.d/jenkins.repo

- name: Import Jenkins Key
  ansible.builtin.rpm_key:
    state: present
    key: https://pkg.jenkins.io/redhat-stable/jenkins.io-2023.key

- name: Install Jenkins
  yum:
    name: jenkins
    state: present

- name: Reload service jenkins 
  ansible.builtin.systemd_service:
    name: jenkins
    state: started

- name: Reload Daemon
  ansible.builtin.systemd_service:
    daemon_reload: true

```

Compared to Bash scripts (debatably...), it's a easy way to define system configuration for huge number of different tasks.

Ansible's documentation is easily digestable too, often including lots of handy examples, see https://docs.ansible.com/ansible/latest/collections/ansible/builtin/dnf_module.html#examples


#### AlmaLinux

The pipelines VM uses *AlmaLinux* - https://almalinux.org/  

To install new packages for dev purposes, use the `dnf` package manager.

e.g.,

```
sudo dnf install <package_name>
```

*AlmaLinux*  is focused providing a long-term stable distrobution for Enterprise scale systems, and provides more frequent software updates compared to others like *RockyLinux* or *Debian*. 

*AlmaLinux* uses a more recent image than the pre-configured OpenStack images, providing enhanced security patches, newer packages, etc. 

From a typical user's perspective, *AlmaLinux* works like other Linux distributions, especially *RockyLinux*. If you're used to *Debian*, the main difference to expect is that *AlmaLinux* uses dnf instead of apt for package management.

This distrobution can be changed if anyone would like to use something else. 

### Prerequisites: 

- Your source file, from the DevOps module. It looks like this, `<student_num>-openrc.sh`

- Generate a .pem/SSH key and move it into the pipelines root directory

- In the `terraform.tfvars`, provide values for the two variables `network` and `keypair`. 


Hint:

`network` value should correspond to a network name on OpenStack (on the sidebar, "Networks"  -> "Network")

`keypair` value should correspond to the name of the .pem/SSH key inside your pipelines root directory
 

## Deployment 

1. clone this repository inside the `Vagrant` box
2. `cd` into this repositories root directory
3. source `<student_num>-openrc.sh`, you should have one of these environment files from the DevOps module
4. evaluate the SSH agent - `eval "$(ssh-agent -s)"`. This 'activates' the SSH agent so we can add things to it
5. add your SSH key/.pem to the SSH agent - `ssh-add path/to/file` 
6. `terraform init && terraform plan`



