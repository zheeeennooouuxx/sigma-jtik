<?php

if (!function_exists('cekLink')) {
    function cekLink($url){

        if(empty($url)){
            return 'nonaktif';
        }

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_USERAGENT => "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/120 Safari/537.36",
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTPHEADER => [
                "Accept: text/html,application/xhtml+xml",
                "Connection: keep-alive"
            ],
            CURLOPT_REFERER => "https://www.google.com"
        ]);

        curl_exec($ch);

        // ❗ cek error curl
        if(curl_errno($ch)){
            curl_close($ch);
            return 'timeout'; // lebih spesifik
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        // 🔥 LOGIKA STATUS BARU
        if($httpCode == 0){
            return 'nonaktif'; // tidak bisa konek sama sekali
        }

        if($httpCode >= 200 && $httpCode < 300){
            return 'aktif'; // normal
        }

        if($httpCode >= 300 && $httpCode < 400){
            return 'aktif'; // redirect masih oke
        }

        if($httpCode == 403){
            return 'nonaktif'; // kena blok (kayak ChatGPT)
        }

        if($httpCode >= 400 && $httpCode < 500){
            return 'nonaktif'; // client error
        }

        if($httpCode >= 500){
            return 'nonaktif'; // server bermasalah
        }

        return 'nonaktif';
    }
}


if (!function_exists('updateStatusLink')) {
    function updateStatusLink($conn, $table, $id_field, $url_field, $status_field, $time_field = null){

        $query = "SELECT $id_field, $url_field FROM $table";
        $data = mysqli_query($conn, $query);

        if(!$data){
            return false;
        }

        while($d = mysqli_fetch_assoc($data)){

            $url = $d[$url_field] ?? null;
            $status = cekLink($url);
            $id = (int)$d[$id_field];

            if($time_field){
                $stmt = $conn->prepare("UPDATE $table SET $status_field=?, $time_field=NOW() WHERE $id_field=?");
                $stmt->bind_param("si", $status, $id);
            } else {
                $stmt = $conn->prepare("UPDATE $table SET $status_field=? WHERE $id_field=?");
                $stmt->bind_param("si", $status, $id);
            }

            $stmt->execute();
            $stmt->close();
        }

        return true;
    }
}


if (!function_exists('cekSingleLink')) {
    function cekSingleLink($url){
        return cekLink($url);
    }
}
?>