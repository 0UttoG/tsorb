import './bootstrap';
import '../css/app.css';

// Importing Alpine.js for reactive components
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


// =========== LÓGICA DE PESTAÑAS DEL DASHBOARD ===========
// Este script se ejecutará cuando la página esté lista (DOMContentLoaded).
document.addEventListener('DOMContentLoaded', function () {
            
    // 1. Seleccionar todos los "botones" (tarjetas) y "paneles" (tablas)
    // Se comprueba si existen antes de añadir eventos, para no dar error en otras páginas
    const cardTriggers = document.querySelectorAll('.stat-card-trigger');
    const tablePanels = document.querySelectorAll('.tabla-panel');

    // 2. Si encontramos los triggers, añadimos la lógica
    // Esto evita errores en páginas que no tengan estas tarjetas
    if (cardTriggers.length > 0 && tablePanels.length > 0) {
        
        // 3. Definir las clases de estilo que usaremos
        const activeCardClass = 'border-indigo-600'; // Borde de la tarjeta activa
        const inactiveCardClass = 'border-transparent'; // Borde de la tarjeta inactiva (transparente para no mover el layout)

        // 4. Añadir el evento de clic a CADA tarjeta
        cardTriggers.forEach(card => {
            card.addEventListener('click', function () {
                
                // Obtener el ID de la tabla objetivo desde el atributo 'data-target-table'
                const targetTableId = this.getAttribute('data-target-table');

                // --- A. Actualizar las Tarjetas (Estilo Activo) ---
                
                // Primero, poner todas las tarjetas como "inactivas"
                cardTriggers.forEach(c => {
                    c.classList.remove(activeCardClass);
                    c.classList.add(inactiveCardClass);
                });
                
                // Luego, poner la tarjeta clickeada como "activa"
                this.classList.add(activeCardClass);
                this.classList.remove(inactiveCardClass);

                // --- B. Mostrar/Ocultar las Tablas ---

                // Primero, ocultar TODOS los paneles de tablas
                tablePanels.forEach(panel => {
                    panel.classList.add('hidden');
                });

                // Luego, mostrar solo el panel objetivo
                const targetPanel = document.getElementById(targetTableId);
                if (targetPanel) {
                    targetPanel.classList.remove('hidden');
                }
            });
        });
    }
});