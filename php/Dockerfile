# Base container
FROM ubuntu:22.04 as base

# Install additional packages (optional)
# # Add proxy for access to repos when building on internal network
# ARG proxy_url
# ARG http_proxy=${proxy_url}
# ARG https_proxy=${proxy_url}
# ARG HTTP_PROXY=${proxy_url}
# ARG HTTPS_PROXY=${proxy_url}
# ARG HTTPS_PROXY_REQUEST_FULLURI=false
# ARG DEBIAN_FRONTEND="noninteractive"
#
# # Install packages
# RUN apt-get update && apt-get -y install \
#     php8.3-ldap \
#     && rm -rf /var/lib/apt/lists/*

# Add proxy for access to repos when building on internal network

FROM base AS dev

ENV DEBIAN_FRONTEND=noninteractive
ENV TZ=Europe/London

# Seperate update from install for debugging purposes
RUN apt-get update --allow-releaseinfo-change && \
    apt-get update && \
    apt-get -y install \
    curl \
    wget \
    git \
    zip \
    unzip \
    lsb-release \
    gnupg \
    software-properties-common \
    ca-certificates \
    apt-transport-https \
    mariadb-client \
    netcat-traditional \
    && rm -rf /var/lib/apt/lists/*

# add repository for php dependencies

RUN add-apt-repository ppa:ondrej/php -y \
    && curl -fsSL https://deb.nodesource.com/setup_18.x | bash - \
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
    nodejs \
    libxml2-dev \
    && rm -rf /var/lib/apt/lists/*


# Install composer
RUN curl -s 'https://getcomposer.org/installer' | php -- --install-dir=/bin --filename=composer

WORKDIR /var/www
# Copy composer files first
COPY . .

# Install nodejs
# Set the php.ini to development
RUN cp /usr/lib/php/8.2/php.ini-development /etc/php/8.2/fpm/php.ini && \
    cp /usr/lib/php/8.2/php.ini-development /etc/php/8.2/cli/php.ini

# Fix the application file permissions
RUN find /var/www -type f -exec chmod 644 -- {} + && \
    find /var/www -type d -exec chmod 755 -- {} +

# Composer production install
RUN rm -f package-lock.json
RUN npm config set registry https://registry.npmjs.org/
RUN npm install --omit=optional --no-audit --no-fund

RUN npm run dev


COPY laravel_entrypoint.sh /laravel_entrypoint.sh
RUN chmod +x /laravel_entrypoint.sh
CMD ["/laravel_entrypoint.sh"]
