<div class="d-flex align-items-center border-bottom pb-3 mb-4">
    <div>
        <h4 class="fw-bold">Configuration du serveur DHCP</h4>
        <small class="text-muted">Paramétrage de la plage DHCP et de la durée des baux</small>
    </div>
</div>

<form action="index.php?page=DHCP" method="post" class="col-12 col-xl-8">


    <div class="mb-4">
        <label for="start-0" class="form-label fw-semibold">Première adresse</label>
        <div class="d-flex align-items-center gap-2">
            <input type="text" id="start-0" name="start-0" class="form-control w-auto text-center fw-bold" value="<?= htmlspecialchars($START[0] ?? '') ?>" size="3" maxlength="3" required>
            <span class="fw-bold fs-4 text-secondary">.</span>
            <input type="text" name="start-1" class="form-control w-auto text-center fw-bold" value="<?= htmlspecialchars($START[1] ?? '') ?>" size="3" maxlength="3" required>
            <span class="fw-bold fs-4 text-secondary">.</span>
            <input type="text" name="start-2" class="form-control w-auto text-center fw-bold" value="<?= htmlspecialchars($START[2] ?? '') ?>" size="3" maxlength="3" required>
            <span class="fw-bold fs-4 text-secondary">.</span>
            <input type="text" name="start-3" class="form-control w-auto text-center fw-bold" value="<?= htmlspecialchars($START[3] ?? '') ?>" size="3" maxlength="3" required>
        </div>
        <div class="form-text">Début de la plage distribuée aux clients (ex. 192.168.0.10).</div>
    </div>


    <div class="mb-4">
        <label for="end-0" class="form-label fw-semibold">Dernière adresse</label>
        <div class="d-flex align-items-center gap-2">
            <input type="text" id="end-0" name="end-0" class="form-control w-auto text-center fw-bold" value="<?= htmlspecialchars($END[0] ?? '') ?>" size="3" maxlength="3" required>
            <span class="fw-bold fs-4 text-secondary">.</span>
            <input type="text" name="end-1" class="form-control w-auto text-center fw-bold" value="<?= htmlspecialchars($END[1] ?? '') ?>" size="3" maxlength="3" required>
            <span class="fw-bold fs-4 text-secondary">.</span>
            <input type="text" name="end-2" class="form-control w-auto text-center fw-bold" value="<?= htmlspecialchars($END[2] ?? '') ?>" size="3" maxlength="3" required>
            <span class="fw-bold fs-4 text-secondary">.</span>
            <input type="text" name="end-3" class="form-control w-auto text-center fw-bold" value="<?= htmlspecialchars($END[3] ?? '') ?>" size="3" maxlength="3" required>
        </div>
        <div class="form-text">Fin de la plage distribuée aux clients (ex. 192.168.0.100).</div>
    </div>


    <div class="mb-4">
        <label for="duree" class="form-label fw-semibold">Délai du bail (minutes) </label>
        <div class="input-group" style="max-width: 240px;">
            <input type="text" id="duree" name="duree" class="form-control fw-semibold" value="<?= htmlspecialchars(($data['DHCP_LEASE'] ?? 0) / 60) ?>" required>
        </div>
        <div class="form-text">Durée pendant laquelle une adresse IP reste réservée à un appareil.</div>
    </div>

    <div class="alert alert-light border d-flex align-items-center gap-2 py-2 px-3 mb-4 small text-muted">
        <i class="bi bi-info-circle-fill text-secondary fs-5"></i>
        <span class="m-2">La plage DHCP doit appartenir au même sous-réseau que l'adresse IP locale de la Box.</span>
    </div>

    <button type="submit" class="btn btn-secondary px-4 py-2 fw-semibold">
        <i class="bi bi-check-lg me-2"></i>Modifier la configuration DHCP
    </button>

</form>
