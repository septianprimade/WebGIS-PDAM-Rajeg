<?php
$url=file_get_contents("http://localhost:8080/geoserver/rejeg/ows?service=WFS&version=1.0.0&request=GetFeature&typeName=rejeg%3Apelayanan&outputFormat=application%2Fjson");  
echo($url);
?>