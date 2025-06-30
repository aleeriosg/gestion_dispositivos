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

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Guardar Salida</button>
                        <!-- El botón de PDF se manejará con JS -->
                    </div>
                </div>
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

    // Mostrar/ocultar paneles para añadir
    showEquipoBtn.addEventListener('click', () => { equipoAdder.style.display = 'flex'; tonerAdder.style.display = 'none'; });
    showTonerBtn.addEventListener('click', () => { tonerAdder.style.display = 'flex'; equipoAdder.style.display = 'none'; });

    // Función para añadir un item a la tabla
    function addItem(type, id, nombre) {
        // Verificar si el item ya está en la lista
        const existingRow = document.querySelector(`tr[data-id='${type}-${id}']`);
        if (existingRow) {
            // Si ya existe, incrementar la cantidad
            const cantidadInput = existingRow.querySelector('.cantidad-input');
            cantidadInput.value = parseInt(cantidadInput.value) + 1;
        } else {
            // Si no existe, crear una nueva fila
            const row = document.createElement('tr');
            row.dataset.id = `${type}-${id}`;
            row.innerHTML = `
                <td>${type.charAt(0).toUpperCase() + type.slice(1)}</td>
                <td>${nombre}</td>
                <td><input type="number" class="cantidad-input form-control" name="items[${type}-${id}][cantidad]" value="1" min="1"></td>
                <td><button type="button" class="btn-remove">Quitar</button></td>
                <input type="hidden" name="items[${type}-${id}][tipo]" value="${type}">
                <input type="hidden" name="items[${type}-${id}][id]" value="${id}">
            `;
            listaBody.appendChild(row);
        }
    }

    addEquipoBtn.addEventListener('click', () => {
        const option = selectEquipo.options[selectEquipo.selectedIndex];
        if (option.value) addItem('equipo', option.value, option.dataset.nombre);
    });

    addTonerBtn.addEventListener('click', () => {
        const option = selectToner.options[selectToner.selectedIndex];
        if (option.value) addItem('toner', option.value, option.dataset.nombre);
    });

    // Quitar un item de la lista
    listaBody.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-remove')) {
            e.target.closest('tr').remove();
        }
    });

    // Lógica para el PDF (se puede añadir después, similar al ejemplo anterior)
});
</script>