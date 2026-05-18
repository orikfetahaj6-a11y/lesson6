<?php
    $file = fopen('test.txt', 'r');
    //r-vetem lexim
    //r++ - lexim dhe shkrim
    //w --shkrim
    
    // $my_filename = "tasks.txt";
    // $my_file = fopen($my_filename,'r');
    // $my_size = filesize($my_filename);
    // $my_filedata = fread($my_file,$my_size) ;


    $file = fopen('tasks.txt', 'r');
    while(!feof($file)){
        echo fgets($file) . "<br>";
    }
    fclose($file);

    // $my_file = fopen("index.txt","w");
    // $my_text = "Digital school";
    // fwrite($my_file,$my_text);

    $my_file = fopen("GoldenEagle.txt","a");
    $my_text = "Orik";
    fwrite($my_file,$my_text);

    //  file_put_contents
    file_put_contents("test.txt","orik baba")


?>