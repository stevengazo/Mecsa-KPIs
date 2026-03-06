
<h1 class="mb-4 fw-bold">Configuración del Dashboard</h1>

<!-- Tabs Bootstrap -->
<ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">

    <li class="nav-item" role="presentation">
        <button class="nav-link active"
                id="general-tab"
                data-bs-toggle="tab"
                data-bs-target="#general"
                type="button"
                role="tab">
            Ajustes Generales
        </button>
    </li>

    <li class="nav-item" role="presentation">
        <button class="nav-link"
                id="kpis-tab"
                data-bs-toggle="tab"
                data-bs-target="#kpis"
                type="button"
                role="tab">
            KPIs Activos
        </button>
    </li>

</ul>

<!-- Tab Content -->
<div class="tab-content" id="settingsTabsContent">

    <!-- AJUSTES GENERALES -->
    <div class="tab-pane fade show active"
         id="general"
         role="tabpanel"
         aria-labelledby="general-tab">

        <section class="card shadow-sm mb-4">
            <div class="card-body">

                <h5 class="card-title mb-4">Ajustes Generales</h5>

                <div class="row g-3 align-items-center mb-3">

                    <div class="col-auto">
                        <label for="themeSelect" class="col-form-label">
                            Tema del Dashboard
                        </label>
                    </div>

                    <div class="col-auto">
                        <select id="themeSelect" class="form-select">
                            <option value="light">Claro</option>
                            <option value="dark">Oscuro</option>
                        </select>
                    </div>

                </div>

                <div class="row g-3 align-items-center mb-4">

                    <div class="col-auto">
                        <label for="refreshInterval" class="col-form-label">
                            Intervalo actualización (seg)
                        </label>
                    </div>

                    <div class="col-auto">
                        <input type="number"
                               id="refreshInterval"
                               class="form-control"
                               value="60"
                               min="10">
                    </div>

                </div>

                <button id="saveSettingsBtn" class="btn btn-success">
                    <i class="fa-solid fa-floppy-disk me-2"></i>
                    Guardar Configuración
                </button>

            </div>
        </section>

    </div>


    <!-- KPIs ACTIVOS -->
    <div class="tab-pane fade"
         id="kpis"
         role="tabpanel"
         aria-labelledby="kpis-tab">

        <section class="card shadow-sm mb-4">
            <div class="card-body">

                <h5 class="card-title mb-4">KPIs Activos</h5>

                <div class="d-flex flex-wrap gap-3">

                    <?php
                    $defaultKPIs = ['ventas','clientes','tickets','ingresos'];
                    foreach($defaultKPIs as $kpi):
                        $checked = in_array($kpi, $activeKPIs ?? $defaultKPIs) ? 'checked' : '';
                    ?>

                        <div class="form-check border rounded p-2">

                            <input class="form-check-input kpiToggle"
                                   type="checkbox"
                                   value="<?= $kpi ?>"
                                   id="kpi-<?= $kpi ?>"
                                   <?= $checked ?>>

                            <label class="form-check-label"
                                   for="kpi-<?= $kpi ?>">
                                <?= ucfirst($kpi) ?>
                            </label>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>
        </section>

    </div>

</div>


<script>

document.getElementById('saveSettingsBtn').addEventListener('click', () => {

    const theme = document.getElementById('themeSelect').value;
    const interval = document.getElementById('refreshInterval').value;

    const activeKPIs = Array
        .from(document.querySelectorAll('.kpiToggle:checked'))
        .map(i => i.value);

    console.log('Guardando Settings:', { theme, interval, activeKPIs });

    alert('Configuración guardada correctamente (simulado)');

});

document.getElementById('themeSelect').addEventListener('change', (e) => {

    if(e.target.value === 'dark'){
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }

});

</script>