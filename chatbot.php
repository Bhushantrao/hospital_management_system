<?php

$message = strtolower(trim($_POST['message']));

$botData = [

[
"keywords"=>["hi","hello","hey"],
"response"=>"Hello! Welcome to Global Hospital 👋"
],

[
"keywords"=>["appointment","book","schedule"],
"response"=>"Go to Book Appointment section and choose doctor, date and time."
],

[
"keywords"=>["doctor","ashok","rahul","priya","physician"],
"response"=>"Doctor details are available in the Doctor section."
],

[
"keywords"=>["general","general physician","general medicine"],
"response"=>"General Physician department handles fever, cold, headache and routine health issues."
],

[
"keywords"=>["cardiology","heart"],
"response"=>"Cardiology department treats heart-related problems."
],

[
"keywords"=>["neurology","brain"],
"response"=>"Neurology department treats brain and nervous system problems."
],

[
"keywords"=>["blood","donation","donor"],
"response"=>"Blood groups available: A+, A-, B+, B-, AB+, AB-, O+, O-"
],

[
"keywords"=>["medicine","prescription","tablet"],
"response"=>"Prescription details are available in the Prescription section."
],

[
"keywords"=>["fees","payment","bill"],
"response"=>"Go to Prescription section and click Pay Bill."
]

];

$bestMatch = "";
$highestScore = 0;

foreach($botData as $item){

$score=0;

foreach($item["keywords"] as $keyword){

if(strpos($message,$keyword)!==false){

$score++;
}

}

if($score>$highestScore){

$highestScore=$score;
$bestMatch=$item["response"];

}

}

if($highestScore>0){

echo $bestMatch;

}
else{

echo "Sorry, I don't understand. Ask about doctors, departments, appointments, blood donation, medicines or payments.";

}

?>