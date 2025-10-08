<?php
function changeDateFormate($date,$date_format){
    return \Carbon\Carbon::createFromFormat('Y-m-d', $date)->format($date_format);    
}

function createBreadcrumbs($routerPath)
{
    $breadcrumbs = '<ol class="breadcrumb">';
    $path = '/';
    $length = count($routerPath) - 1;
    foreach($routerPath as $key=>$routeName){
        $path = $path.$routeName.'/';
        if($length == $key){
            $breadcrumbs .= '<li class="breadcrumb-item active">'.ucwords($routeName).'</li>';
        }else{
            $breadcrumbs .= '<li class="breadcrumb-item"><a href="'.$path.'">'.ucwords($routeName).'</a></li>';
        }
        
    }
    $breadcrumbs .= '</ol>';
    return $breadcrumbs;
}

function getReadCsvDetails($filename, $delimiter = ',')
{
    // ini_set("memory_limit","16M");
    // die("inside helper");
    if(!file_exists($filename) || !is_readable($filename)){  
        if ( !file_exists($filename) )
        echo "NOT EXIST " .$filename;
        return FALSE;
    }

    $header = NULL;
    $data = array();
    if (($csvFile = fopen($filename, 'r')) !== FALSE) {
            //$i =0;
        while (($row = fgetcsv($csvFile, 100000, $delimiter)) !== FALSE) {
            if(!$header) {
                $header = $row;
                $header = str_replace(' ', '_', $header);
                $header = str_replace('_-_', '-', $header);
                $header = array_map('strtolower', $header);

            } else {
                for($i=0; $i< count($header);$i++) {
                    if(!isset($row[$i])) {
                        $row[$i] = '';
                    }
                }
                $data[] = array_combine($header, $row);
            }

        }
        fclose($csvFile);
    }
    return $data;
}
