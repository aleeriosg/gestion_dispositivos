<!-- Vista para el formulario de registro de cambio de tóner -->
<div class="contenedor">
    <div class="card">
        <form method="POST" action="<?php echo BASE_URL; ?>cambio-toner/crear" class="formulario">
            <h1>Registrar Cambio de Tóner</h1>

            <?php if (!empty($mensaje)): ?>
                <div class="alert alert-danger"><?php echo $mensaje; ?></div>
            <?php endif; ?>
            
            <div class="form-group">
                <label for="idEquipo">Seleccionar Impresora</label> 
                <select id="selectImpresora" name="idEquipo" class="form-control" required>
                    <option value="">-- Elija una impresora --</option>
                    <?php foreach($impresoras as $impresora): ?>
                        <option value="<?php echo $impresora['idEquipo']; ?>" data-id-toner="<?php echo $impresora['idTonerCompatible']?? ''; ?>" data-departamento="<?php echo htmlspecialchars($impresora['NombreDpto']); ?>" data-ubicacion="<?php echo htmlspecialchars($impresora['ubicacion']); ?>">
                            <?php echo htmlspecialchars($impresora['NombreEquipo']); ?> 
                            - <?php echo htmlspecialchars($impresora['etiqueta_inventario']); ?> - (<?php echo htmlspecialchars($impresora['NombreDpto']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="idToner">Seleccionar Modelo de Tóner</label>
                <select id="selectToner" name="idToner" class="form-control" required>
                    <option value="">-- Elija un modelo de tóner --</option>
                    <?php foreach($toners as $toner): ?>
                        <option value="<?php echo $toner['idToner']; ?>">
                            <?php echo htmlspecialchars($toner['modeloToner']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="fechaCambio">Fecha del Cambio</label>
                <input type="date" id="fechaCambio" name="fechaCambio" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Guardar Registro</button>
                <a href="<?php echo BASE_URL; ?>cambio-toner" class="btn btn-secondary">Cancelar</a>


                <!------- BOTÓN PARA GENERAR PDF (inicialmente oculto) ------>
                <a href="#" id="btn-generar-pdf" class="btn btn-secondary" style="display: none;" target="_blank">
                    Generar Salida
                </a>
            </div>

            
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // --- 1. SELECCIÓN DE ELEMENTOS DEL DOM (Usando los IDs correctos de tu HTML) ---
    const selectImpresora = document.getElementById('selectImpresora');
    const selectToner = document.getElementById('selectToner');
    const fechaInput = document.getElementById('fechaCambio');
    const btnPdf = document.getElementById('btn-generar-pdf');

    // --- 2. FUNCIÓN PARA MANEJAR TODOS LOS CAMBIOS ---
    // Esta función se llamará cada vez que se seleccione una impresora.
    function manejarCambioDeImpresora() {
        // Salir si algún elemento no existe para evitar errores
        if (!selectImpresora || !selectToner || !btnPdf) return;

        // Obtener la opción seleccionada
        const opcionSeleccionada = selectImpresora.options[selectImpresora.selectedIndex];
        
        // Si no se ha seleccionado una impresora válida, resetear todo
        if (!opcionSeleccionada || !opcionSeleccionada.value) {
            selectToner.value = "";
            btnPdf.style.display = 'none';
            btnPdf.href = '#';
            return;
        }

        // --- Lógica para auto-seleccionar el tóner ---
        const idTonerCompatible = opcionSeleccionada.dataset.idToner || '';
        selectToner.value = idTonerCompatible;

        // --- Lógica para mostrar/ocultar el botón PDF ---
        const ubicacion = opcionSeleccionada.dataset.ubicacion || '';
        if (ubicacion.toLowerCase() === 'torre empresarial') {
            btnPdf.style.display = 'inline-block';
        } else {
            btnPdf.style.display = 'none';
        }
        
        // --- Lógica para actualizar la URL del PDF (se llama al final) ---
        actualizarUrlPdf();
    }

    // --- 3. FUNCIÓN PARA ACTUALIZAR LA URL DEL PDF ---
    // Esta se llama cuando cambia la impresora, el tóner o la fecha.
    function actualizarUrlPdf() {
        if (!selectImpresora || !selectToner || !fechaInput || !btnPdf) return;

        const idEquipo = selectImpresora.value;
        const idToner = selectToner.value;
        const fecha = fechaInput.value;
        
        if (idEquipo && idToner && fecha && btnPdf.style.display !== 'none') {
            const baseUrl = '<?php echo BASE_URL; ?>';
            btnPdf.href = `${baseUrl}cambio-toner/generar-pdf?equipo=${idEquipo}&toner=${idToner}&fecha=${fecha}`;
        } else {
            // Si faltan datos o el botón está oculto, deshabilitar el enlace
            btnPdf.href = '#';
        }
    }
    
    // --- 4. ASIGNACIÓN DE EVENTOS ---
    
    // El evento principal que dispara toda la lógica
    selectImpresora.addEventListener('change', manejarCambioDeImpresora);
    
    // Eventos secundarios que solo necesitan actualizar la URL
    selectToner.addEventListener('change', actualizarUrlPdf);
    fechaInput.addEventListener('change', actualizarUrlPdf);
});
</script>