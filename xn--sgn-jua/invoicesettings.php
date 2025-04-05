<?php
declare(strict_types=1);  // 'strict_types' direktifini dosyanın en başına taşıyoruz.
use Mlevent\Fatura\Enums\Currency;
use Mlevent\Fatura\Enums\InvoiceType;
use Mlevent\Fatura\Enums\Unit;
use Mlevent\Fatura\Gib;
use Mlevent\Fatura\Models\InvoiceModel;
use Mlevent\Fatura\Models\InvoiceItemModel;
ini_set('display_errors', 1);
error_reporting(E_ALL);
include('../conn.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require __DIR__ . '/invoicesettings/vendor/autoload.php';
    if(isset($_POST['state']) && $_POST['state'] == 'createInvoice'){
        $date = date('d/m/Y');
        $clock = date('H:i:s');
        $name = $_POST['name'];
        $lastname = $_POST['lastname'];
        $identity = $_POST['identity'];

        $country = $_POST['country'];
        $province = $_POST['province'];
        $district = $_POST['district'];
        $taxoffice = $_POST['taxoffice'];
        $buildingnumber = $_POST['buildingnumber'];
        $apartmentnumber = $_POST['apartmentnumber'];
        $postcode = $_POST['postcode'];
        $tel = $_POST['tel'];
        $fax = $_POST['fax'];
        $email = $_POST['email'];
        $taxnumber = $_POST['taxnumber'];


        $productname = explode(',',$_POST['productname']);
        $piece = explode(',',$_POST['piece']);
        $unitprice = explode(',',$_POST['unitprice']);
        $kdvrate = explode(',',$_POST['kdvrate']);

        $productpiece = count($productname);

        $explanation = $_POST['explanation'];


        // Fatura detayları
        $invoice = new InvoiceModel(
            tarih            : $date,       // ☑️ Opsiyonel @string      @default=(dd/mm/yyyy)
            saat             : $clock,         // ☑️ Opsiyonel @string      @default=(hh/mm/ss)
            paraBirimi       : Currency::TRY,      // ☑️ Opsiyonel @Currency    @default=Currency::TRY
            dovizKuru        : 18.56,              // ☑️ Opsiyonel @float       @default=0
            faturaTipi       : InvoiceType::Satis, // ☑️ Opsiyonel @InvoiceType @default=InvoiceType::Satis
            vknTckn          : $identity,      // ✴️ Zorunlu   @string
            vergiDairesi     : $taxoffice,                 // ✅ Opsiyonel @string
            aliciUnvan       : '',                 // ✅ Opsiyonel @string
            aliciAdi         : $name,             // ✴️ Zorunlu   @string
            aliciSoyadi      : $lastname,           // ✴️ Zorunlu   @string
            mahalleSemtIlce  : $district,          // ✴️ Zorunlu   @string
            sehir            : $province,            // ✴️ Zorunlu   @string
            ulke             : $country,          // ✴️ Zorunlu   @string
            adres            : '',                 // ✅ Opsiyonel @string
            siparisNumarasi  : '',                 // ✅ Opsiyonel @string
            siparisTarihi    : '',                 // ✅ Opsiyonel @string
            irsaliyeNumarasi : '',                 // ✅ Opsiyonel @string
            irsaliyeTarihi   : '',                 // ✅ Opsiyonel @string
            fisNo            : '',                 // ✅ Opsiyonel @string
            fisTarihi        : '',                 // ✅ Opsiyonel @string
            fisSaati         : '',                 // ✅ Opsiyonel @string
            fisTipi          : '',                 // ✅ Opsiyonel @string
            zRaporNo         : '',                 // ✅ Opsiyonel @string
            okcSeriNo        : '',                 // ✅ Opsiyonel @string
            binaAdi          : '',                 // ✅ Opsiyonel @string
            binaNo           : $buildingnumber,                 // ✅ Opsiyonel @string
            kapiNo           : $apartmentnumber,                 // ✅ Opsiyonel @string
            kasabaKoy        : '',                 // ✅ Opsiyonel @string
            postaKodu        : $postcode,                 // ✅ Opsiyonel @string
            tel              : $tel,                 // ✅ Opsiyonel @string
            fax              : $fax,                 // ✅ Opsiyonel @string
            eposta           : $email,                 // ✅ Opsiyonel @string
            not              : $explanation,                 // ✅ Opsiyonel @string
        );

        //Ürün/Hizmetler
        for($i = 0 ; $i < $productpiece ; $i++){
            $invoice->addItem(
                new InvoiceItemModel(
                    malHizmet     : $productname[$i],  // ✴️ Zorunlu   @string
                    miktar        : (float)$piece[$i],          // ✴️ Zorunlu   @float
                    birim         : Unit::Adet,   // ☑️ Opsiyonel @Unit @default=Unit::Adet
                    birimFiyat    : (float)$unitprice[$i],       // ✴️ Zorunlu   @float
                    kdvOrani      : (float)$kdvrate[$i],         // ✴️ Zorunlu   @float
                    iskontoOrani  : 0,         // ✅ Opsiyonel @float
                    iskontoTipi   : 'Arttırım', // ☑️ Opsiyonel @string @default=İskonto
                    iskontoNedeni : '',         // ✅ Opsiyonel @string
                )
            );
        }
        
        $gib = (new Gib)->setTestCredentials()->login();
        $gib->login('33333325', '1');

        if ($gib->createDraft($invoice)) {
            //echo $invoice->getUuid(); // 04e17398-468d-11ed-b3cb-4ccc6ae28384
            $invoicestate = 'ONAYLANDI';
            $sorgu = "UPDATE saleinvoices SET invoicestate = ? WHERE taxnumber = ?";
            $sql = $db->prepare($sorgu);
            if($sql->execute([$invoicestate,$taxnumber])){
                echo true;
            }else{
                echo 'error';
            }
            
            
        }else{
            echo false;
        }
        $gib->logout();
    }else if(isset($_POST['state']) && $_POST['state'] == 'loginControl'){
        $user = $_POST['user'];
        $password = $_POST['password'];
        try {
            // Gib nesnesini oluşturuyor ve test kimlik bilgilerini ayarlıyoruz
            $gib = (new Gib)->setTestCredentials();

            // Giriş yapmayı deniyoruz
            $loginResult = $gib->login($user, $password);

            // Eğer login başarılıysa
            if ($loginResult) {
                echo true;  // Başarı mesajı
                $gib->logout();  // Çıkış yap
            } else {
                echo false;  // Login başarısızsa false döndür
            }

        } catch (Exception $e) {
            // Hata durumunda exception yakalayıp false döndür
            echo 'false';  // Hata varsa false döndür

            // Hata mesajını loglayabilirsiniz veya ekrana yazdırabilirsiniz
            //error_log($e->getMessage());  // Hata mesajını logluyoruz
            // echo 'Hata: ' . $e->getMessage(); // Hata mesajını ekrana yazdırabilirsiniz, ama 500 hatası vermek istemiyorsanız genellikle bunu yapmamalısınız
        }

        
        
    }
}
?>
