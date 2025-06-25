    <div class="contenedor">

        <div class="dashboard-header">
            <h1>Bienvenido al Sistema de Gestión</h1>
            <p>Selecciona una de las siguientes opciones para comenzar.</p>
        </div>

        <div class="dashboard-grid">
            
            <!-- Tarjeta 1: Ver Dispositivos -->
            <div class="dashboard-card">
                <div>
                    <div class="card-icon">💻</div>
                    <h2 class="card-title">Ver Dispositivos</h2>
                    <p class="card-description">Consulta, filtra y busca en el inventario completo de equipos de la empresa.</p>
                </div>
                <div class="card-footer">
                    <a href="<?php echo BASE_URL; ?>dispositivos" class="btn btn-primary">Ir al Inventario</a>
                </div>
            </div>

            <!-- Tarjeta 2: Cambio de Tóner -->
            <div class="dashboard-card">
                <div>
                    <div class="card-icon">🖨️</div>
                    <h2 class="card-title">Registrar Cambio de Tóner</h2>
                    <p class="card-description">Registra rápidamente un cambio de tóner para cualquier impresora del sistema.</p>
                </div>
                <div class="card-footer">
                    <a href="<?php echo BASE_URL; ?>cambio-toner" class="btn btn-success">Registrar Cambio</a>
                </div>
            </div>

            <!-- Tarjeta 3: Añadir Nuevo Dispositivo -->
            <div class="dashboard-card">
                <div>
                    <div class="card-icon">➕</div>
                    <h2 class="card-title">Añadir Nuevo Equipo</h2>
                    <p class="card-description">Registra un nuevo dispositivo en un departamento, ya sea una PC, laptop, impresora u otro equipo.</p>
                </div>
                <div class="card-footer">
                    <a href="<?php echo BASE_URL; ?>dispositivos/crear" class="btn btn-primary">Añadir Ahora</a>
                </div>
            </div>

            <!-- Tarjeta 4: Generar Reportes -->
            <div class="dashboard-card">
                <div>
                    <div class="card-icon">📊</div>
                    <h2 class="card-title">Generar Reportes</h2>
                    <p class="card-description">Crea reportes personalizados sobre mantenimientos, cambios de tóner y más.</p>
                </div>
                <div class="card-footer">
                    <a href="reportes.html" class="btn btn-secondary">Ver Reportes</a>
                </div>
            </div>
            
        </div>
    </div>
        

