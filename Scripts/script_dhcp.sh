#!/bin/bash

. /usr/local/bin/databox

cat > /etc/dhcp/dhcpd.conf << EOF

ddns-update-style none;

default-lease-time $DHCP_LEASE;
max-lease-time $DHCP_LEASE;
min-lease-time $DHCP_LEASE;
authoritative;

subnet $SUBNET netmask $NETMASK {
        range $DHCP_START $DHCP_END;
        option routers $IP;
       	option domain-name-servers $IP;
        option domain-name "$DNS_NAME";

}

log-facility local7;

EOF

systemctl restart isc-dhcp-server
