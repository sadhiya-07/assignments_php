<?php
function printevennum($start, $end){
    for($i=$start;$i<=$end;$i++){
        if($i%2==0){
            echo $i. " ";
        }
    }
}
printevennum(1,20);
?>
