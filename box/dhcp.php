<div class="d-flex align-items-center border-bottom pb-3 mb-4">
    <div>
        <h4 class="fw-bold">Configuration du serveur DHCP</h4>
        <small class="text-muted">Paramétrage de la plage DHCP et de la durée des baux</small>
    </div>
</div>

<form action="index.php?page=DHCP" method="post" class="col-12 col-xl-8">


    <div class="mb-4">
        <label for="nbMachines" class="form-label fw-semibold">Combien de machines connectés à Internet disposez-vous ?</label>
        <div class="d-flex align-items-center gap-2">
            <input type="text" id="nbMachines" name="nbMachines" class="form-control w-auto text-center fw-bold" value="<?= htmlspecialchars($nbMachines ?? '') ?>" size="3" maxlength="3" required>
        </div>
        <div class="form-text">Début de la plage distribuée aux clients (ex. 192.168.0.10).</div>
    </div>

    <div class="alert alert-light border d-flex align-items-center gap-2 py-2 px-3 mb-4 small text-muted">
        <i class="bi bi-info-circle-fill text-secondary fs-5"></i>
        <span class="m-2"> Veuillez saisir le nombre de machines que votre foyer possède et qui sont connectées à l'Internet. <br>
	   Ceci permettra au serveur de s'adapter automatiquement afin d'optimiser la box. Vous n'avez rien d'autres à faire.	
	</span>
    </div>

    <button type="submit" class="btn btn-secondary px-4 py-2 fw-semibold">
        <i class="bi bi-check-lg me-2"></i>Modifier la configuration DHCP
    </button>

</form>
