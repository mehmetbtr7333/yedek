<?php
// CSS dosyasını dinamik olarak sürüm numarası ekleyerek dahil et
$main_css_version = filemtime('../../css/main.css');
?>
<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../css/reset.css">
    <link rel="stylesheet" href="../../css/main.css?v=<?php echo $main_css_version; ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<script>
    $(function(){
        var formList = [];
        var editState = false;
        $(".newcurrent").click(function() {
            $(".addcurrentcontainer").css({
                display: 'block'
            });
            $("#editbutton").css({
                display: 'none'
            });
            $("#log").css({
                display: 'block'
            });
            //$("#name").val('');
            //$("#lastname").val("");
            //$("#tel").val("");
            //$("#model").val("");
            //$("#imei").val("");
            //$("#extraproduct").val("");
            //$("#reasonsforfailure").val("");
        });
        $("#currentboxexit").click(function() {
            $(".addcurrentcontainer").css({
                display: 'none'
            });
        });
        $("#cancel").click(function() {
            $(".addcurrentcontainer").css({
                display: 'none'
            });
        });
        $("#log").click(function() {
            var customer = $("#customer").val();
            var staff = $("#staff").val();
            var producttype = $("#producttype").val();
            var model = $("#model").val();
            var imei = $("#imei").val(); // imei değişkeni burada tanımlanıyor
            var extraproduct = $("#extraproduct").val();
            var cargo = $("#cargo").val();
            var explanation = $("#explanation").val();
            if (customer === '') {
                $('#customer').css({
                    border: '1px solid red'
                });
            } else {
                $('#customer').css({
                    border: '1px solid gray'
                });
            }
            if (staff === '') {
                $('#staff').css({
                    border: '1px solid red'
                });
            } else {
                $('#staff').css({
                    border: '1px solid gray'
                });
            }
            if (model === '') {
                $('#model').css({
                    border: '1px solid red'
                });
            } else {
                $('#model').css({
                    border: '1px solid gray'
                });
            }
            if (customer != '' && staff != '' && model != '') {
                $.post('../../settings.php', {
                    state: 'cargoslog',
                    customer: customer,
                    staff: staff,
                    producttype: producttype,
                    model: model, // imei değişkeni burada kullanılıyor
                    imei: imei,
                    extraproduct: extraproduct,
                    cargo: cargo,
                    explanation:explanation
                }, function(data) {
                        console.log(data)
                    if (data == true) {
                        location.reload();
                    }
                });
            }
        });
        
        $("table tbody").on("click", "tr", function() {
            var id = $(this).attr("id");
            if (formList.includes(id)) {
                $("#" + id).css({
                    backgroundColor: "rgb(250,250,250)"
                });
                var index = formList.indexOf(id);
                if (index !== -1) {
                    formList.splice(index, 1);
                }
            } else {
                $("#" + id).css({
                    backgroundColor: "rgb(240,240,240)"
                });
                formList.push(id);
            }
            var elemanSayisi = formList.length;
            if (elemanSayisi === 0) {
                $(".altmenu_nav").css({
                    display: "none"
                });
                $(".alt_menu").css({
                    justifyContent: "flex-start"
                });
            } else if (elemanSayisi === 1) {
                $(".altmenu_nav").css({
                    display: "flex"
                });
                $(".alt_menu").css({
                    justifyContent: "space-between"
                });
                $("#edit").css({
                    display: "block"
                });
            } else if (elemanSayisi > 1) {
                $(".altmenu_nav").css({
                    display: "flex"
                });
                $(".alt_menu").css({
                    justifyContent: "space-between"
                });
                $("#edit").css({
                    display: "none"
                });
            }
        });
        $("#edit").click(function() {
            editState = true;
            $(".addcurrentcontainer").css({
                display: 'block'
            });
            $("#log").css({
                display: 'none'
            });
            $("#editbutton").css({
                display: 'block'
            });

            $.post('../../settings.php', {
                table:'cargos',
                state: 'look',
                id: formList
            }, function(data) {
                var response = JSON.parse(data);
                var customer_old = response[0]['customer'];
                var staff_old = response[0]['staff'];
                var producttype_old = response[0]['producttype'];
                var model_old = response[0]['model'];
                var imei_old = response[0]['imei'];
                var extraproduct_old = response[0]['extraproduct'];
                var cargo_old = response[0]['cargo'];
                var explanation_old = response[0]['explanation'];
                $("#customer").val(customer_old);
                $("#staff").val(staff_old);
                $("#producttype").val(producttype_old);
                $("#model").val(model_old);
                $("#imei").val(imei_old);
                $("#extraproduct").val(extraproduct_old);
                $("#cargo").val(cargo_old);
                $("#explanation").val(explanation_old);
                $(".input").keyup(function() {
                    var customer = $("#customer").val();
                    var staff = $("#staff").val();
                    var producttype = $("#producttype").val();
                    var model = $("#model").val();
                    var imei = $("#imei").val();
                    var extraproduct = $("#extraproduct").val();
                    var cargo = $("#cargo").val();
                    var explanation = $("#explanation").val();
                    console.log(explanation + explanation_old);
                    if (customer != customer_old || staff != staff_old || producttype != producttype_old || model != model_old || imei != imei_old || extraproduct != extraproduct_old || cargo != cargo_old || explanation != explanation_old) {
                        $("#editbutton").css({
                            backgroundColor: 'cadetblue'
                        });
                        $("#editbutton").click(function() {
                            $.post('../../settings.php', {
                                state: 'cargoUpdate',
                                id: formList,
                                customer: customer,
                                staff: staff,
                                producttype: producttype,
                                model: model,
                                imei: imei,
                                extraproduct: extraproduct,
                                cargo: cargo,
                                explanation:explanation
                            }, function(data) {
                                console.log(data);
                                if (data == true) {
                                    location.reload();
                                }
                            });
                        });
                    } else {
                        $("#editbutton").css({
                            backgroundColor: 'gray'
                        });
                    }
                });

            });
        });

        $("#delete_cancel").click(function() {
            $(".deletbigbox").css({
                display: 'none'
            });
        });
        $("#delete").click(function() {
            $(".deletbigbox").css({
                display: 'block'
            });
        });
        $("#delete_ok").click(function() {
            $.post("../../settings.php", {
                table:'cargos',
                state: 'delete',
                formlist: formList
            }, function(data) {
                console.log(data);
                if (data == true) {
                    location.reload();
                }
            });
        });
    });
</script>
<body>
    <div class="container">
        <div class="addcurrentcontainer" style="display:none">
            <div class="addcurrentbox">
                <div class="infoboxtop">
                    <i class="fa-solid fa-rectangle-xmark" id="currentboxexit"></i>
                    <div class="tittle">YENİ KORGO</div>
                </div>
                <div class="form">
                    <div class="maininputbox">
                        <div class="inputbox">
                            <label for="customer" class="label" style='word-spacing:3px;'>MÜŞTERİ</label>
                            <input type="text" class="input" id="customer" maxlength="250">
                        </div>
                        <div class="inputbox">
                            <label for="staff" class="label" style='word-spacing:3px;'>TESLİM ALAN KİŞİ</label>
                            <input type="text" class="input" id="staff" maxlength="250">
                        </div>
                    </div>
                    <div class="maininputbox">
                        <div class="inputbox">
                            <label for="producttype" class="label">ÜRÜN</label>
                            <select type="text" class="input" id="producttype" maxlength="15">
                                <option>TELEFON</option>
                                <option>TABLET</option>
                                <option>AKSESUAR</option>
                            </select>
                        </div>
                        <div class="inputbox">
                            <label for="model" class="label">MARKA/MODEL</label>
                            <input type="text" class="input" id="model" maxlength="500">
                        </div>
                    </div>
                    <div class="maininputbox">
                        <div class="inputbox">
                            <label for="imei" class="label">İMEİ/SERİ NO</label>
                            <input type="text" class="input" id="imei" maxlength="15">
                        </div>
                        <div class="inputbox">
                            <label for="extraproduct" class="label" style='word-spacing:2px;'>CİHAZ İLE BİRLİKTE ALINAN ÜRÜNLER</label>
                            <input type="text" class="input" id="extraproduct" maxlength="1200">
                        </div>
                    </div>
                    <div class="maininputbox">
                        <div class="inputbox">
                            <label for="cargo" class="label" style='word-spacing:2px;'>KARGO</label>
                            <input type="text" class="input" id="cargo" maxlength="1200">
                        </div>
                    </div>
                    <div class="maininputbox" id="failurebox" data-group='explanation-box'>
                        <div class="inputbox">
                            <label for="explanation" class="label" style='word-spacing:3px;'>AÇIKLAMA</label>
                            <textarea rows="4" cols="50" type="text" class="input" id="explanation" data-group='explanation-input' maxlength="1200"></textarea>
                        </div>
                    </div>
                </div>


                <div class="currentboxbuttons">
                    <button class="currentboxbutton" data-group='currentboxbutton-log' id="log">KAYDET</button>
                    <button class="currentboxbutton" data-group='currentboxbutton-edit'id="editbutton" style="display:none">DEĞİŞTİR</button>
                    <button class="currentboxbutton" data-group='currentboxbutton-cancel'id="cancel">VAZGEÇ</button>
                </div>
            </div>
        </div>
        <div class="source-box">
            <input type="text" class="source-input" placeholder="İsim Giriniz">
            <button class="ara">ARA</button>
        </div>
        <div class="alt_menu">
            <button class="newcurrent">YENİ KARGO</button>
            <div class="altmenu_nav">
                <button class="altmenunav_buttons" id="delete">SİL</button> <button class="altmenunav_buttons" id="edit">DÜZENLE</button>
            </div>
        </div>  
        <div class="table-box">        
            <table class='table-main'>
                <thead class='table-row-sticky'>
                    <th class='table-row-th'>MÜŞTERİ</th>
                    <th class='table-row-th'>TESLİM ALAN KİŞİ</th>
                    <th class='table-row-th'>MODEL</th>
                    <th class='table-row-th'>TARİH</th>
                
                </thead>
                <tbody class='table-row-scroll'>
                    <?php
                            include("../../../conn.php");
                            // Veritabanından verileri seç
                            $user = $_COOKIE['email'];
                            $query = $db->prepare("SELECT * FROM cargos WHERE user = :user ORDER BY id DESC");
                            $query->execute(array(':user' => $user));
                            if ($query) {
                                $datas = $query->fetchAll(PDO::FETCH_ASSOC);
                                foreach($datas as $data){
                                    echo "<tr class='table-tr'id='".$data['id']."'>";
                                        echo "<td class='table-td' id='".$data['customer']."'>".$data['customer']."</td>";
                                        echo "<td class='table-td' id='".$data['staff']."'>".$data['staff']."</td>";
                                        echo "<td class='table-td' id='".$data['model']."'>".$data['model']."</td>";
                                        echo "<td class='table-td' id='".$data['date']."'>".$data['date']."</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "Sorgu başarısız!";
                            }

                        ?>
                </tbody>
            </table>
        </div>
                
        <div class="deletbigbox">
            <div class="deletebox">
                <div class="deletetext">Servis formunu silmek istediğinizden eminmisiniz?</div>
                <div class="deleteconfirm">
                    <button class="delete_buttons" id="delete_ok">EVET</button>
                    <button class="delete_buttons" id="delete_cancel">İPTAL</button>
                </div>
            </div>
        </div>
    </div>
</body>