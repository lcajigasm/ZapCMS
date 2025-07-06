#!/bin/bash

# ============================================================================
# Script de Setup Local para zapCMS
# ============================================================================
# 
# Este script automatiza la configuración completa de una instancia local
# de zapCMS, incluyendo:
# - Verificación de dependencias PHP requeridas
# - Creación de base de datos SQLite
# - Configuración del archivo .env
# - Instalación de dependencias
# - Ejecución de migraciones
# - Generación de clave de aplicación
# - Inicio del servidor de desarrollo
# 
# Uso: ./setup-local.sh
# 
# @author Luis Cajigas
# @version 1.0
# @package zapCMS
# ============================================================================

set -e  # Salir si cualquier comando falla

# Colores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Función para mostrar mensajes con colores
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Banner del script
echo -e "${GREEN}"
echo "============================================================================"
echo "                       zapCMS - Setup Local"
echo "============================================================================"
echo -e "${NC}"

# Verificar que estamos en el directorio correcto
if [ ! -f "artisan" ]; then
    print_error "No se encontró el archivo 'artisan'. Asegúrate de ejecutar este script desde el directorio raíz del proyecto zapCMS."
    exit 1
fi

print_status "Iniciando configuración de zapCMS en local..."

# 1. Verificar PHP y extensiones requeridas
print_status "Verificando PHP y extensiones requeridas..."

if ! command -v php &> /dev/null; then
    print_error "PHP no está instalado o no está en el PATH."
    exit 1
fi

PHP_VERSION=$(php -r "echo PHP_VERSION;")
print_success "PHP $PHP_VERSION detectado"

# Verificar extensiones PHP requeridas
REQUIRED_EXTENSIONS=("sqlite3" "pdo_sqlite" "openssl" "mbstring" "tokenizer" "xml" "ctype" "json" "bcmath" "curl" "fileinfo")

for ext in "${REQUIRED_EXTENSIONS[@]}"; do
    if ! php -m | grep -q "$ext"; then
        print_warning "Extensión PHP '$ext' no encontrada. Algunas funcionalidades podrían no funcionar correctamente."
    fi
done

# 2. Verificar Composer
print_status "Verificando Composer..."

if ! command -v composer &> /dev/null; then
    print_error "Composer no está instalado. Por favor instala Composer desde https://getcomposer.org/"
    exit 1
fi

print_success "Composer está disponible"

# 3. Detectar si es una instalación limpia (antes de crear .env)
IS_FRESH_INSTALL=false
DB_TYPE=""
FORCE_SQLITE=false

if [ ! -f ".env" ]; then
    IS_FRESH_INSTALL=true
fi

# 4. Crear archivo .env si no existe o detectar configuración existente
print_status "Configurando archivo de entorno..."

if [ ! -f ".env" ]; then
    if [ -f ".env.example" ]; then
        cp .env.example .env
        print_success "Archivo .env creado desde .env.example"
    else
        # Crear .env básico si no existe .env.example
        cat > .env << EOL
APP_NAME=zapCMS
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_LOCALE=es
APP_FALLBACK_LOCALE=en

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MEMCACHED_HOST=127.0.0.1

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_SCHEME=null
MAIL_HOST=glacier.mxrouting.net
MAIL_PORT=465
MAIL_USERNAME=info@zapcms.net
MAIL_PASSWORD=m8tdEvWeFgkf2vUGZZaG
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="info@zapcms.net"
MAIL_FROM_NAME="\${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
PUSHER_APP_CLUSTER=mt1

VITE_APP_NAME="\${APP_NAME}"
VITE_PUSHER_APP_KEY="\${PUSHER_APP_KEY}"
VITE_PUSHER_HOST="\${PUSHER_HOST}"
VITE_PUSHER_PORT="\${PUSHER_PORT}"
VITE_PUSHER_SCHEME="\${PUSHER_SCHEME}"
VITE_PUSHER_APP_CLUSTER="\${PUSHER_APP_CLUSTER}"
EOL
        print_success "Archivo .env básico creado"
        DB_TYPE="sqlite"
        
        # Configurar credenciales de correo para instalación limpia (automático)
        if [ "$IS_FRESH_INSTALL" = true ]; then
            print_status "Instalación limpia detectada. Configurando correo con valores de demostración..."
            print_warning "NOTA: Para producción, actualiza las credenciales de correo en el archivo .env"
        fi
    fi
else
    print_success "Archivo .env ya existe"
    
    # Detectar el tipo de base de datos configurada
    if grep -q "DB_CONNECTION=sqlite" .env; then
        DB_TYPE="sqlite"
        print_status "Configuración de base de datos SQLite detectada"
    elif grep -q "DB_CONNECTION=mysql" .env; then
        DB_TYPE="mysql"
        print_status "Configuración de base de datos MySQL detectada"
        print_warning "Este script está optimizado para SQLite para desarrollo local"
        echo ""
        echo "Opciones disponibles:"
        echo "  1) Continuar con MySQL (usar tu configuración actual)"
        echo "  2) Cambiar a SQLite temporalmente (crear .env.backup)"
        echo "  3) Cancelar y configurar manualmente"
        echo ""
        read -p "Selecciona una opción (1/2/3): " -n 1 -r
        echo ""
        
        case $REPLY in
            1)
                print_status "Continuando con configuración MySQL existente..."
                ;;
            2)
                print_status "Creando backup del archivo .env actual..."
                cp .env .env.backup
                print_success "Backup creado en .env.backup"
                
                # Cambiar a SQLite
                sed -i '' 's/DB_CONNECTION=mysql/DB_CONNECTION=sqlite/' .env
                sed -i '' 's/DB_HOST=.*/# DB_HOST=127.0.0.1/' .env
                sed -i '' 's/DB_PORT=.*/# DB_PORT=3306/' .env
                sed -i '' 's/DB_DATABASE=.*/DB_DATABASE=database\/database.sqlite/' .env
                sed -i '' 's/DB_USERNAME=.*/# DB_USERNAME=root/' .env
                sed -i '' 's/DB_PASSWORD=.*/# DB_PASSWORD=root/' .env
                
                print_success "Configuración cambiada temporalmente a SQLite"
                print_warning "Para restaurar MySQL, ejecuta: cp .env.backup .env"
                DB_TYPE="sqlite"
                FORCE_SQLITE=true
                ;;
            3)
                print_status "Configuración cancelada. Configura manualmente tu base de datos."
                exit 0
                ;;
            *)
                print_status "Opción no válida. Continuando con MySQL..."
                ;;
        esac
    else
        DB_TYPE="other"
        print_warning "Tipo de base de datos no reconocido, continuando..."
    fi
fi

# 5. Crear directorio database si no existe
if [ ! -d "database" ]; then
    mkdir -p database
    print_success "Directorio database creado"
fi

# 6. Crear base de datos SQLite si no existe (solo si vamos a usar SQLite)
if [ "$DB_TYPE" = "sqlite" ]; then
    print_status "Configurando base de datos SQLite..."
    
    if [ ! -f "database/database.sqlite" ]; then
        touch database/database.sqlite
        print_success "Base de datos SQLite creada en database/database.sqlite"
    else
        print_success "Base de datos SQLite ya existe"
    fi
elif [ "$DB_TYPE" = "mysql" ]; then
    print_status "Usando configuración de base de datos MySQL existente..."
    print_warning "Asegúrate de que tu servidor MySQL esté ejecutándose"
else
    print_warning "Configuración de base de datos personalizada detectada"
fi

# 7. Instalar dependencias de Composer
print_status "Instalando dependencias de PHP..."
composer install --optimize-autoloader
print_success "Dependencias de PHP instaladas"

# 8. Generar clave de aplicación si no existe
print_status "Generando clave de aplicación..."
if ! grep -q "APP_KEY=base64:" .env; then
    php artisan key:generate
    print_success "Clave de aplicación generada"
else
    print_success "Clave de aplicación ya configurada"
fi

# 9. Crear enlace simbólico para storage público
print_status "Configurando enlaces de almacenamiento..."
if [ -L "public/storage" ]; then
    print_success "Enlace de almacenamiento ya existe"
else
    php artisan storage:link
    print_success "Enlaces de almacenamiento configurados"
fi

# 10. Ejecutar migraciones
print_status "Ejecutando migraciones de base de datos..."

# Verificar si hay tablas en la base de datos
if [ "$DB_TYPE" = "sqlite" ]; then
    TABLES_COUNT=$(php artisan tinker --execute="echo \DB::select('SELECT count(*) as count FROM sqlite_master WHERE type=\"table\" AND name NOT LIKE \"sqlite_%\"')[0]->count;" 2>/dev/null || echo "0")
elif [ "$DB_TYPE" = "mysql" ]; then
    TABLES_COUNT=$(php artisan tinker --execute="try { echo \DB::select('SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = DATABASE()')[0]->count; } catch (\Exception \$e) { echo '0'; }" 2>/dev/null || echo "0")
else
    # Para otros tipos de BD, intentar usar el comando migrate:status
    if php artisan migrate:status >/dev/null 2>&1; then
        TABLES_COUNT=$(php artisan migrate:status --no-ansi | grep -c "Ran" || echo "0")
    else
        TABLES_COUNT="0"
    fi
fi

if [ "$IS_FRESH_INSTALL" = true ]; then
    print_status "Instalación limpia detectada. Configurando base de datos con datos de ejemplo..."
    
    if [ "$DB_TYPE" = "sqlite" ]; then
        # Eliminar base de datos SQLite existente para asegurar instalación limpia
        if [ -f "database/database.sqlite" ]; then
            rm database/database.sqlite
            print_status "Base de datos SQLite anterior eliminada para instalación limpia"
        fi
        touch database/database.sqlite
    fi
    
    php artisan migrate:fresh --seed --force
    print_success "Base de datos configurada con datos de ejemplo"
    SEEDERS_EXECUTED=true
elif [ "$TABLES_COUNT" -gt 0 ]; then
    print_warning "La base de datos ya contiene $TABLES_COUNT tablas."
    echo ""
    echo "Opciones disponibles:"
    echo "  1) Ejecutar migraciones normales (puede fallar si las tablas ya existen)"
    echo "  2) Recrear base de datos desde cero con datos de ejemplo (BORRA TODOS LOS DATOS)"
    echo "  3) Omitir migraciones y continuar"
    echo ""
    read -p "Selecciona una opción (1/2/3): " -n 1 -r
    echo ""
    
    case $REPLY in
        1)
            print_status "Ejecutando migraciones normales..."
            if php artisan migrate --force; then
                print_success "Migraciones ejecutadas exitosamente"
            else
                print_warning "Las migraciones fallaron. Es probable que las tablas ya existan."
                print_status "Continuando con el resto de la configuración..."
            fi
            ;;
        2)
            print_warning "¡ATENCIÓN! Esto eliminará TODOS los datos existentes."
            read -p "¿Estás seguro? (y/N): " -n 1 -r
            echo ""
            if [[ $REPLY =~ ^[Yy]$ ]]; then
                print_status "Recreando base de datos desde cero..."
                
                if [ "$DB_TYPE" = "sqlite" ]; then
                    # Para SQLite, recrear el archivo
                    if [ -f "database/database.sqlite" ]; then
                        rm database/database.sqlite
                        print_status "Archivo SQLite eliminado para recreación"
                    fi
                    touch database/database.sqlite
                fi
                
                php artisan migrate:fresh --seed --force
                print_success "Base de datos recreada con datos de ejemplo"
                SEEDERS_EXECUTED=true
            else
                print_status "Operación cancelada. Continuando sin modificar la base de datos..."
            fi
            ;;
        3)
            print_status "Omitiendo migraciones..."
            ;;
        *)
            print_status "Opción no válida. Omitiendo migraciones..."
            ;;
    esac
else
    print_status "Base de datos vacía detectada. Ejecutando migraciones..."
    php artisan migrate --force
    print_success "Migraciones ejecutadas exitosamente"
fi

# 11. Ejecutar seeders (opcional)
# Solo preguntar por seeders si no se ejecutaron ya automáticamente
if [ "${SEEDERS_EXECUTED:-false}" = true ]; then
    print_status "Los seeders ya se ejecutaron automáticamente"
elif [ "$IS_FRESH_INSTALL" = true ]; then
    # En instalación limpia, los seeders ya se ejecutaron
    print_status "Datos de ejemplo ya cargados en la instalación limpia"
else
    read -p "¿Deseas ejecutar los seeders para cargar datos de ejemplo? (y/N): " -n 1 -r
    echo
    if [[ $REPLY =~ ^[Yy]$ ]]; then
        print_status "Ejecutando seeders..."
        php artisan db:seed --force
        print_success "Seeders ejecutados exitosamente"
    fi
fi

# 12. Limpiar caché
print_status "Limpiando caché de la aplicación..."
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
print_success "Caché limpiado"

# 13. Verificar si Node.js está disponible para assets
if command -v npm &> /dev/null; then
    if [ "$IS_FRESH_INSTALL" = true ]; then
        print_status "Instalación limpia detectada. Instalando dependencias de Node.js automáticamente..."
        npm install
        print_success "Dependencias de Node.js instaladas"
        
        print_status "Compilando assets para producción..."
        if npm run build; then
            print_success "Assets compilados para producción"
        else
            print_warning "Error al compilar assets para producción. Intentando compilación para desarrollo..."
            if npm run dev -- --build; then
                print_success "Assets compilados para desarrollo"
            else
                print_warning "No se pudieron compilar los assets. La aplicación funcionará pero sin estilos optimizados."
                print_warning "Puedes intentar ejecutar 'npm run build' o 'npm run dev' manualmente más tarde."
            fi
        fi
    else
        read -p "¿Deseas instalar dependencias de Node.js y compilar assets? (y/N): " -n 1 -r
        echo
        if [[ $REPLY =~ ^[Yy]$ ]]; then
            print_status "Instalando dependencias de Node.js..."
            npm install
            print_success "Dependencias de Node.js instaladas"
            
            print_status "Compilando assets para desarrollo..."
            if npm run build; then
                print_success "Assets compilados para producción"
            else
                print_warning "Error al compilar assets. Intentando modo desarrollo..."
                if npm run dev -- --build; then
                    print_success "Assets compilados para desarrollo"
                else
                    print_warning "No se pudieron compilar los assets. La aplicación funcionará pero sin estilos optimizados."
                fi
            fi
        fi
    fi
else
    print_warning "Node.js no está disponible. Los assets no serán compilados."
    print_warning "Para una experiencia completa, instala Node.js y ejecuta 'npm install && npm run dev'"
fi

# 14. Mostrar información de finalización
echo -e "${GREEN}"
echo "============================================================================"
echo "                    ¡Configuración completada!"
echo "============================================================================"
echo -e "${NC}"

print_success "zapCMS está listo para usar"
echo ""

# Mostrar información sobre backup si se creó
if [ "$FORCE_SQLITE" = true ] && [ -f ".env.backup" ]; then
    print_warning "RECORDATORIO: Se cambió temporalmente la configuración a SQLite"
    print_status "Para restaurar tu configuración MySQL original:"
    echo -e "  ${YELLOW}cp .env.backup .env${NC}"
    echo ""
fi

print_status "Para iniciar el servidor de desarrollo, ejecuta:"
echo -e "  ${YELLOW}php artisan serve${NC}"
echo ""
print_status "Luego accede a tu aplicación en:"
echo -e "  ${BLUE}http://localhost:8000${NC}"
echo ""
print_status "Panel de administración:"
echo -e "  ${BLUE}http://localhost:8000/admin${NC}"
echo ""
print_status "Documentación de la API:"
echo -e "  ${BLUE}http://localhost:8000/docs${NC}"
echo ""

# 15. Opción para iniciar servidor inmediatamente
if [ "$IS_FRESH_INSTALL" = true ]; then
    print_status "Instalación limpia completada. Iniciando servidor automáticamente..."
    echo ""
    print_warning "Presiona Ctrl+C para detener el servidor"
    echo ""
    php artisan serve
else
    read -p "¿Deseas iniciar el servidor de desarrollo ahora? (Y/n): " -n 1 -r
    echo
    if [[ $REPLY =~ ^[Nn]$ ]]; then
        print_status "Configuración completada. Usa 'php artisan serve' cuando quieras iniciar el servidor."
    else
        print_status "Iniciando servidor de desarrollo en http://localhost:8000..."
        echo ""
        print_warning "Presiona Ctrl+C para detener el servidor"
        echo ""
        php artisan serve
    fi
fi 