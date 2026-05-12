FROM wordpress:latest

# Copiamos todos los archivos del proyecto al contenedor
COPY . /var/www/html

# El puerto por defecto de la imagen de wordpress es el 80
EXPOSE 80
