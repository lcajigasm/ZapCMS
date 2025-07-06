# zapCMS

<p align="center"><img src="public/images/logo_readme.png" width="400" alt="Logo zapCMS"></p>

## 🚀 Inicio rápido

¿Quieres probar zapCMS inmediatamente? Solo necesitas 2 comandos:

```bash
# 1. Extraer y entrar al directorio
unzip source_code.zip && cd CMS-TFG

# 2. Instalación automática completa
sh setup-local.sh
```

**¡Eso es todo!** El script configurará automáticamente:
- ✅ Base de datos con datos de ejemplo
- ✅ Dependencias de PHP y Node.js
- ✅ Compilación de assets
- ✅ Servidor de desarrollo en `http://localhost:8000`

**Credenciales de acceso:**
- **Admin**: `info@zapcms.net` / `Z4p#CmS-2025!Adm1n@Secure`
- **Usuario**: `usuario1@zapcms.net` / `Usr1#Z4p-2025!Cm$`

---

## Acerca del proyecto

zapCMS es un sistema de gestión de contenidos avanzado desarrollado con Laravel 12, diseñado para proporcionar una plataforma completa, moderna y escalable para la administración de contenido web. Este proyecto ha sido creado como Trabajo de Fin de Grado (TFG) utilizando las últimas tecnologías web y siguiendo las mejores prácticas de desarrollo, arquitectura limpia y principios SOLID.

## Tecnologías y stack tecnológico

### Backend
- **Laravel 12**: framework PHP moderno y robusto con las últimas características
- **PHP 8.2+**: aprovechando las últimas características del lenguaje y tipado estricto
- **MySQL 8.0+**: sistema de gestión de base de datos relacional optimizado
- **Laravel Sanctum**: autenticación segura para APIs y SPA
- **Laravel Pulse**: herramienta avanzada de monitoreo de rendimiento en tiempo real
- **Laravel Pint**: herramienta de formateo de código PHP según estándares PSR-12
- **Laravel Breeze**: scaffolding de autenticación y estructura básica
- **Laravel Sail**: entorno de desarrollo con Docker

### Frontend y UI/UX
- **Tailwind CSS 3.x**: framework CSS utility-first para diseño responsivo y moderno
- **Alpine.js 3.x**: framework JavaScript ligero para interactividad reactiva
- **Vite 6.x**: herramienta de compilación rápida de assets con HMR
- **TinyMCE 7.x**: editor WYSIWYG avanzado con soporte completo para Markdown
- **Concurrently**: ejecución simultánea de múltiples procesos de desarrollo

### Seguridad y autenticación
- **Google2FA (pragmarx/google2fa-laravel)**: autenticación de dos factores segura
- **Spatie Cookie Consent**: gestión de consentimiento de cookies conforme GDPR
- **Intervention Image**: procesamiento y optimización de imágenes
- **Jenssegers Agent**: detección avanzada de dispositivos y navegadores

### API y documentación
- **L5-Swagger (darkaonline/l5-swagger)**: documentación automática de API con OpenAPI 3.0
- **Swagger UI**: interfaz interactiva para testing de API
- **API RESTful**: endpoints completamente documentados y versionados

### Desarrollo y testing
- **PHPUnit 11.x**: framework de testing con cobertura completa
- **Mockery**: librería de mocking para tests unitarios
- **Laravel Pail**: herramienta de logging y debugging avanzada
- **Faker**: generación de datos de prueba realistas

## Características principales

### Sistema de gestión de contenidos avanzado

#### Blog completo y profesional
- **Creación, edición y eliminación de entradas** con editor WYSIWYG avanzado
- **Sistema de categorías y etiquetas** para organización flexible del contenido
- **Sistema de comentarios inteligente** con moderación automática y manual
  - Activación/desactivación por entrada individual
  - Sistema de aprobación y moderación de comentarios
  - Detección automática de spam
  - Gestión de comentaristas confiables
- **Páginas estáticas dinámicas** con gestión completa desde el panel
- **Editor TinyMCE integrado** con soporte completo para Markdown y HTML
- **Sistema de borradores** para contenido en desarrollo
- **Programación de publicaciones** con fechas futuras

#### Gestión avanzada de medios
- **Subida de imágenes optimizada** con redimensionamiento automático
- **Gestión de avatares de usuario** con recorte automático
- **Optimización automática de imágenes** para web
- **Soporte para múltiples formatos** de imagen

### Interfaz de usuario y experiencia

#### Panel de administración profesional
- **Dashboard intuitivo** con métricas en tiempo real
- **Diseño responsivo completo** adaptable a todos los dispositivos
- **Modo claro/oscuro automático** que respeta las preferencias del sistema
- **Componentes UI reutilizables** con diseño consistente
- **Navegación modular** con menús contextuales
- **Breadcrumbs dinámicos** para mejor orientación

#### Experiencia de usuario optimizada
- **Interfaz limpia y moderna** siguiendo principios de UX
- **Carga rápida de páginas** con optimización de assets
- **Transiciones suaves** y animaciones CSS
- **Feedback visual inmediato** para todas las acciones
- **Tooltips informativos** y ayuda contextual

### Seguridad y gestión de usuarios

#### Autenticación robusta y segura
- **Sistema de login y registro** con validación avanzada
- **Autenticación de dos factores (2FA)** con Google Authenticator
- **Verificación de email obligatoria** para nuevos registros
- **Gestión de contraseñas segura** con políticas de complejidad
- **Tokens de recuperación** para casos de emergencia

#### Control de acceso y permisos
- **Sistema de roles** (administrador y usuario)
- **Políticas de autorización granulares** usando Laravel Policies
- **Gestión completa de usuarios** desde el panel de administración
- **Auditoría de acciones** con logs detallados

### Características SEO y optimización

#### SEO avanzado y completo
- **Panel de control SEO dedicado** con análisis automático
- **Meta títulos y descripciones personalizables** para cada página/post
- **Generación automática de meta tags** cuando no se especifican
- **URLs canónicas** para evitar contenido duplicado
- **Meta robots configurables** (index/noindex, follow/nofollow)
- **Análisis de contenido SEO** con sugerencias automáticas
- **Vista previa SERP** en tiempo real durante la edición
- **Verificador de enlaces rotos** automático
- **Optimización de longitud** de títulos y descripciones

#### Sitemaps y robots
- **Sitemap XML dinámico** generado automáticamente
- **Robots.txt dinámico** configurable desde el panel
- **Exclusión automática** de contenido no publicado
- **Soporte para múltiples tipos de contenido** en sitemap

#### Schema.org y datos estructurados
- **Generación automática de JSON-LD** para posts y páginas
- **Datos estructurados** para mejor indexación
- **Open Graph tags** completos para redes sociales
- **Twitter Card tags** optimizados

### API RESTful completa

#### Endpoints documentados y versionados
- **API RESTful v1** completamente funcional
- **Documentación interactiva** con Swagger UI
- **Autenticación mediante tokens** Laravel Sanctum
- **Endpoints para posts, comentarios, categorías y páginas**
- **Respuestas JSON estandarizadas** con códigos HTTP apropiados

#### Gestión y monitoreo de API
- **Panel de gestión de API** dedicado en administración
- **Habilitación/deshabilitación global** de la API
- **Gestión de tokens de acceso** con permisos granulares
- **Logs detallados de peticiones API** con filtrado avanzado
- **Métricas de uso** y estadísticas de endpoints
- **Rate limiting** configurable para prevenir abuso

### Analíticas y métricas avanzadas

#### Sistema de métricas completo
- **Tracking automático de visitas** sin cookies invasivas
- **Métricas detalladas por página y post** individual
- **Análisis de dispositivos** (móvil, tablet, escritorio)
- **Estadísticas de navegadores** y sistemas operativos
- **Tiempo de permanencia** en páginas
- **Detección de visitas únicas** por sesión
- **Exportación de datos** en formato CSV

#### Dashboard de analíticas
- **Gráficos interactivos** con datos en tiempo real
- **Filtrado por rangos de fechas** personalizables
- **Top de páginas más visitadas** con métricas detalladas
- **Análisis de tráfico** por fuentes de referencia
- **Métricas de rendimiento** integradas con Laravel Pulse

### Internacionalización y traducciones

#### Sistema multilingüe completo
- **Soporte multilingüe nativo** con Laravel
- **Editor de traducciones** integrado en el panel de administración
- **Gestión de idiomas** desde la interfaz web
- **Traducciones en tiempo real** sin necesidad de archivos
- **Importación/exportación** de traducciones
- **Detección automática** del idioma preferido del usuario

### Monitoreo y rendimiento

#### Laravel Pulse integrado
- **Monitoreo en tiempo real** del rendimiento de la aplicación
- **Métricas de base de datos** y consultas lentas
- **Tracking de jobs y colas** de trabajo
- **Monitoreo de memoria** y uso de CPU
- **Alertas automáticas** para problemas de rendimiento

#### Optimización y caching
- **Caching inteligente** de consultas frecuentes
- **Optimización de imágenes** automática
- **Minificación de assets** en producción
- **CDN ready** para distribución global

## Arquitectura y desarrollo

### Patrones de diseño y arquitectura
- **Patrón MVC** con separación clara de responsabilidades
- **Principios SOLID** aplicados en todo el código
- **Repository Pattern** para abstracción de datos
- **Service Layer** para lógica de negocio compleja
- **Policy-based Authorization** para control de acceso
- **Event-Driven Architecture** para acciones asíncronas

### Base de datos y migraciones
- **Sistema de migraciones versionado** con control granular
- **Seeders inteligentes** para datos de prueba
- **Factories completos** para testing
- **Relaciones Eloquent optimizadas** con eager loading
- **Índices de base de datos** para consultas eficientes

### Testing y calidad de código
- **Tests automatizados completos** con PHPUnit
- **Cobertura de tests** para funcionalidades críticas
- **Tests de integración** para flujos completos
- **Tests de API** para todos los endpoints
- **Factories y mocking** para datos de prueba

## Requisitos del sistema

### Requisitos mínimos
- **PHP 8.2 o superior** con extensiones requeridas
- **Composer 2.0+** para gestión de dependencias
- **Node.js 18+ y NPM** para compilación de assets
- **MySQL 8.0 o PostgreSQL 14+** como base de datos
- **Servidor web** compatible con PHP (Apache, Nginx)
- **Al menos 512MB de memoria RAM** para PHP

### Extensiones PHP requeridas
- BCMath, Ctype, Fileinfo, JSON, Mbstring
- OpenSSL, PDO, Tokenizer, XML, GD
- Curl, Zip, Intl (recomendadas)

### Requisitos recomendados
- **1GB+ de memoria RAM** para mejor rendimiento
- **SSD** para almacenamiento rápido
- **Redis** para caching avanzado
- **Supervisor** para gestión de colas

## Instalación completa

### 🚀 Instalación automática (Recomendada)

zapCMS incluye un script de instalación automática que configura todo el entorno de desarrollo en un solo comando:

```bash
# Descargar y extraer zapCMS
unzip source_code.zip
cd CMS-TFG

# Instalación automática completa
sh setup-local.sh
```

**¿Qué hace el script `setup-local.sh`?**
- ✅ Verifica requisitos del sistema (PHP, Composer, extensiones)
- ✅ Instala dependencias de PHP automáticamente
- ✅ Configura archivo `.env` con valores por defecto
- ✅ Configura base de datos SQLite (sin configuración adicional)
- ✅ Ejecuta migraciones y seeders con datos de ejemplo
- ✅ Instala dependencias de Node.js
- ✅ Compila assets para producción
- ✅ Configura enlaces de almacenamiento
- ✅ Limpia caché y optimiza la aplicación
- ✅ **Inicia el servidor automáticamente**

**Instalaciones limpias vs existentes:**
- **Instalación limpia**: Todo se configura automáticamente sin preguntas
- **Instalación existente**: Opciones interactivas para preservar datos

### 🛠️ Servidor de desarrollo

Una vez instalado, puedes usar el script de desarrollo optimizado:

```bash
# Iniciar servidor de desarrollo completo
sh dev-serve.sh
```

**¿Qué hace el script `dev-serve.sh`?**
- 🚀 Inicia el servidor Laravel en `http://localhost:8000`
- 📦 Compila assets automáticamente (hot reload)
- 🔄 Procesa colas de trabajo en segundo plano
- 📋 Muestra logs en tiempo real
- ⚡ Reinicio automático cuando cambias archivos

**Acceso a la aplicación:**
- **Frontend**: `http://localhost:8000`
- **Panel de administración**: `http://localhost:8000/admin`
- **Documentación API**: `http://localhost:8000/docs`

**Credenciales por defecto:**
- **Administrador**: `admin@zapcms.net` / `password`
- **Usuario demo**: `usuario1@zapcms.net` / `password`

### 📋 Instalación manual (Avanzada)

Si prefieres configurar manualmente cada paso:

1. **Clonar el repositorio:**
   ```bash
   git clone https://github.com/[usuario]/zapCMS.git
   cd zapCMS
   ```

2. **Instalar dependencias de PHP:**
   ```bash
   composer install --optimize-autoloader
   ```

3. **Configurar el entorno:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configurar la base de datos** en el archivo `.env`:
   ```env
   # Para SQLite (recomendado para desarrollo)
   DB_CONNECTION=sqlite
   DB_DATABASE=/ruta/completa/a/database/database.sqlite
   
   # Para MySQL (producción)
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=zapcms
   DB_USERNAME=tu_usuario
   DB_PASSWORD=tu_contraseña
   ```

5. **Crear base de datos SQLite:**
   ```bash
   touch database/database.sqlite
   ```

6. **Ejecutar migraciones y seeders:**
   ```bash
   php artisan migrate --seed
   ```

7. **Configurar almacenamiento:**
   ```bash
   php artisan storage:link
   ```

8. **Instalar dependencias de Node.js:**
   ```bash
   npm install
   ```

9. **Compilar assets:**
   ```bash
   npm run build
   ```

10. **Iniciar el servidor:**
    ```bash
    php artisan serve
    ```

### Desarrollo con Docker (Laravel Sail)

Para un entorno de desarrollo completamente aislado:

```bash
# Instalar dependencias
composer install

# Iniciar contenedores
./vendor/bin/sail up -d

# Ejecutar migraciones
./vendor/bin/sail artisan migrate --seed

# Instalar dependencias de frontend
./vendor/bin/sail npm install

# Compilar assets
./vendor/bin/sail npm run dev
```

### Configuración de producción

1. **Optimizar para producción:**
   ```bash
   composer install --no-dev --optimize-autoloader
   npm run build
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

2. **Configurar variables de entorno:**
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://tu-dominio.com
   ```

3. **Configurar colas de trabajo:**
   ```bash
   php artisan queue:work --daemon
   ```

## Configuración avanzada

### Autenticación de dos factores

zapCMS incluye soporte completo para 2FA:

1. Los usuarios pueden activar 2FA desde su perfil
2. Generación de códigos QR para Google Authenticator
3. Códigos de recuperación para emergencias
4. Desactivación segura con verificación

### Gestión de API

Para configurar la API:

1. **Habilitar la API** desde el panel de administración
2. **Generar tokens** para usuarios específicos
3. **Configurar permisos** granulares por token
4. **Monitorear uso** mediante logs detallados

### Optimización SEO

Para maximizar el SEO:

1. **Configurar meta tags** para cada página/post
2. **Generar sitemap** automáticamente
3. **Analizar contenido** con herramientas integradas
4. **Verificar enlaces** periódicamente

### Métricas y analíticas

Para habilitar el tracking:

1. Las visitas se registran automáticamente
2. **Configurar retención** de datos en settings
3. **Exportar métricas** en formato CSV
4. **Analizar tendencias** en el dashboard

## Scripts de desarrollo

zapCMS incluye varios scripts optimizados para diferentes flujos de trabajo:

### 🚀 Scripts principales

```bash
# Instalación automática completa (solo primera vez)
sh setup-local.sh

# Servidor de desarrollo completo con hot reload
sh dev-serve.sh

# Servidor simple (solo Laravel)
php artisan serve
```

### 📦 Scripts de assets

```bash
# Compilación para desarrollo (con watch)
npm run dev

# Compilación para producción (optimizada)
npm run build

# Compilación con hot module replacement
npm run dev -- --host
```

### 🧪 Scripts de testing

```bash
# Todos los tests
php artisan test

# Tests con cobertura detallada
php artisan test --coverage

# Tests específicos por filtro
php artisan test --filter=PageTest
php artisan test --filter=ApiManagementTest

# Tests con información detallada
php artisan test --verbose
```

### 🔧 Scripts de mantenimiento

```bash
# Formateo de código PHP (PSR-12)
./vendor/bin/pint

# Limpiar caché completo
php artisan optimize:clear

# Optimizar para producción
php artisan optimize

# Generar documentación API
php artisan l5-swagger:generate

# Generar sitemap
php artisan sitemap:generate
```

### 📊 Scripts de base de datos

```bash
# Migraciones frescas con seeders
php artisan migrate:fresh --seed

# Solo migraciones
php artisan migrate

# Rollback de migraciones
php artisan migrate:rollback

# Ejecutar seeders específicos
php artisan db:seed --class=ContentSeeder
```

### ⚙️ Detalles de los scripts principales

**`setup-local.sh`** - Instalación automática:
- Detecta automáticamente si es instalación limpia o existente
- Configura base de datos SQLite por defecto (sin configuración)
- Instala todas las dependencias automáticamente
- Configura correo electrónico funcional
- Inicia servidor automáticamente al finalizar
- Manejo inteligente de errores con alternativas

**`dev-serve.sh`** - Servidor de desarrollo:
- Ejecuta múltiples procesos en paralelo
- Servidor Laravel con hot reload
- Compilación automática de assets
- Procesamiento de colas en segundo plano
- Logs en tiempo real de la aplicación
- Reinicio automático en cambios de código

## Testing y calidad

### Ejecución de tests

```bash
# Todos los tests
php artisan test

# Tests específicos
php artisan test --filter=PageTest
php artisan test --filter=ApiManagementTest

# Tests con información detallada
php artisan test --verbose

# Tests de API específicos
./run_api_log_tests.sh
```

### Cobertura de tests

El proyecto incluye tests para:
- ✅ Gestión de páginas y posts
- ✅ Sistema de usuarios y autenticación
- ✅ Autenticación de dos factores
- ✅ Gestión de traducciones
- ✅ API RESTful completa
- ✅ Sistema de métricas
- ✅ Gestión de comentarios

## Estructura del proyecto

```
zapCMS/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/           # Controladores del panel de administración
│   │   ├── Api/V1/          # Controladores de API versionada
│   │   ├── Auth/            # Controladores de autenticación
│   │   └── Blog/            # Controladores del blog público
│   ├── Models/              # Modelos Eloquent
│   ├── Policies/            # Políticas de autorización
│   ├── Services/            # Servicios de lógica de negocio
│   └── View/                # View Composers
├── database/
│   ├── migrations/          # Migraciones versionadas
│   ├── seeders/             # Seeders para datos iniciales
│   └── factories/           # Factories para testing
├── resources/
│   ├── views/
│   │   ├── admin/           # Vistas del panel de administración
│   │   ├── blog/            # Vistas del blog público
│   │   ├── components/      # Componentes Blade reutilizables
│   │   └── layouts/         # Layouts base
│   ├── css/                 # Estilos Tailwind CSS
│   └── js/                  # JavaScript y Alpine.js
├── routes/
│   ├── web.php              # Rutas web principales
│   ├── api.php              # Rutas de API
│   └── auth.php             # Rutas de autenticación
├── tests/
│   ├── Feature/             # Tests de integración
│   └── Unit/                # Tests unitarios
└── lang/                    # Archivos de traducción
```

## Convenciones y estándares

### Código PHP
- **PSR-12** para estilo de código
- **Tipado estricto** en todos los archivos nuevos
- **Documentación PHPDoc** completa
- **Principios SOLID** aplicados consistentemente

### Base de datos
- **Nombres en inglés** para tablas y columnas
- **Migraciones versionadas** con prefijos numéricos
- **Índices optimizados** para consultas frecuentes

### Frontend
- **Componentes reutilizables** con Blade
- **Clases Tailwind** organizadas y consistentes
- **Alpine.js** para interactividad reactiva
- **Accesibilidad** siguiendo estándares WCAG

## Seguridad

### Medidas implementadas
- **Validación de entrada** en todos los formularios
- **Protección CSRF** en todas las peticiones
- **Sanitización de datos** antes del almacenamiento
- **Rate limiting** en API y formularios
- **Headers de seguridad** configurados
- **Validación de archivos** subidos

### Recomendaciones de producción
- Usar HTTPS en producción
- Configurar firewall apropiado
- Mantener dependencias actualizadas
- Realizar backups regulares
- Monitorear logs de seguridad

## Contribución y desarrollo

### Flujo de trabajo
1. Fork del repositorio
2. Crear rama feature/bugfix
3. Implementar cambios con tests
4. Ejecutar suite de tests completa
5. Crear Pull Request con descripción detallada

### Estándares de contribución
- Tests obligatorios para nuevas funcionalidades
- Documentación actualizada
- Código formateado con Pint
- Commits descriptivos siguiendo convenciones

## Soporte y documentación

### Recursos disponibles
- **Documentación completa** en el repositorio
- **API interactiva** en `/docu`
- **Tests como documentación** de funcionalidades
- **Comentarios detallados** en el código

### Solución de problemas

#### Problemas con scripts de instalación

**Error: "PHP no encontrado" o "Composer no encontrado"**
```bash
# Verificar instalación de PHP
php --version

# Verificar instalación de Composer
composer --version

# En macOS con Homebrew
brew install php composer

# En Ubuntu/Debian
sudo apt install php php-cli composer
```

**Error: "Extensiones PHP faltantes"**
```bash
# Verificar extensiones instaladas
php -m

# Instalar extensiones comunes (Ubuntu/Debian)
sudo apt install php-mbstring php-xml php-curl php-zip php-gd php-sqlite3

# En macOS con Homebrew
brew install php@8.2
```

**Error: "No se pueden compilar los assets"**
```bash
# Verificar Node.js y npm
node --version
npm --version

# Limpiar caché de npm
npm cache clean --force

# Reinstalar dependencias
rm -rf node_modules package-lock.json
npm install
```

**Error: "Base de datos no accesible"**
```bash
# Para SQLite, verificar permisos
touch database/database.sqlite
chmod 664 database/database.sqlite

# Para MySQL, verificar conexión
php artisan tinker
>>> DB::connection()->getPdo();
```

#### Problemas con el servidor de desarrollo

**Puerto 8000 ya en uso**
```bash
# Usar puerto diferente
php artisan serve --port=8080

# O modificar dev-serve.sh para usar otro puerto
```

**Assets no se actualizan**
```bash
# Limpiar caché de Vite
rm -rf node_modules/.vite
npm run dev
```

**Colas no procesan trabajos**
```bash
# Verificar configuración de colas
php artisan queue:work --verbose

# Reiniciar supervisor (si está configurado)
sudo supervisorctl restart all
```

#### Comandos de diagnóstico

```bash
# Verificar estado general del sistema
php artisan about

# Verificar configuración
php artisan config:show

# Verificar rutas
php artisan route:list

# Verificar migraciones pendientes
php artisan migrate:status

# Limpiar todo el caché
php artisan optimize:clear
```

#### Logs y debugging

- **Logs de aplicación**: `storage/logs/laravel.log`
- **Logs de servidor web**: Consultar configuración del servidor
- **Logs de base de datos**: Habilitar `DB_LOG=true` en `.env`
- **Debug mode**: Configurar `APP_DEBUG=true` en `.env` (solo desarrollo)

## Licencia

Este proyecto es software de código abierto bajo la [Licencia MIT](https://opensource.org/licenses/MIT).

## Créditos y agradecimientos

Desarrollado como Trabajo de Fin de Grado utilizando:
- Laravel Framework y su ecosistema
- Tailwind CSS para el diseño
- Alpine.js para interactividad
- Comunidad open source por las librerías utilizadas

---

**zapCMS** - Sistema de gestión de contenidos moderno y completo

## 📚 Documentación API con Swagger

### Acceso a la Documentación
La documentación interactiva de la API está disponible en: `/docu`

### Autenticación en Swagger

#### 1. Generar Token de Prueba
```bash
php artisan tinker --execute="echo 'TOKEN: ' . App\Models\User::first()->createToken('api-test')->plainTextToken . PHP_EOL;"
```

#### 2. Configurar Autenticación en Swagger UI
1. Ve a `/docu` en tu navegador
2. Busca el botón **"Authorize"** (🔒) en la parte superior
3. Haz clic en "Authorize"
4. En el campo de `bearerAuth`, pega **SOLO el token** (sin "Bearer ")
5. Haz clic en "Authorize" y luego "Close"

#### 3. Verificar Autenticación
- Los endpoints mostrarán un candado cerrado 🔒
- Las llamadas curl deberían incluir: `-H 'Authorization: Bearer TOKEN'`

#### 4. Verificación Automática
- El sistema ahora incluye JavaScript personalizado que automáticamente:
  - Intercepta todas las llamadas de Swagger UI
  - Agrega el header `Authorization: Bearer TOKEN` 
  - Actualiza los comandos curl mostrados en tiempo real
- Si no funciona automáticamente, abre la consola del navegador para ver los logs del sistema

### Endpoints Disponibles
- `GET /api/v1/posts` - Listar posts
- `POST /api/v1/posts` - Crear post
- `GET /api/v1/posts/{id}` - Ver post
- `PUT /api/v1/posts/{id}` - Actualizar post
- `DELETE /api/v1/posts/{id}` - Eliminar post
- `GET /api/v1/posts/{id}/comments` - Comentarios de un post
- `POST /api/v1/posts/{id}/comments` - Crear comentario

### Troubleshooting
- **Error 401 Unauthorized**: Verifica que el token esté configurado en "Authorize"
- **Token expirado**: Genera un nuevo token con el comando anterior
- **Curl sin Authorization**: 
  - Verifica que el botón "Authorize" esté configurado
  - Abre la consola del navegador (F12) y busca mensajes de "Swagger Auth Fix"
  - Recarga la página después de configurar la autorización
- **JavaScript no funciona**: 
  - Verifica que no hay bloqueadores de JavaScript
  - Comprueba que la vista personalizada se está cargando en `resources/views/vendor/l5-swagger/index.blade.php`
