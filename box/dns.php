<div class="d-flex align-items-center border-bottom pb-3 mb-4">
    <div>
        <h4 class="fw-bold">Configuration du serveur DNS</h4>
        <small class="text-muted">Paramétrage du nom de domaine de la box</small>
    </div>
</div>

<form action="index.php?page=DNS" method="post" class="col-12 col-xl-8">

    <div class="mb-4">
        <label for="dns" class="form-label fw-semibold">Nom du serveur DNS</label>
        <div class="input-group" style="max-width: 480px;">
            <input type="text" id="dns" name="dns" class="form-control fw-semibold" value="<?= htmlspecialchars($data['SUBDOMAIN'] ?? '') ?>" required>
            <span class="fw-bold fs-4 text-secondary">.</span>
            <input type="text" name="end-2" class="form-control w-auto text-center fw-semibold text-muted" value="<?= htmlspecialchars($data['FAI_NAME'] ?? '') ?>" size="3" maxlength="3" disabled>
        </div>
        <div class="form-text">Saisissez le sous-domaine DNS souhaité (exemple: box pour box.<?= htmlspecialchars($data['FAI_NAME'] ?? 'fai.com') ?></div>
    </div>

    <div class="alert alert-light border d-flex align-items-center gap-2 py-2 px-3 mb-4 small text-muted">
        <i class="bi bi-info-circle-fill text-secondary fs-5"></i>
        <span class="m-2">Vous pouvez modifier ici le DNS de la box. Ceci correspond au "Nom de Domaine de Serveur" et impactera l'url par lequel vous accéder au site de la box.
<br> Après modification, veuillez redémarrer votre ordinateur et taper le nouvelle url.</span>
    </div>

    <button type="submit" class="btn btn-secondary px-4 py-2 fw-semibold">
        <i class="bi bi-check-lg me-2"></i>Modifier la configuration DNS
    </button>

</form>
