<?php
// insertion qery
// is query sa data query sa hi bar bar insert karna para ga 
 "INSERT INTO user (name, email, password) VALUES ('Ayesha', 'ayesha123@gmail.com', '12334545') ";

 // is lia hum form bnata han tank user sa input la k database ma data insert karan 
 $name = $_POST['name']; 
 // $name ak variable ha or is ma jo $_POST['name'] ha na is ma name user ki input ha jo method POST k zariya idar pass hoi ha  phir asa hi sari information ko variables k equal rakh k pass karta han or phir query ma value ki jaga variables hota han phir user jo b input karta ha wo query k zariya input ho jata ha 

  "INSERT INTO user (name, email, password) VALUES ('$name', '$email', '$password')";

?>