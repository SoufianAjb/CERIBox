<?php
$host= "host=localhost";
$port= "port=5432";
$dbname= "dbname=Box";
$credentials = "user=admin password=admin";
$db = pg_connect( "$host $port $dbname $credentials" );
$error="";

if(!$db){
	$error = "Impossible de se connecter à la base de données.";
}
else {

	$sql = "CREATE TABLE IF NOT EXISTS Forum (
        id SERIAL PRIMARY KEY,
        pseudo VARCHAR(100) NOT NULL,
        message TEXT NOT NULL,
        date TIMESTAMP(0) DEFAULT CURRENT_TIMESTAMP
    	);";

	$ret = pg_query($db, $sql);
	if (!$ret) {
    		$error = "Erreur SQL : " . pg_last_error($db);
	}
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        	$pseudo = trim($_POST["pseudo"] ?? '');
        	$msg = trim($_POST["msg"] ?? '');

        	if ($pseudo !== '' && $msg !== '') {
            		pg_query_params($db,
                	"INSERT INTO Forum (pseudo, message) VALUES ($1, $2);",
               	 	[$pseudo, $msg]
            	);
        	}

		if(isset($_POST["reset-forum"])){
			pg_query($db,"DELETE FROM Forum;");
                	echo "Votre conversation a bien été recommencé.";
       	 	}

    	}
	$result = pg_query($db, "SELECT * FROM Forum ORDER BY date DESC LIMIT 10;");

}
?>

<div class="d-flex align-items-center border-bottom pb-3 mb-4">
    <div>
        <h4 class="fw-bold">Forum</h4>
        <small class="text-muted">Forum de message entre vous et un technicien si besoin $
    </div>
</div>


<div class="col-12 col-md-10 col-lg-8 mx-auto">

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card border bg-light p-4 mb-4">
        <form action="index.php?page=FORUM" method="post">
            <div class="mb-3">
                <label for="pseudo" class="form-label fw-semibold">Pseudo :</label>
                <input type="text" id="pseudo" name="pseudo" class="form-control" maxlength="100" required>
            </div>

            <div class="mb-3">
                <label for="msg" class="form-label fw-semibold">Message :</label>
                <textarea id="msg" style="resize: none;" name="msg" rows="3" class="form-control" required></textarea>
            </div>

            <button type="submit" class="btn btn-secondary px-4">Envoyer</button>
        </form>
    </div>
	<form action="index.php?page=FORUM" method="post">
            <button type="submit" class="btn btn-danger px-4 m-4" name="reset-forum">Supprimer la conversation</button>
        </form>
    <div class="alert alert-light border d-flex align-items-center gap-2 py-2 px-3 mb-4 small text-muted">
        <i class="bi bi-info-circle-fill text-secondary fs-5"></i>
        <span class="m-2">Vous pouvez contacter directement ici nos techniciens vià le système de messagerie. Ecrivez juste à la suite d'un message pour y répondre. <br>
	 		Ne faites rien sans l'accord d'un technicien. 	
	</span>
    </div>
    <p class="text-muted mb-1">Derniers Messages :</p>

    <?php if (isset($result) && pg_num_rows($result) > 0){ ?>
        <?php while ($row = pg_fetch_assoc($result)){
            $dt    = new DateTime($row['date']);
            $date  = $dt->format('d/m/Y');
            $heure = $dt->format('H\hi');
        ?>
            <div class="card border p-3 mb-3">
                <p class="mb-0">
                    <strong><?= htmlspecialchars($row['pseudo']) ?></strong><br>
                    <?= htmlspecialchars($row['message']) ?><br>
                    <small class="text-muted">Envoyé le : <?= $date ?> à <?= $heure ?></small>
                </p>
            </div>
    <?php }} else { ?>
        <p class="text-muted">Aucun message pour le moment.</p>
    <?php } ?>

</div>
