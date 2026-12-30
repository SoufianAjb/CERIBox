<?php

$data = parse_ini_file('/usr/local/bin/databox');
$START = explode(".", $data["DHCP_START"]);
$END = explode(".", $data["DHCP_END"]);
$nbMachines = $END[3] - $START[3];
$IP = explode(".",$data["IP"]);
$error = "";
$success = "";

function save($map){
        $handle = fopen('/usr/local/bin/databox', 'w');
        foreach ($map as $cle => $valeur) {
            fwrite($handle, $cle . '="' . $valeur . "\"\n");
        }
        fclose($handle);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$success = ""; $error = "";

if(isset($_POST["ip-3"])){
        $ipRes = $_POST["ip-0"].".".$_POST["ip-1"].".".$_POST["ip-2"].".".$_POST["ip-3"];
	$ipLong     = ip2long($ipRes);
	$startLong  = ip2long($data["DHCP_START"] ?? "");
	$endLong    = ip2long($data["DHCP_END"] ?? "");
	if ($_POST["ip-3"] <= 0 || $_POST["ip-3"] >= 255 || $ipLong === false) {
		$error = "Adresse IP invalide (choisissez un numéro entre 1 et 254).";
	} elseif ($ipRes == $data["IP"]) {
	       $error = "Cette adresse est déjà utilisée par la Box.";
	} elseif ($startLong !== false && $endLong !== false && $ipLong >= $startLong && $ipLong <= $endLong) {
		$error = "Cette adresse fait partie de la plage DHCP (" . $data["DHCP_START"] . " à " . $data["DHCP_END"] . "). Choisissez une autre adresse ou modifiez la plage dans le mode avancé.";
	} else {
		$testIP = shell_exec("ping -c1 -W1 ".$ipRes);
                if(strpos($testIP,"0 received")!=false){
                	$data["IP"] = $ipRes;
			save($data);
                        shell_exec("sudo /usr/local/bin/box/script_ip.sh");
                        $success = "Votre nouvelle adresse a bien été attribuée (".$ipRes.")";
                }
                else {
                        $error = "Adresse déjà possédée par un utilisateur. Veuillez tester une nouvelle adresse !";
                }
        }
}


elseif(isset($_POST["nbMachines"])){
	$machinesEND=$START[3]+$_POST["nbMachines"];
        $maskLong = ip2long($netmask);

	//$totalAdresses = (~$maskLong & 0xFFFFFFFF) + 1;

	if($machinesEND > 250) {
		$error = "Le nombre de machines demandés n'est pas possible. Veuillez basculer sur le mode avancé pour corriger ce problème (exemple : baisser l'adresse de départ)";
	}
	elseif($machinesEND < 2){
		$error = "Veuillez entrer un nombre compris entre 1 et 240";
	}
	else {
		$endRes = $START[0].".".$START[1].".".$START[2].".".$machinesEND;
		$maskLong   = ip2long($data["NETMASK"]);
		$subnetLong = ip2long($data["SUBNET"]);
		$boxLong    = ip2long($data["IP"]);
		$startLong  = ip2long($data["DHCP_START"]);
		$endLong    = ip2long($endRes);
		if ($startLong === false || $endLong === false) {
			$error = "Les informations d'IP DHCP sont invalides. Veuillez voir le mode avancé !";
		} elseif (($startLong & $maskLong) !== $subnetLong || ($endLong & $maskLong) !== $subnetLong) {
			$error = "La plage DHCP doit appartenir au sous-réseau ".$data['SUBNET'];
		} elseif ($startLong >= $endLong) {
			$error = "L'adresse de début doit être strictement inférieure à l'adresse de fin.";
		} elseif ($boxLong >= $startLong && $boxLong <= $endLong) {
			$error = "L'adresse de la box (".$data['IP'].") ne doit pas être incluse dans la plage DHCP.";
		}
		else {
		        $data["DHCP_END"] = $endRes;
		        save($data);
		        shell_exec("sudo /usr/local/bin/box/script_dhcp.sh ");
		        $success = "Votre configuration DHCP a été mise à jour";
		}
	}
}

elseif(isset($_POST["dns"])){
    $dns = strtolower(trim($_POST["dns"]));
    if(preg_match('/^[a-z0-9-]+$/', $dns)){
        $data["SUBDOMAIN"] = $dns;
        $data["DNS_NAME"] = $dns . "." . $data["FAI_NAME"];
        save($data);
        shell_exec("sudo /usr/local/bin/box/script_dns.sh");
        $success="Votre sous-domaine DNS est désormais : " . $data["DNS_NAME"];
    }
    else {
        $error="Nom invalide : utilisez uniquement des lettres, chiffres ou tirets (sans point).";
    }
}
elseif(isset($_POST["debit"])){
	//echo "Mesure en cours... Veuillez patienter quelques secondes puis relancer la page.";
	shell_exec("sudo /usr/local/bin/box/script_debit.sh");
        $success="Mesure du débit terminée";
}
elseif(isset($_POST["reset"])){
        shell_exec("sudo /usr/local/bin/box/script_reset.sh");
        $success="Votre configuration a été mise à zéro !";
}
elseif(isset($_POST["save"])){
	shell_exec("sudo /usr/local/bin/box/script_save.sh");
	$success="Votre configuration a été sauvegardé. Lors de la remise à zéro, elle sera prise en compte.";
}
}

$pages = [
    'IP'    => 'ip.php',
    'DHCP'  => 'dhcp.php',
    'DNS'   => 'dns.php',
    'DEBIT' => 'debit.php',
    'FORUM' => 'forum.php',
    'AUTRES'=> 'autres.php',
];

$currentPage = $_GET['page'] ?? '';

$IP = explode(".", $data["IP"]);
$START = explode(".", $data["DHCP_START"]);
$END = explode(".", $data["DHCP_END"]);
$nbMachines = $END[3] - $START[3];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CeriBox - Mode avancé</title>
    <link rel="stylesheet" href="../assets/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #eef1f5;
        }

        .btn-square {
            aspect-ratio: 1 / 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            border-radius: 14px;
            font-weight: 600;
            font-size: 1.05rem;

        }
        .btn-square i {
            font-size: 3rem;
            line-height: 1;
        }
        .btn-squarec:hover {
            border-radius: 6px;
            opacity: 0.8;
        }
	.octet-input {
    		width: 4.4rem;
    		text-align: center;
    		font-weight: 600;
    		font-family: monospace;
	    	font-size: 1.05rem;
	}
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <header class="bg-dark text-white py-3 px-4 shadow-sm">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div class="d-none d-md-block" style="width: 210px;"></div>
            	<div class="text-center">
                	<h3>CeriBox</h3>
                	<h4 class="text-secondary fw-semibold">DEBUTANT</h4>
            	</div>

        	<a href="avance/index.php" class="btn btn-outline-light btn-sm px-3 py-2">Mode avancé</a>
            </div>
        </div>
    </header>


    <div class="container-fluid flex-grow-1 py-4 px-4">
        <div class="row g-4 h-100">
            <nav class="col-12 col-md-auto col-lg-auto">
                <div class="card border-0 shadow-sm p-3">
                    <form method="get" action="index.php" class="d-flex flex-column align-items-center gap-3 ">

			    <div class="col d-flex flex-column align-items-center">
				<button type="submit" name="page" value="IP" class="btn w-100 btn-square <?= $currentPage === 'IP' ? 'btn-secondary' : 'btn-dark' ?>">
				    <i class="bi bi-ethernet"></i>
				</button>
				<span class=" fw-semibold <?= $currentPage === 'IP' ? 'text-secondary' : 'text-dark' ?>">IP</span>
			    </div>

			    <div class="col d-flex flex-column align-items-center">
				<button type="submit" name="page" value="DHCP" class="btn w-100 btn-square <?= $currentPage === 'DHCP' ? 'btn-secondary' : 'btn-dark' ?>">
				    <i class="bi bi-diagram-3-fill"></i>
				</button>
				<span class=" fw-semibold <?= $currentPage === 'DHCP' ? 'text-secondary' : 'text-dark' ?>">DHCP</span>
			    </div>

			    <div class="col d-flex flex-column align-items-center">
				<button type="submit" name="page" value="DNS" class="btn w-100 btn-square <?= $currentPage === 'DNS' ? 'btn-secondary' : 'btn-dark' ?>">
				    <i class="bi bi-globe2"></i>
				</button>
				<span class=" fw-semibold <?= $currentPage === 'DNS' ? 'text-secondary' : 'text-dark' ?>">DNS</span>
			    </div>

			    <div class="col d-flex flex-column align-items-center">
				<button type="submit" name="page" value="DEBIT" class="btn w-100 btn-square <?= $currentPage === 'DEBIT' ? 'btn-secondary' : 'btn-dark' ?>">
				    <i class="bi bi-speedometer2"></i>
				</button>
				<span class=" fw-semibold <?= $currentPage === 'DEBIT' ? 'text-secondary' : 'text-dark' ?>">Débit</span>
			    </div>


			    <div class="col d-flex flex-column align-items-center">
				<button type="submit" name="page" value="FORUM" class="btn w-100 btn-square <?= $currentPage === 'FORUM' ? 'btn-secondary' : 'btn-dark' ?>">
				    <i class="bi bi-chat"></i>
				</button>
				<span class="fw-semibold <?= $currentPage === 'FORUM' ? 'text-secondary' : 'text-dark' ?>">Forum</span>
			    </div>

			    <div class="col d-flex flex-column align-items-center">
				<button type="submit" name="page" value="AUTRES" class="btn w-100 btn-square <?= $currentPage === 'AUTRES' ? 'btn-secondary' : 'btn-dark' ?>">
				    <i class="bi bi-gear"></i>
				</button>
				<span class=" fw-semibold <?= $currentPage === 'AUTRES' ? 'text-secondary' : 'text-dark' ?>">Autres</span>
			    </div>


                    </form>
                </div>
            </nav>


            <main class="col-12 col-md col-lg-9">

            	   <?php if ($error !== '') { ?>
			<div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
		    <?php } ?>

		   <?php if ($success !== '') { ?>
			<div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
		    <?php } ?>

                <div class="card border-0 shadow-sm h-100 p-4 bg-white">
                    <?php
                    if ($currentPage !== '' && isset($pages[$currentPage])) {
                        include $pages[$currentPage];
                    } else {
                        echo '
                        <div class="h-100 d-flex flex-column justify-content-center text-center text-muted">
                            <h4>Veuillez choisir un service via le menu latéral</h4>
                        </div>';
                    }
                    ?>
                </div>
            </main>

        </div>
    </div>

    <footer class="bg-dark text-secondary text-center py-3 mt-auto">
        Ajbilou Soufian
    </footer>

</body>
</html>
