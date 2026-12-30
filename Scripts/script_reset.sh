#!/bin/bash

save="/usr/local/bin/databox.bak"
current="/usr/local/bin/databox"

cat $save > $current

sh /usr/local/bin/box/script_ip.sh #Fais appel aux 2 autres

