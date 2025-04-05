<?php
// CSS dosyasını dinamik olarak sürüm numarası ekleyerek dahil et
$main_css_version = filemtime('../../css/main.css');  // Dosyanın son değiştirilme zamanını al
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../css/reset.css">
    <link rel="stylesheet" href="../../css/main.css?v=<?php echo $main_css_version; ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<script>
    $(function() {
        $("#source").mouseenter(function() {
            $('#source').css({
                outline: 'none'
            });
        });
        $("#source").focus(function() {
            $(".source").css({
                border: '2px solid rgb(40,40,40)'
            });
        });
        $("#source").blur(function() {
            $(".source").css({
                border: '1px solid rgb(150,150,150)'
            });
        });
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
            var name = $("#name").val();
            var lastname = $("#lastname").val();
            var tel = $("#tel").val();
            var model = $("#model").val();
            var imei = $("#imei").val(); // imei değişkeni burada tanımlanıyor
            var extraproduct = $("#extraproduct").val();
            var reasonsforfailure = $("#reasonsforfailure").val();
            if (name === '') {
                $('#name').css({
                    border: '1px solid red'
                });
            } else {
                $('#name').css({
                    border: '1px solid gray'
                });
            }
            if (lastname === '') {
                $('#lastname').css({
                    border: '1px solid red'
                });
            } else {
                $('#lastname').css({
                    border: '1px solid gray'
                });
            }
            if (tel === '') {
                $('#tel').css({
                    border: '1px solid red'
                });
            } else {
                $('#tel').css({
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
            if (name != '' && lastname != '' && tel != '' && model != '') {
                $.post('../../settings.php', {
                    state: 'log',
                    name: name,
                    lastname: lastname,
                    tel: tel,
                    imei: imei, // imei değişkeni burada kullanılıyor
                    model: model,
                    extraproduct: extraproduct,
                    reasonsforfailure: reasonsforfailure
                }, function(data) {
                    console.log(data)
                    if (data == true) {
                        location.reload();
                    }
                });
            }
        });
        var formList = [];
        $("table tbody").on("click", "tr", function() {
            var id = $(this).attr("id");
            console.log(id);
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
            var elemanSayısı = formList.length;
            if (elemanSayısı === 0) {
                $(".altmenu_nav").css({
                    display: "none"
                });
                $(".alt_menu").css({
                    justifyContent: "flex-start"
                });
            } else if (elemanSayısı === 1) {
                $(".altmenu_nav").css({
                    display: "flex"
                });
                $(".alt_menu").css({
                    justifyContent: "space-between"
                });
                $("#edit").css({
                    display: "block"
                });
            } else if (elemanSayısı > 1) {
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
                table:'phones',
                state: 'delete',
                formlist: formList
            }, function(data) {
                console.log(data);
                if (data == true) {
                    console.log('data');
                    location.reload();
                }
            });
        });
        //    var name_old ;
        //    var lastname_old;
        //    var tel_old;
        //    var model_old;
        //    var imei_old;
        //    var extraproduct_old;
        //    var reasonsforfailure_old;
        $("#edit").click(function() {
            $(".addcurrentcontainer").css({
                display: 'block'
            });
            $("#log").css({
                display: 'none'
            });
            $("#editbutton").css({
                display: 'block'
            });
            $("#name").css({
                border: '1px solid gray'
            });
            $("#lastname").css({
                border: '1px solid gray'
            });
            $("#tel").css({
                border: '1px solid gray'
            });
            $("#model").css({
                border: '1px solid gray'
            });
            $.post('../../settings.php', {
                table:'phones',
                state: 'look',
                id: formList
            }, function(data) {
                var response = JSON.parse(data);
                var name_old = response[0]['name'];
                var lastname_old = response[0]['lastname'];
                var tel_old = response[0]['tel'];
                var model_old = response[0]['model'];
                var imei_old = response[0]['imei'];
                var extraproduct_old = response[0]['extraproduct'];
                var reasonsforfailure_old = response[0]['reasonsforfailur'];
                $("#name").val(name_old);
                $("#lastname").val(lastname_old);
                $("#tel").val(tel_old);
                $("#model").val(model_old);
                $("#imei").val(imei_old);
                $("#extraproduct").val(extraproduct_old);
                $("#reasonsforfailure").val(reasonsforfailure_old);
                $(".input").keyup(function() {
                    var name = $("#name").val();
                    var lastname = $("#lastname").val();
                    var tel = $("#tel").val();
                    var model = $("#model").val();
                    var imei = $("#imei").val();
                    var extraproduct = $("#extraproduct").val();
                    var reasonsforfailur = $("#reasonsforfailure").val();

                    if (name != name_old || lastname != lastname_old || tel != tel_old || model != model_old || imei != imei_old || extraproduct != extraproduct_old || reasonsforfailur != reasonsforfailure_old) {
                        $("#editbutton").css({
                            backgroundColor: 'cadetblue'
                        });
                        $("#editbutton").click(function() {
                            $.post('../../settings.php', {
                                state: 'servicesChange',
                                id: formList,
                                name: name,
                                lastname: lastname,
                                tel: tel,
                                model: model,
                                imei: imei,
                                extraproduct: extraproduct,
                                reasonsforfailur: reasonsforfailur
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
            $(".newcurrent").click(function() {
                $(".addcurrentcontainer").css({
                    display: 'block'
                });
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

        });
        $(".ara").click(function() {
            var value = $("#source").val();
            if (value === "") {
                console.log("error");
            } else {
                $.post('../../settings.php', {
                    state: 'source',
                    value: value
                }, function(data) {
                    var data = JSON.parse(data);
                    var table = $("table");
                    table.find("tbody").empty();
                    for (var i = 0; i < data.length; i++) {
                        var row = "<tr id='" + data[i].id + "'>"; // Her tr ye id ekle
                        for (var key in data[i]) {
                            // İstenmeyen sütunları kontrol et ve eklemeyi atla
                            if (key !== 'id' && key !== 'extraproduct' && key !== 'reasonsforfailur' && key !== 'email') {
                                row += "<td>" + data[i][key] + "</td>";
                            }
                        }
                        row += "</tr>";
                        table.find("tbody").append(row);
                    }
                    var formList = [];
                    $(".altmenu_nav").css({
                        display: 'none'
                    });
                    $(".alt_menu").css({
                        justifyContent: 'flex-end'
                    });

                });
            }
        });

    });

</script>

<body>
    <div class="container">
        <div class="addcurrentcontainer" style="display:none">
            <div class="addcurrentbox">
                <div class="infoboxtop">
                    <i class="fa-solid fa-rectangle-xmark" id="currentboxexit"></i>
                    <div class="tittle">YENİ SERVİS FORMU</div>
                </div>
                <div class="form">
                    <div class="maininputbox">
                        <div class="inputbox">
                            <label for="name" class="label" style='word-spacing:3px;'>İSİM SOYİSİM</label>
                            <input type="text" class="input" id="name" maxlength="250">
                        </div>
                        <div class="inputbox">
                            <label for="lastname" class="label" style='word-spacing:3px;'>TESLİM ALAN KİŞİ</label>
                            <input type="text" class="input" id="lastname" maxlength="250">
                        </div>
                    </div>
                    <div class="maininputbox">
                        <div class="inputbox">
                            <label for="tel" class="label">NUMARA</label>
                            <input type="text" class="input" id="tel" maxlength="15">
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
                    </div>
                    <div class="maininputbox">
                        <div class="inputbox">
                            <label for="extraproduct" class="label" style='word-spacing:2px;'>CİHAZ İLE BİRLİKTE ALINAN ÜRÜNLER</label>
                            <input type="text" class="input" id="extraproduct" maxlength="1200">
                        </div>
                    </div>
                    <div class="maininputbox" id="failurebox" data-group='explanation-box'>
                        <div class="inputbox">
                            <label for="reasonsforfailure" class="label" style='word-spacing:3px;'>ARIZA NEDENLERİ</label>
                            <textarea rows="4" cols="50" type="text" class="input" id="reasonsforfailure" maxlength="1200" data-group='explanation-input'></textarea>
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
            <button class="newcurrent">Servis Formu Oluştur</button>
            <div class="altmenu_nav">
                <button class="altmenunav_buttons" id="delete">SİL</button> 
                <button class="altmenunav_buttons" id="edit">DÜZENLE</button>
            </div>
        </div>
                
        <div class="table-box">
            <table class='table-main'>
                <thead class='table-row-sticky'>
                    <th class='table-row-th'>İSİM SOYİSİM</th>
                    <th class='table-row-th'>TESLİM ALAN KİŞİ</th>
                    <th class='table-row-th'>TEL</th>
                    <th class='table-row-th'>MODEL</th>
                    <th class='table-row-th'>İMEİ</th>
                    <th class='table-row-th'>TARİH</th>
                </thead>
                <tbody class='table-row-scroll'>
                    <?php
                            include("../../../conn.php");
                            // Veritabanından verileri seç
                            $user = $_COOKIE['email'];
                            $query = $db->prepare("SELECT * FROM phones WHERE user = :user ORDER BY id DESC");
                            $query->execute(array(':user' => $user));
                            if ($query) {
                                $datas = $query->fetchAll(PDO::FETCH_ASSOC);
                                foreach($datas as $data){
                                    echo "<tr class='table-tr' id='".$data['id']."'>";
                                        echo "<td class='table-td' id='".$data['name']."'>".$data['name']."</td>";
                                        echo "<td class='table-td' id='".$data['lastname']."'>".$data['lastname']."</td>";
                                        echo "<td class='table-td' id='".$data['tel']."'>".$data['tel']."</td>";
                                        echo "<td class='table-td' id='".$data['model']."'>".$data['model']."</td>";
                                        echo "<td class='table-td' id='".$data['imei']."'>".$data['imei']."</td>";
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

</html>
