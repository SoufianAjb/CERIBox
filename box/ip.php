<div class="d-flex align-items-center border-bottom pb-3 mb-4">
    <div>
        <h4 class="fw-bold">Configuration de l'adresse IP</h4>
        <small class="text-muted">Paramétrage de l'interface réseau locale de la Box</small>
    </div>
</div>

<form action="index.php?page=IP" method="post" class="col-12 col-xl-8">

    <div class="mb-4">
        <label for="ip-0" class="form-label fw-semibold">Adresse IP</label>
        <div class="d-flex align-items-center flex-wrap gap-2">
            <input type="text" id="ip-0" name="ip-0" class="form-control octet-input text-secondary"
                   value="<?= htmlspecialchars($IP[0] ?? '') ?>" maxlength="3" readonly>
            <span class="fw-bold fs-4 text-secondary">.</span>
            <input type="text" name="ip-1" class="form-control octet-input text-secondary"
                   value="<?= htmlspecialchars($IP[1] ?? '') ?>" maxlength="3" readonly>
            <span class="fw-bold fs-4 text-secondary">.</span>
            <input type="text" name="ip-2" class="form-control octet-input text-secondary"
                   value="<?= htmlspecialchars($IP[2] ?? '') ?>" maxlength="3" readonly>
            <span class="fw-bold fs-4 text-secondary">.</span>
            <input type="text" name="ip-3" class="form-control octet-input"
                   value="<?= htmlspecialchars($IP[3] ?? '') ?>" maxlength="3" required>
        </div>
        <div class="form-text">Exemple : 192.168.0.1</div>
    </div>

    <div class="alert alert-light border d-flex align-items-center gap-2 py-2 px-3 mb-4 small text-muted">
        <i class="bi bi-info-circle-fill text-secondary fs-5"></i>
        <span class="m-2">Vous pouvez ici modifier l'adresse IP de la box si nécessaire <br>
	Veuillez ne toucher ceci que si vous savez pourquoi le faire </span>
    </div>

    <button type="submit" class="btn btn-secondary px-4 py-2 fw-semibold">
        <i class="bi bi-check-lg me-2"></i>Changer mon adresse IP
    </button>

</form>
