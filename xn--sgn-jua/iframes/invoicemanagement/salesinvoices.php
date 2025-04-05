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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pikaday/css/pikaday.css">
    <script src="https://cdn.jsdelivr.net/npm/moment/moment.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/pikaday/pikaday.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moment/locale/tr.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="../../jscript/app.js"></script>
</head>
<script>
    $(function(){
        var value = 0;
        var list = [];
        var comeList = [];
        var productdata;        
        var paystate = 'true';
        var payPriceState = true;
        var invoicenumber = false;
        $('#checkboxinput').click();
        
        $('#cancel').click(function(){
            $('.addcurrentcontainer').css({'display':'none'});
            $('.page-pay-full').css({'display':'none'});
        });
        $('#page-pay-full-cancel').click(function(){
            $('.page-pay-full').css({'display':'none'});
        });
        $('#page-pay-full-currentboxexit').click(function(){
            $('.page-pay-full').css({'display':'none'});
        });
        $('.newcurrent').click(function(){
            $('page-pay-full').css({display:'none'});
            $.post('../../settings.php',{
                state:'getsaleinvoicesnumber'
            },function(data){
                console.log(data);
                invoicenumber = Number(data) + 1;
                $('#receiptnumber').val(Number(invoicenumber));
            });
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
            });
            var today = new Date();

            // YYYY-MM-DD formatında tarih alıyoruz
            var dd = String(today.getDate()).padStart(2, '0');
            var mm = String(today.getMonth() + 1).padStart(2, '0'); // Aylar 0'dan başlar, bu yüzden +1 ekliyoruz
            var yyyy = today.getFullYear();

            today = yyyy + '-' + mm + '-' + dd; // YYYY-MM-DD formatında birleştiriyoruz

            // Bugünün tarihini input alanına yazıyoruz
            $('#datepicker').val(today);
            var now = new Date();

            // Saat ve dakikayı alıyoruz
            var hours = String(now.getHours()).padStart(2, '0'); // 2 haneli yapmak için padStart
            var minutes = String(now.getMinutes()).padStart(2, '0'); // 2 haneli yapmak için padStart

            // Saat formatını (HH:MM) şeklinde yapıyoruz
            var time = hours + ':' + minutes;

            // Saati input alanına yazıyoruz
            $('#taxclock').val(time);
        });
        $('#addproduct').click(function(){
            list.push({
                id:value,
                'barkod':null,
                'productname':null,
                'piece':null,
                'until':null,
                'untilprice':null,
                'kdvrate':null,
                'kdv':null
            });
            var tablebox = $('.tablebox');
            var table = $('<table></table>').addClass('tablealtbox').attr('data-group',value).css({'overflow':'visible'});
            var tr = $('<tr></tr>').addClass('tablealtbox-tr-one');
            var tr2 = $('<tr></tr>').css({'overflow':'visible'}).addClass('tablealtbox-tr-two');
            var td = $('<td></td>');
            tablebox.append(table);
            table.append(tr);
            tr.append($('<td></td>').addClass('tabletittle').css({'overflow':'visible'}).html('BARKOD'));
            tr.append($('<td></td>').addClass('tabletittle').html('ÜRÜN İSMİ'));
            tr.append($('<td></td>').addClass('tabletittle').html('ADET'));
            tr.append($('<td></td>').addClass('tabletittle').html('BİRİM'));
            tr.append($('<td></td>').addClass('tabletittle').html('BİRİM FİYATI'));
            tr.append($('<td></td>').addClass('tabletittle').html('KDV ORANI'));
            tr.append($('<td></td>').addClass('tabletittle').html('KDV'));
            tr.append($('<td></td>').addClass('tabletittle').html(''));
            table.append(tr2);
            var input1 = $('<input>').addClass('inputs').attr('type','text').attr('placeholder','barkod giriniz').attr('id',+value).attr('data-group','barkod');
            var input2 = $('<input>').addClass('inputs').attr('type','text').attr('placeholder','ürün ismi giriniz');
            var input3 = $('<input>').addClass('inputs').attr('type','text').attr('placeholder','adet');
            var input4 = $('<select>').addClass('inputs');
            var input5 = $('<input>').addClass('inputs').attr('type','text').attr('placeholder','birim fiyatı giriniz');
            var input6 = $('<select></select>').addClass('inputs');
            var input7 = $('<input>').addClass('inputs').attr('type','text').attr('placeholder','kdv giriniz');
            var ul = $('<ul></ul>').addClass('customerlist2');
            tr2.append($('<td></td>').addClass('tablelittlebox').append(input1).append(ul));
            tr2.append($('<td></td>').addClass('tablelittlebox').append(input2));
            tr2.append($('<td></td>').addClass('tablelittlebox').append(input3));
            tr2.append($('<td></td>').addClass('tablelittlebox').append(input4));
            input4.append($('<option></option>').html('Adet'));
            input4.append($('<option></option>').html('KG'));
            tr2.append($('<td></td>').addClass('tablelittlebox').append(input5));
            tr2.append($('<td></td>').addClass('tablelittlebox').append(input6));
            input6.append($('<option></option>').html('0'));
            input6.append($('<option></option>').html('5'));
            input6.append($('<option></option>').html('8'));
            input6.append($('<option></option>').html('18'));
            input6.append($('<option></option>').html('20'));
            tr2.append($('<td></td>').addClass('tablelittlebox').append(input7));
            tr2.append($('<i></i>').addClass('fa-solid fa-trash-can-arrow-up').attr('style','color: #d90808;').attr('data-group',value));
            value = value+1;
            $('.fa-trash-can-arrow-up').click(function(){
                var tablealtboxremove = $(this).attr('data-group');
                var tablealtboxremove = String(tablealtboxremove);
                $(".tablealtbox[data-group='"+tablealtboxremove+"']").remove()
            });
            $('td').on('keyup',"input[data-group='barkod']",function(){
                var sourcevalue = $(this).val();
                $.post('../../settings.php',{
                    state:'source',
                    table:'income',
                    value:'barkod',
                    key:sourcevalue
                },function(data){
                    productdata = JSON.parse(data);
                    var datalength = productdata.length;
                    if(datalength == 0){
                        ul.empty();
                    }else if(sourcevalue == ''){
                        ul.empty();
                    }else{
                        productdata.forEach(function(datas){
                            ul.empty();
                            var li = $('<li></li>').html(datas['barkod']).addClass('customerlistone2');
                            ul.append(li)                            
                        });
                    }
                });
            });
            $('.customerlist2').on('click','li',function(){
                var listvalue = $(this).text();
                var mainparent = $(this).parent().parent().parent();
                $(this).parent().siblings('input').val(listvalue);
                productdata.forEach(function(data){
                    if(listvalue == data['barkod']){
                      mainparent.find('td').eq(1).find('input').val(data['productname'])
                      mainparent.find('td').eq(4).find('input').val(data['saleprice'])
                      mainparent.find('td').eq(5).find('input').val(data['kdvselect'])
                      ul.empty();
                    }

                });
            });
        });
        $('#log').click(function(){
            var productlistlength = $('.tablebox').children().length;
            productlistlength --;
            var control;
            var inputcontrol = true;
            var cash;
            

            if(productlistlength == 0){
                inputcontrol = false;    
            }
            for(i = 0; i<productlistlength; i++){
                id = $(".tablebox").children().eq(i+1).attr('data-group');
                var customer = $('#customer').val();
                var receiptnumber = $('#receiptnumber').val();
                var payPrice = $('#pay-price').val();
                var taxdate = $('#datepicker').val();
                var taxclock = $('#taxclock').val();
                var explanation = $('#explanation').val();
                
                var barkod = $(".tablealtbox[data-group='"+id+"']").children().eq(1).children().eq(0).children().eq(0).val();
                var productname = $(".tablealtbox[data-group='"+id+"']").children().eq(1).children().eq(1).children().eq(0).val();
                var piece = $(".tablealtbox[data-group='"+id+"']").children().eq(1).children().eq(2).children().eq(0).val();
                var until = $(".tablealtbox[data-group='"+id+"']").children().eq(1).children().eq(3).children().eq(0).val();
                var untilprice = $(".tablealtbox[data-group='"+id+"']").children().eq(1).children().eq(4).children().eq(0).val();
                var kdvrate = $(".tablealtbox[data-group='"+id+"']").children().eq(1).children().eq(5).children().eq(0).val();
                var kdv = $(".tablealtbox[data-group='"+id+"']").children().eq(1).children().eq(6).children().eq(0).val();
                list.forEach(function(value) {
                    if(id == value.id){
                        if(barkod == ''){
                            $(".tablealtbox[data-group='"+id+"']").children().eq(1).children().eq(0).children().eq(0).css({'border':'1px solid red'});
                            inputcontrol=false;
                        }else{
                            $(".tablealtbox[data-group='"+id+"']").children().eq(1).children().eq(0).children().eq(0).css({'border':'1px solid gray'});
                        }
                    
                    value.barkod = barkod;
                    value.productname = productname;
                    value.piece = piece;
                    value.until = until;
                    value.untilprice = untilprice;
                    value.kdvrate = kdvrate;
                    value.kdv = kdv;
                    }
                });
            }
            
            if(customer == ''){
                $("#customer").css({'border':'1px solid red'});
            }else{
                $("#customer").css({'border':'1px solid gray'});
            }
            if(receiptnumber == ''){
                $("#receiptnumber").css({'border':'1px solid red'});
            }else{
                $("#receiptnumber").css({'border':'1px solid gray'});
            }
            if(paystate == 'true'){
                    cash = $('#cash').val();
                    if(payPrice == ''){
                        $("#pay-price").css({'border':'1px solid red'});
                        payPriceState = false;
                    }else{
                        $("#pay-price").css({'border':'1px solid gray'});
                        payPriceState = true;
                    }
                }else if(paystate == 'false'){
                    cash = false;
                }
            if(inputcontrol == true && customer != '' && receiptnumber != '' && payPriceState == true){
                $.post('../../settings.php',{
                    state:'saleinvoicelog',
                    paystate:paystate,
                    cash:cash,
                    payPrice:payPrice,
                    customer:customer,
                    receiptnumber:receiptnumber,
                    taxdate:taxdate,
                    taxclock:taxclock,
                    explanation:explanation,
                    list:list
                },function(data){
                    console.log(data);
                    if(data == true){
                        location.reload();
                    }
                });
            }else{
                console.log('false');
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
                $('#receiptconverter').css({display:'none'});
                $('#add-pay').css({display:'none'});
            }else if(comeListLength == 1){
                var state = $('#'+comeList[0]).children().eq(2).text();
                $('.alt_menu').css({justifyContent:'space-between'});
                $("#delete").css({display:'block'});
                $("#edit").css({display:'none'});
                $('#add-pay').css({display:'block'});
                if(state == 'TASLAK'){
                    $('#receiptconverter').css({display:'block'});
                    $('.altmenu_nav').css({display:'flex',width:'350px'});
                }else if(state == 'ONAYLANDI'){
                    $('#receiptconverter').css({display:'none'});
                    $('.altmenu_nav').css({display:'flex',width:'200px'});
                }
                
            }else if(comeListLength > 1){
                $('.alt_menu').css({justifyContent:'space-between'});
                $('.altmenu_nav').css({display:'flex'});
                $("#delete").css({display:'block'});
                $("#edit").css({display:'none'});
                $('#receiptconverter').css({display:'none'});
                $('#add-pay').css({display:'none'});
            }
        });
        $('#delete').click(function(){
            $('.deletbigbox').css({display:'block'});
        });
        $("#delete_cancel").click(function(){
            $('.deletbigbox').css({display:'none'});
        });
        $("#delete_ok").click(function(){
            var table = 'saleinvoices';
            var taxlist = [];
            var payedpricelist = [];
            var identitylist = [];
            comeList.forEach(function(data){
                var tax = $('#'+data).children().eq(1).text();
                var payedprice = $('#'+data).children().eq(3).children().next().attr('id');
                var identity = $('#'+data).children().eq(0).attr('id');
                taxlist.push(tax);
                payedpricelist.push(payedprice);
                identitylist.push(identity);
            });
            $.post('../../settings.php',{
                state:'saleinvoicesdelete',
                table:'saleinvoices',
                formlist:comeList,
                taxlist:taxlist,
                identitylist:identitylist,
                payedpricelist:payedpricelist
            },function(data){
                console.log(data);
                if(data == 1){
                    location.reload();
                }
                
            });
        });
        $('#customer').keyup(function(){
            var customervalue = $('#customer').val();
            $.post('../../settings.php',{
                state:'source',
                table:'currents',
                value:'name',
                key:customervalue
            },function(data){
                var listbox = $('.customerlist');
                var result = JSON.parse(data);
                listbox.empty()
                if(customervalue == ''){
                    listbox.empty();
                }else{
                    result.forEach(function(data){
                        var addlistbox = $('<li>');
                        addlistbox.text(data['name']+' - ' + data['identity']);
                        addlistbox.addClass('customerlistone');
                        listbox.append(addlistbox);
                
                    });
                }
            });
        });
        $('.customerlist').on('click','li',function(){
            var text = $(this).text()
            $('#customer').val(text);
            $('.customerlist').empty();
        });
        var picker = new Pikaday({

            field: document.getElementById('datepicker'),
            format: 'YYYY-MM-DD', // Tarih formatı
            i18n: {
                previousMonth: 'Önceki Ay',
                nextMonth: 'Sonraki Ay',
                months: ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'],
                weekdays: ['Pazar', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi'],
                weekdaysShort: ['Pz', 'Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt']
            }
        });
        $('#receiptconverter').click(function(){

            var value = comeList.join();
            var identity = $('#'+value).children().eq(0).attr('id');
            var taxnumber = $('#'+value).children().eq(1).attr('id');
            var name = $('#'+value).children().eq(0).text();
            var lastname;
            var tc;

            var country;
            var province;
            var district;
            var taxoffice;

            var buildingnumber;
            var apartmentnumber;
            var postcode;
            var tel;
            var fax;
            var email;
            

            var productname;
            var piece;
            var unitprice;
            var kdvrate;
            var explanation;

            var customer;
            $.post('../../settings.php',{
                state:'lookall',
                table:'currents'
            },function(data){
                data = JSON.parse(data);
                data.forEach(function(result){
                    if(result['identity'] == identity){
                        lastname = result['currenttype'];
                        country =  result['country'];
                        province =  result['province'];
                        district =  result['district'];
                        taxoffice = result['taxadministration'];
                        buildingnumber = result['buildingnumber'];
                        apartmentnumber = result['apartmennumber'];
                        postcode = result['postcode'];
                        tel = result['tel'];
                        fax = result['fax'];
                        email = result['email_form'];
                    }
                });
            }).done(function(){
                $.post('../../settings.php',{
                    state:'lookall',
                    table:'saleinvoices'
                },function(data){
                    data = JSON.parse(data);
                    data.forEach(function(result) {
                        customer = result['customer'];
                        if(result['taxnumber'] == taxnumber.trim()){
                            productname = result['productname'];
                            piece = result['piece'];
                            unitprice = result['unitprice'];
                            kdvrate = result['kdvrate'];
                            explanation = result['explanation'];
                        }
                    });
                }).done(function(){
                    $.post('../../invoicesettings.php',{
                        state:'createInvoice',
                        name:name,
                        lastname:lastname,
                        identity:identity,
                        country:country,
                        province:province,
                        district:district,
                        taxoffice:taxoffice,
                        buildingnumber:buildingnumber,
                        apartmentnumber:apartmentnumber,
                        postcode:postcode,
                        tel:tel,
                        fax:fax,
                        email:email,
                        productname:productname,
                        piece:piece,
                        unitprice:unitprice,
                        kdvrate:kdvrate,
                        taxnumber:taxnumber,
                        explanation:explanation
                    },function(data){
                        console.log(data);
                        if(data == true){
                            window.location.reload();
                        }
                    });
                });
            });

            
            
            
        });
        $('#checkboxinput').click(function(){
            if(paystate === 'true'){
                $("select[data-group='whichcash']").css({ pointerEvents: 'none' });
                $("select[data-group='whichcash']").css({ userSelect: 'none' });
                $("select[data-group='whichcash']").css({ opacity: '0.5' });
                $("#pay-price").css({ pointerEvents: 'none' });
                $("#pay-price").css({ userSelect: 'none' });
                $("#pay-price").css({ opacity: '0.5' });
                $("label[data-group='paylabel']").text('ÖDEME YAPILMADI');
                paystate = 'false';
                payPriceState = true;
            }else if(paystate === 'false'){
                $("select[data-group='whichcash']").css({ pointerEvents: 'auto' });
                $("select[data-group='whichcash']").css({ userSelect: 'auto' });
                $("select[data-group='whichcash']").css({ opacity: '1' });
                $("#pay-price").css({ pointerEvents: 'auto' });
                $("#pay-price").css({ userSelect: 'autıo' });
                $("#pay-price").css({ opacity: '1' });
                $("label[data-group='paylabel']").text('ÖDEME YAPILDI');
                paystate = 'true';
            }
        });
        $('#add-pay').click(function(){
            $.post('../../settings.php',{
                state:'lookall',
                table:'cashes'
            },function(data){
                data = JSON.parse(data);
                var cashname = $('#page-pay-select-cash');
                cashname.empty();
                data.forEach(function(datas){
                    var option = $('<option></option>').text(datas['cashname']);
                cashname.append(option);
                });
            });
            $('.addcurrentcontainer').css({display:'none'});
            $('.page-pay-full').css({display:'flex'});
            var customer = $('#'+comeList).children().eq(0).text();
            $('#page-pay-input-customer').val(customer);
            $.post('../../settings.php',{
                state:'look',
                id:comeList,
                table:'saleinvoices'
            },function(data){
                console.log(data);
            });
        });
        $('#page-pay-full-log').click(function(){
            var customer = $('#'+comeList).children().eq(0).attr('id');
            var taxnumber = $('#'+comeList).children().eq(1).text();
            var price = $('#'+comeList).children().eq(3).text();
            price = price.replace("₺", "");
            var cash = $('#page-pay-select-cash').val();

            var payedprice = $('#page-pay-input-payed-price').val();
            if(payedprice == ''){
                $('#page-pay-input-payed-price').css({border:'1px solid red'});
            }else{
                $('#page-pay-input-payed-price').css({border:'1px solid gray'});
                if(payedprice > Number(price.trim())){
                    alert('MAKSİMUM ÖDENEBİLİNECEK TUTAR:' + price + '₺');
                    return false;
                }
                $.post('../../settings.php',{
                    state:'saleinvoicespay',
                    customer:customer,
                    taxnumber:taxnumber,
                    cash:cash,
                    payedprice:payedprice
                },function(data){
                    if(data == true){
                        window.location.reload();
                    }
                    console.log(data);
                });
            }
        });
    
    });
</script>
<style>
@import url('https://fonts.googleapis.com/css2?family=Geist+Mono:wght@100..900&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap');

#page-pay-input-customer{
    user-select:none;
    pointer-events: none;
    background-color: #f0f0f0;
    color: #999;
}
#receiptnumber{
    user-select:none;
    pointer-events: none;
    background-color: #f0f0f0;
    color: #999;
}
.switch {
  position: relative;
  display: inline-block;
  width: 57px;
  height: 28px;
}
.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}
.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}
.slider:before {
  position: absolute;
  content: "";
  height: 20px;
  width: 21px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}
#checkboxinput:checked + .slider {
  background-color: #2196F3;
}
#checkboxinput:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}
#checkboxinput:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}
.slider.round {
  border-radius: 34px;
}
.slider.round:before {
  border-radius: 50%;
}
.pay-altbox{
    height:100%;
    width:65%;
    display:flex;
    align-items:center;
    gap:5px;
}
.pay-price-topbox{
    width:50%;
}
select[data-group='whichcash']{
    /* opacity: 0.5; Yarı saydam yapma 
    pointer-events: none; 
    user-select: none;*/
    width:50%;
}
.switchbox{
    display:flex;
    align-items:center;
}
.label[data-group='paylabel']{
    margin-left:5px;
}

</style>

<body>
    <div class="container">
        <div class="addcurrentcontainer" style="display:none">
            <div class="addcurrentbox">
                <div class="infoboxtop">
                    <i class="fa-solid fa-rectangle-xmark" id="currentboxexit"></i>
                    <div class="tittle">SATIŞ FATURASI OLUŞTUR</div>
                </div>
                <div class="form">
                    <div class="maininputbox">
                        <div class="inputbox">
                                <div>
                                    <label for="customer" class="label" style='word-spacing:3px;'>MÜŞTERİ</label>
                                    <input type='text' name="customer" id="customer" class="input" autocomplete='off'>
                                </div>
                                <ul class='customerlist'>
                                </ul>
                        </div>
                        <div class="inputbox">
                            <label for="receiptnumber" class="label">FATURA NUMARASI</label>
                            <input type='text' class='input' id='receiptnumber'>
                        </div>
                    </div>
                    <div class="maininputbox">
                        <div class="inputbox">
                            <label for="taxdate" class="label">FATURA TARİHİ</label>
                            <input type="text" class="input" id="datepicker" maxlength='10'>
                        </div>
                        <div class="inputbox">
                            <label for="taxclock" class="label">FATURA SAATİ</label>
                            <input name="taxclock" id="taxclock" class="input">                           
                        </div>
                    </div>
                    <div class="maininputbox">
                        <div class="inputbox">
                            <label for="explanation" class="label">AÇIKLAMA</label>
                            <input type="text" class="input" id="explanation">
                        </div>
                    </div>
                    <div class='pay'>
                        <div class='switchbox'>
                            <label class="switch">
                                <input type="checkbox" id='checkboxinput'>
                                <span class="slider round"></span>
                            </label>
                            <label class='label' data-group='paylabel'>ÖDEME YAPILDI</label>
                        </div>
                        <div class='pay-altbox'>
                            <div class='pay-price-topbox'>
                                <!--<label class='label' for=''>ÖDENEN TUTAR</label>-->
                                <input type='text' class='input'id='pay-price' placeholder='ÖDENEN TUTAR'>
                            </div>
                            <select name="currency" id="cash" class="input" data-group='whichcash'>
                            </select>
                        </div>  
                    </div>
                    <div class='tablebox'>
                        <div class='tabletopbox'>
                            <button class='newcurrent' id='addproduct'>ÜRÜN EKLE</button>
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
        <div class='page-pay-full'>
            <div class='page-pay' style="height:250px;">
                <div class="infoboxtop">
                    <i class="fa-solid fa-rectangle-xmark" id="page-pay-full-currentboxexit"></i>
                    <div class="tittle">ÖDEME YAP</div>
                </div>
                <div class="form">
                    <div class="maininputbox">
                        <div class="inputbox">
                                <div>
                                    <label for="page-pay-input-customer" class="label" style='word-spacing:3px;'>MÜŞTERİ</label>
                                    <input type='text' class='input'id='page-pay-input-customer' disabled>
                                </div>
                        </div>
                    </div>
                    <div class="maininputbox">
                        <div class="inputbox">
                            <label for="page-pay-select-cash" class="label">KASA</label>
                            <select id="page-pay-select-cash" class="input">
                            </select>
                        </div>
                        <div class="inputbox">
                                <div>
                                    <label for="page-pay-input-payed-price" class="label" style='word-spacing:3px;'>ÖDENEN TUTAR</label>
                                    <input type='text' class='input'id='page-pay-input-payed-price'>
                                </div>
                        </div>
                    </div>
                </div>
                <div class="currentboxbuttons">
                    <button class="currentboxbutton" id="page-pay-full-log">KAYDET</button>
                    <button class="currentboxbutton" id="editbutton" style="display:none">DEĞİŞTİR</button>
                    <button class="currentboxbutton" id="page-pay-full-cancel">VAZGEÇ</button>
                </div>
            </div>
        </div>
        <div class="source-box">
            <input type="text" class="source-input" id="source" placeholder="Barkod Giriniz">
            <button class="ara">ARA</button>
        </div>
        <div class="alt_menu">
            <button class="newcurrent">SATIŞ FATURASI OLUŞTUR</button>
            <div class="altmenu_nav" >
                <button class="altmenunav_buttons" id="delete">SİL</button>
                <button class="altmenunav_buttons" id="edit">DÜZENLE</button>
                <button class="altmenunav_buttons" id="receiptconverter">FATURALANDIR</button>
                <button class="altmenunav_buttons" id="add-pay">ÖDEME EKLE</button>
            </div>
        </div>
        <div class="table-box">
                
            <table class='table-main'>
                <thead class='table-row-sticky'>
                    <th class='table-row-th'>MÜŞTERİ</th>
                    <th class='table-row-th'>FATURA NUMARASI</th>
                    <th class='table-row-th'>DURUM</th>
                    <th class='table-row-th'>ÖDEME DURUMU</th>
                    <th class='table-row-th'>TARİH</th>
                </thead>
                <tbody class='table-row-scroll'>
                    <?php
                        include("../../../conn.php");
                        $user = $_COOKIE['email'];
                        $query = $db->prepare("SELECT * FROM saleinvoices WHERE user = :user ORDER BY id DESC");
                        $query->execute(array(':user' => $user));
                        if ($query) {
                            $datas = $query->fetchAll(PDO::FETCH_ASSOC);
                            foreach($datas as $data){
                                    echo "<tr class='table-tr' id='".$data['id']."'>";
                                        $customer = explode(' - ', $data['customer']);
                                        echo "<td class='table-td' id='".$customer[1]."' style='padding:10px;'>".$customer[0]."</td>";
                                        echo "<td class='table-td' id='".$data['taxnumber']."'style='padding:10px;'>".$data['taxnumber']."</td>";
                                        echo "<td class='table-td' id='".$data['invoicestate']."'style='padding:10px;'>".$data['invoicestate']."</td>";

                                        echo "<td class='table-td'>";
                                             if($data['paystate'] == true){
                                                $payedPrice = explode('&',$data['paystate']);
                                                $piece = explode(',',$data['piece']);
                                                $unitprice = explode(',',$data['unitprice']);
                                                $count = count($unitprice);
                                                
                                                $payState = 0;
                                                for($i = 0;$i < $count;$i++){
                                                    // echo 's';
                                                    // echo $piece[$i];
                                                    // echo '::';
                                                    // echo $unitprice[$i];
                                                    $price = intval($piece[$i]) * intval($unitprice[$i]);
                                                    $payState = $payState + $price;
                                                }
                                                 
                                                // echo $payedPrice[2].':';
                                                // echo $payState;
                                                 if($payState <= $payedPrice[2]){
                                                    echo "<i class='fa-regular fa-circle-check' id=".$payedPrice[2]." style='color: #179b45;'></i>";
                                                 }else if($payState > $payedPrice[2]){
                                                    echo "<i class='fa-solid fa-clock-rotate-left' id=".$payedPrice[2]." style='color: #FFD43B;'></i> ";
                                                    echo "<div id='".intval($payState) - intval($payedPrice[2])."'>";
                                                    echo ' '.intval($payState) - intval($payedPrice[2]).'₺';
                                                    echo '</div>';
                                                 }
                                                
                                            }else if($data['paystate'] == false){
                                                echo "<i class='fa-solid fa-clock-rotate-left' style='color: #FFD43B;'></i> ";
                                                echo intval($data['piece']) * intval($data['unitprice']).'₺';
                                            }
                                        echo "</td>";

                                        echo "<td class='table-td' id='".$data['date']."'style='padding:10px;'>".$data['date']."</td>";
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
            <div class="deletebox" style='height:155px;'>
                <div class="deletetext">
                    <div class='deletetext_tittle'>YAPILAN İŞLEMLERİN TERSİ YAPILACAK ONAYLIYORMUSUNUZ !!!</div>
                    <div class='deletetext_description'>
                        <span class='deletetext_description_spans'>* ÖDEMLER SİLİNECEK</span>
                        <span class='deletetext_description_spans'>* CARİ DÜZENLENECEK</span>
                        <span class='deletetext_description_spans'>* ÜRÜNLER STOĞA TEKRARDAN YÜKLENECEK</span>
                    </div>
                    
                </div>
                <div class="deleteconfirm">
                    <button class="delete_buttons" id="delete_ok">EVET</button>
                    <button class="delete_buttons" id="delete_cancel">İPTAL</button>
                </div>
            </div>
        </div>
         
    </div>
</body>
</html>