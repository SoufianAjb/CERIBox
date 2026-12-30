 #!/bin/bash

DATA_FILE="/usr/local/bin/databox"
. $DATA_FILE

desc=$(/usr/bin/time -f "%e" scp -o Compression=no root@$FAI_IP:/var/local/file-debit.bin /tmp/test_debit.bin 2>&1 >/dev/null)
rm -f /tmp/test_debit.bin

asc=$(/usr/bin/time -f "%e" scp -o Compression=no /var/local/file-debit.bin root@$FAI_IP:/tmp/test_debit.bin 2>&1 >/dev/null)
ssh root@$FAI_IP "rm -f /tmp/test_debit.bin"


debit_desc=$(echo "scale=2; 500 / $desc" | bc)
debit_asc=$(echo "scale=2; 500 / $asc" | bc)

sed -i "s/^LAST_DESC=.*/LAST_DESC=\"$debit_desc\"/" "$DATA_FILE"
sed -i "s/^LAST_ASC=.*/LAST_ASC=\"$debit_asc\"/" "$DATA_FILE"

chown www-data:www-data "$DATA_FILE"
chmod 755 "$DATA_FILE"

php /usr/local/bin/box/insert_debit.php



