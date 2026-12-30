 <?php
$data = parse_ini_file('/usr/local/bin/databox');

$START = explode(".", $data["DHCP_START"]);
$END = explode(".", $data["DHCP_END"]);
$startLong = ip2long($data["DHCP_START"]);
$endLong = ip2long($data["DHCP_END"]);
$span = max(1, $endLong - $startLong);
$nbMachines = $span;
$IP = explode(".",$data["IP"]);
$MASQUE = explode(".",$data["NETMASK"]);


function save($map){
        $handle = fopen('/usr/local/bin/databox', 'w');
        foreach ($map as $cle => $valeur) {
            fwrite($handle, $cle . '="' . $valeur . "\"\n");
        }
        fclose($handle);
}

function isValid(string $ip){
    $reserve = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_NO_RES_RANGE) !== false;
    $prive = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_NO_PRIV_RANGE) === false;
    return $reserve && $prive;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$error="";
$success="";


if (isset($_POST["ip-0"], $_POST["ip-1"], $_POST["ip-2"], $_POST["ip-3"], $_POST["masque-0"], $_POST["masque-1"], $_POST["masque-2"], $_POST["masque-3"])) {
    $ipRes      = trim($_POST["ip-0"]) . "." . trim($_POST["ip-1"]) . "." . trim($_POST["ip-2"]) . "." . trim($_POST["ip-3"]);
    $netmaskRes = trim($_POST["masque-0"]) . "." . trim($_POST["masque-1"]) . "." . trim($_POST["masque-2"]) . "." . trim($_POST["masque-3"]);
    $ipLong    = ip2long($ipRes);
    $maskLong  = ip2long($netmaskRes);
    $invMask   = (~$maskLong) & 0xFFFFFFFF;

    if ($ipLong === false) {
        $error = "Adresse IP invalide.";
    } elseif ($maskLong === false || ($invMask & ($invMask + 1)) !== 0 || $maskLong < ip2long("255.0.0.0") || $maskLong > ip2long("255.255.255.248")) {
        $error = "Masque de sous-réseau invalide (ex. 255.255.255.0).";
    } else {
        $networkLong   = $ipLong & $maskLong;
        $broadcastLong = $networkLong | $invMask;
        $firstHost = $networkLong + 1;
        $lastHost = $broadcastLong - 1;
        if ($ipLong <= $networkLong || $ipLong >= $broadcastLong) {
            $error = "Adresse IP invalide pour ce masque : choisissez une adresse entre " . long2ip($firstHost) . " et " . long2ip($lastHost) . ".";
        } elseif ($ipRes === $data["IP"] && $netmaskRes === $data["NETMASK"]) {
            $error = "Veuillez saisir de nouvelles informations.";
        } elseif (!isValid($ipRes) || !isValid(long2ip($networkLong)) || !isValid(long2ip($broadcastLong))) {
    		$error = "L'adresse IP et son masque doivent rester strictement dans une plage privé.";
	} elseif ((int)$_POST["ip-0"] === 192 && (int)$_POST["ip-1"] === 168 && (int)$_POST["ip-2"] === 254) {
    		$error = "Le sous-réseau 192.168.254.0/24 est réservé à la liaison entre la Box et le FAI.";
	} else {
	    $startLong = ip2long($data["DHCP_START"]);
	    $endLong = ip2long($data["DHCP_END"]);
            $span = max(1, $endLong - $startLong);

            $dhcpStart = null;
            $dhcpEnd   = null;

            if (($ipLong + 5 + $span) <= $lastHost) {
                $dhcpStart = $ipLong + 5;
                $dhcpEnd   = $dhcpStart + $span;
            } elseif (($ipLong + 1 + $span) <= $lastHost) {
                $dhcpStart = $ipLong + 1;
                $dhcpEnd   = $dhcpStart + $span;
            } elseif (($ipLong - 5 - $span) >= $firstHost) {
                $dhcpEnd   = $ipLong - 5;
                $dhcpStart = $dhcpEnd - $span;
            } elseif (($ipLong - 1 - $span) >= $firstHost) {
                $dhcpEnd   = $ipLong - 1;
                $dhcpStart = $dhcpEnd - $span;
            }

            if ($dhcpStart === null) {
                $error = "Ce masque est trop petit pour accueillir les " . $span . " machines DHCP actuelles sans chevaucher la Box.";
            } else {
            	if ($ipRes !== $data["IP"]) {
			$testIP = shell_exec("ping -c1 -W1 ".escapeshellarg($ipRes));
		        if(strpos($testIP,"0 received")!==false){
		                $data["IP"] = $ipRes;
		            	$data["NETMASK"] = $netmaskRes;
		           	$data["SUBNET"] = long2ip($networkLong);
		            	$data["DHCP_START"] = long2ip($dhcpStart);
		            	$data["DHCP_END"] = long2ip($dhcpEnd);
		                save($data);
		                shell_exec("sudo /usr/local/bin/box/script_ip.sh");
		                $success="Votre nouvelle adresse a bien été attribuée (".$ipRes.")";
		        }
		        else {
		                $error="Adresse déjà possédée par un utilisateur. Veuillez tester une nouvelle adresse !";
		        }
                }
		elseif($netmaskRes !== $data["NETMASK"]) {
		        $data["NETMASK"] = $netmaskRes;
		        $data["SUBNET"] = long2ip($networkLong);
		        $data["DHCP_START"] = long2ip($dhcpStart);
		        $data["DHCP_END"] = long2ip($dhcpEnd);
		        save($data);
		        shell_exec("sudo /usr/local/bin/box/script_ip.sh");
		        $success="Votre nouveau masque a a bien été attribuée (".$netmaskRes.") ";
		}
            }
        }
    }
}

elseif(isset($_POST["start-3"]) && isset($_POST["end-3"]) && isset($_POST["duree"]) ){
	$startRes = $_POST["start-0"].".".$_POST["start-1"].".".$_POST["start-2"].".".$_POST["start-3"];
        $endRes = $_POST["end-0"].".".$_POST["end-1"].".".$_POST["end-2"].".".$_POST["end-3"];
        $duree =  (int) $_POST["duree"];

	$maskLong   = ip2long($data["NETMASK"]);
	$subnetLong = ip2long($data["SUBNET"]);
	$boxLong    = ip2long($data["IP"]);
	$startLong  = ip2long($startRes);
	$endLong    = ip2long($endRes);
        $span = max(1, $endLong - $startLong);
	$invMask   = (~$maskLong) & 0xFFFFFFFF;


	if ($startLong === false || $endLong === false || $duree < 1) {
		$error = "Les informations DHCP renseignées sont invalides.";
	} elseif (($startLong & $maskLong) !== $subnetLong || ($endLong & $maskLong) !== $subnetLong) {
		$error = "La plage DHCP doit appartenir au sous-réseau ".$data['SUBNET'];
	} elseif ($startLong >= $endLong) {
		$error = "L'adresse de début doit être strictement inférieure à l'adresse de fin.";
	} elseif ($boxLong >= $startLong && $boxLong <= $endLong) {
		$error = "L'adresse de la box (".$data['IP'].") ne doit pas être incluse dans la plage DHCP.";
	}
	else {
                $data["DHCP_START"] = $startRes;
                $data["DHCP_END"] = $endRes;
                $data["DHCP_LEASE"] = $duree*60;
                save($data);
                shell_exec("sudo /usr/local/bin/box/script_dhcp.sh ");
                $success = "Votre configuration DHCP a été mise à jour";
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
        shell_exec("sudo /usr/local/bin/box/script_debit.sh");
        $success="Mesures effectuées ! Veuillez recharger la page.";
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
$MASQUE = explode(".", $data["NETMASK"]);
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
                	<h4 class="text-secondary fw-semibold">EXPERT</h4>
            	</div>

        	<a href="../index.php" class="btn btn-outline-light btn-sm px-3 py-2">Mode débutant</a>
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
	            <?php if ($error != "") { ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php } ?>

                   <?php if ($success != "") { ?>
                        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                    <?php } ?>

                <div class="card border-0 shadow-sm h-100 p-4 bg-white">
                    <?php
                    if ($currentPage !== '' && isset($pages[$currentPage])) {
                        include $pages[$currentPage];
                    } else {
                       echo'<div class="h-100 d-flex flex-column justify-content-center text-center text-muted">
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
