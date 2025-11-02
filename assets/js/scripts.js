/**
 * scripts.js - Funciones JavaScript para la aplicación de tareas
 * Maneja interacciones del usuario y confirmaciones
 */

// Esperar a que el DOM esté completamente cargado
document.addEventListener('DOMContentLoaded', function(){
  
  // Buscar todos los botones de eliminar en la página
  document.querySelectorAll('.btn-delete').forEach(function(btn){
    
    // Agregar evento click a cada botón de eliminar
    btn.addEventListener('click', function(e){
      // Prevenir el comportamiento predeterminado del enlace
      e.preventDefault();
      
      // Obtener el ID de la tarea del atributo data-id
      var id = this.getAttribute('data-id');
      
      // Mostrar diálogo de confirmación con SweetAlert2
      Swal.fire({
        title: '¿Eliminar tarea?',
        text: 'Esta acción no se puede deshacer.',
        icon: 'warning',                    // Ícono de advertencia
        showCancelButton: true,             // Mostrar botón cancelar
        confirmButtonText: 'Sí, eliminar',  // Texto botón confirmar
        cancelButtonText: 'Cancelar'        // Texto botón cancelar
      }).then(function(result){
        // Si el usuario confirma la eliminación
        if (result.isConfirmed) {
          // Redirigir a la página de eliminar con el ID de la tarea
          // encodeURIComponent asegura que el ID sea URL-safe
          window.location = 'eliminar_tarea.php?id=' + encodeURIComponent(id);
        }
      });
    });
  });
});
