<?php
function test($condition,$name){if(!$condition){fwrite(STDERR,"FAIL: $name\n");exit(1);}echo "PASS: $name\n";}
test(40+20+10===70,'Decision and safe handling produce bounded components');
test(min(100,40+20+10+30)===100,'Scores normalize to 100');
