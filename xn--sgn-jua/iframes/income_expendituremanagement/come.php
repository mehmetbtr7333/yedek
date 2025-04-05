<?php
// CSS dosyasını dinamik olarak sürüm numarası ekleyerek dahil et
$main_css_version = filemtime('../../css/main.css');  // Dosyanın son değiştirilme zamanını al
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
    <link rel="stylesheet" href="../../css/reset.css">
    <link rel="stylesheet" href="../../css/main.css?v=<?php echo $main_css_version; ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="../../jscript/app.js"></script>
</head>
<script>
$(function(){
    var comeList = [];
    var old_data;
    var editcontrol = false;
    var editState = false;
    $("#cancel").click(function(){
        $(".addcurrentcontainer").css({display:'none'});
    });
    $('#log').click(function(){
        var cometype = $("#cometype").val();
        var price = $("#price").val();
        var currency = $("#currency").val();
        var explanation = $("#explanation").val();
        var cash = $('#cash').val();
        if(price == ''){
            $("#price").css({border:'1px solid red'});
        }else{
            $("#price").css({border:'1px solid gray'});
        }
        if(explanation == ''){
            $("#explanation").css({border:'1px solid red'});
        }else{
            $("#explanation").css({border:'1px solid gray'});
        }
        if(price != '' && explanation != ''){
            $.post('../../settings.php',{
                state:'comeLog',
                cometype:cometype,
                price:price,
                currency:currency,
                explanation:explanation,
                cash:cash
            },function(data){
                if(data == true){
                    location.reload();
                }
            });   
        }

    });
    $('tbody').on('click','tr',function(){
        var id = $(this).attr('id');
        if(comeList.includes(id)){
            var index = comeList.indexOf(id);
            if(index  > -1){
                comeList.splice(index,1);
            }
            $("#"+id).css({backgroundColor:'rgb(250,250,250)'});
        }else{
            comeList.push(id);
            $("#"+id).css({backgroundColor:'rgb(240,240,240)'});
        }
        var comeListLength = comeList.length;
        if(comeListLength == 0){
           $('.alt_menu').css({justifyContent:'flex-start'});
           $('.altmenu_nav').css({display:'none'});
           $("#delete").css({display:'none'});
           $("#edit").css({display:'none'});
        }else if(comeListLength == 1){
           $('.alt_menu').css({justifyContent:'space-between'});
           $('.altmenu_nav').css({display:'flex'});
           $("#delete").css({display:'block'});
           $("#edit").css({display:'block'});
        }else if(comeListLength > 1){
            $('.alt_menu').css({justifyContent:'space-between'});
            $('.altmenu_nav').css({display:'flex'});
            $("#delete").css({display:'block'});
            $("#edit").css({display:'none'});
        }
    });
    $('#delete').click(function(){
        $('.deletbigbox').css({display:'block'});
    });
    $("#delete_cancel").click(function(){
        $('.deletbigbox').css({display:'none'});
    });
    $("#delete_ok").click(function(){
        var table = 'come';
        $.post('../../settings.php',{
            state:'delete',
            table:'come',
            formlist:comeList
        },function(data){
            console.log(data);
            if(data == true){
                location.reload();
            }
        });
    });
    $('#edit').click(function(){
        editcontrol = true;
        $(".addcurrentcontainer").css({display:'block'});
        $('#log').css({display:'none'});
        $('#editbutton').css({display:'block'});
        $.post('../../settings.php',{
            state:'look',
            table:'come',
            id:comeList
        },function(data){
            data = JSON.parse(data);
            old_data = data;
            $("#cometype").val(data[0]['cometype']);
            $("#currency").val(data[0]['currency']);
            $("#price").val(data[0]['price']);
            $.post('../../settings.php',{
                state:'lookall',
                table:'cashes'
            },function(data){
                data = JSON.parse(data);
                var cashname = $('#cash');
                cashname.empty();
                data.forEach(function(datas){
                    var option = $('<option></option>').text(datas['cashname']);
                cashname.append(option);
                });
            }).done(function(){
                $('#cash').val(data[0]['cash']);
            });
            $("#explanation").val(data[0]['explanation']);
        });
    });
    $('.newcurrent').click(function(){
        editcontrol = false;
        $('#log').css({display:'block'});
        $('#editbutton').css({display:'none'});
        $.post('../../settings.php',{
            state:'lookall',
            table:'cashes'
        },function(data){
            data = JSON.parse(data);
            var cashname = $('#cash');
            cashname.empty();
            $('#price').val('');
            $('#explanation').val('');
            data.forEach(function(datas){
            var option = $('<option></option>').text(datas['cashname']);
            cashname.append(option);
            });
        });
    });
    $('.input').on('change keyup',function(){
        var cometype = $("#cometype").val();
        var price = $("#price").val();
        var currency = $("#currency").val();
        var explanation = $("#explanation").val();
        var cash = $("#cash").val();
        if(editcontrol == true){
            if(cometype != old_data[0]['cometype'] || cash != old_data[0]['cash'] || price != old_data[0]['price'] || currency != old_data[0]['currency'] || explanation != old_data[0]['explanation']){
                $("#editbutton").css({backgroundColor:'rgb(95, 158, 160)'});
                $("#editbutton").css({cursor:'pointer'});
                editState = true;
            }else{
                $("#editbutton").css({backgroundColor:'gray'});
                $("#editbutton").css({cursor:'default'});
                editState = false;
            }
        }
    });
    $("#editbutton").click(function(){
        if(editState == true){
            var cometype = $("#cometype").val();
            var currents = $("#currents").val();
            var price = $("#price").val();
            var currency = $("#currency").val();
            var explanation = $("#explanation").val();
            var cash = $('#cash').val();
            $.post('../../settings.php',{
                state:'comeChange',
                id:comeList,
                cometype:cometype,
                price:price,
                currency:currency,
                explanation:explanation,
                cash:cash
            },function(data){
                console.log(data);
                if(data == true){
                    location.reload();
                }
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
                    <div class="tittle">GİDER OLUŞTUR</div>
                </div>
                <div class="form">
                    <div class="maininputbox">
                        <div class="inputbox">
                            <label for="cometype" class="label" style='word-spacing:3px;'>GİDER TÜRÜ</label>
                            <select name="cometype" id="cometype" class="input">
                                <?php
                                    include("../../../conn.php");
                                    $user = $_COOKIE['email'];
                                    $query = $db->prepare("SELECT * FROM gotypes WHERE user = :user ORDER BY id DESC");
                                    $query->execute(array(':user' => $user));

                                    if ($query) {
                                        $datas = $query->fetchAll(PDO::FETCH_ASSOC);
                                        foreach($datas as $data){
                                                $buyukMetin = mb_convert_case($data['gotype'], MB_CASE_UPPER, "UTF-8");
                                                $buyukMetin = str_replace("I", "İ", $buyukMetin);
                                                echo "<option id='".$data['id']."'>".$buyukMetin."</option>";

                                            }
                                    }else {
                                        echo "Sorgu başarısız!";
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="maininputbox">
                        <div class="inputbox">
                            <label for="price" class="label">FİYAT</label>
                            <input type="text" class="input" id="price" maxlength="9">
                        </div>
                        <div class="inputbox">
                            <label for="currency" class="label">PARA BİRİMİ</label>
                            <select name="currency" id="currency" class="input">
                                <option selected>TL</option>
                                <option>USD</option>
                                <option>EURO</option>
                            </select>                            
                        </div>
                    </div>
                    <div class="maininputbox">
                        <div class="inputbox">
                            <label for="cash" class="label">KASA</label>
                            <select name="cash" id="cash" class="input">
                            </select>                            
                        </div>
                    </div>
                    <div class="maininputbox">
                        <div class="inputbox">
                            <label for="explanation" class="label">AÇIKLAMA</label>
                            <input type="text" class="input" id="explanation">
                        </div>
                    </div>
                </div>
                <div class="currentboxbuttons">
                    <button class="currentboxbutton" id="log">KAYDET</button>
                    <button class="currentboxbutton" id="editbutton" style="display:none">DEĞİŞTİR</button>
                    <button class="currentboxbutton" id="cancel">VAZGEÇ</button>
                </div>
            </div>
        </div>
        <div class="source-box">
            <input type="text" class="source-input" id="source" placeholder="Barkod Giriniz">
            <button class="ara">ARA</button>
        </div>
        <div class="alt_menu">
            <button class="newcurrent">GİDER OLUŞTUR</button>
            <div class="altmenu_nav">
                <button class="altmenunav_buttons" id="delete">SİL</button>
                <button class="altmenunav_buttons" id="edit">DÜZENLE</button>
            </div>
        </div>
        <div class="table-box">
                
            <table class='table-main'>
                <thead class='table-row-sticky'>
                    <th class='table-row-th'>GİDER TÜRÜ</th>
                    <th class='table-row-th'>FİYAT</th>
                    <th class='table-row-th'>TARİH</th>
                </thead>
                <tbody class='table-row-scroll'>
                    <?php
                        include("../../../conn.php");
                        $user = $_COOKIE['email'];
                        $query = $db->prepare("SELECT * FROM come WHERE user = :user ORDER BY id DESC");
                        $query->execute(array(':user' => $user));

                        if ($query) {
                            $datas = $query->fetchAll(PDO::FETCH_ASSOC);
                            foreach($datas as $data){
                                    echo "<tr class='table-tr' id='".$data['id']."'>";
                                        echo "<td class='table-td' id='".$data['cometype']."'>".$data['cometype']."</td>";
                                        echo "<td class='table-td' id='".$data['price']."'>".$data['price']."</td>";
                                        echo "<td class='table-td' id='".$data['date']."'>".$data['date']."</td>";
                                    echo "</tr>";
                                }
                        }else {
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