<h1> Nested loop </h1>


<!-- /*=====================================
         Nested loop / inner loop
========================================*/ -->

<!-- Nested loop / inner loop:  loop er vitore loop chalano k nested loop/inner loop bole. jokhon amader ak loop er vitore arek loop chalano dorkar hoy, tokhon amra ata use kori. Niche example dewa holo: -->

<?php
   for ( $outer_list = 1; $outer_list <= 3; $outer_list++ ) {

         echo "List $outer_list<br>";

         for ($inner_list = 1; $inner_list <=2; $inner_list++){
            echo "---Inner list $inner_list<br>";
         }
   }

// Note: Nested loop / inner loop-- prothemo outer loop ta akbar chalabe/iterate korbe. then er viotore thaka loop/inner loop ($inner_list) ta k condition onojae chalano shes korbe. then ata abar outer loop ($outer_list) a jabe and ata k akbar chalbe. after that inner loop a jabe and atake chalono shes korbe. abar outer loop a jabe...... avabe jotokhon na outer loop er condition fullfil/false hoy ata cholte thakbe....

?>








