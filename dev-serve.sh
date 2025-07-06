#!/bin/bash

# ============================================================================
# Script de Desarrollo Rápido para zapCMS
# ============================================================================
# 
# Script simplificado para desarrollo que:
# - Verifica que existe la base de datos SQLite
# - Ejecuta migraciones si es necesario
# - Limpia caché
# - Inicia el servidor de desarrollo
# 
# Uso: ./dev-serve.sh
# 
# @author Luis Cajigas
# @version 1.0
# @package zapCMS
# ============================================================================

set -e

# Colores
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m'

echo -e "${GREEN}🚀 zapCMS - Desarrollo Rápido${NC}"
echo "=================================="

# Verificar que estamos en el directorio correcto
if [ ! -f "artisan" ]; then
    echo -e "${RED}❌ Error: No se encontró 'artisan'. Ejecuta desde el directorio del proyecto.${NC}"
    exit 1
fi

# Verificar/crear base de datos SQLite
if [ ! -f "database/database.sqlite" ]; then
    echo -e "${BLUE}📁 Creando base de datos SQLite...${NC}"
    mkdir -p database
    touch database/database.sqlite
    echo -e "${GREEN}✅ Base de datos creada${NC}"
fi

# Verificar archivo .env
if [ ! -f ".env" ]; then
    echo -e "${YELLOW}⚠️  Archivo .env no encontrado. Ejecuta './setup-local.sh' para configuración completa.${NC}"
    exit 1
fi

# Limpiar caché
echo -e "${BLUE}🧹 Limpiando caché...${NC}"
php artisan cache:clear > /dev/null 2>&1
php artisan config:clear > /dev/null 2>&1

# Ejecutar migraciones si es necesario
echo -e "${BLUE}🔄 Verificando migraciones...${NC}"
php artisan migrate --force

echo -e "${GREEN}✅ Sistema listo${NC}"
echo ""
echo -e "${BLUE}🌐 Iniciando servidor en http://localhost:8000${NC}"
echo -e "${YELLOW}💡 Presiona Ctrl+C para detener${NC}"
echo ""

# Iniciar servidor
php artisan serve 