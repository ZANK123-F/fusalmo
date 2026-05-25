    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
       
        function mostrarToast(mensaje, tipo = 'success') {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });
            
            Toast.fire({
                icon: tipo,
                title: mensaje
            });
        }

     
        async function confirmarEliminar(mensaje = '¿Está seguro de que desea eliminar este elemento?') {
            const result = await Swal.fire({
                title: '¿Estás seguro?',
                text: mensaje,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2D0E5A',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            });
            return result.isConfirmed;
        }

       
        function mostrarExito(mensaje, titulo = '¡Éxito!') {
            Swal.fire({
                icon: 'success',
                title: titulo,
                text: mensaje,
                confirmButtonColor: '#2D0E5A'
            });
        }

    
        function mostrarError(mensaje, titulo = 'Error') {
            Swal.fire({
                icon: 'error',
                title: titulo,
                text: mensaje,
                confirmButtonColor: '#2D0E5A'
            });
        }

  
        function abrirModal(id) {
            document.getElementById(id).classList.add('activo');
        }

        function cerrarModal(id) {
            document.getElementById(id).classList.remove('activo');
        }

     
        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) {
                    overlay.classList.remove('activo');
                }
            });
        });
    </script>
</body>
</html>
