<?php
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        include('conn.php');
        if($_POST['state'] === 'source'){
            $user = $_COOKIE['email'];
            $key = "%".$_POST['key']."%";
            $value = $_POST['value'];
            $table = $_POST['table'];
            $query = $db->prepare ("SELECT * FROM $table WHERE email = ? AND $value LIKE ?");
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
            $add = $db->prepare("INSERT INTO phones(name,lastname,tel,model,imei,extraproduct,reasonsforfailur,date,email) VALUES(?,?,?,?,?,?,?,?,?)");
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
            $allowedTables = ['currents', 'phones', 'income','come','inn','saleinvoices','cashes','gotypes'];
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
            $sql = "INSERT INTO currents(name,currenttype,taxadministration,identity,email_form,tel,fax,website,country,province,district,neighbourhood,street,buildingnumber,apartmennumber,postcode,date,email) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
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
            $sorgu = "INSERT INTO income (productname, barkod, ticket, origin, unit, repository, explanation, purchaseprice, saleprice, purchasemoneyunit, salemoneyunit, kdvselect, otv, oiv, salekdv, purchasekdv, email, date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $db->prepare($sorgu);
            
            if ($stmt->execute([$productname,$barkod,$ticket,$origin,$unit,$repositiory,$explanation,$purchaseprice,$saleprice,$purchasemoneyunit,$salemoneyunit,$kdvselect,$otv,$oiv,$salekdv,$purchasekdv,$email,$date])) {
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

            $productname = $_POST['productname'];
            $barkod = $_POST['barkod'];
            $ticket = $_POST['ticket'];
            $origin = $_POST['origin'];
            $unit = $_POST['unit'];
            $repository = $_POST['repositıory'];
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

            // Veritabanında güncelleme sorgusu
            $sql = "UPDATE income SET 
                    productname = '$productname', 
                    barkod = '$barkod', 
                    ticket = '$ticket', 
                    origin = '$origin', 
                    unit = '$unit', 
                    repository = '$repository', 
                    explanation = '$explanation', 
                    purchaseprice = '$purchaseprice', 
                    saleprice = '$saleprice', 
                    purchasemoneyunit = '$purchasemoneyunit', 
                    salemoneyunit = '$salemoneyunit', 
                    kdvselect = '$kdvselect', 
                    otv = '$otv', 
                    oiv = '$oiv', 
                    salekdv = '$salekdv', 
                    purchasekdv = '$purchasekdv' 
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
        }else if($_POST['state'] == 'saleinvoicelog'){
            $paystate = $_POST['paystate']; 
            $cash = $_POST['cash']; 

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

            foreach($list as $data){
                //echo $barkod.'<br>';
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

                $sql = "INSERT INTO saleinvoices(user,date,customer,taxnumber,taxdate,taxclock,explanation,barkod,productname,piece,unit,
                unitprice,kdvrate,kdv) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $add = $db->prepare($sql);
                $add->bindparam(1,$user);
                $add->bindparam(2,$date);
                $add->bindparam(3,$customer);
                $add->bindparam(4,$receiptnumber);
                $add->bindparam(5,$taxdate);
                $add->bindparam(6,$taxclock);
                $add->bindparam(7,$explanation);
                $add->bindparam(8,$barkod);
                $add->bindparam(9,$productname);
                $add->bindparam(10,$piece);
                $add->bindparam(11,$until);
                $add->bindparam(12,$untilprice);
                $add->bindparam(13,$kdvrate);
                $add->bindparam(14,$kdv);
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

                if($add->execute()) {
                    echo true;
                }else{
                    echo 'olmazz';
                }      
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
            
        }else if($_POST['state'] == 'cookiecontrol'){
            $cookievalue = $_POST['cookievalue'];
            if(isset($_COOKIE['email'])){
                echo true;
            }else{
                echo false;
            }
        }else if($_POST['state'] == 'productcontrol'){
            echo 'selammmmgvjbmm';
            // $result = true;
            // $incomeArray = $_POST['incomeArray'];
            // $saleİnvoicesData = $db->query("SELECT * FROM saleinvoices");
            // $purchaseİnvoicesData = $db->query("SELECT * FROM purchaseinvoices");
            // echo $incomeArray;
            // foreach($incomeArray as $data){
            //     echo 'data:';
            //     echo $data;
            // }
        }
        
    }
?>