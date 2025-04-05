<?php
// CSS dosyasını dinamik olarak sürüm numarası ekleyerek dahil et
$main_css_version = filemtime('../../css/main.css');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../css/reset.css">
    <link rel="stylesheet" href="../../css/main.css?v=<?php echo $main_css_version; ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="../../jscript/app.js"></script>
</head>
<body>
    <div class='container'>
        <div class="source-box">
            <input type="text" class="source-input" id="source" placeholder="Barkod Giriniz">
            <button class="ara">ARA</button>
        </div>
        <div class="alt_menu">
            <button class="newcurrent">GELİR OLUŞTUR</button>
            <div class="altmenu_nav">
                <button class="altmenunav_buttons" id="delete">SİL</button>
                <button class="altmenunav_buttons" id="edit">DÜZENLE</button>
            </div>
        </div>
        <div class="table-box">    
            <table class='table-main'>
                <thead class='table-row-sticky'>
                    <th class='table-row-th'>MÜŞTERİ</th>
                    <th class='table-row-th'>FATURA NUMARASI</th>
                    <th class='table-row-th'>KASALAR</th>
                    <th class='table-row-th'>TUTAR</th>
                </thead>
                <tbody class='table-row-scroll'>
                    <?php
                        include("../../../conn.php");
                        $user = $_COOKIE['email'];
                        $query = $db->prepare("SELECT * FROM invoicespayments WHERE user = :user ORDER BY id DESC");
                        $query->execute(array(':user' => $user));
                        if ($query) {
                            $datas = $query->fetchAll(PDO::FETCH_ASSOC);
                            foreach($datas as $data){
                                    echo "<tr class='table-tr' id='".$data['id']."'>";
                                        $currents = $db->prepare("SELECT * FROM currents WHERE user = :user ORDER BY id DESC");
                                        $currents->execute(array(':user' => $user));
                                        foreach($currents as $current){
                                            if(intval(trim($current['identity'])) == intval(trim($data['customer']))){
                                                echo "<td class='table-td' id='".$current['name']."' style='padding:10px;'>".$current['name']."</td>";
                                            }
                                        }
                                        echo "<td class='table-td' id='".$data['taxnumber']."'style='padding:10px;'>".$data['taxnumber']."</td>";
                                        echo "<td class='table-td' id='".$data['cash']."'style='padding:10px;'>".$data['cash']."</td>";
                                        if($data['paytype'] == true){
                                            echo "<td class='table-td' style='color:green;' id='".$data['price']."'style='padding:10px;'> ";
                                            echo '+ '.$data['price']."</td>";
                                        }else if($data['paytype'] == false){
                                            echo "<td class='table-td' style='color:red;' id='".$data['price']."'style='padding:10px;'>".$data['price']."</td>";
                                        }
                                    echo "</tr>";
                                }
                         }else {
                             echo "Sorgu başarısız!";
                         }

                        ?>
                </tbody>
            </table>
        </div>
    </div>
</body>