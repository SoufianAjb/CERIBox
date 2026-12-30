<div class="d-flex align-items-center border-bottom pb-3 mb-4">
    <div>
        <h4 class="fw-bold">Autres paramètres réseaux</h4>
        <small class="text-muted">Veuillez trouver ici d'autres fonctionnalités de la box</small>
    </div>
</div>

    <form action="index.php?page=AUTRES" method="post">
        <button type="submit" name="reset" value="1" class="btn btn-danger px-4 py-2 fw-semibold mb-2">
            Reinitialiser les informations de la box
        </button>
    </form>
    <div class="alert alert-danger mb-4"> Attention ! Cela supprimera toutes les configurations que vous avez pu faire par le passé pour mettre l'original</div>

    <form action="index.php?page=AUTRES" method="post">
        <button type="submit" name="save" value="1" class="btn btn-warning px-4 py-2 fw-semibold mb-2 mt-4 text-white">
            Sauvegarder votre configuration actuelle
        </button>
    </form>
    <div class="alert alert-warning">Cela a pour but de remplacer la sauvegarde habituelle. Dès que vous réinitialiser, c'est votre config actuelle qui sera prise en compte.</div>




