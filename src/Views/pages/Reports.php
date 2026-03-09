<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-white p-2 rounded-circle shadow-sm text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
            <i class="fas fa-chart-bar fa-lg"></i>
        </div>
        <div>
            <h4 class="mb-0 fw-bold text-dark">Reportes y Análisis</h4>
            <div class="small text-muted">Visualiza estadísticas de proyectos y facturas</div>
        </div>
    </div>
    <button class="btn btn-success" onclick="">
        <i class="fas fa-file-excel me-2"></i>Exportar a Excel
    </button>
</div>
<div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="fas fa-filter me-2"></i>Filtros</h5>
                    <div class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Fecha Inicio</label>
                            <input type="date" class="form-control" id="fecha_inicio" value="2025-12-09">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Fecha Fin</label>
                            <input type="date" class="form-control" id="fecha_fin" value="2026-03-09">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Empleado</label>
                            <select class="form-select" id="vendedor_filter">
                                <option value="">Todos los Empleados</option>
                                                                    <option value="110370184">Adrian Solis</option>
                                                                    <option value="700920297">Alexis Chavarria Cruz</option>
                                                                    <option value="303830724">Andres  Tencio Solano</option>
                                                                    <option value="112730256">Angie  Torres</option>
                                                                    <option value="111960955">Anthony Fallas Ureña</option>
                                                                    <option value="117040969">Cesar Boza Sarmiento</option>
                                                                    <option value="700920298">Emmanuel Jarquin Mendez</option>
                                                                    <option value="116410997">Fernando Zamora</option>
                                                                    <option value="114380152">Jorge Alfaro Castro</option>
                                                                    <option value="208660954">Jorsua Sanchez Duarte</option>
                                                                    <option value="105700602">Luis Breckenridge Lobo</option>
                                                                    <option value="106770732">Paul  Wright Gonzalez</option>
                                                                    <option value="205310192">Renato  Jimenez Solano </option>
                                                                    <option value="115030156">Rigoberto Barquero Chacón </option>
                                                                    <option value="401860126">Roy Garbanzo Elizondo</option>
                                                                    <option value="345443">Wanda ramirez</option>
                                                                    <option value="503760644">Willy Araya Perez</option>
                                                            </select>
                        </div>
                

                        <div class="col-md-2">
                            <label class="form-label d-block">&nbsp;</label>
                            <button class="btn btn-gm-primary rounded-pill px-4 fw-bold shadow-sm" id="btnAplicar" onclick="aplicarFiltros()">
                                <i class="fas fa-sync-alt me-2" id="btnIcon"></i>
                                <span class="spinner-border spinner-border-sm me-2 d-none" id="btnSpinner" role="status"></span>
                                Aplicar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
<div>
    <h2>Filtros</h2>
</div>