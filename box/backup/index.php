
<?php

$IP = $_SERVER['REMOTE_ADDR'];
$IP_ROUTEUR = $_SERVER['SERVER_ADDR'];
$mac="";
$handle = fopen("/proc/net/arp", "r");
if ($handle) {
        while (($line = fgets($handle)) !== false) {
                if(strpos($line,$IP)!==false){
                        $data = preg_split('/\s+/', trim($line));
                        $mac = $data[3];
                }
        }
        fclose($handle);
}

if(isset($_POST["ip"])){
        if($_POST["ip"]>0 && $_POST["ip"]<255)
        {
                $ip = escapeshellarg("192.168.0.".$_POST["ip"]);
                $testIP = shell_exec("ping -c1 -W1 ".$ip);
                if(strpos($testIP,"0 received")!=false){
                        if($IP!=$IP_ROUTEUR){
                                shell_exec("sudo /usr/local/bin/box/script_ip_host.sh ".$ip." ".$mac);
                        }
                        else {
                                shell_exec("sudo /usr/local/bin/box/script_ip.sh ".$ip);
                        }
                        echo "Votre nouvelle adresse a bien été attribuée (".$ip.")";
                }
                else {
                        echo "Adresse déjà possédée par un utilisateur";
                }
        }
        else {
                echo "Adresse IP invalide";
        }
}


$defaultNb="";
$handle = fopen("/etc/dhcp/dhcpd.conf", "r");
if ($handle) {
	while (($line = fgets($handle)) !== false) {
       		if(strpos($line,"range")!=false){
			$data = explode(" ", trim($line, "; \t"));
			$startIp = explode(".",$data[1]);
			$endIp = explode(".",$data[2]);
			$defaultStart = $startIp[3];
			$defaultEnd = $endIp[3];
			$defaultNb=$defaultEnd-$defaultStart-4;
		}
       	}
	fclose($handle);
}

if(isset($_POST["dhcpNb"])){
        if($_POST["dhcpNb"]>0 && $_POST["dhcpNb"]<230)
        {
                $nb = escapeshellarg($_POST["dhcpNb"]);
                shell_exec("sudo /usr/local/bin/box/script_dhcp_simple.sh ".$nb);
                echo "Votre box peut maintenant accueilir jusqu'à ".$nb." appareils.";
        }
        else {
                echo "Nombre d'appareils demandés invalide";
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
        		<h2>Bienvenue sur le mode débutant</h2>
                <form action="index.php"  method="post">
                        Quelle numéro d'identification (adresse) souhaitez-vous attribuer à votre machine ? <input type="text" size="3" value=" <?= explode(".",$IP)[3] ?>" name="ip">
                        <br>
                        <input type="submit" value="Changer mon adresse de machine">
                </form>

                <h3>Combien d'appareils seront connectés à votre box ?</h3>
                <form action="index.php"  method="post">
                        Nombre d'appareils : <input type="text" name="dhcpNb" value="<?= $defaultNb?>">
                        <br>
                        <input type="submit" value="Modifier le nombre d'appareils">
                </form>
		
		<h3>Envie de modifier des informations sur le DNS ? Allez sur le mode Avancé</h3>
		<br>
		<br>
		<a href="mode_avance.php">Mode avancé</a>
        </body>
</html>

