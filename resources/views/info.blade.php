<!DOCTYPE html>
<html>
    <head> <title>Info Mahasisiwa</title> </head>
    <body>
        <h1>Saya adalah mahasiswa Program Studi:
            <?php
            if($progdi=="TI")
                echo "Teknik Informatika";
            elseif($progdi=="SI")
                echo "Sistem Informasi";
            elseif($progdi=="IK")
                echo "Ilmu Komunikasi";
            else
                echo "Tidak ada progdi tersebut di fakultas TIK";
            ?>
            <h/>
</body>
<html>