<!-- Vista para el formulario de registro de cambio de tóner -->
<div class="contenedor">
    <div class="card">
        <form method="POST" action="<?php echo BASE_URL; ?>cambio-toner/crear" class="formulario">
            <h1>Registrar Cambio de Tóner</h1>

            <?php if (!empty($mensaje)): ?>
                <div class="alert alert-danger"><?php echo $mensaje; ?></div>
            <?php endif; ?>
            
            <div class="form-group" id="form-impresora">  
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
                <label>Modelos de Tóner (puedes agregar varios)</label>
                <?php
                    // Construir opciones una sola vez para clonar en JS
                    $tonerOptions = '';
                    foreach($toners as $toner){
                        $tonerOptions .= '<option value="'. $toner['idToner'] .'">'. htmlspecialchars($toner['modeloToner']) .'</option>';
                    }
                ?>

                <div id="toner-rows">
                    <div class="toner-row">
                        <select name="idToner[]" class="form-control select-toner" required>
                            <option value="">-- Elija un modelo de tóner --</option>
                            <?php echo $tonerOptions; ?>
                        </select>
                        <input type="number" name="cantidad[]" class="form-control cantidad-input" value="1" min="1" style="width:100px; display:inline-block; margin-left:8px;">
                        <button type="button" class="btn btn-danger btn-remove-row" style="margin-left:8px;">Eliminar</button>
                    </div>
                </div>

                <div style="margin-top:8px;">
                    <button type="button" id="btn-add-toner" class="btn btn-secondary">Agregar Tóner</button>
                </div>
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


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {

    // --- SELECCIÓN DE ELEMENTOS ---
    const $selectImpresora = $('#selectImpresora');
    const $selectToner =  $('#selectToner'); 
    const $fechaInput = $('#fechaCambio');
    const $btnPdf = $('#btn-generar-pdf');

    // --- INICIALIZACIÓN DE SELECT2 ---
    $selectImpresora.select2({
        placeholder: '-- Busque y seleccione una impresora --',
        allowClear: true,
        width: '100%'
    });


    // --- FUNCIÓN PARA ACTUALIZAR LA URL DEL PDF ---
    function actualizarUrlPdf() {
        const idEquipo = $selectImpresora.val();
        const idToner = $selectToner.val();
        const fecha = $fechaInput.val();
        

        if (idEquipo && idToner && fecha && $btnPdf.is(':visible')) {
            const baseUrl = '<?php echo BASE_URL; ?>';
            
            $btnPdf.attr('href', `${baseUrl}cambio-toner/generar-pdf?equipo=${idEquipo}&toner=${idToner}&fecha=${fecha}`);
        } else {
            $btnPdf.attr('href', '#');
        }
    }
    
    // --- 4. ASIGNACIÓN DE EVENTOS ---
    
    // Evento principal cuando el valor de Select2 cambia
    $selectImpresora.on('change', function() {
        
        const $opcionSeleccionada = $(this).find('option:selected');
        
        
        if (!$opcionSeleccionada.val()) {
           
            $selectToner.val('');
            $btnPdf.hide();
            actualizarUrlPdf(); 
            return;
        }

        // Lógica para auto-seleccionar el tóner
        const idTonerCompatible = $opcionSeleccionada.data('id-toner') || '';
        $selectToner.val(idTonerCompatible);

        // Lógica para mostrar/ocultar el botón PDF
        const ubicacion = $opcionSeleccionada.data('ubicacion') || '';
        if (ubicacion.toLowerCase() === 'torre empresarial') {
            $btnPdf.show(); 
        } else {
            $btnPdf.hide(); 
        }
        
        
        actualizarUrlPdf();
    });
    
    // Eventos secundarios que solo necesitan actualizar la URL
    $selectToner.on('change', actualizarUrlPdf);
    $fechaInput.on('change', actualizarUrlPdf);
});
</script>