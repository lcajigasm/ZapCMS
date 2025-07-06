// Archivo para garantizar el correcto funcionamiento de los menús desplegables de Alpine.js
// Este script asegura que Alpine.js se inicialice correctamente y que los menús desplegables 
// funcionen tanto en desarrollo como en producción

document.addEventListener('alpine:init', () => {
    // Registrar un componente Alpine para los menús desplegables
    Alpine.data('dropdown', () => ({
        open: false,
        toggle() {
            this.open = !this.open;
        },
        close() {
            this.open = false;
        }
    }));

    // Forzar a Alpine a re-evaluar los menús desplegables después de que la página esté completamente cargada
    window.addEventListener('load', () => {
        document.querySelectorAll('[x-data]').forEach(el => {
            if (el.getAttribute('x-data').includes('{')) {
                Alpine.initTree(el);
            }
        });
    });
});

// Inicializar un MutationObserver para detectar cambios en el DOM y asegurar
// que los menús desplegables siempre se rendericen correctamente
document.addEventListener('DOMContentLoaded', () => {
    const observer = new MutationObserver((mutations) => {
        mutations.forEach(mutation => {
            if (mutation.type === 'attributes' && mutation.attributeName === 'x-show') {
                const target = mutation.target;
                if (target.hasAttribute('x-show') && target.getAttribute('x-show') === 'open') {
                    if (target.classList.contains('dropdown-hidden')) {
                        target.classList.remove('dropdown-hidden');
                    }
                }
            }
        });
    });

    // Observar cambios en los atributos de los elementos con x-show
    document.querySelectorAll('[x-show]').forEach(el => {
        observer.observe(el, { attributes: true });
    });
});
