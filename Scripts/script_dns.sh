#!/bin/bash

. /usr/local/bin/databox

IP1=`echo "$IP" | cut -d '.' -f1`
IP2=`echo "$IP" | cut -d '.' -f2`
IP3=`echo "$IP" | cut -d '.' -f3`
IP4=`echo "$IP" | cut -d '.' -f4`
fai="root@$FAI_IP"

rm /etc/bind/db.*.$FAI_NAME

cat > /etc/bind/db.$DNS_NAME << EOF

\$TTL    604800
@       IN      SOA     ns2.$DNS_NAME. root.$DNS_NAME. (
                              3         ; Serial
                         604800         ; Refresh
                          86400         ; Retry
                        2419200         ; Expire
                         604800 )       ; Negative Cache TTL
;
@       IN      NS      ns2.$DNS_NAME.
@	IN	A	$IP
ns2     IN      A       $IP
www     IN      CNAME   ns2

EOF


cat > /etc/bind/db.192 << EOF

\$TTL    604800
@       IN      SOA     ns2.$DNS_NAME. root.$DNS_NAME. (
                              3         ; Serial
                         604800         ; Refresh
                          86400         ; Retry
                        2419200         ; Expire
                         604800 )       ; Negative Cache TTL
;
@       IN      NS      ns2.$DNS_NAME.
$IP4	IN      PTR     ns2.$DNS_NAME.

EOF

cat > /etc/bind/named.conf.local << EOF

zone "$DNS_NAME" {
        type master;
        file "/etc/bind/db.$DNS_NAME";
};

zone "$IP3.$IP2.$IP1.in-addr.arpa" {
        type master;
        file "/etc/bind/db.192";
};

EOF


ssh $fai "cat > /etc/bind/box && systemctl restart bind9" << EOF
${SUBDOMAIN}	IN	NS	ns2.${DNS_NAME}.
ns2.${DNS_NAME}.	IN	A	${WAN_IP}
EOF

sh /usr/local/bin/box/script_dhcp.sh

systemctl restart bind9
