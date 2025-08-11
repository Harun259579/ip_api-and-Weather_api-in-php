<?php
//curl()--client URL
$ch = curl_init(); //CURL INITIALIZE
curl_setopt($ch,CURLOPT_URL,"http://ip-api.com/json");//website url set
curl_setopt($ch,CURLOPT_RETURNTRANSFER,1); //data return

$result = curl_exec($ch); //curl execute/run

$result = json_decode($result); //json data k php te convert
if($result->status == 'success') //check status,status success hola value show krva
{
	echo "Country: ".$result->country."<br>";
	echo "Region: ".$result->region."<br>";
	echo "City: ".$result->city."<br>";
	echo "ZIP: ".$result->zip."<br>";
	
	if(isset($result->lat) && isset($result->lon)) 
	// condition sara o value show korba kokono jodi condition dia value abnte hoy tokon aibabae use krbo taidekano asa.
	{
		echo "Lat: ".$result->lat."<br>";
		echo "Lon: ".$result->lon."<br>";
	}
	echo "IP Adress: ".$result->query."<br>";

}

?>