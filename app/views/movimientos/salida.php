<div class="contenedor">
    <div class="card">
        <form id="form-salida" method="POST" action="<?php echo BASE_URL; ?>movimientos/guardar-salida">
            <h1>Registrar Movimiento de Salida</h1>
            <p class="mensaje-opcional">Añada los equipos o tóners que saldrán del inventario para un departamento específico.</p><br>
            <!-- ===== SELECCIÓN DEL DEPARTAMENTO Y OBSERVACIONES ===== -->
            <div class="form-group-medio">
                <div class="half-width">
                    <label for="id_dpto_destino">Departamento de Destino</label>
                    <select id="id_dpto_destino" name="id_dpto_destino" class="form-control" required>
                        <option value="">-- Seleccione un departamento --</option>
                        <?php foreach($departamentos as $depto): ?>
                            <option value="<?php echo $depto['idDpto']; ?>" data-ubicacion="<?php echo htmlspecialchars($depto['ubicacion'] ?? ''); ?>"><?php echo htmlspecialchars($depto['NombreDpto']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="half-width">
                    <label for="observaciones">Observaciones (Opcional)</label>
                    <input type="text" id="observaciones" name="observaciones" class="form-control">
                </div>
            </div>
          

            <!-- ===== PANEL PARA AÑADIR ITEMS ===== -->
            <div class="add-panel">
                <label>Añadir a la Salida:</label>
                <div class="form-group-medio">
                    <div class="half-width">
                        <button type="button" id="show-equipo-adder" class="btn btn-secondary">Añadir Equipo</button>
                    </div>
                    <div class="half-width">
                        <button type="button" id="show-toner-adder" class="btn btn-secondary">Añadir Tóner</button>
                    </div>
                    
                </div>
                <div id="equipo-adder" class="item-adder" style="display:none;">
                    <select id="select-equipo" class="form-control">
                        <option value="">-- Seleccione un equipo --</option>
                        <?php foreach($equipos as $equipo): ?>
                            <option value="<?php echo $equipo['idEquipo']; ?>" data-nombre="<?php echo htmlspecialchars($equipo['NombreEquipo']); ?>"><?php echo htmlspecialchars($equipo['NombreEquipo']); ?> - <?php echo htmlspecialchars($equipo['etiqueta_inventario']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-action-adder">
                        <button type="button" id="add-equipo-btn" class="btn btn-primary">Añadir</button>
                    </div>
                </div>
                <div id="toner-adder" class="item-adder" style="display:none;">
                    <select id="select-toner" class="form-control">
                        <option value="">-- Seleccione un tóner --</option>
                        <?php foreach($toners as $toner): ?>
                            <option value="<?php echo $toner['idToner']; ?>" data-nombre="<?php echo htmlspecialchars($toner['modeloToner']); ?>"><?php echo htmlspecialchars($toner['modeloToner']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-action-adder">
                        <button type="button" id="add-toner-btn" class="btn btn-primary">Añadir</button>
                    </div>
                </div>
            </div>

            <!--------- LISTA DE ITEMS PARA LA SALIDA ------>
            <h2>Items en esta Salida</h2>
            <div class="card-contenido">
                <div class="table-container">
                    <table class="table">
                        <thead><tr><th>Tipo</th><th>Descripción</th><th>Cantidad</th><th>Acción</th></tr></thead>
                        <tbody id="lista-salida-body">
                            <!-- Filas añadidas dinámicamente -->
                        </tbody>
                    </table>

                </div>
                
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Guardar Salida</button>
                
                <!-- ===== BOTÓN PARA GENERAR PDF DE SALIDA (inicialmente oculto) ===== -->
                <a href="#" id="btn-generar-pdf-salida" class="btn btn-primary" style="display: none;" target="_blank">Generar Comprobante PDF</a>
                <a href="<?php echo BASE_URL; ?>dashboard" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Selectores de elementos
    const dptoSelect = document.getElementById('id_dpto_destino');
    const showEquipoBtn = document.getElementById('show-equipo-adder');
    const showTonerBtn = document.getElementById('show-toner-adder');
    const equipoAdder = document.getElementById('equipo-adder');
    const tonerAdder = document.getElementById('toner-adder');
    const selectEquipo = document.getElementById('select-equipo');
    const selectToner = document.getElementById('select-toner');
    const addEquipoBtn = document.getElementById('add-equipo-btn');
    const addTonerBtn = document.getElementById('add-toner-btn');
    const listaBody = document.getElementById('lista-salida-body');
    const btnPdf = document.getElementById('btn-generar-pdf-salida');

    // Mostrar/ocultar paneles para añadir
    showEquipoBtn.addEventListener('click', () => { equipoAdder.style.display = 'flex'; tonerAdder.style.display = 'none'; });
    showTonerBtn.addEventListener('click', () => { tonerAdder.style.display = 'flex'; equipoAdder.style.display = 'none'; });

    // Función para añadir un item a la tabla
    function addItem(type, id, nombre) {
        const existingRow = document.querySelector(`tr[data-id='${type}-${id}']`);
        if (existingRow) {
            const cantidadInput = existingRow.querySelector('.cantidad-input');
            cantidadInput.value = parseInt(cantidadInput.value) + 1;
        } else {
            const row = document.createElement('tr');
            row.dataset.id = `${type}-${id}`;

        
            row.innerHTML = `
                <td>${type.charAt(0).toUpperCase() + type.slice(1)}</td>
                <td>${nombre}</td>
                <td><input type="number" class="cantidad-input form-control" name="items[${type}-${id}][cantidad]" value="1" min="1" style="width: 80px;"></td>
                <td><button type="button" class="btn-danger-small btn-remove">Quitar</button></td>
                <input type="hidden" name="items[${type}-${id}][tipo]" value="${type}">
                <input type="hidden" name="items[${type}-${id}][id]" value="${id}">
                <input type="hidden" name="items[${type}-${id}][nombre]" value="${nombre}">
            `;
            listaBody.appendChild(row);
        }
        actualizarBotonPdf();
    }

    addEquipoBtn.addEventListener('click', () => {
        const option = selectEquipo.options[selectEquipo.selectedIndex];
        if (option.value) addItem('equipo', option.value, option.dataset.nombre);
    });

    addTonerBtn.addEventListener('click', () => {
        const option = selectToner.options[selectToner.selectedIndex];
        if (option.value) addItem('toner', option.value, option.dataset.nombre);
    });

    listaBody.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-remove')) {
            e.target.closest('tr').remove();
            actualizarBotonPdf();
        }
    });
    
    // Lógica para el PDF
    dptoSelect.addEventListener('change', actualizarBotonPdf);
    listaBody.addEventListener('input', function(e) {
        if (e.target.classList.contains('cantidad-input')) {
            actualizarBotonPdf();
        }
    });

    function actualizarBotonPdf() {
        const dptoOption = dptoSelect.options[dptoSelect.selectedIndex];
        const ubicacion = dptoOption ? dptoOption.dataset.ubicacion || '' : '';

        
        if (dptoSelect.value && ubicacion.toLowerCase() === 'torre empresarial' && listaBody.rows.length > 0) {
            btnPdf.style.display = 'inline-block';
        } else {
            btnPdf.style.display = 'none';
            return; 
        }
        
        const items = [];
        const dptoNombre = dptoOption.text;
        const fecha = new Date().toISOString().slice(0, 10);

        for (const row of listaBody.rows) {
            
            const tipo = row.querySelector('input[name*="[tipo]"]').value;
            const nombre = row.querySelector('input[name*="[nombre]"]').value;
            const cantidad = row.querySelector('.cantidad-input').value;
            items.push(`items[]=${encodeURIComponent(tipo)}|${encodeURIComponent(nombre)}|${encodeURIComponent(cantidad)}`);
        }
        
        if (items.length > 0) {
            const baseUrl = '<?php echo BASE_URL; ?>';
            btnPdf.href = `${baseUrl}movimientos/generar-pdf-salida?dptoNombre=${encodeURIComponent(dptoNombre)}&fecha=${fecha}&${items.join('&')}`;
        } else {
            btnPdf.href = '#';
        }
    }
});
</script>