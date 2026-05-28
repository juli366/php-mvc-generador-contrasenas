<div class="row justify-content-center g-4">

    <!-- Opciones -->
    <div class="col-lg-5 col-md-7">
        <div class="card app-card">
            <div class="card-header">
                <i class="bi bi-sliders me-2 text-primary"></i>Opciones
            </div>
            <div class="card-body">
                <form method="POST" action="index.php">

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">
                            Longitud: <span id="lenVal"><?= htmlspecialchars($_POST['longitud'] ?? '12') ?></span> caracteres
                        </label>
                        <input type="range" name="longitud" id="longitud" class="form-range"
                               min="4" max="64" step="1"
                               value="<?= htmlspecialchars($_POST['longitud'] ?? '12') ?>">
                        <div class="d-flex justify-content-between text-muted small">
                            <span>4</span><span>64</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">
                            Tipos de caracteres
                        </label>

                        <?php
                        $opciones = [
                            'mayusculas' => ['label' => 'Mayúsculas', 'ejemplo' => 'A–Z',   'icon' => 'bi-fonts',    'color' => 'primary'],
                            'numeros'    => ['label' => 'Números',    'ejemplo' => '0–9',   'icon' => 'bi-123',      'color' => 'success'],
                            'simbolos'   => ['label' => 'Símbolos',   'ejemplo' => '!@#$%', 'icon' => 'bi-asterisk', 'color' => 'warning'],
                        ];
                        foreach ($opciones as $name => $op):
                            $checked = isset($_POST[$name]) || !isset($_POST['longitud']);
                        ?>
                        <div class="d-flex align-items-center justify-content-between mb-3 p-3 bg-light rounded-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-<?= $op['color'] ?> bg-<?= $op['color'] ?> bg-opacity-10"
                                     style="width:40px;height:40px;flex-shrink:0;">
                                    <i class="bi <?= $op['icon'] ?> fs-5"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold"><?= $op['label'] ?></div>
                                    <div class="text-muted small"><?= $op['ejemplo'] ?></div>
                                </div>
                            </div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input fs-5" type="checkbox"
                                       name="<?= $name ?>" id="<?= $name ?>"
                                       style="cursor:pointer;"
                                       <?= $checked ? 'checked' : '' ?>>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fs-6">
                        <i class="bi bi-arrow-repeat me-2"></i>Generar contraseña
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Resultado -->
    <div class="col-lg-5 col-md-7">
        <?php if ($resultado): ?>
        <?php
            $fortaleza = $resultado['fortaleza'];
            $fColor = match($fortaleza) { 'débil' => 'danger', 'media' => 'warning', default => 'success' };
            $fIcon  = match($fortaleza) { 'débil' => 'bi-shield-x', 'media' => 'bi-shield-half', default => 'bi-shield-check' };
            $fPct   = match($fortaleza) { 'débil' => 33, 'media' => 66, default => 100 };
        ?>
        <div class="card app-card h-100">
            <div class="card-header">
                <i class="bi bi-key-fill me-2 text-warning"></i>Contraseña generada
            </div>
            <div class="card-body d-flex flex-column justify-content-between">

                <!-- Password display -->
                <div class="bg-dark rounded-3 p-4 mb-4 position-relative">
                    <code id="passwordText"
                          class="text-warning fw-bold d-block text-break"
                          style="font-size: clamp(.85rem, 2vw, 1.1rem); letter-spacing: 2px; word-break: break-all;">
                        <?= htmlspecialchars($resultado['password']) ?>
                    </code>
                    <button onclick="copiar()" class="btn btn-sm btn-outline-light position-absolute top-0 end-0 m-2"
                            id="copyBtn" title="Copiar">
                        <i class="bi bi-clipboard"></i>
                    </button>
                </div>

                <!-- Fortaleza -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-semibold small text-uppercase text-secondary">Fortaleza</span>
                        <span class="badge bg-<?= $fColor ?> rounded-pill px-3">
                            <i class="bi <?= $fIcon ?> me-1"></i><?= ucfirst($fortaleza) ?>
                        </span>
                    </div>
                    <div class="progress" style="height:8px; border-radius:10px;">
                        <div class="progress-bar bg-<?= $fColor ?>"
                             style="width:<?= $fPct ?>%; border-radius:10px;"></div>
                    </div>
                </div>

                <!-- Info -->
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Longitud</span>
                        <span class="fw-semibold"><?= $resultado['longitud'] ?> caracteres</span>
                    </li>
                </ul>

                <!-- Regenerar -->
                <form method="POST" action="index.php" class="mt-4">
                    <?php foreach ($_POST as $k => $v): ?>
                        <input type="hidden" name="<?= htmlspecialchars($k) ?>"
                               value="<?= htmlspecialchars($v) ?>">
                    <?php endforeach; ?>
                    <button type="submit" class="btn btn-outline-primary w-100 rounded-pill">
                        <i class="bi bi-arrow-clockwise me-2"></i>Regenerar
                    </button>
                </form>

            </div>
        </div>
        <?php else: ?>
        <div class="card app-card h-100">
            <div class="card-body d-flex flex-column align-items-center justify-content-center text-center py-5">
                <i class="bi bi-shield-lock text-muted" style="font-size:4rem; opacity:.3;"></i>
                <p class="text-muted mt-3 mb-0">Configura las opciones y<br>genera tu primera contraseña.</p>
            </div>
        </div>
        <?php endif; ?>
    </div>

</div>

<script>
document.getElementById('longitud').addEventListener('input', function() {
    document.getElementById('lenVal').textContent = this.value;
});

function copiar() {
    const text = document.getElementById('passwordText').textContent.trim();
    navigator.clipboard.writeText(text).then(() => {
        const btn = document.getElementById('copyBtn');
        btn.innerHTML = '<i class="bi bi-clipboard-check"></i>';
        btn.classList.replace('btn-outline-light', 'btn-success');
        setTimeout(() => {
            btn.innerHTML = '<i class="bi bi-clipboard"></i>';
            btn.classList.replace('btn-success', 'btn-outline-light');
        }, 2000);
    });
}
</script>
