
<h1 class="text-2xl font-bold mb-6">Configuración del Dashboard</h1>

<!-- Tabs -->
<div class="mb-6 border-b border-gray-200">
    <nav class="-mb-px flex space-x-4" aria-label="Tabs">
        <button class="tab-button border-b-2 border-blue-600 text-blue-600 px-3 py-2 font-medium text-sm" data-tab="general">Ajustes Generales</button>
        <button class="tab-button border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 px-3 py-2 font-medium text-sm" data-tab="kpis">KPIs Activos</button>
    </nav>
</div>

<!-- Contenido de Tabs -->
<div id="tabContents">

    <!-- Ajustes Generales -->
    <section class="tab-content bg-white shadow-md rounded-lg p-6 border border-gray-200 mb-6" data-tab="general">
        <h2 class="text-lg font-semibold mb-4">Ajustes Generales</h2>
        <div class="flex flex-col gap-4">
            <div class="flex items-center gap-4">
                <label for="themeSelect" class="w-32">Tema del Dashboard:</label>
                <select id="themeSelect" class="border p-2 rounded w-48">
                    <option value="light">Claro</option>
                    <option value="dark">Oscuro</option>
                </select>
            </div>
            <div class="flex items-center gap-4">
                <label for="refreshInterval" class="w-32">Intervalo de actualización (seg):</label>
                <input type="number" id="refreshInterval" class="border p-2 rounded w-20" value="60" min="10">
            </div>
            <button id="saveSettingsBtn" class="px-4 py-2 bg-green-600 text-white rounded shadow hover:bg-green-700 transition w-48">
                💾 Guardar Configuración
            </button>
        </div>
    </section>

    <!-- KPIs Activos -->
    <section class="tab-content hidden bg-white shadow-md rounded-lg p-6 border border-gray-200 mb-6" data-tab="kpis">
        <h2 class="text-lg font-semibold mb-4">KPIs Activos</h2>
        <div class="flex flex-wrap gap-4">
            <?php
            $defaultKPIs = ['ventas','clientes','tickets','ingresos'];
            foreach($defaultKPIs as $kpi):
                $checked = in_array($kpi, $activeKPIs ?? $defaultKPIs) ? 'checked' : '';
            ?>
                <label class="flex items-center gap-2 border p-2 rounded cursor-pointer hover:bg-gray-50">
                    <input type="checkbox" class="kpiToggle" value="<?= $kpi ?>" <?= $checked ?>>
                    <?= ucfirst($kpi) ?>
                </label>
            <?php endforeach; ?>
        </div>
    </section>

</div>

<script>
    // ===============================
    // Interactividad de Tabs
    // ===============================
    const tabs = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const target = tab.getAttribute('data-tab');

            // Activar la tab seleccionada
            tabs.forEach(t => t.classList.remove('border-blue-600','text-blue-600'));
            tabs.forEach(t => t.classList.add('border-transparent','text-gray-500'));
            tab.classList.add('border-blue-600','text-blue-600');
            tab.classList.remove('border-transparent','text-gray-500');

            // Mostrar contenido correspondiente
            tabContents.forEach(c => {
                if(c.getAttribute('data-tab') === target){
                    c.classList.remove('hidden');
                } else {
                    c.classList.add('hidden');
                }
            });
        });
    });

    // ===============================
    // Configuración y KPIs
    // ===============================
    document.getElementById('saveSettingsBtn').addEventListener('click', () => {
        const theme = document.getElementById('themeSelect').value;
        const interval = document.getElementById('refreshInterval').value;
        const activeKPIs = Array.from(document.querySelectorAll('.kpiToggle:checked')).map(i => i.value);

        console.log('Guardando Settings:', { theme, interval, activeKPIs });
        alert('Configuración guardada correctamente (simulado)');
        // Aquí podrías hacer fetch/ajax a tu API para guardar en Supabase
    });

    document.getElementById('themeSelect').addEventListener('change', (e) => {
        if(e.target.value === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    });
</script>
