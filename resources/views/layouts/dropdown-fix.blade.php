{{-- 
  Este archivo contiene scripts y estilos específicos para solucionar 
  los problemas con los menús desplegables en producción 
--}}

<style>
    /* Asegura que los elementos con x-cloak estén ocultos hasta que Alpine.js se inicialice */
    [x-cloak] {
        display: none !important;
    }

    /* Elimina la clase dropdown-hidden que puede estar causando problemas */
    .dropdown-hidden {
        display: block !important;
    }

    /* Asegura que los menús desplegables se muestren correctamente cuando estén abiertos */
    [x-show="open"] {
        display: block;
    }

    /* Para cuando Alpine.js ya ha procesado el elemento, revertimos a su comportamiento normal */
    [x-show="open"][aria-hidden="true"] {
        display: none !important;
    }
</style>

<script>
    // Script para garantizar que los menús desplegables funcionen correctamente
    document.addEventListener('DOMContentLoaded', function() {
        // Eliminar la clase dropdown-hidden de todos los menús desplegables
        document.querySelectorAll('.dropdown-hidden').forEach(function(el) {
            el.classList.remove('dropdown-hidden');
            // Agregar x-cloak si no lo tiene
            if (!el.hasAttribute('x-cloak')) {
                el.setAttribute('x-cloak', '');
            }
        });

        // Observador de mutaciones para detectar cuando Alpine.js procesa los elementos
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.attributeName === 'aria-hidden') {
                    const target = mutation.target;
                    if (target.getAttribute('aria-hidden') === 'false' && target.hasAttribute('x-show')) {
                        target.style.display = 'block';
                    }
                }
            });
        });

        // Aplicar el observador a todos los elementos con x-show
        document.querySelectorAll('[x-show]').forEach(function(el) {
            observer.observe(el, { attributes: true });
        });
    });
</script>
