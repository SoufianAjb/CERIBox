
<?php

function save($map){
        $handle = fopen('/usr/local/bin/databox', 'w');
        foreach ($map as $cle => $valeur) {
            fwrite($handle, $cle . '="' . $valeur . "\"\n");
        }
        fclose($handle);
}

$dataFile = @parse_ini_file('/usr/local/bin/databox');


    $data = [
        "IP"         => "192.168.0.1",
        "NETMASK"    => "255.255.255.0",
        "SUBNET"     => "192.168.0.0",
        "DHCP_START" => "192.168.0.10",
        "DHCP_END"   => "192.168.0.50",
        "DHCP_LEASE" => "600",
        "FAI_IP"     => "192.168.254.1",
        "FAI_NAME"   => "fai.com",
        "SUBDOMAIN"  => "box",
        "DNS_NAME"   => "box.fai.com",
        "WAN_IP"     => "192.168.254.2",
        "LAST_DESC"  => $dataFile["LAST_DESC"] ?? "0",
        "LAST_ASC"   => $dataFile["LAST_ASC"] ?? "0",
    ];


    $handle = fopen("/etc/dhcp/dhcpd.conf", "r");
    if ($handle) {
        while (($line = fgets($handle)) !== false) {
            $clean = trim($line, "; \t\n\r");
            $parts = preg_split('/\s+/', $clean);

            //range 192.168.0.10 192.168.0.50;
            if (strpos($clean, "range") === 0) {
                $data["DHCP_START"] = $parts[1];
                $data["DHCP_END"] = $parts[2];
            }

            // subnet 192.168.0.0 netmask 255.255.255.0 {
            if (strpos($clean, "subnet") === 0) {
                $data["SUBNET"] = $parts[1];
                $data["NETMASK"] = $parts[3];
            }

            // default-lease-time 600;
            if (strpos($clean, "default-lease-time") === 0) {
                $data["DHCP_LEASE"] = $parts[1];
            }

            // option routers 192.168.0.1;
            if (strpos($clean, "option routers") === 0) {
                $data["IP"] = $parts[2];
            }
        }
        fclose($handle);
    }



    $handle = fopen("/etc/network/interfaces", "r");
    if ($handle) {
        $iface = "";
        while (($line = fgets($handle)) !== false) {
            $clean = trim($line);
            $parts = preg_split('/\s+/', $clean);

            if ($parts[0] === "iface") {
                $iface = $parts[1];
            }
            elseif ($iface === "eth1") {
                if ($parts[0] === "address") $data["IP"] = $parts[1];
                if ($parts[0] === "netmask") $data["NETMASK"] = $parts[1];
                if ($parts[0] === "network") $data["SUBNET"]  = $parts[1];
            }
            elseif ($iface === "eth2") {
                if ($parts[0] === "address") $data["WAN_IP"] = $parts[1];
            }
        }
        fclose($handle);
    }


    $handle = fopen("/etc/bind/named.conf.local", "r");
    if ($handle) {
        while (($line = fgets($handle)) !== false) {
            $clean = trim($line);
            if (strpos($clean, "zone") === 0) {
                $zoneName = explode('"', $clean);
                $zoneName = $zoneName[1];
                if (strpos($zoneName, "in-addr.arpa") === false) {
                    $data["DNS_NAME"]  = $zoneName;
                    $parts = explode(".", $zoneName, 2);
                    $data["SUBDOMAIN"] = $parts[0];
                    $data["FAI_NAME"]  = $parts[1];
                    break;
                }
            }
        }
        fclose($handle);
    }


    $handle = fopen("/etc/bind/named.conf.options", "r");
    if ($handle) {
        while (($line = fgets($handle)) !== false) {
            if (strpos(trim($line), "forwarders") === 0) {
		  $data["FAI_IP"] = trim(fgets($handle), "; \t\n\r");
		  break;
	    }
        }
        fclose($handle);
    }
    save($data);

?>
