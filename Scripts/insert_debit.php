<?php
$data = parse_ini_file('/usr/local/bin/databox');

$host= "host=localhost";
$port= "port=5432";
$dbname= "dbname=Box";
$credentials = "user=admin password=admin";
$db = pg_connect( "$host $port $dbname $credentials" );
if(!$db){
	exit("Erreur lors de l'ouverture de la base de données .");
}

$sql = <<<EOF
CREATE TABLE IF NOT EXISTS Debit (
    id SERIAL PRIMARY KEY,
    debit_desc FLOAT NOT NULL,
    debit_asc FLOAT NOT NULL,
    date TIMESTAMP(0) DEFAULT CURRENT_TIMESTAMP
);
EOF;

$ret = pg_query($db, $sql);
if (!$ret) {
    exit("Erreur SQL : " . pg_last_error($db));
}


$res = pg_query_params($db,"INSERT INTO Debit (debit_desc, debit_asc) VALUES ($1, $2);",
	 	[$data["LAST_DESC"], $data["LAST_ASC"]]);
?>
