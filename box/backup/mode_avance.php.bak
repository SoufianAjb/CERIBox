<?php

$data = parse_ini_file('/usr/local/bin/databox');
$IP = explode(".",$data["IP"]);
$MASQUE = explode(".",$data["NETMASK"]);
$START = explode(".",$data["DHCP_START"]);
$END = explode(".",$data["DHCP_END"]);
$nbMachines = $END[3]-$START[3];


// A appeller toujours après avoir modifier le data
function save($map){
    	$handle = fopen('/usr/local/bin/databox', 'w');
	foreach ($map as $cle => $valeur) {
	    fwrite($handle, $cle . '="' . $valeur . "\"\n");
	}
	fclose($handle);
}

if(isset($_POST["ip-3"])){
        if($_POST["ip-3"]>1 && $_POST["ip-3"]<255)
        {
                $ipRes = $_POST["ip-0"].".".$_POST["ip-1"].".".$_POST["ip-2"].".".$_POST["ip-3"];
                $netmaskRes = $_POST["masque-0"].".".$_POST["masque-1"].".".$_POST["masque-2"].".".$_POST["masque-3"];
                
                $testIP = shell_exec("ping -c1 -W1 ".$ipRes);
                if(strpos($testIP,"0 received")!=false){
                	$data["IP"] = $ipRes;
                	$data["NETMASK"] = $netmaskRes;
                	$data["DHCP_START"] = $_POST["ip-0"].".".$_POST["ip-1"].".".$_POST["ip-2"].".".($_POST["ip-3"]+5);
		        $data["DHCP_END"] = $_POST["ip-0"].".".$_POST["ip-1"].".".$_POST["ip-2"].".".($_POST["ip-3"]+$nbMachines);
                	save($data);
                        shell_exec("sudo /usr/local/bin/box/script_ip.sh");
                        echo "Votre nouvelle adresse a bien été attribuée (".$ipRes.")";
                }
                else {
                        echo "Adresse déjà possédée par un utilisateur. Veuillez tester une nouvelle adresse !";
                }
        }
        else {
                echo "Adresse IP invalide : Adresse ip de ... à ...";
        }
}


if(isset($_POST["start-3"]) && isset($_POST["end-3"]) && isset($_POST["duree"]) ){
	$maskLong   = ip2long($data["NETMASK"]);
		//VErifications !
	/*
	    $subnetLong = ip2long($data["SUBNET"]);
	    $boxLong    = ip2long($data["IP"]);
	    $startLong  = ip2long($startIp);
	    $endLong    = ip2long($endIp);

	    if ($startLong === false || $endLong === false || $dureeMin < 1) {
		$message = "Les informations DHCP renseignées sont invalides.";
		$erreur = true;
	    } elseif (($startLong & $maskLong) !== $subnetLong || ($endLong & $maskLong) !== $subnetLong) {
		$message = "La plage DHCP doit appartenir au sous-réseau {$data['SUBNET']}.";
		$erreur = true;
	    } elseif ($startLong >= $endLong) {
		$message = "L'adresse de début doit être strictement inférieure à l'adresse de fin.";
		$erreur = true;
	    } elseif ($boxLong >= $startLong && $boxLong <= $endLong) {
		$message = "L'adresse de la box ({$data['IP']}) ne doit pas être incluse dans la plage DHCP.";
		$erreur = true;
	    }
	    else {
	    	echo "ok";
	   }
	*/
        if($_POST["start-3"]<0 || $_POST["end-3"]<0 || $_POST["duree-3"]<0)
        {
                echo "Les informations renseignées sont invalides";
        }
        else if($_POST["start-3"]>$_POST["end-3"]){
        	echo "Veuillez entrer un départ plus petit que l'arrivée";
	}
        else
        {
        	// Verif que ca fait bien partie du reseau
        	$startRes = $_POST["start-0"].".".$_POST["start-1"].".".$_POST["start-2"].".".$_POST["start-3"];
                $endRes = $_POST["end-0"].".".$_POST["end-1"].".".$_POST["end-2"].".".$_POST["end-3"];
                $duree =  $_POST["duree"];
                $data["DHCP_START"] = $startRes;
                $data["DHCP_END"] = $endRes;
                $data["DHCP_LEASE"] = $duree*60;
                save($data);
                shell_exec("sudo /usr/local/bin/box/script_dhcp.sh ");
                echo "Votre configuration DHCP a été mise à jour";
        }
}

if(isset($_POST["dns"])){
    $dns = strtolower(trim($_POST["dns"]));
    if(preg_match('/^[a-z0-9-]+$/', $dns)){
        $data["SUBDOMAIN"] = $dns;
        $data["DNS_NAME"] = $dns . "." . $data["FAI_NAME"];
        save($data);
        shell_exec("sudo /usr/local/bin/box/script_dns.sh");
        echo "Votre sous-domaine DNS est désormais : " . $data["DNS_DOMAIN"];
    }
    else {
        echo "Nom invalide : utilisez uniquement des lettres, chiffres ou tirets (sans point).";
    }
}


?>

<!DOCTYPE html>
<html lang="fr">
        <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Box Internet Soso</title>
        </head>
        <body>
                <h2>Bienvenue sur le mode avancé</h2>
                <form action="mode_avance.php"  method="post">
			Adresse IP:
			<input type="text" value="<?= $IP[0] ?>" required name="ip-0" size=3>.
			<input type="text" value="<?= $IP[1] ?>" required name="ip-1" size=3>.
			<input type="text" value="<?= $IP[2] ?>" required name="ip-2" size=3>.
			<input type="text" value="<?= $IP[3] ?>" required name="ip-3" size=3>
                        <br>

                        Masque de Réseau:
                        <input type="text" value="<?= $MASQUE[0] ?>" readonly name="masque-0" size=3>.
                        <input type="text" value="<?= $MASQUE[1] ?>" required name="masque-1" size=3>.
                        <input type="text" value="<?= $MASQUE[2] ?>" required name="masque-2" size=3>.
                        <input type="text" value="<?= $MASQUE[3] ?>" required name="masque-3" size=3>
                        <br>
                        <input type="submit" value="Changer mon adresse IP">
                </form>

                <h3>Configuration du Serveur DHCP </h3>
                <form action="mode_avance.php"  method="post">
                       	Première adresse :
                       	<input type="text" value="<?= $START[0] ?>" name="start-0" required size=3>.
                       	<input type="text" value="<?= $START[1] ?>" name="start-1" required size=3>.
                       	<input type="text" name="start-2" value="<?= $START[2] ?>" required size=3>.
                       	<input type="text" name="start-3" value="<?= $START[3] ?>" required size=3>
                       	<br>

                	Dernière adresse :
                	<input type="text" value="<?= $END[0] ?>" name="end-0" required size=3>.
                	<input type="text" value="<?= $END[1] ?>" name="end-1" required size=3>.
                	<input type="text" value="<?= $END[2] ?>" name="end-2" required size=3>.
                	<input type="text" name="end-3" value="<?= $END[3] ?>" required size=3>
                	<br>

                        Délai du bail (minutes):
                        <input type="text" name="duree" value="<?= $data['DHCP_LEASE']/60 ?>" required>
                        <br><br>
                        <input type="submit" value="Modifier la configuration DHCP">
                </form>

                <h3>Gestion du DNS</h3>
                <form action="mode_avance.php"  method="post">
			Nom du serveur DNS :
			<input type="text" name="dns" value="<?= $data['SUBDOMAIN'] ?>" required>.
			<input type="text" value="<?= $data['FAI_NAME'] ?>" disabled>
			<br><br>
                        <input type="submit" value="Modifier la configuration DNS">
                </form>


                <a href="index.php">Mode débutant</a>
        </body>
</html>




