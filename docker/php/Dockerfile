FROM php:8.2-fpm

# Устанавливаем системные зависимости
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Устанавливаем PHP расширения
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Устанавливаем Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Создаём системного пользователя для Yii2 (опционально, но полезно для прав)
RUN useradd -G www-data,root -u 1000 -d /home/quizverse quizverse \
    && mkdir -p /home/quizverse/.composer \
    && chown -R quizverse:quizverse /home/quizverse

WORKDIR /var/www/html

USER quizverse