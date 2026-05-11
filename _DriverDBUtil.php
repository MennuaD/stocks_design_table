<?php

require_once("./DBUtil.php");

$o = new DBUtil();
$results = $o->query("SELECT rank, symbol, marketCap FROM stocks limit 10");
$results2 = $o->query("SELECT * FROM industry order by 2 limit 10");

$queryJoin = <<<EOD
    SELECT s.rank, s.symbol, s.companyName, s.marketCap, i.industryDescription, i.industryCode 
    FROM stocks s 
    Inner Join industry i
    ON i.industryCode=s.sectorAndIndustry
    limit 15
EOD;

$results3 = $o->query($queryJoin);


echo "developer: Davis, Mennua Netri Herta " . DBUtil::$CR;
print_r($results);
echo str_repeat("-", 100) . DBUtil::$CR;
print_r($results2);

echo str_repeat("-", 100) . DBUtil::$CR;
print_r($results3);


//Mennua Netri Herta Davis
?>