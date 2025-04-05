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
    <script src="../../jscript/app.js"></script>
<script>
    $(function(){
        var comeList = [];
        $("#cancel").click(function(){
            $(".addcurrentcontainer").css({display:'none'});
        });
        $('#log').click(function(){
            var gotype = $("#gotype").val();
            if(gotype == ''){
                $("#gotype").css({border:'1px solid red'});
            }else{
                $("#gotype").css({border:'1px solid gray'});
            }
            if(gotype != ''){
                $.post('../../settings.php',{
                    state:'gotypelog',
                    gotype:gotype
                },function(data){
                    if(data == true){
                        location.reload();
                    }else if(data == 'same_error'){
                        alert(gotype + ' İSİMLİ GİDER TİPİ ZATEN MEVCUT');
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
            $('.altmenu_nav').css({display:'none'});
            $("#delete").css({display:'block'});
            $("#edit").css({display:'block'});
            }else if(comeListLength > 1){
                $('.alt_menu').css({justifyContent:'space-between'});
                $('.altmenu_nav').css({display:'none'});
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
            var table = 'gotypes';
            $.post('../../settings.php',{
                state:'delete',
                table:'gotypes',
                formlist:comeList
            },function(data){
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
                table:'gotypes',
                id:comeList
            },function(data){
                console.log(data);
                data = JSON.parse(data);
                old_data = data;
                $("#gotype").val(data[0]['gotype']);
            });
        });
    });
</script>
</head>
<body>
    <div class='container'>
        <div class="addcurrentcontainer" style="display:none">
            <div class="addcurrentbox">
                <div class="infoboxtop">
                    <i class="fa-solid fa-rectangle-xmark" id="currentboxexit"></i>
                    <div class="tittle">GİDER TÜRÜ OLUŞTUR</div>
                </div>
                <div class="form">
                    <div class="maininputbox">
                        <div class="inputbox">
                            <label for="gotype" class="label">GİDER TİPİ</label>
                            <input type="text" class="input" id="gotype">
                        </div>
                    </div>
                </div>
                <div class="currentboxbuttons">
                    <button class="currentboxbutton" id="log">GİDER TÜRÜ OLUŞTUR</button>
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
            <button class="newcurrent">GİDER TÜRÜ OLUŞTUR</button>
            <div class="altmenu_nav">
                <button class="altmenunav_buttons" id="delete">SİL</button>
                <button class="altmenunav_buttons" id="edit">DÜZENLE</button>
            </div>
        </div>
        
        <div class="table-box">
                
            <table class='table-main'>
                <thead class='table-row-sticky'>
                    <th class='table-row-th'>GİDER TİPİ</th>
                </thead>
                <tbody class='table-row-scroll'>
                    <?php
                        include("../../../conn.php");
                        $user = $_COOKIE['email'];
                        $query = $db->prepare("SELECT * FROM gotypes WHERE user = :user ORDER BY id DESC");
                        $query->execute(array(':user' => $user));
                        
                        if ($query) {
                            $datas = $query->fetchAll(PDO::FETCH_ASSOC);
                            foreach($datas as $data){
                                    echo "<tr class='table-tr' id='".$data['id']."'>";
                                        echo "<td class='table-td' id='".$data['gotype']."'>".$data['gotype']."</td>";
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