<!-- Cookie :- 
Cookie is a small data file which store on user's computer.
Cookie accessible on all pages of website if you are not given path.
setcookie(name,value,expire,path,domain,secure);
only name parameter is required all other parameter are optional -->
<!-- name->it is used to set cookie name.
value->it is used to set value of cookie.
expire->it is used to set the expiry time of cookie.
path->it is used to specify the path on the server for 
which cookie will be available.
domain->it is used to specify the domain for which the cookie is available.
secure->it indicates that the cookie should be send only 
if a secure means HTTPS connection. -->
<?php
$cookie_name = "test";
$cookie_value = "techsima";
// echo time()+(60*60*24);86000
setcookie($cookie_name,$cookie_value,time()+60);
?>