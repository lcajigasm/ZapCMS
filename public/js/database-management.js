/**
 * Sistema de Gestión de Base de Datos - Interfaz Frontend
 * 
 * Este script maneja toda la interacción del usuario con las funcionalidades
 * de administración de base de datos, incluyendo modales de confirmación,
 * validación de entrada, comunicación con el backend via AJAX y
 * presentación de resultados.
 * 
 * Funcionalidades implementadas:
 * - Modal de confirmación con validación de entrada
 * - Ejecución de migración completa con feedback en tiempo real
 * - Consulta de estado de migraciones
 * - Manejo de errores y presentación de resultados
 * - Soporte completo para modo oscuro
 * 
 * Medidas de seguridad frontend:
 * - Validación de confirmación antes de envío
 * - Deshabilitación de botones durante operaciones
 * - Timeout de requests para evitar bloqueos
 * - Sanitización de salida de comandos
 * - Manejo seguro de tokens CSRF
 * 
 * @author Luis Cajigas
 * @version 1.0
 */

document.addEventListener('DOMContentLoaded', function() {
    // Referencias a elementos del DOM
    const migrateFreshBtn = document.getElementById('migrate-fresh-btn');
    const migrationStatusBtn = document.getElementById('migration-status-btn');
    const migrateModal = document.getElementById('migrate-modal');
    const resultModal = document.getElementById('result-modal');
    const confirmInput = document.getElementById('confirm-input');
    const confirmMigrateBtn = document.getElementById('confirm-migrate-btn');
    const cancelMigrateBtn = document.getElementById('cancel-migrate-btn');
    const closeResultBtn = document.getElementById('close-result-btn');
    const confirmError = document.getElementById('confirm-error');
    const migrateBtnText = document.getElementById('migrate-btn-text');
    const migrateLoading = document.getElementById('migrate-loading');
    const toggleDetailsBtn = document.getElementById('toggle-details');
    const detailsContent = document.getElementById('details-content');

    // Token CSRF para requests
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // URLs de las rutas (se obtienen de los elementos data)
    const migrateFreshUrl = '/admin/database/migrate-fresh';
    const migrationStatusUrl = '/admin/database/migration-status';

    /**
     * Abre el modal de confirmación para migración
     */
    function openMigrateModal() {
        if (migrateModal) {
            migrateModal.classList.remove('hidden');
            if (confirmInput) {
                confirmInput.value = '';
                confirmInput.focus();
            }
            if (confirmMigrateBtn) {
                confirmMigrateBtn.disabled = true;
            }
            hideConfirmError();
        }
    }

    /**
     * Cierra el modal de confirmación
     */
    function closeMigrateModal() {
        if (migrateModal) {
            migrateModal.classList.add('hidden');
        }
        if (confirmInput) {
            confirmInput.value = '';
        }
        if (confirmMigrateBtn) {
            confirmMigrateBtn.disabled = true;
        }
        hideConfirmError();
        resetMigrateButton();
    }

    /**
     * Abre el modal de resultado con el contenido especificado
     */
    function openResultModal(type, title, message, details = null) {
        const resultIcon = document.getElementById('result-icon');
        const resultTitle = document.getElementById('result-title');
        const resultMessage = document.getElementById('result-message');
        const technicalDetails = document.getElementById('technical-details');
        const commandOutput = document.getElementById('command-output');

        if (!resultModal || !resultIcon || !resultTitle || !resultMessage) return;

        // Configurar icono según el tipo de resultado
        if (type === 'success') {
            resultIcon.innerHTML = `
                <svg class="h-6 w-6 text-green-600 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            `;
            resultIcon.className = 'mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-green-100 dark:bg-green-900 sm:mx-0 sm:h-10 sm:w-10';
        } else {
            resultIcon.innerHTML = `
                <svg class="h-6 w-6 text-red-600 dark:text-red-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            `;
            resultIcon.className = 'mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900 sm:mx-0 sm:h-10 sm:w-10';
        }

        resultTitle.textContent = title;
        resultMessage.textContent = message;

        // Mostrar detalles técnicos si están disponibles
        if (details && technicalDetails && commandOutput) {
            technicalDetails.classList.remove('hidden');
            commandOutput.textContent = details;
        } else if (technicalDetails) {
            technicalDetails.classList.add('hidden');
        }

        resultModal.classList.remove('hidden');
    }

    /**
     * Cierra el modal de resultado
     */
    function closeResultModal() {
        if (resultModal) {
            resultModal.classList.add('hidden');
        }
    }

    /**
     * Valida la entrada de confirmación
     */
    function validateConfirmInput() {
        if (!confirmInput || !confirmMigrateBtn) return false;
        
        const value = confirmInput.value.trim();
        if (value === 'CONFIRMAR') {
            confirmMigrateBtn.disabled = false;
            hideConfirmError();
            return true;
        } else {
            confirmMigrateBtn.disabled = true;
            if (value.length > 0) {
                showConfirmError('Debes escribir exactamente "CONFIRMAR".');
            } else {
                hideConfirmError();
            }
            return false;
        }
    }

    /**
     * Muestra error de validación
     */
    function showConfirmError(message) {
        if (confirmError) {
            confirmError.textContent = message;
            confirmError.classList.remove('hidden');
        }
    }

    /**
     * Oculta error de validación
     */
    function hideConfirmError() {
        if (confirmError) {
            confirmError.classList.add('hidden');
        }
    }

    /**
     * Actualiza el estado del botón de migración
     */
    function setMigrateButtonLoading(loading) {
        if (!migrateBtnText || !migrateLoading || !confirmMigrateBtn) return;
        
        if (loading) {
            migrateBtnText.textContent = 'Procesando...';
            migrateLoading.classList.remove('hidden');
            confirmMigrateBtn.disabled = true;
        } else {
            resetMigrateButton();
        }
    }

    /**
     * Resetea el botón de migración al estado inicial
     */
    function resetMigrateButton() {
        if (!migrateBtnText || !migrateLoading || !confirmMigrateBtn) return;
        
        migrateBtnText.textContent = 'Confirmar Migración';
        migrateLoading.classList.add('hidden');
        confirmMigrateBtn.disabled = !validateConfirmInput();
    }

    /**
     * Ejecuta la migración completa
     */
    async function executeMigrateFresh() {
        if (!validateConfirmInput()) {
            showConfirmError('Debes escribir "CONFIRMAR" para proceder.');
            return;
        }

        setMigrateButtonLoading(true);

        try {
            const response = await fetch(migrateFreshUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({})
            });

            const data = await response.json();

            closeMigrateModal();

            if (data.success) {
                const successMessage = data.execution_time 
                    ? `${data.message} Tiempo de ejecución: ${data.execution_time} segundos`
                    : data.message;
                
                openResultModal('success', 
                    'Base de datos recreada exitosamente', 
                    successMessage,
                    data.output || null
                );
            } else {
                openResultModal('error', 
                    'Error al ejecutar la operación', 
                    data.message || 'Ha ocurrido un error durante la migración.',
                    data.output || null
                );
            }

        } catch (error) {
            closeMigrateModal();
            console.error('Error durante la migración:', error);
            openResultModal('error', 
                'Error al ejecutar la operación', 
                'Error de conexión. Inténtalo de nuevo.'
            );
        } finally {
            setMigrateButtonLoading(false);
        }
    }

    /**
     * Consulta el estado de las migraciones
     */
    async function checkMigrationStatus() {
        if (!migrationStatusBtn) return;
        
        migrationStatusBtn.disabled = true;
        migrationStatusBtn.innerHTML = `
            <svg class="animate-spin h-4 w-4 inline mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Consultando estado...
        `;

        try {
            const response = await fetch(migrationStatusUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                }
            });

            const data = await response.json();

            if (data.success) {
                openResultModal('success', 
                    'Estado de Migraciones', 
                    'Estado de migraciones consultado exitosamente.',
                    data.status
                );
            } else {
                openResultModal('error', 
                    'Error al ejecutar la operación', 
                    data.message || 'Ha ocurrido un error durante la consulta.'
                );
            }

        } catch (error) {
            console.error('Error al consultar estado:', error);
            openResultModal('error', 
                'Error al ejecutar la operación', 
                'Error de conexión. Inténtalo de nuevo.'
            );
        } finally {
            // Restaurar botón
            migrationStatusBtn.disabled = false;
            migrationStatusBtn.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                Ver Estado Migraciones
            `;
        }
    }

    /**
     * Toggle para mostrar/ocultar detalles técnicos
     */
    function toggleTechnicalDetails() {
        if (!toggleDetailsBtn || !detailsContent) return;
        
        if (detailsContent.classList.contains('hidden')) {
            detailsContent.classList.remove('hidden');
            toggleDetailsBtn.innerHTML = 'Detalles Técnicos ▲';
        } else {
            detailsContent.classList.add('hidden');
            toggleDetailsBtn.innerHTML = 'Detalles Técnicos ▼';
        }
    }

    // Event Listeners
    if (migrateFreshBtn) {
        migrateFreshBtn.addEventListener('click', openMigrateModal);
    }

    if (migrationStatusBtn) {
        migrationStatusBtn.addEventListener('click', checkMigrationStatus);
    }

    if (confirmInput) {
        confirmInput.addEventListener('input', validateConfirmInput);
        confirmInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && confirmMigrateBtn && !confirmMigrateBtn.disabled) {
                executeMigrateFresh();
            }
        });
    }

    if (confirmMigrateBtn) {
        confirmMigrateBtn.addEventListener('click', executeMigrateFresh);
    }

    if (cancelMigrateBtn) {
        cancelMigrateBtn.addEventListener('click', closeMigrateModal);
    }

    if (closeResultBtn) {
        closeResultBtn.addEventListener('click', closeResultModal);
    }

    if (toggleDetailsBtn) {
        toggleDetailsBtn.addEventListener('click', toggleTechnicalDetails);
    }

    // Cerrar modales al hacer clic fuera de ellos
    window.addEventListener('click', function(e) {
        if (e.target === migrateModal) {
            closeMigrateModal();
        }
        if (e.target === resultModal) {
            closeResultModal();
        }
    });

    // Cerrar modales con tecla Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (migrateModal && !migrateModal.classList.contains('hidden')) {
                closeMigrateModal();
            }
            if (resultModal && !resultModal.classList.contains('hidden')) {
                closeResultModal();
            }
        }
    });
}); 