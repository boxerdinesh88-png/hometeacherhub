<?php

$sa4 = ['CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0'];
$photos = 'https://thumb.wikimedia.org/wikipedia/commons/thumb/';

// City => card colour, landmark, photo (Wikimedia Commons, 500px), file name there, photographer, [licence, licence link].
// Most of these licences require the photographer credit, so keep it when you change a photo.
// shortcut: photos load from Wikimedia's servers, copy them into public/ before heavy traffic.
return [
    'Delhi' => ['#0f6b5a', 'India Gate', $photos.'0/0e/IND_gate.jpg/500px-IND_gate.jpg', 'IND_gate.jpg', 'Anshrastogi1', ['CC0', 'https://creativecommons.org/publicdomain/zero/1.0/']],
    'Mumbai' => ['#1d4e89', 'Gateway of India', $photos.'d/d0/Arch-monument_-_Gate_Way_of_India.jpg/500px-Arch-monument_-_Gate_Way_of_India.jpg', 'Arch-monument_-_Gate_Way_of_India.jpg', 'Sharique Jamal', $sa4],
    'Bangalore' => ['#8a4b16', 'Vidhana Soudha', $photos.'b/b9/Assembly_situated_in_Banglore.jpg/500px-Assembly_situated_in_Banglore.jpg', 'Assembly_situated_in_Banglore.jpg', 'Mahek Pavthawala', $sa4],
    'Chennai' => ['#5b3a8c', 'Ripon Building', $photos.'5/5b/Ripon_Building_Chennai.JPG/500px-Ripon_Building_Chennai.JPG', 'Ripon_Building_Chennai.JPG', 'L.vivian.richard', ['Public domain', null]],
    'Kolkata' => ['#8c2f4f', 'Victoria Memorial', $photos.'5/59/DSC_0138_Victoria_Memorial_Kolkata.jpg/500px-DSC_0138_Victoria_Memorial_Kolkata.jpg', 'DSC_0138_Victoria_Memorial_Kolkata.jpg', 'Kinjal bose 78', $sa4],
    'Hyderabad' => ['#146c76', 'Charminar', $photos.'a/aa/Char_Minar_1.jpg/500px-Char_Minar_1.jpg', 'Char_Minar_1.jpg', 'Rangan Datta Wiki', $sa4],
    'Pune' => ['#6d5a12', 'Shaniwar Wada', $photos.'e/e4/Forts%2C_Castles_and_Palaces%2C_Shaniwaar_Wada.jpg/500px-Forts%2C_Castles_and_Palaces%2C_Shaniwaar_Wada.jpg', 'Forts,_Castles_and_Palaces,_Shaniwaar_Wada.jpg', 'SpeakingArch', $sa4],
    'Ahmedabad' => ['#3f4d5c', 'Sabarmati Riverfront', $photos.'9/99/Ahmedabad_Riverfront.JPG/500px-Ahmedabad_Riverfront.JPG', 'Ahmedabad_Riverfront.JPG', 'Vrajesh jani', ['CC BY-SA 3.0', 'https://creativecommons.org/licenses/by-sa/3.0']],
];
