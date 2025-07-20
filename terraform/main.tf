terraform {
  required_providers {
    linode = {
      source  = "linode/linode"
      version = "~> 2.0"
    }
  }
}

provider "linode" {
  token = var.linode_token
}

# Step 1: Create a StackScript for Ubuntu 24.04
resource "linode_stackscript" "setup_script" {
  label       = "Docker-Compose-Auto-Deploy-Ubuntu"
  description = "Installs Docker and runs a git repo with docker-compose"

  # Use Ubuntu 24.04 image
  images = ["linode/ubuntu24.04"]

  script = <<EOT
#!/bin/bash

# Update package list and install dependencies
apt update -y
apt install -y docker.io docker-compose git

# Enable and start Docker
systemctl enable docker
systemctl start docker

# Clone the application repo
git clone https://github.com/zamibd/magic.git /root/magic

# Navigate and run docker-compose
cd /root/magic && docker-compose up -d --build

EOT
}

# Step 2: Create server using Ubuntu 24.04 and the StackScript
resource "linode_instance" "server" {
  label           = "app-server"
  image           = "linode/ubuntu24.04"
  region          = "ap-south"
  type            = "g6-nanode-1"
  root_pass       = var.root_pass
  stackscript_id  = linode_stackscript.setup_script.id
}

# Step 3: Output server IP
output "server_ip" {
  value = tolist(linode_instance.server.ipv4)[0]
}
