<?php
ini_set('display_errors', 1);
error_reporting(E_ALL); 
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        include('../conn.php');
        require_once('Classes/payments.Class.php');
        if($_POST['state'] === 'source'){
            $user = $_COOKIE['email'];
            $key = "%".$_POST['key']."%";
            $value = $_POST['value'];
            $table = $_POST['table'];
            $query = $db->prepare ("SELECT * FROM $table WHERE user = ? AND $value LIKE ?");
            $query->execute([$user,$key]);
            $results = $query->fetchAll(PDO::FETCH_ASSOC);
            $json = json_encode($results);
            echo $json;    
        
        }else if($_POST['state'] === 'look'){
            $table = $_POST['table'];
            $ıd = $_POST['id'];
            $id = implode(',',$ıd);
            $user = $_COOKIE['email'];
            $query = $db->prepare("SELECT * FROM $table where id = ?");
            $query->execute([$id]);
            $datas = $query->fetchall(PDO::FETCH_ASSOC);
            echo json_encode($datas);
        
        
        
        }else if($_POST['state'] === 'lookall'){
            $table = $_POST['table'];
            $user = $_COOKIE['email'];
            $query = $db->query("SELECT * FROM $table ORDER BY id ASC");
            $datas = $query->fetchall(PDO::FETCH_ASSOC);
            echo json_encode($datas);
        }else if($_POST['state'] === 'log'){
            $name = $_POST['name'];
            $lastname = $_POST['lastname'];
            $tel = $_POST['tel'];
            $model = $_POST['model'];
            $imei = $_POST['imei'];
            $extraproduct = $_POST['extraproduct'];
            $reasonsforfailure = $_POST['reasonsforfailure'];
            $user = $_COOKIE['email'];
            $tarih = date("d"); // Gün
            $ay = date("m"); // Ay
            $yil = date("Y"); // Yıl
            $saat = date("H:i"); // Saat, dakika, saniye
            $date = $tarih."/".$ay."/".$yil." | ".$saat;
            $add = $db->prepare("INSERT INTO phones(name,lastname,tel,model,imei,extraproduct,reasonsforfailur,date,user) VALUES(?,?,?,?,?,?,?,?,?)");
            $add->bindparam(1,$name);
            $add->bindparam(2,$lastname);
            $add->bindparam(3,$tel);
            $add->bindparam(4,$model);
            $add->bindparam(5,$imei);
            $add->bindparam(6,$extraproduct);
            $add->bindparam(7,$reasonsforfailure);
            $add->bindparam(8,$date);
            $add->bindparam(9,$user);
            $add->execute();
            echo true;
        }else if($_POST['state'] === 'delete'){
            $dizi = $_POST['formlist'];
            $table = $_POST['table'];
            $user = $_COOKIE['email'];
            $allowedTables = ['currents', 'phones', 'income','come','inn','saleinvoices','cashes','gotypes','cargos'];
            if (in_array($table, $allowedTables)) {
                foreach ($dizi as $id) {
                    $sil = $db->prepare("DELETE FROM $table WHERE id = ? AND user = ?");
                    $sil->bindValue(1, $id);
                    $sil->bindValue(2, $user);
                    if($sil->execute()){
                        echo true;
                    }else{

                        echo 'error';
                    }
                    
                }
            } else {
                echo "Geçersiz tablo adı.";
            }
        }else if($_POST['state'] == 'saleinvoicesdelete'){
            $dizi = $_POST['formlist'];

            $saleinvoices = $db->query("SELECT * FROM saleinvoices");

            $stocks = $db->query("SELECT * FROM income");

            foreach($dizi as $data){
                foreach($saleinvoices as $saleinvoice){
                    if($data == $saleinvoice['id']){
                        $barkods = explode(',',$saleinvoice['barkod']);
                        $pieces = explode(',',$saleinvoice['piece']);
                        $count = count($barkods);
                        for($i=0;$i<$count;$i++){
                            foreach($stocks as $stock){
                                if($barkods[$i] == $stock['barkod']){
                                    $currents_piece = $stock['piece'];
                                    $newpiece = $currents_piece + $pieces[$i];
                                    $stock_update_query = "UPDATE income SET piece = ? WHERE barkod = ?";
                                    $stock_update_query = $db->prepare($stock_update_query);
                                    if(!$stock_update_query->execute([$newpiece,$stock['barkod']])){
                                       echo 'false'; 
                                    }
                                    
                                }
                            }
                        }
                    }
                }
            }


            $table = $_POST['table'];
            $user = $_COOKIE['email'];
            $taxlist = $_POST['taxlist'];
            $payedpricelist = $_POST['payedpricelist'];
            $identitylist = $_POST['identitylist'];

            $count = count($taxlist);
            
            $currentsdatasql = "SELECT * FROM currents";
            $currentsdata = $db->query($currentsdatasql);

            $currentsCash = false;
            for($i=0;$i<$count;$i++){
                foreach($currentsdata as $currents){
                    //echo $currents['identity'].'///'.$identitylist[$i].'<br>';
                    if($currents['identity'] == $identitylist[$i]){
                        $currentsCash = $currents['cash'];
                        //echo $currentsCash;
                    }
                }
                $newcash = intval($currentsCash) - intval($payedpricelist[$i]);
                
                $sql =  "UPDATE currents SET cash = ? WHERE identity = ?";
                $currentsUpdate = $db->prepare($sql);
                if(!$currentsUpdate->execute([$newcash,$identitylist[$i]])){
                    echo 'false';
                }   
            }
            
            foreach($taxlist as $list){
                $paymentsdelete = "DELETE FROM invoicespayments WHERE taxnumber = ? ";
                $paymentsdelete = $db->prepare($paymentsdelete);
                $paymentsdelete->execute([$list]);
            }            

            $allowedTables = ['currents', 'phones', 'income','come','inn','saleinvoices','cashes','gotypes','cargos'];
            if (in_array($table, $allowedTables)) {
                foreach ($dizi as $id) {
                    $sil = $db->prepare("DELETE FROM $table WHERE id = ? AND user = ?");
                    $sil->bindValue(1, $id);
                    $sil->bindValue(2, $user);
                    if($sil->execute()){
                        echo true;
                    }else{
                        echo 'error';
                    }
                }
            } else {
                echo "Geçersiz tablo adı.";
            }
        }else if($_POST['state'] === 'change'){
                // POST verilerini al
                $table = $_POST['table']; // Tablo adı
                $id = implode(',',$_POST['id']); // Güncellenecek satırın ID'si

                // 'table' ve 'id' anahtarlarını POST verilerinden kaldır
                unset($_POST['table']);
                unset($_POST['id']);
                unset($_POST['state']); // 'state' anahtarını da kaldır

                // Güncellenecek sütun ve değerleri al
                $columns = [];
                $values = [];
                foreach ($_POST as $column => $value) {
                    if (is_array($value)) {
                        // Diziyi stringe dönüştür
                        $value = implode(',', $value);
                    }
                    $columns[] = "$column = :$column";
                    $values[":$column"] = $value;
                }

                // Güncelleme sorgusunu oluştur
                $sql = "UPDATE $table SET " . implode(", ", $columns) . " WHERE id = :id";
                $stmt = $db->prepare($sql);
                $values[":id"] = $id;

                // Sorguyu çalıştır
                if ($stmt->execute($values)) {
                    echo true;
                } else {
                    echo false;
                }
        
        }else if($_POST['state'] === 'servicesChange'){
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $name = $_POST['name'];
            $lastname = $_POST['lastname'];
            $tel = $_POST['tel'];
            $model = $_POST['model'];
            $imei = $_POST['imei'];
            $extraproduct = $_POST['extraproduct'];
            $reasonsforfailur = $_POST['reasonsforfailur'];
            $id = implode(',', $_POST['id']);

            $sql = "UPDATE phones SET 
                    name = ?, 
                    lastname = ?, 
                    tel = ?, 
                    model = ?, 
                    imei = ?, 
                    extraproduct = ?, 
                    reasonsforfailur = ? 
                    WHERE id IN ($id)"; // WHERE koşulunda IN kullanarak birden fazla id'ye izin veriyoruz
            $stmt = $db->prepare($sql);
            try {
                $result = $stmt->execute([$name, $lastname, $tel, $model, $imei, $extraproduct, $reasonsforfailur]);
                if ($result) {
                    echo true;
                } else {
                    echo false;
                }
            } catch (PDOException $e) {
                echo "Error: " . $e->getMessage();
            }
            

        }else if($_POST['state'] === 'cargoUpdate'){
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $customer = $_POST['customer'];
            $staff = $_POST['staff'];
            $producttype = $_POST['producttype'];
            $model = $_POST['model'];
            $imei = $_POST['imei'];
            $extraproduct = $_POST['extraproduct'];
            $cargo = $_POST['cargo'];
            $explanation = $_POST['explanation'];
            $id = implode(',', $_POST['id']);

            $sql = "UPDATE cargos SET 
                    customer = ?, 
                    staff = ?, 
                    producttype = ?, 
                    model = ?, 
                    imei = ?, 
                    extraproduct = ?, 
                    cargo = ?,
                    explanation = ?
                    WHERE id IN ($id)"; // WHERE koşulunda IN kullanarak birden fazla id'ye izin veriyoruz
            $stmt = $db->prepare($sql);
            try {
                $result = $stmt->execute([$customer, $staff, $producttype, $model, $imei, $extraproduct, $cargo, $explanation]);
                if ($result) {
                    echo true;
                } else {
                    echo false;
                }
            } catch (PDOException $e) {
                echo "Error: " . $e->getMessage();
            }
        }else if($_POST['state'] === 'logcurrent'){
            $name = $_POST['name'];
            $currenttype = $_POST['currenttype'];
            $taxadministration = $_POST['taxadministration'];
            $id = $_POST['id'];
            $email = $_POST['email'];
            $tel = $_POST['tel'];
            $fax = $_POST['fax'];
            $website = $_POST['website'];
            $country = $_POST['country'];
            $province = $_POST['province'];
            $district = $_POST['district'];
            $neighbourhood = $_POST['neighbourhood'];
            $street = $_POST['street'];
            $buildingnumber = $_POST['buildingnumber'];
            $apartmentnumber = $_POST['apartmentnumber'];
            $postcode = $_POST['postcode'];
            $tarih = date("d"); // Gün
            $ay = date("m"); // Ay
            $yil = date("Y"); // Yıl
            $saat = date("H:i"); // Saat, dakika, saniye
            $date = $tarih."/".$ay."/".$yil." | ".$saat;
            $user = $_COOKIE['email'];
            $sql = "INSERT INTO currents(name,currenttype,taxadministration,identity,email_form,tel,fax,website,country,province,district,neighbourhood,street,buildingnumber,apartmennumber,postcode,date,user) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
            $stmt = $db->prepare($sql);
            if($stmt->execute([$name,$currenttype,$taxadministration,$id,$email,$tel,$fax,$website,$country,$province,$district,$neighbourhood,$street,$buildingnumber,$apartmentnumber,$postcode,$date,$user])){
                echo true;
            }
            
            
        }else if($_POST['state'] == 'looktickets'){
            $value = "%".$_POST['ticketvalue']."%";
            $sql = "SELECT * FROM tickets WHERE LOWER(ticket) LIKE LOWER(?)";
            $sql = $db->prepare($sql);
            $sql->execute([$value]);
            $datas = $sql->fetchall(PDO::FETCH_ASSOC);
            $result = [];
            foreach($datas as $data){
                $result[] = $data['ticket'];
            }
            echo json_encode($result);
        }else if($_POST['state'] == 'logticket'){
            $ticketvalue = $_POST['ticketvalue'];
            $sql = $db->prepare("INSERT INTO tickets (ticket) VALUE(?)");
            $sql->execute([$ticketvalue]);
            echo true;
        }else if($_POST['state'] == 'incomelog'){
            $productname = $_POST['productname'];
            $barkod = $_POST['barkod'];
            $ticket = $_POST['ticket'];
            $origin = $_POST['origin'];
            $unit = $_POST['unit'];
            $repositiory = $_POST['repositıory'];
            $explanation = $_POST['explanation'];
            $purchaseprice = $_POST['purchaseprice'];
            $saleprice = $_POST['saleprice'];
            $purchasemoneyunit = $_POST['purchasemoneyunit'];
            $salemoneyunit = $_POST['salemoneyunit'];
            $kdvselect = $_POST['kdvselect'];
            $otv = $_POST['ötv'];
            $oiv = $_POST['öiv'];
            $salekdv = $_POST['salekdv'];
            $purchasekdv = $_POST['purchasekdv'];
            $email = $_COOKIE['email'];
            $tarih = date("d"); // Gün
            $ay = date("m"); // Ay
            $yil = date("Y"); // Yıl
            $saat = date("H:i"); // Saat, dakika, saniye
            $date = $tarih."/".$ay."/".$yil." | ".$saat;
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            try {
            $sorgu = "INSERT INTO income (productname, barkod, ticket, origin, unit, repository, explanation, purchaseprice, saleprice, purchasemoneyunit, salemoneyunit, kdvselect, otv, oiv, salekdv, purchasekdv,piece, user, date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)";
            
            $stmt = $db->prepare($sorgu);
            
            if ($stmt->execute([$productname,$barkod,$ticket,$origin,$unit,$repositiory,$explanation,$purchaseprice,$saleprice,$purchasemoneyunit,$salemoneyunit,$kdvselect,$otv,$oiv,$salekdv,$purchasekdv,0,$email,$date])) {
                echo true;
            } else {
                echo false;
            }
            } catch (PDOException $e) {
                echo "Hata: " . $e->getMessage();
            }
        }else if($_POST['state'] == 'comeLog'){
            $cometype = $_POST['cometype'];
            $price = $_POST['price'];
            $currency = $_POST['currency'];
            $explanation = $_POST['explanation'];
            $cash = $_POST['cash'];
            $email = $_COOKIE['email'];
            $tarih = date("d"); // Gün
            $ay = date("m"); // Ay
            $yil = date("Y"); // Yıl
            $saat = date("H:i"); // Saat, dakika, saniye
            $date = $tarih."/".$ay."/".$yil." | ".$saat;
            $sorgu = "INSERT INTO come(date,user,cometype,price,currency,explanation,cash) VALUES(?,?,?,?,?,?,?)";
            $stmt = $db->prepare($sorgu);
            if($stmt->execute([$date,$email,$cometype,$price,$currency,$explanation,$cash])){
                echo true;
            }else{
                echo false;
            }
            
            
        
        }else if($_POST['state'] == 'inLog'){
            $price = $_POST['price'];
            $currency = $_POST['currency'];
            $explanation = $_POST['explanation'];
            $cash = $_POST['cash'];
            $email = $_COOKIE['email'];
            $tarih = date("d"); // Gün
            $ay = date("m"); // Ay
            $yil = date("Y"); // Yıl
            $saat = date("H:i"); // Saat, dakika, saniye
            $date = $tarih."/".$ay."/".$yil." | ".$saat;
            $sorgu = "INSERT INTO inn(date,user,price,currency,explanation,cash) VALUES(?,?,?,?,?,?)";
            $stmt = $db->prepare($sorgu);
            if($stmt->execute([$date,$email,$price,$currency,$explanation,$cash])){
                echo true;
            }else{
                echo false;
            }
            
            
        
        }else if($_POST['state'] == 'comeChange'){
            $id = implode(',',$_POST['id']); // POST ile gelen ID'ler
            $cometype = $_POST['cometype'];
            $price = $_POST['price'];
            $currency = $_POST['currency'];
            $explanation = $_POST['explanation'];
            $cash = $_POST['cash'];
            // ID'lerin doğru bir şekilde parametre olarak geçileceği yer
            $sql = "UPDATE come SET 
                        cometype = ?, 
                        price = ?, 
                        currency = ?, 
                        explanation = ? ,
                        cash = ?
                    WHERE id = ?"; 

         
                $stmt = $db->prepare($sql);
                $durum = $stmt->execute([$cometype, $price, $currency, $explanation,$cash,$id]);
                if ($durum){
                    echo true; // Başarılı
                } else{
                    echo false;
                }
        }else if($_POST['state'] == 'inChange'){
            $id = implode(',',$_POST['id']); // POST ile gelen ID'ler
            $price = $_POST['price'];
            $currency = $_POST['currency'];
            $explanation = $_POST['explanation'];
            $cash = $_POST['cash'];

            // ID'lerin doğru bir şekilde parametre olarak geçileceği yer
            $sql = "UPDATE inn SET 
                        price = ?, 
                        currency = ?, 
                        explanation = ? ,
                        cash = ?
                    WHERE id = ?"; 

         
                $stmt = $db->prepare($sql);
                if ($stmt->execute([$price, $currency, $explanation,$cash,$id])) {
                    echo true; // Başarılı
                } else {
                    echo false;
                }
        }else if($_POST['state'] == 'incomeChange'){

            $id = implode(',',$_POST['id']); // Bu id ile hangi veriyi güncelleyeceğimizi belirleyeceğiz

            $servicesname = $_POST['servicesname'];
            $barkod = $_POST['barkod'];
            $ticket = $_POST['ticket'];
            $salekdv = $_POST['salekdv'];
            $saleprice = $_POST['saleprice'];
            $salemoneyunit = $_POST['salemoneyunit'];
            // Veritabanında güncelleme sorgusu
            $sql = "UPDATE productsofservices SET 
                    servicesname = '$servicesname', 
                    barkod = '$barkod', 
                    ticket = '$ticket', 
                    salekdv = '$salekdv', 
                    saleprice = '$saleprice', 
                    salemoneyunit = '$salemoneyunit'
                    WHERE id IN ($id)";
            // echo $sql;

            try {
                $stmt = $db->prepare($sql);
                if ($stmt->execute()) {
                    echo true; // Başarılı
                } else {
                    echo false;
                }
            } catch (PDOException $e) {
                echo "Hata: " . $e->getMessage();
            }
    }else if($_POST['state'] == 'stokChange'){
        $id = implode(',',$_POST['id']); // Bu id ile hangi veriyi güncelleyeceğimizi belirleyeceğiz

        $table = $_POST['table'];
        
        $productname= $_POST['productname'];
        $barkod = $_POST['barkod'];
        $ticket = $_POST['ticket'];
        $origin = $_POST['origin'];
        $unit = $_POST['unit'];
        $repositıory = $_POST['repositıory'];

        $explanation = $_POST['explanation'];
        $purchaseprice = $_POST['purchaseprice'];
        $saleprice = $_POST['saleprice'];
        $purchasemoneyunit = $_POST['purchasemoneyunit'];
        $salemoneyunit = $_POST['salemoneyunit'];
        $kdvselect = $_POST['kdvselect'];
        $ötv = $_POST['ötv'];
        $öiv = $_POST['öiv'];
        $salekdv = $_POST['salekdv'];
        $purchasekdv = $_POST['purchasekdv'];

        $query = "UPDATE income SET 
            productname = ?,
            barkod = ?,
            ticket = ?,
            origin = ?,
            unit = ?,
            repository = ?,
            explanation = ?,
            purchaseprice = ?,
            saleprice = ?,
            purchasemoneyunit = ?,
            salemoneyunit = ?,
            kdvselect = ?,
            otv = ?,
            oiv = ?,
            salekdv = ?,
            purchasekdv = ?
            WHERE id = ?";
        $sql = $db->prepare($query);
        if($sql->execute([$productname,$barkod,$ticket,$origin,$unit,$repositıory,$explanation,$purchaseprice,$saleprice,$purchasemoneyunit,$salemoneyunit,$kdvselect,$ötv,$öiv,$salekdv,$purchasekdv,$id])){
            echo true;
        }else{
            echo false;
        }
        





    }else if($_POST['state'] == 'saleinvoicelog'){
        $paystate = $_POST['paystate'];

        $cash = $_POST['cash'];
        $payPrice = $_POST['payPrice'];

        $customer = $_POST['customer'];
        $receiptnumber = $_POST['receiptnumber'];
        $taxdate = $_POST['taxdate'];
        $taxclock = $_POST['taxclock'];
        $explanation = $_POST['explanation'];
        $list = $_POST['list'];

        $barkod = null;
        $productname = null;
        $piece = null;
        $until = null;
        $untilprice = null;
        $kdvrate = null;
        $kdv = null;

        $totalPrice = 0;
        $barkod = $productname = $piece = $until = $untilprice = $kdvrate = $kdv = ""; // tüm alanları başlat
        
        

        foreach($list as $data){  
            // 1️⃣ Her satır için fiyat = adet * birim fiyat
            $adet = intval($data['piece']);
            $birimFiyat = floatval($data['untilprice']);
            $araToplam = $adet * $birimFiyat;
            $totalPrice += $araToplam;
            
            // 2️⃣stok güncelleme kısmı
            $query = "SELECT * FROM income";
            $stmt = $db->query($query);  // PDOStatement objesi döner
            $stocksdata = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach($stocksdata as $stockdata){
                if ((string)$stockdata['barkod'] === (string)$data['barkod']) {
                    $bulundu = true;

                    $barkod = (string)$stockdata['barkod'];
                    $stokAdet = intval($stockdata['piece']);
                    $guncelAdet = $stokAdet - $adet;

                    $updatequery = "UPDATE income SET piece = ? WHERE barkod = ?";
                    $update = $db->prepare($updatequery);
                    $update->execute([$guncelAdet, $data['barkod']]);
                    //$stocksdata[$barkod]['piece'] = $guncelAdet;
                    //echo 'yeni değer'.$stocksdata[$barkod]['piece'].'/';
                    break; // eşleşen bulundu, döngüden çık
                }
            }

            if (!$bulundu) {
                echo "<span style='color:red'>STOKTA BU BARKOD YOK: {$data['barkod']}</span><br>";
            }
            // 3️⃣ Diğer alanları birleştir (virgüllü hale getirmek için)
            $barkod = $barkod.$data['barkod'].',';
            $productname = $productname.$data['productname'].',';
            $piece = $piece.$data['piece'].',';
            $until = $until.$data['until'].',';
            $untilprice = $untilprice.$data['untilprice'].',';
            $kdvrate = $kdvrate.$data['kdvrate'].',';
            $kdv = $kdv.$data['kdv'].',';
        }
            $barkod = rtrim($barkod, ',');
            $productname = rtrim($productname, ',');
            $piece = rtrim($piece, ',');
            $until = rtrim($until, ',');
            $untilprice = rtrim($untilprice, ',');
            $kdvrate = rtrim($kdvrate, ',');
            $kdv = rtrim($kdv, ',');

            $user = $_COOKIE['email'];
            $tarih = date("d"); // Gün
            $ay = date("m"); // Ay
            $yil = date("Y"); // Yıl
            $saat = date("H:i"); // Saat, dakika, saniye
            $date = $tarih."/".$ay."/".$yil." | ".$saat;

            $state = 'TASLAK';

            if($paystate == 'true'){
                $totalcash = false;
                $debt = (int) $totalPrice - (int) $payPrice;
                $sql = "INSERT INTO saleinvoices(user,date,invoicestate,debt,customer,taxnumber,taxdate,taxclock,explanation,barkod,productname,piece,unit,
                unitprice,kdvrate,kdv) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $add = $db->prepare($sql);
                $add->bindparam(1,$user);
                $add->bindparam(2,$date);
                $add->bindparam(3,$state);
                $add->bindParam(4,$debt);
                $add->bindparam(5,$customer);
                $add->bindparam(6,$receiptnumber);
                $add->bindparam(7,$taxdate);
                $add->bindparam(8,$taxclock);
                $add->bindparam(9,$explanation);
                $add->bindparam(10,$barkod);
                $add->bindparam(11,$productname);
                $add->bindparam(12,$piece);
                $add->bindparam(13,$until);
                $add->bindparam(14,$untilprice);
                $add->bindparam(15,$kdvrate);
                $add->bindparam(16,$kdv);
                if($add->execute()) {
                    $datasql = "SELECT * FROM cashes";
                    $datas = $db->query($datasql);
                    //cariler çekildi
                    $datacurrents = "SELECT * FROM  currents";
                    $currents = $db->query($datacurrents);

                    foreach($datas as $data){
                        if($data['cashname'] == $cash){
                            $totalcash = $data['cashtotal'];
                            //$totalcash = intval($data['cashtotal']) + intval($piece * $untilprice);
                        }
                    }
                    $piecearray = explode($piece,',');
                    $untilpricearray = explode($untilprice,',');
                    $arraycount = count($piecearray);
                    
                    $newcash = $totalcash + $payPrice;
                    $updatSql = "UPDATE cashes SET cashtotal = ? WHERE cashname = ?";
                    $update = $db->prepare($updatSql);
                    if($update->execute([$newcash,$cash])){
                        if($debt > 0){
                            $customer = explode(' - ', $customer);
                            $customer = trim($customer[1]);

                            // $debt = intval($pay) - intval($payPrice);
                            $currentsdebt= '';

                            foreach($currents as $current){
                                if($current['identity'] == $customer){
                                    $currentsdebt = $current['cash'];
                                    $newdebt = $currentsdebt + $debt;
                                    $updatesql = "UPDATE currents SET cash = ? WHERE identity = ?";
                                    $update = $db->prepare($updatesql);
                                    if($update->execute([$newdebt,$customer])){
                                        echo true;
                                    }
                                    
                                }
                            }

                        }else if($payPrice >= $pay){
                            echo true;
                        }
                        
                    }
                } 
            } else if($paystate == 'false'){
                $paystate = $date.'&'.$cash.'&'.$payPrice;
                $sql = "INSERT INTO saleinvoices(user,date,invoicestate,paystate,customer,taxnumber,taxdate,taxclock,explanation,barkod,productname,piece,unit,
                unitprice,kdvrate,kdv) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $add = $db->prepare($sql);
                $add->bindparam(1,$user);
                $add->bindparam(2,$date);
                $add->bindparam(3,$state);
                $add->bindParam(4,$paystate);
                $add->bindparam(5,$customer);
                $add->bindparam(6,$receiptnumber);
                $add->bindparam(7,$taxdate);
                $add->bindparam(8,$taxclock);
                $add->bindparam(9,$explanation);
                $add->bindparam(10,$barkod);
                $add->bindparam(11,$productname);
                $add->bindparam(12,$piece);
                $add->bindparam(13,$until);
                $add->bindparam(14,$untilprice);
                $add->bindparam(15,$kdvrate);
                $add->bindparam(16,$kdv);
                if($add->execute()) {
                    $currentsdatasql = "SELECT * FROM currents";
                    $currentsdata = $db->query($currentsdatasql);
                    $currentsCash = '';
                    $customer = explode(' - ', $customer);
                    $customer = trim($customer[1]);
                    foreach($currentsdata as $data){
                        if($data['identity'] == $customer){
                            $currentsCash = $data['cash'];
                        }
                    }   
                        $piecearray = explode(',',$piece);
                        $untilpricearray = explode(',',$untilprice);
                        $piececount = count($piecearray);
                        $price = false;
                        for($i = 0;$i<$piececount;$i++){
                            $pricenow = intval($piecearray[$i]) * intval($untilpricearray[$i]);
                            $price = $pricenow + $price;
                        }
                        
                        $newcash = intval($currentsCash) + intval($price);
                        $sql =  "UPDATE currents SET cash = ? WHERE identity = ?";
                        $currentsUpdate = $db->prepare($sql);
                        
                        
                        if($currentsUpdate->execute([$newcash,$customer])){
                            echo true;
                        }
                        
                    
                    
                }      
            }
            
            // echo 'kullaıcı:'.$user.'<br>';
            // echo 'tarih:'.$date.'<br>';
            // echo 'müşteri:'.$customer.'<br>';
            // echo 'fatura numarası:'.$receiptnumber.'<br>';
            // echo 'faturatarihi:'.$taxdate.'<br>';
            // echo 'fatura saati:'.$taxclock.'<br>';
            // echo 'açıklama:'.$explanation.'<br>';
            // echo 'barkod:'.$barkod.'<br>';
            // echo 'ürün ismi:'.$productname.'<br>';
            // echo 'adet:'.$piece.'<br>';
            // echo 'birim:'.$until.'<br>';
            // echo 'birim fiyatı:'.$untilprice.'<br>';
            // echo 'kdv oranı:'.$kdvrate.'<br>';
            // echo 'kdv:'.$kdv.'<br>';

               
    }else if($_POST['state'] == 'purchaseinvoicelog'){
        //ÖDEME DURUMU
        $paystate = $_POST['paystate'];
        
        $cash = $_POST['cash'];
        $payPrice = $_POST['payPrice'];

        $customer = $_POST['customer'];
        $receiptnumber = $_POST['receiptnumber'];
        $taxdate = $_POST['taxdate'];
        $taxclock = $_POST['taxclock'];
        $explanation = $_POST['explanation'];
        $list = $_POST['list'];

        $barkod = null;
        $productname = null;
        $piece = null;
        $until = null;
        $untilprice = null;
        $kdvrate = null;
        $kdv = null;

        //BU ALIŞ İÇİN SATICININ ÖDEMESİ GEREKEN PARA MİKTARI YAZILCAK
        $totalPrice = 0;
        
        //ALIŞI YAPILCAK ÜRÜNLERİ DÖNGÜYE SOK
        //print_r($list);

        $totalPrice = 0; // toplam fiyatı burada başlat
        $barkod = $productname = $piece = $until = $untilprice = $kdvrate = $kdv = ""; // tüm alanları başlat

        foreach($list as $data) {

            // 1️⃣ Her satır için fiyat = adet * birim fiyat
            $adet = intval($data['piece']);
            $birimFiyat = floatval($data['untilprice']);
            $araToplam = $adet * $birimFiyat;
            $totalPrice += $araToplam;

            // 2️⃣stok güncelleme kısmı
            $bulundu = false;
            //print_r($stocksdata);
            $query = "SELECT * FROM income";
            $stmt = $db->query($query);  // PDOStatement objesi döner
            $stocksdata = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach($stocksdata as $stockdata) {
                if ((string)$stockdata['barkod'] === (string)$data['barkod']) {
                    $bulundu = true;

                    $barkod = (string)$stockdata['barkod'];
                    $stokAdet = intval($stockdata['piece']);
                    $guncelAdet = $stokAdet + $adet;

                    $updatequery = "UPDATE income SET piece = ? WHERE barkod = ?";
                    $update = $db->prepare($updatequery);
                    $update->execute([$guncelAdet, $data['barkod']]);
                    //$stocksdata[$barkod]['piece'] = $guncelAdet;
                    //echo 'yeni değer'.$stocksdata[$barkod]['piece'].'/';
                    break; // eşleşen bulundu, döngüden çık
                }
            }

            if (!$bulundu) {
                echo "<span style='color:red'>STOKTA BU BARKOD YOK: {$data['barkod']}</span><br>";
            }

            // 3️⃣ Diğer alanları birleştir (virgüllü hale getirmek için)
            $barkod .= $data['barkod'] . ",";
            $productname .= $data['productname'] . ",";
            $piece .= $data['piece'] . ",";
            $until .= $data['until'] . ",";
            $untilprice .= $data['untilprice'] . ",";
            $kdvrate .= $data['kdvrate'] . ",";
            $kdv .= $data['kdv'] . ",";
        }

            $barkod = rtrim($barkod, ',');
            $productname = rtrim($productname, ',');
            $piece = rtrim($piece, ',');
            $until = rtrim($until, ',');
            $untilprice = rtrim($untilprice, ',');
            $kdvrate = rtrim($kdvrate, ',');
            $kdv = rtrim($kdv, ',');

            $user = $_COOKIE['email'];
            $tarih = date("d"); // Gün
            $ay = date("m"); // Ay
            $yil = date("Y"); // Yıl
            $saat = date("H:i"); // Saat, dakika, saniye
            $date = $tarih."/".$ay."/".$yil." | ".$saat;

            $state = 'TASLAK';

            if($paystate == 'true'){
                $totalcash = false;
                $debt = (int) $totalPrice - (int) $payPrice;
                $sql = "INSERT INTO purchaseinvoices(user,date,invoicestate,debt,customer,taxnumber,taxdate,taxclock,explanation,barkod,productname,piece,unit,
                unitprice,kdvrate,kdv) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $add = $db->prepare($sql);
                $add->bindparam(1,$user);
                $add->bindparam(2,$date);
                $add->bindparam(3,$state);
                $add->bindParam(4,$debt);
                $add->bindparam(5,$customer);
                $add->bindparam(6,$receiptnumber);
                $add->bindparam(7,$taxdate);
                $add->bindparam(8,$taxclock);
                $add->bindparam(9,$explanation);
                $add->bindparam(10,$barkod);
                $add->bindparam(11,$productname);
                $add->bindparam(12,$piece);
                $add->bindparam(13,$until);
                $add->bindparam(14,$untilprice);
                $add->bindparam(15,$kdvrate);
                $add->bindparam(16,$kdv);
                if($add->execute()) {
                    //kasalar çekildi
                    $datasql = "SELECT * FROM cashes";
                    $datas = $db->query($datasql);
                    //cariler çekildi
                    $datacurrents = "SELECT * FROM  currents";
                    $currents = $db->query($datacurrents);

                    //döngüye sokarak eski kasa tutarını öğreniyoruz
                    foreach($datas as $data){
                        if($data['cashname'] == $cash){
                            $totalcash = $data['cashtotal'];
                            //$totalcash = intval($data['cashtotal']) + intval($piece * $untilprice);
                        }
                    }

                    $piecearray = explode(',',$piece);
                    $untilpricearray = explode(',',$untilprice);
                    $arraycount = count($piecearray);

                    echo 'ürün sayısı'.$arraycount.'//';

                    // for($i = 0;$i < $arraycount;$i++){
                    //     $price = intval($piecearray[$i]) * intval($untilpricearray[$i]);
                    //     $totalcash = intval($totalcash) - $price;
                    // }

                    $newcash = $totalcash - $payPrice;
                    $updatSql = "UPDATE cashes SET cashtotal = ? WHERE cashname = ?";
                    $update = $db->prepare($updatSql);
                    if($update->execute([$newcash,$cash])){
                        if($debt > 0){
                            $customer = explode(' - ', $customer);
                            $customer = trim($customer[1]);

                            // $debt = intval($pay) - intval($payPrice);
                            $currentsdebt= '';

                            foreach($currents as $current){
                                if($current['identity'] == $customer){
                                    $currentsdebt = $current['cash'];
                                    $newdebt = $currentsdebt - $debt;
                                    $updatesql = "UPDATE currents SET cash = ? WHERE identity = ?";
                                    $update = $db->prepare($updatesql);
                                    if($update->execute([$newdebt,$customer])){
                                        echo true;
                                    }
                                    
                                }
                            }

                        }else if($debt == 0){
                            echo true;
                        }
                        
                    }
                } 
            }else if($paystate == 'false'){
                echo 'sas';
                $debt = (int) $totalPrice- (int) $payPrice;
                $sql = "INSERT INTO purchaseinvoices(user,date,invoicestate,customer,debt,taxnumber,taxdate,taxclock,explanation,barkod,productname,piece,unit,
                unitprice,kdvrate,kdv) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $add = $db->prepare($sql);
                $add->bindparam(1,$user);
                $add->bindparam(2,$date);
                $add->bindparam(3,$state);
                $add->bindparam(4,$customer);
                $add->bindparam(5,$debt);
                $add->bindparam(6,$receiptnumber);
                $add->bindparam(7,$taxdate);
                $add->bindparam(8,$taxclock);
                $add->bindparam(9,$explanation);
                $add->bindparam(10,$barkod);
                $add->bindparam(11,$productname);
                $add->bindparam(12,$piece);
                $add->bindparam(13,$until);
                $add->bindparam(14,$untilprice);
                $add->bindparam(15,$kdvrate);
                $add->bindparam(16,$kdv);
                if($add->execute()) {
                    $currentsdatasql = "SELECT * FROM currents";
                    $currentsdata = $db->query($currentsdatasql);
                    $currentsCash = '';
                    // echo $customer;
                    $customer = explode(' - ', $customer);
                    $customer = trim($customer[1]);
                    
                    foreach($currentsdata as $data){
                        if($data['identity'] == $customer){
                            $currentsCash = $data['cash'];
                        }
                    }   
                        $price = intval($piece) * intval($untilprice);
                        $newcash = intval($currentsCash) - intval($price);
                        $sql =  "UPDATE currents SET cash = ? WHERE identity = ?";
                        $currentsUpdate = $db->prepare($sql);
                        
                        
                        if($currentsUpdate->execute([$newcash,$customer])){
                            echo true;
                        }
                }    
            }

            
            // echo 'kullaıcı:'.$user.'<br>';
            // echo 'tarih:'.$date.'<br>';
            // echo 'müşteri:'.$customer.'<br>';
            // echo 'fatura numarası:'.$receiptnumber.'<br>';
            // echo 'faturatarihi:'.$taxdate.'<br>';
            // echo 'fatura saati:'.$taxclock.'<br>';
            // echo 'açıklama:'.$explanation.'<br>';
            // echo 'barkod:'.$barkod.'<br>';
            // echo 'ürün ismi:'.$productname.'<br>';
            // echo 'adet:'.$piece.'<br>';
            // echo 'birim:'.$until.'<br>';
            // echo 'birim fiyatı:'.$untilprice.'<br>';
            // echo 'kdv oranı:'.$kdvrate.'<br>';
            // echo 'kdv:'.$kdv.'<br>';
    }else if($_POST['state'] == 'cashlog'){
        $cashname = $_POST['cashname'];
        $email = $_COOKIE['email'];
        $tarih = date("d"); // Gün
        $ay = date("m"); // Ay
        $yil = date("Y"); // Yıl
        $saat = date("H:i"); // Saat, dakika, saniye
        $date = $tarih."/".$ay."/".$yil." | ".$saat;
        $sorgu = 'INSERT INTO cashes(cashname,user,date) VALUES(?,?,?)';
        $stmt = $db->prepare($sorgu);
        if($stmt->execute([$cashname,$email,$date])){
            echo true;
        }
    }else if($_POST['state'] == 'cashupdate'){
        $cashname = $_POST['cashname'];
        $total = $_POST['total'];
        $user = $_COOKIE['email'];
        $sorgu = 'UPDATE cashes  SET cashtotal = ? where user = ? AND cashname = ?';
        $stmt = $db->prepare($sorgu);
        if($stmt->execute([$total,$user,$cashname])){
            echo true;
        }else{
            echo 'error';
        }
    }else if($_POST['state'] == 'gotypelog'){
        $controlvalue = true;
        $control = "SELECT * FROM gotypes";
        $controldata = $db->query($control); 
        $gotype = $_POST['gotype'];
        foreach($controldata as $controldatas){
            if($controldatas['gotype'] == $gotype){
                $controlvalue = false;
            }
        }
        if($controlvalue == true){
            $email = $_COOKIE['email'];
            $tarih = date("d"); // Gün
            $ay = date("m"); // Ay
            $yil = date("Y"); // Yıl
            $saat = date("H:i"); // Saat, dakika, saniye
            $date = $tarih."/".$ay."/".$yil." | ".$saat;
            $sorgu = 'INSERT INTO gotypes(gotype,user,date) VALUES(?,?,?)';
            $stmt = $db->prepare($sorgu);
            if($stmt->execute([$gotype,$email,$date])){
                echo true;
            }
        }else{
            echo 'same_error';
        }
        
    }else if($_POST['state'] == 'currentschange'){
        
        $id = $_POST['id'][0];
        $name = $_POST['name'];
        $currenttype = $_POST['currenttype'];
        $taxadministration = $_POST['taxadministration'];
        $identity = $_POST['identity'];   
        $email__form = $_POST['email__form'];
        $tel = $_POST['tel'];
        $fax = $_POST['fax'];
        $website = $_POST['website'];
        $country = $_POST['country'];
        $province = $_POST['province'];
        $district = $_POST['district'];
        $neighbourhood = $_POST['neighbourhood'];
        $street = $_POST['street'];
        $buildingnumber = $_POST['buildingnumber'];
        $apartmennumber = $_POST['apartmennumber'];
        $postcode = $_POST['postcode'];
        echo $email__form;
         $sql = "UPDATE currents SET 
             name = ?, 
             currenttype = ?, 
             taxadministration = ?, 
             identity = ?, 
             email_form = ?, 
             tel = ?, 
             fax = ?, 
             website = ?, 
             country = ?, 
             province = ?, 
             district = ?, 
             neighbourhood = ?, 
             street = ?, 
             buildingnumber = ?, 
             apartmennumber = ?, 
             postcode = ? 
         WHERE id = ?";
         //Hazırlanan ifade oluşturma
        $stmt = $db->prepare($sql);
        $stmt->bindParam(1, $name);
        $stmt->bindParam(2, $currenttype);
        $stmt->bindParam(3, $taxadministration);
        $stmt->bindParam(4, $identity);
        $stmt->bindParam(5, $email__form);
        $stmt->bindParam(6, $tel);
        $stmt->bindParam(7, $fax);
        $stmt->bindParam(8, $website);
        $stmt->bindParam(9, $country);
        $stmt->bindParam(10, $province);
        $stmt->bindParam(11, $district);
        $stmt->bindParam(12, $neighbourhood);
        $stmt->bindParam(13, $street);
        $stmt->bindParam(14, $buildingnumber);
        $stmt->bindParam(15, $apartmennumber);
        $stmt->bindParam(16, $postcode);
        $stmt->bindParam(17, $id, PDO::PARAM_INT); 
        // Sorguyu çalıştırma
         if ($stmt->execute()) {
             echo true;
         } else {
             echo "Hata oluştu: " . $stmt->error;
         }

        // Bağlantıyı kapatma
        //$stmt->close();
        //$conn->close();



    }else if($_POST['state'] == 'makeToİntegration'){
        $username = $_POST['user'];
        $password = $_POST['password'];
        $user = $_COOKIE['email'];
        $date = date("d/m/y");
        $sorgu = "UPDATE integration_e_arsiv SET username = ? , password = ? , state = ? , date = ?  WHERE user = ? ";
        $sql = $db->prepare($sorgu);
        if($sql->execute([$username,$password,'ok',$date,$user])){
            echo 'tmm';
        }else{
            echo 'nine';
        }
        
        echo 'selam';
    }else if($_POST['state'] == 'integrationstate'){
        $data = $_POST['data'];
        $user = $_COOKIE['email'];
        foreach($data as $datas){
            if($datas['user'] == $user){
                if($datas['state'] == 'ok'){
                    echo 'true';
                }else if($datas['state'] == 'no'){
                    echo 'false';
                }

            }
        }
    }else if($_POST['state'] == 'integrationCancel'){
        $user = $_COOKIE['email'];
        $date = date('d/m/y');
        $sorgu = "UPDATE integration_e_arsiv SET username = ? , password = ? , state = ? , date = ? WHERE user = ?";
        $sql = $db->prepare($sorgu);
        if($sql->execute([NULL,NULL,'no',$date,$user])){
            echo true;
        }
        
        
    }else if($_POST['state'] == 'serviceslog'){
        $user = $_COOKIE['email'];
        $date = date('d/m/y');
        $servicesname = $_POST['servicesname'];
        $barkod = $_POST['barkod'];
        $ticket = $_POST['ticket'];
        $salekdv = $_POST['salekdv'];
        $saleprice = $_POST['saleprice'];
        $salemoneyunit = $_POST['salemoneyunit'];
        $sorgu = "INSERT INTO productsofservices(date,user,servicesname,barkod,ticket,salekdv,saleprice,salemoneyunit) VALUES(?,?,?,?,?,?,?,?)";
        $sql = $db->prepare($sorgu);
        if($sql->execute([$date,$user,$servicesname,$barkod,$ticket,$salekdv,$saleprice,$salemoneyunit])){
             echo true;
        }else{
             echo false;
        }
    }else if($_POST['state'] == 'cargoslog'){
        $user = $_COOKIE['email'];
        $date = date('d/m/y');
        $customer = $_POST['customer'];
        $staff = $_POST['staff'];
        $producttype = $_POST['producttype'];
        $model = $_POST['model'];
        $imei = $_POST['imei'];
        $extraproduct = $_POST['extraproduct'];
        $cargo = $_POST['cargo'];
        $explanation = $_POST['explanation'];
        $mysql = "INSERT INTO cargos(date,user,customer,staff,producttype,model,imei,extraproduct,cargo,explanation) VALUES(?,?,?,?,?,?,?,?,?,?)";
        $mysql = $db->prepare($mysql);
        if($mysql->execute([$date,$user,$customer,$staff,$producttype,$model,$imei,$extraproduct,$cargo,$explanation])){
            echo true;
        }
    }else if($_POST['state'] == 'getsaleinvoicesnumber'){
        $user = $_COOKIE['email'];
        $saleinvoicesdata = "SELECT * FROM saleinvoices WHERE user = ? order by taxnumber desc";
        $saleinvoicesdata = $db->prepare($saleinvoicesdata);
        $saleinvoicesdata->execute([$user]);
        if($saleinvoicesdata->rowCount() > 0){
            foreach($saleinvoicesdata as $data){
                echo intval($data['taxnumber']);
                break;
            }
        }else{
            echo intval(4000000);
        }
    }else if($_POST['state'] == 'getpurchaseinvoicesnumber'){
        $user = $_COOKIE['email'];
        $saleinvoicesdata = "SELECT * FROM purchaseinvoices WHERE user = ? order by taxnumber desc";
        $saleinvoicesdata = $db->prepare($saleinvoicesdata);
        $saleinvoicesdata->execute([$user]);
        if($saleinvoicesdata->rowCount() > 0){
            foreach($saleinvoicesdata as $data){
                echo intval($data['taxnumber']);
                break;
            }
        }else{
            echo intval(4000000);
        }
    }else if($_POST['state'] == 'saleinvoicespay'){
        $user = $_COOKIE['email'];
        $customer = $_POST['customer'];
        $taxnumber = $_POST['taxnumber'];
        $paytype = true;
        $cash = $_POST['cash'];
        $payedprice = $_POST['payedprice'];
        $payments = new payments();
        $payments->makepayTocash($user,$cash,$payedprice);
        $payments->makepayTocurrents($user,$customer,$payedprice,$paytype);
        $payments->makepayTosaleinvoices($user,$taxnumber,$payedprice);
        if($payments->createPayment($user,$customer,$taxnumber,$paytype,$cash,$payedprice)){
            echo true;
        }

    }else if($_POST['state'] == 'purchaseinvoicepay'){
        $user = $_COOKIE['email'];
        $customer = $_POST['customer'];
        $taxnumber = $_POST['taxnumber'];
        $paytype = false;
        $cash = $_POST['cash'];
        $payedprice = $_POST['payedprice'];
        $payments = new payments();
        $payments->makepayTocash($user,$cash,$payedprice);
        $payments->makepayTocurrents($user,$customer,$payedprice,$paytype);
        $payments->makepayTopurchaseinvoices($user,$taxnumber,$payedprice);
        if($payments->createPayment($user,$customer,$taxnumber,$paytype,$cash,$payedprice)){
            echo true;
        }
    }else if($_POST['state'] == 'isThereBarkod'){
        $barkods = $_POST['barkods'];
        $saleİnvoiceData = $db->query("SELECT * FROM saleinvoices");
        $purchaseİnvoiceData = $db->query("SELECT * FROM purchaseinvoices");
        $result = true;
        foreach($saleİnvoiceData as $saleİnvoice){
            foreach($barkods as $data){
                    if($data == $saleİnvoice['barkod']){
                        $result = false;
                    }
            }
        }



            foreach($purchaseİnvoiceData as $purchaseİnvoice){
                foreach($barkods as $data){
                    if($data == $purchaseİnvoice['barkod']){
                        $result = false;
                    }
                }
            }
        
        echo $result;
    }else if($_POST['state'] == 'isThereİdentity'){
        $identity = $_POST['identity'];
        $saleİnvoiceData = $db->query("SELECT * FROM saleinvoices");
        $purchaseİnvoiceData = $db->query("SELECT * FROM purchaseinvoices");
        $result = true;
        foreach($saleİnvoiceData as $saleİnvoice){
            $customer = explode('-',$saleİnvoice['customer']);
            foreach($identity as $data){
                    if($data == $customer[1]){
                        $result = false;
                    }
            }
        }
        echo $result;
    }
        
    }
?>