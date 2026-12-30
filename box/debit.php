<?php
$host= "host=localhost";
$port= "port=5432";
$dbname= "dbname=Box";
$credentials = "user=admin password=admin";
$db = pg_connect( "$host $port $dbname $credentials" );
if(!$db){
        exit("Erreur lors de l'ouverture de la base de données .");
}

$limit = 10;
$asc = pg_query($db,"SELECT AVG(debit_asc) AS moyenne FROM (SELECT debit_asc FROM Debit ORDER BY id DESC LIMIT ".$limit." OFFSET 1 ) AS res");
$desc = pg_query($db,"SELECT AVG(debit_desc) AS moyenne FROM (SELECT debit_desc FROM Debit ORDER BY id DESC LIMIT ".$limit." OFFSET 1 ) AS res");

$tmpAsc = pg_fetch_assoc($asc);
$tmpDesc = pg_fetch_assoc($desc);

$moyenneAsc = round($tmpAsc["moyenne"]*0.7 + $data['LAST_ASC']*0.3,2);
$moyenneDesc = round($tmpDesc["moyenne"]*0.7 + $data['LAST_DESC']*0.3,2);

$res = pg_query($db,"SELECT date FROM Debit ORDER BY id DESC LIMIT 1");
$date = pg_fetch_assoc($res);
?>
<div class="d-flex align-items-center border-bottom pb-3 mb-4">
    <div>
        <h4 class="fw-bold">Mesure du débit Réseau</h4>
        <small class="text-muted">Mesure du débit de la box</small>
    </div>
</div>
<div class="col-12 col-xl-8">
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6">
            <div class="card border bg-light h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center text-secondary fw-semibold mb-2">
                        <i class="bi bi-arrow-down-circle-fill fs-5 me-2"></i>
                        <span>Débit descendant</span>
                    </div>
                    <div class="display-6 fw-bold text-dark">
                        <?= htmlspecialchars($data['LAST_DESC'] ?? '0') ?>
                        <span class="fs-5 fw-normal text-muted">Mo/s</span>
                    </div>
                    <div class="small text-muted mt-1">
                        Moyenne : <strong><?= htmlspecialchars($moyenneDesc ?? '0') ?> Mo/s</strong>
			</div>
                </div>
            </div>
        </div>


        <div class="col-12 col-sm-6">
            <div class="card border bg-light h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center text-success fw-semibold mb-2">
                        <i class="bi bi-arrow-up-circle-fill fs-5 me-2"></i>
                        <span>Débit montant</span>
                    </div>
                    <div class="display-6 fw-bold text-dark">
                        <?= htmlspecialchars($data['LAST_ASC'] ?? '0') ?>
                        <span class="fs-5 fw-normal text-muted">Mo/s</span>
                    </div>
                    <div class="small text-muted mt-1">
                        Moyenne : <strong><?= htmlspecialchars($moyenneAsc ?? '0') ?> Mo/s</strong>
                    </div>
                </div>
            </div>
        </div>
	<span class="text-end text-muted">Fait le : <?= $date["date"]; ?></span>

    </div>


    <div class="alert alert-light border d-flex align-items-center gap-2 py-2 px-3 mb-4 small text-muted">
        <i class="bi bi-info-circle-fill text-secondary fs-5"></i>
        <span class="m-2">Le test permet de mesure le débit actuelle de la box.<br>
	Le test de débit dure environ une dizaine de secondes. <br>
	Pendant ce temps la page ne sera pas accessible.</span>
    </div>


    <form action="index.php?page=DEBIT" method="post">
        <button type="submit" name="debit" value="1" class="btn btn-secondary px-4 py-2 fw-semibold">
            Mesurer débit
        </button>
    </form>
