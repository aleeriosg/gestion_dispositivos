<!-- Este archivo solo contiene el HTML para la sección de filtros y la tabla -->

<div class="contenedor">
    <div class="card">
        <form method="GET" action="<?php echo BASE_URL; ?>dispositivos" class="formulario">
            <h1>Gestión de Dispositivos</h1>
            <div class="form-group-tres">
                <div class="third-width">
                    <label for="busqueda">Buscar por nombre o número de serial</label>
                    <input type="text" id="busqueda" name="busqueda" class="form-control" placeholder="Ej: PC-CONT-01 o XJ45KDE" value="<?php echo htmlspecialchars($busqueda_actual ?? ''); ?>">
                </div>
                <div class="third-width">
                    <label for="departamento">Filtrar por Departamento</label>
                    <select id="departamento" name="departamento" class="form-control">
                        <option value="">-- Todos --</option>
                        <?php foreach($deptos as $depto): ?>
                            <option value="<?php echo $depto['idDpto']; ?>" <?php echo ($depto_actual == $depto['idDpto']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($depto['NombreDpto']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="third-width">
                    <label for="tipo">Filtrar por Tipo de Equipo</label>
                    <select id="tipo" name="tipo" class="form-control">
                        <option value="">-- Todos --</option>
                        <?php foreach($tipos as $tipo_item): ?>
                            <option value="<?php echo $tipo_item['idTipo']; ?>" <?php echo ($tipo_actual == $tipo_item['idTipo']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($tipo_item['NombreTipo']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="<?php echo BASE_URL; ?>dispositivos" class="btn btn-secondary">Limpiar Filtros</a>
            </div>
        </form>
    </div>

    <div class="card-content">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre (Modelo)</th>
                        <th>Etiqueta (Apodo)</th>
                        <th>N° Serial</th>
                        <th>Tipo</th>
                        <th>Departamento</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado_dispositivos->num_rows > 0): ?>
                        <?php while ($dispositivo = $resultado_dispositivos->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($dispositivo['NombreEquipo']); ?></td>
                            <td><?php echo htmlspecialchars($dispositivo['etiqueta_inventario']); ?></td>
                            <td><?php echo htmlspecialchars($dispositivo['SerialEquipo']); ?></td>
                            <td><?php echo htmlspecialchars($dispositivo['tipo']); ?></td>
                            <td><?php echo htmlspecialchars($dispositivo['departamento']); ?></td>
                            <!--<td>
                                badge de color según el estado 
                                /* <?php 
                                    $estado = htmlspecialchars($dispositivo['estado']);
                                    $clase_badge = 'badge-success'; // Por defecto
                                    if ($estado === 'En mantenimiento') {
                                        $clase_badge = 'badge-warning';
                                    } elseif ($estado === 'De baja') {
                                        $clase_badge = 'badge-danger';
                                    }
                                ?>*/
                                <span class="badge <?php echo $clase_badge; ?>"><?php echo $estado; ?></span>
                            </td>-->

                                    
                            <td class="action-links">

                                <button type="button" class="edit edit-device-btn" 
                                    data-id="<?php echo $dispositivo['idEquipo']; ?>"
                                    data-nombre="<?php echo htmlspecialchars($dispositivo['NombreEquipo']); ?>"
                                    data-etiqueta="<?php echo htmlspecialchars($dispositivo['etiqueta_inventario']); ?>"
                                    data-serial="<?php echo htmlspecialchars($dispositivo['SerialEquipo']); ?>"
                                    data-idtipo="<?php echo $dispositivo['idTipo']; ?>"
                                    data-iddpto="<?php echo $dispositivo['idDepartamento']; ?>"
                                    data-idtoner="<?php echo $dispositivo['idTonerCompatible'] ?? ''; // Necesitaremos esta columna de la BBDD ?>">
                                    Editar
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No se encontraron dispositivos que coincidan con los filtros.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal" id="EditDeviceModal">
        <div class="modal-content" style="max-width: 55rem;">
            <div class="modal-header">
                <h2><i class="fas fa-laptop"></i> Editar Dispositivo</h2>
                <button type="button" class="modal-close" id="closeEditDeviceModalBtn">×</button>
            </div>
            <form method="POST" action="" id="editDeviceForm">
                <div class="modal-body">
                    <p>Modifica la información del Dispositivo</p>
            
                    <div class="form-group">
                        <label for="NombreEquipo">Nombre del Dispositivo (Modelo)</label>
                        <input type="text" id="NombreEquipo" name="NombreEquipo" class="form-control" required placeholder="Ej: CPU HP Pro Desk">
                    </div>
                
                    <div class="form-group">
                        <label for="etiqueta_inventario">Etiqueta del Dispositivo (Apodo)</label>
                        <input type="text" id="etiqueta_inventario" name="etiqueta_inventario" class="form-control" required placeholder="Ej: PC-CONT-02">
                    </div>

                
                    <div class="form-group">
                        <label for="SerialEquipo">Número de Serie</label>
                        <input type="text" id="SerialEquipo" name="SerialEquipo" class="form-control" placeholder="Opcional pero recomendado">
                    </div>

                    <div class="form-group">
                        <label for="idTipo">Tipo de Dispositivo</label>
                        <select id="idTipo" name="idTipo" class="form-control" required>
                            <option value="">-- Seleccione un tipo --</option>
                            <?php foreach($tipos as $tipo_item): ?>
                                <option value="<?php echo $tipo_item['idTipo']; ?>"><?php echo htmlspecialchars($tipo_item['NombreTipo']); ?></option>
                                <?php endforeach; ?>
                        </select>
                    </div>
                        
                    <div class="form-group">
                        <label for="idDpto">Departamento</label>
                        <select id="idDpto" name="idDpto" class="form-control" required>
                            <option value="">-- Seleccione un departamento --</option>
                            <?php foreach($deptos as $depto): ?>
                                <option value="<?php echo $depto['idDpto']; ?>"><?php echo htmlspecialchars($depto['NombreDpto']); ?></option>
                                <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="toner_compatible">Tóner Compatible (solo si es impresora)</label>
                        <select id="toner_compatible" name="toner_compatible" class="form-control">
                            <option value="">-- Seleccione un modelo de tóner --</option>
                            <?php foreach($toners as $toner_item): ?>
                                    <option value="<?php echo $toner_item['idToner']; ?>"><?php echo htmlspecialchars($toner_item['modeloToner']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" id="cancelEditDeviceModalBtn">Cancelar</button>
                    <button type="submit" name="edit_device_submit" class="btn-primary">Guardar Cambios</button>
                </div>

            </form>
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editDevicemodal = document.getElementById('EditDeviceModal');
        //const editButtons = document.querySelectorAll('.edit-device-btn');
        //const closeModalBtn = document.getElementById('closeEditDeviceModalBtn');
        //const cancelModalBtn = document.getElementById('cancelEditDeviceModalBtn');
        const editForm = document.getElementById('editDeviceForm');



        // Abrir la modal al hacer clic en cualquier boton editar
        document.querySelectorAll('.edit-device-btn').forEach(button => {
            button.addEventListener('click', function(e){
                e.preventDefault();

                // Obtenemos los datos desde los atributos data-
                const id = this.dataset.id;
                const nombre = this.dataset.nombre;
                const etiqueta = this.dataset.etiqueta;
                const serial = this.dataset.serial;
                const idTipo = this.dataset.idtipo;
                const idDpto = this.dataset.iddpto;
                const idToner = this.dataset.idtoner;

                // Se construye la URL para el action del formulario
                const baseUrl = '<?php echo BASE_URL; ?>';
                editForm.action = `${baseUrl}dispositivos/editar/${id}`;

                // Se rellenan los campos del formulario en el modal
                editForm.querySelector('#NombreEquipo').value = nombre;
                editForm.querySelector('#etiqueta_inventario').value = etiqueta;
                editForm.querySelector('#SerialEquipo').value = serial;
                editForm.querySelector('#idTipo').value = idTipo;
                editForm.querySelector('#idDpto').value = idDpto;
                editForm.querySelector('#toner_compatible').value = idToner;

                // Mostrar la modal
                editDevicemodal.classList.add('active');
            });
        });

        // Eventos para cerrar la modal
        document.getElementById('closeEditDeviceModalBtn')?.addEventListener('click', () => editDevicemodal.classList.remove('active'));
        document.getElementById('cancelEditDeviceModalBtn')?.addEventListener('click', () => editDevicemodal.classList.remove('active'));
        editDevicemodal?.addEventListener('click', e => { if (e.target === editDevicemodal) editDevicemodal.classList.remove('active'); });

    });
</script>