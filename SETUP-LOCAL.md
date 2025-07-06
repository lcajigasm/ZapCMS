# 🚀 Setup Local de zapCMS

Esta guía te ayudará a configurar una instancia completa de zapCMS en tu entorno local de desarrollo.

## 📋 Requisitos Previos

### Obligatorios
- **PHP 8.2+** con las siguientes extensiones:
  - sqlite3, pdo_sqlite
  - openssl, mbstring, tokenizer
  - xml, ctype, json, bcmath
  - curl, fileinfo
- **Composer** (https://getcomposer.org/)

### Recomendados
- **Node.js 18+** y **npm** (para compilar assets)
- **Git** (para clonar el repositorio)

## 🎯 Scripts Disponibles

### 1. Setup Completo - `setup-local.sh`

**Para configuración inicial completa:**

```bash
cd CMS-TFG
./setup-local.sh
```

**Este script realiza:**
- ✅ Verificación de dependencias PHP
- ✅ Creación de base de datos SQLite
- ✅ Configuración del archivo `.env`
- ✅ Instalación de dependencias Composer
- ✅ Generación de clave de aplicación
- ✅ Configuración de enlaces de almacenamiento
- ✅ Ejecución de migraciones
- ✅ Opción para ejecutar seeders
- ✅ Limpieza de caché
- ✅ Instalación de dependencias Node.js (opcional)
- ✅ Compilación de assets (opcional)
- ✅ Inicio del servidor de desarrollo

### 2. Desarrollo Rápido - `dev-serve.sh`

**Para desarrollo día a día:**

```bash
cd CMS-TFG
./dev-serve.sh
```

**Este script realiza:**
- ✅ Verificación rápida de base de datos
- ✅ Ejecución de migraciones pendientes
- ✅ Limpieza de caché
- ✅ Inicio inmediato del servidor

### 3. Desarrollo Avanzado - `composer run dev`

**Para desarrollo con hot reload:**

```bash
cd CMS-TFG
composer run dev
```

**Este comando ejecuta concurrentemente:**
- 🖥️ Servidor PHP (`php artisan serve`)
- ⚡ Cola de trabajos (`php artisan queue:listen`)
- 📝 Logs en tiempo real (`php artisan pail`)
- 🎨 Hot reload de assets (`npm run dev`)

## 🗂️ Estructura Creada

Después del setup, tendrás:

```
CMS-TFG/
├── database/
│   └── database.sqlite     # Base de datos SQLite
├── storage/
│   └── app/public/         # Almacenamiento público
├── public/
│   └── storage/            # Enlace simbólico
├── .env                    # Configuración de entorno
└── vendor/                 # Dependencias PHP
```

## 🔧 Configuración por Defecto

### Base de Datos
- **Motor:** SQLite
- **Archivo:** `database/database.sqlite`
- **Conexión:** Automática

### Aplicación
- **Nombre:** zapCMS
- **URL:** http://localhost:8000
- **Idioma:** Español (es)
- **Entorno:** Local (debug activo)

### Cuentas por Defecto (con seeders)
- **Admin:** info@zapcms.net / zapCMS
- **Demo:** demo@zapcms.net / password

## 🌐 URLs Importantes

Después del setup:

- **Frontend:** http://localhost:8000
- **Admin Panel:** http://localhost:8000/admin
- **API Docs:** http://localhost:8000/docs
- **Login:** http://localhost:8000/login

## 🔧 Comandos Útiles

### Artisan
```bash
# Limpiar todo el caché
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Base de datos
php artisan migrate:fresh    # Recrear tablas
php artisan db:seed         # Cargar datos de ejemplo
php artisan migrate:status  # Ver estado de migraciones

# Desarrollo
php artisan serve           # Servidor de desarrollo
php artisan queue:work      # Procesar cola de trabajos
php artisan tinker         # Consola interactiva
```

### NPM
```bash
# Assets
npm run dev     # Desarrollo con hot reload
npm run build   # Compilar para producción
npm run watch   # Watch mode sin hot reload
```

## 🐛 Resolución de Problemas

### Error: "No se encontró 'artisan'"
```bash
# Asegúrate de estar en el directorio correcto
cd CMS-TFG
pwd  # Debería mostrar la ruta al proyecto
```

### Error: "PHP no encontrado"
```bash
# Verificar instalación de PHP
php --version
which php

# En macOS con Homebrew
brew install php
```

### Error: "Composer no encontrado"
```bash
# Instalar Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### Error de permisos en SQLite
```bash
# Verificar permisos del directorio database
chmod 755 database/
chmod 664 database/database.sqlite
```

### Assets no cargan correctamente
```bash
# Reinstalar dependencias y recompilar
rm -rf node_modules package-lock.json
npm install
npm run build
```

## 📝 Personalización

### Cambiar configuración
Edita el archivo `.env` para personalizar:

```env
APP_NAME="Mi CMS"
APP_URL=http://mi-dominio.test
APP_LOCALE=en  # Cambiar a inglés

# Para usar MySQL en lugar de SQLite
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=mi_cms
DB_USERNAME=usuario
DB_PASSWORD=contraseña
```

### Después de cambios en .env
```bash
php artisan config:clear
```

## 🔄 Actualizaciones

Para actualizar el proyecto:

```bash
git pull origin main
composer install
npm install
php artisan migrate
npm run build
```

## 📞 Soporte

Si encuentras problemas:

1. Verifica que cumples todos los requisitos
2. Revisa los logs en `storage/logs/laravel.log`
3. Ejecuta `php artisan about` para información del sistema
4. Consulta la documentación completa en `README.md`

---

¡Listo! Con estos scripts tendrás zapCMS funcionando en minutos. 🎉 