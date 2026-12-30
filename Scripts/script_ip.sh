#!/bin/bash

. /usr/local/bin/databox

IFACE=eth1

cat > /etc/network/interfaces << EOF
auto lo
iface lo inet loopback

auto eth0
iface eth0 inet dhcp

auto $IFACE
iface $IFACE inet static
	address $IP
	netmask $NETMASK
	network $SUBNET

auto eth2
iface eth2 inet static
        address 192.168.254.2
        netmask 255.255.255.0
        network 192.168.254.0

EOF

ip addr flush dev "$IFACE"
ifdown $IFACE
ifup $IFACE

cat > /etc/bind/named.conf.options << EOF
acl local-network {
    ${SUBNET}/24;
};

options {
    directory "/var/cache/bind";
    forwarders {
        ${FAI_IP};
    };
    listen-on { 127.0.0.1; ${WAN_IP}; ${IP}; };
    allow-query { localhost; local-network; 192.168.254.0/24; };
    recursion yes;
    dnssec-validation no;
    auth-nxdomain no;
    listen-on-v6 { none; };
};
EOF

sh /usr/local/bin/box/script_dhcp.sh
sh /usr/local/bin/box/script_dns.sh

