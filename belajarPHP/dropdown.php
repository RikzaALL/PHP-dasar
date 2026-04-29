<?php
function hari ($namahari){
    echo "Hari Lahir Anda :<br>";
    $hari = array(
        "Senin",
        "Selasa",
        "Rabu",
        "Kamis",
        "Jumat",
        "Sabtu",
        "Minggu"
    );
    echo "<select name='hari'>";
    for ($i = 0; $i < 7; $i++) {
        echo "<option value='$hari[$i]'>$hari[$i]</option>";
    }
    echo "</select><br>";
};
hari ("namahari");
?>

<?php
function bulan ($namaBulan){
    echo "Bulan Lahir Anda :<br>";
    $bulan = array(
        "Januari",
        "Februari",
        "Maret",
        "April",
        "Mei",
        "Juni",
        "Juli",
        "Agustus",
        "September",
        "Oktober",
        "November",
        "Desember"
    );
    echo "<select name='bulan'>";
    for ($i = 0; $i < 12; $i++) {
        echo "<option value='$bulan[$i]'>$bulan[$i]</option>";
    }
    echo "</select>";
};
bulan ("namabulan");
?>