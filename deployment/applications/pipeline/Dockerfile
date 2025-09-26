FROM jenkins/jenkins:latest

ENV JAVA_OPTS -Djenkins.install.runSetupWizard=false

USER root

# dependencies
RUN apt-get update && apt-get install -y \
  build-essential \
  zlib1g-dev \
  libncurses5-dev \
  libgdbm-dev \
  libnss3-dev \
  libssl-dev \
  libreadline-dev \
  libffi-dev \
  libsqlite3-dev \
  wget \
  libbz2-dev \
  pkg-config \
  default-libmysqlclient-dev \
  build-essential \
  curl \
  gnupg \ 
  lsb-release \
  zip \ 
  software-properties-common \
  ca-certificates \
  apt-transport-https \
  && rm -rf /var/lib/apt/lists/*

# add Ondřej Surý (sury) repo and NodeSource, then install PHP + node
# different to the repo php ubuntu image, but achieves the same thing (php 8.2) 

RUN curl -fsSL https://packages.sury.org/php/apt.gpg | gpg --dearmor -o /usr/share/keyrings/sury-php.gpg \
  && echo "deb [signed-by=/usr/share/keyrings/sury-php.gpg] https://packages.sury.org/php/ $(lsb_release -cs) main" \
  > /etc/apt/sources.list.d/sury-php.list \
  && apt-get update \ 
  && apt-get install -y \
  php8.2-fpm \
  php8.2-mbstring \
  php8.2-zip \
  php8.2-pcov \
  php8.2-sqlite \
  php8.2-xml \
  php8.2-dom \
  php8.2-curl \
  php8.2-intl \
  php8.2-mysql \
  php8.2-pdo \
  libxml2-dev \
  && rm -rf /var/lib/apt/lists/*


# install nodejs 20, comes with npm
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
  && apt-get install -y nodejs

# install composer
RUN curl -s 'https://getcomposer.org/installer' | php -- --install-dir=/bin --filename=composer

# setup nodejs
RUN cp /usr/lib/php/8.2/php.ini-development /etc/php/8.2/fpm/php.ini && \
  cp /usr/lib/php/8.2/php.ini-development /etc/php/8.2/cli/php.ini

# download and compile Python 3.12, then cleans up
RUN cd /tmp && \
  wget https://www.python.org/ftp/python/3.12.0/Python-3.12.0.tgz && \
  tar -xf Python-3.12.0.tgz && \
  cd Python-3.12.0 && \
  ./configure --enable-optimizations && \
  make -j$(nproc) && \
  make altinstall && \
  cd / && \
  rm -rf /tmp/Python-3.12.0*

RUN ln -s /usr/local/bin/python3.12 /usr/local/bin/python3
RUN ln -s /usr/local/bin/pip3.12 /usr/local/bin/pip3


RUN cd /tmp && \
  wget -q https://releases.hashicorp.com/terraform/1.9.5/terraform_1.9.5_linux_amd64.zip && \
  unzip terraform_1.9.5_linux_amd64.zip && \
  mv terraform /usr/local/bin/ && \
  chmod +x /usr/local/bin/terraform && \
  rm terraform_1.9.5_linux_amd64.zip


