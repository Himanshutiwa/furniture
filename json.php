<!-- Json ->it is stand for javascript object notation.
it is a syntax for storing and exchanging data or its called text-based
format.

json_encode()-> it is used to encode a value into json format.
json_decode(jsondata,bool(default->false))-> it is used to decode or convert  
json data into php object. -->
<!-- JSON_NUMERIC_CHECK ->  -->
 <!-- JSON_PRESERVE_ZERO_FRACTION -->
<?php
    $arr = ['name'=>'vishal','age'=>"25.5",'language'=>"PHP"];
    $json1 = json_encode($arr,JSON_PRETTY_PRINT|JSON_NUMERIC_CHECK|JSON_PRESERVE_ZERO_FRACTION);
    // $json2 = json_encode($arr,JSON_NUMERIC_CHECK);
    // echo $json1;
    // echo $json2;
    // $data = 10.0;
    // echo json_encode($data,JSON_PRESERVE_ZERO_FRACTION);
    // print_r(json_decode($json,true))
    $arr = [1,2,3,4,4,5,6,6,7,7,7,7,1,2];
    $arr1=[];
    
    foreach($arr as $val){
        if(in_array($val,$arr1)){
            continue;
        }else{
            array_push($arr1,$val);
        }
    }
    print_r($arr1);
?>