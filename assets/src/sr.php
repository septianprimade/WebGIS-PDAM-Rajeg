<?php
// include 'assets/src/db.php';
require_once 'connection.php';

    $dsn = "pgsql:host=$host;port=5433;dbname=$db;";
	// make a database connection
	$pdo = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => FALSE]);
    // $data= array();
    // $sql="SELECT COUNT(gid) FROM admin_kec_gorontalo";
    $result= $pdo->query("SELECT *, ST_AsGeoJSON(geom, 5) AS geojson FROM pelanggan");
    $features=[]; 
    foreach($result as $row){
        unset($row['geom']);
        $geometry=$row['geojson']=json_decode($row['geojson']);
        unset($row['geojson']);
        $feature=["type"=>"Feature", "geometry"=>$geometry, "properties"=>$row];
        array_push($features, $feature);
    }
    $featureCollection=["type"=>"FeatureCollection", "features"=>$features];
    echo json_encode($featureCollection);
    
?>