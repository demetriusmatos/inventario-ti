# Use a imagem oficial do PHP com Apache
FROM php:8.2-apache

# Copie os arquivos da aplicação para o diretório do Apache
COPY . /var/www/html/

# Exponha a porta 80
EXPOSE 80

# O Apache já inicia automaticamente com esta imagem
