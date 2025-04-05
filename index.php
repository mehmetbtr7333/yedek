
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BİTER | MUHASEBE</title>
    <link rel="stylesheet" href="main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="settings/PathClasses.js"></script>
    <link rel="icon" href="İcons/fav_icon.jpg" type="image/x-icon" />
    <link rel="shortcut icon" href="İcons/fav_icon.jpg" type="image/x-icon" />

</head>
<script>
    $(function(){
        $('.login-button').click(function(){
                
                
            $.post('settings.php',{
                state:'cookiecontrol',
                cookievalue:'email'
            },function(data){
                console.log(data);
                if(data == true){
                    goToİndex();
                }else{
                    goTologin();
                }
            });
        });
        $('.signup-button').click(function(){
            goTologin();
        });
    });
</script>
<style>

@import url('https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Oswald&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,500;1,700;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap');
.container{
    width:100vw;
    overflow-x:hidden;
    border:1px solid red;
}
.slider-main-box{
    background-image:url('bilgisayarli_muhasebe_nasil_ogrenilir.jpg');
    background-repeat : no-repeat;
    background-size: cover; /* Resmi tamamen kapsar */
    background-position: center;
    width: calc(100vw - 80px);
    height: 650px;
    width:100%;
    display:flex;
    align-items:center;
}
.slider-main-box-text{
    margin-left:25px;
    font-family: "Oswald", sans-serif;
    font-optical-sizing: auto;
    font-weight: 700;
    letter-spacing:1px;
    color:white;
    text-shadow:1px 1px 3px rgb(100,100,100);
    font-style: normal;
    user-select: none;
}
.nav-right-buttons{
    margin-right:10px;
}
.login-button{
    border:none;
    background-color:rgb(28,135,186);
    padding:5px;
    cursor:pointer;
    color:white;
    border-radius:8px;
    font-size: 16px;
    transition: font-size 1s ease-in-out;
}
.login-button:hover{
    font-size: 17px;
}
.signup-button{
    border:none;
    background-color:rgb(28,135,186);
    padding:5px;
    font-size:15.9px;
    cursor:pointer;
    color:white;
    border-radius:6px;
    transition: font-size 1s ease-in-out;
}
.signup-button:hover{
    font-size:16.9px;
}
.connect{
    width:100%;
    height:300px;
    background-color:rgb(60,60,60);
    display:flex;
}
.icon2{
    width:calc(100% - 115px);
    height:100%;
}
.info{
    width:352px;
    height:100%;
    display:flex;
    flex-direction:column;
}
.footer-logo{
    width:350px;
    height:100px;
    display:flex;
    justify-content:flex-start;
    align-items:center;
}
.footer-logo-text{
    font-family: "Bebas Neue", serif;
    font-weight: 400;
    font-style: normal;
    font-size:40px;
    margin-left:30px;
    color:white;
    cursor:default;
    user-select:none;
}

.icons{
    display:flex;
    flex-direction:column;
    align-items:flex-start;
    justify-content:flex-end;
    height:220px;
    width:350px;
    font-size:35px;
    overflow:hidden;
}
.footer-center-box{
    width:100%;
    height:100%;
}
.footer-contact-box{
    padding-top:15px;
    width:650px;
    height:100%;
    display:flex;
    flex-direction:column;
    align-items:center;
}
.footer-icons-box{
    height:60px;
    width:350px;
    display:flex;
}
.footer-little-icons-box{
    height:50px;
    width:50px;
    margin-left:30px;
    display:flex;
    justify-content:center;
    align-items:center;
}
.footer-little-icons-right-box{
    height:100%;
    width:100%;
    display:flex;
    justify-content:flex-start;
    align-items:flex-end;
}
.footer-email-text{
    font-size:12px;
    position:relative;
    bottom:18px;
    left:-5px;
    color:white;
    cursor:default;
}


i[data-group='social-media-icons']{
    cursor:pointer;
}
i[data-group='social-media-icons']:hover{
    color:white;
}

.footer-mail-icon{
    background-image:url('İcons/11539821.png');
    background-size: cover; /* Görselin boyutlandırılması */
    object-fit: cover;
    height:50px;
    width:50px;
    cursor:pointer;
}
.footer-contact-box-input{
    width:90%;
    //background-color:rgb(0,0,0,0);
    border:2px solid rgb(245,245,245);
    border-radius:1px;
    outline:1px solid white;
    margin-top:15px;
    height:25px;
}
.footer-contact-box-tittle{
    width:100%;
    height:50px;
    padding-left:5%;
    display:flex;
    justify-content:flex-start;
    align-items:center;
    cursor:default;
    user-select:none;
    
}
.footer-contact-box-tittle-text{
    color:white;
    font-family: "Bebas Neue", serif;
    font-weight: 400;
    font-style: normal;
    font-size:35px;
    letter-spacing:2px;
}
.footer-contact-box-textarea{
    width:90%;
    height:100px;
    margin-top:15px;
    resize: none;
    outline:none;
    border:none;
    padding-left:5px;
}
.footer-form-button-box{
    width:90%;
    height:calc(100% - 250px);
    display:flex;
    justify-content:flex-end;
    align-items:flex-end;
}
.footer-form-button{
    border:none;
    outline:none;
    height:26px;
    padding-right:10px;
    padding-left:10px;
    background-color:rgb(28, 135, 186);
    color:rgb(255,255,255);
    font-family: "Oswald", serif;
    font-optical-sizing: auto;
    font-weight: 500;
    font-style: normal;
    letter-spacing:1px;
    cursor:pointer;
}
.footer-form-button:hover{
    background-color:rgb(25, 125, 165);
}
</style>
<body>
    <div class="main-page-container">
        <div class="nav">
            <div class="logo">
            <a href="index.php">BİTER|
                <a href="index.php" id="little">Muhasebe</a>
            </a>
            </div>
            <div class="nav-right-buttons">
                <button class="login-button">GİRİŞ YAP</button>
                <button class="signup-button">KAYIT OL</button>
            </div>
        </div>
        <div class='slider-main-box'>
            <h1 class='slider-main-box-text'>İŞLETMENİZİN MUHASEBE İŞLEMLERİNİ RAHAT BİR ŞEKİLDE <br> BİTER MUHASEBE İLE YAPABİLİRSİNİZ</h1>
        </div>
        
        <div class="itemsmainbox" style="margin-top: 100px;">
            <div class="itemsbox-tittle">ÖZELLİKLER</div>
            <div class="itemsbox">
               
                <div class="items-small-boxes">
                    <div class="items-small-boxes-tittle">
                        E-ARŞİV FATURA
                    </div>
                    <hr class="items-sall-boxes-line">
                    <div class="items-small-boxes-description">
                        <a href="#" class="items-small-boxes-description-text">
                            Kullanıcı dostu arayüzü ve gelişmiş özellikleriyle, tüm E-Arsiv Fatura süreçlerinizi tek bir platform üzerinden kolayca yönetin 
                        </a>
                    </div>
                </div>
                
                <div class="items-small-boxes">
                    <div class="items-small-boxes-tittle">
                        GELİR GİDER YÖNETİMİ
                    </div>
                    <hr class="items-sall-boxes-line">
                    <div class="items-small-boxes-description">
                        <a href="#" class="items-small-boxes-description-text">
                            Gelir gider takibi özelliği işletmenizin tüm finansal hareketlerini kolayca yönetmenizi sağlar doğru bir gelir gider takibi işletmenizin mali sağlığınızı değerlendirmenize ve finansal hedeflerinize ulaşmanıza yardımcı olur
                        </a>
                    </div>
                </div>
                
                <div class="items-small-boxes">
                    <div class="items-small-boxes-tittle">
                        STOK TAKİBİ
                    </div>
                    <hr class="items-sall-boxes-line">
                    <div class="items-small-boxes-description">
                        <a href="#" class="items-small-boxes-description-text">
                            stok takibi özelliği, işletmenizin envanterini kolay ve etkin bir şekilde yönetmenizi sağlar. Bu özellik sayesinde, ürünlerinizin giriş-çıkış işlemleri, stok seviyeleri ve değerleri anlık olarak takip edilebilir. Stok hareketlerini kaydederek, ürünlerinizi en verimli şekilde yönetebilir, stokta eksik veya fazla olan ürünleri tespit edebilirsiniz
                        </a>
                    </div>
                </div>
                
                <div class="items-small-boxes">
                    <div class="items-small-boxes-tittle">
                        PERSONEL YÖNETİMİ
                    </div>
                    <hr class="items-sall-boxes-line">
                    <div class="items-small-boxes-description">
                        <a href="#" class="items-small-boxes-description-text">
                            personel yönetimi modülü, işletmenizdeki çalışanların tüm bilgilerini düzenli ve etkili bir şekilde takip etmenizi sağlar. Bu özellik, personel verilerini dijital ortamda toplamanıza maaş ve izin işlemlerini düzenlemenize olanak tanır. Böylece, personel yönetimi süreciniz daha verimli hale gelir ve tüm yasal yükümlülüklerinizin yerine getirilmesi sağlanır.
                        </a>
                    </div>
                </div>
                
                
            </div>
        </div>
        <br><br><br><br><br><br><br><br><br>
        <footer class='connect'>
            <div class='info'>
                <div class='footer-logo'>
                    <h1 class='footer-logo-text'>BİTER|<span class='footer-logo-span'>MUHASEBE</span></h1>
                </div>
                <div class='icons'>
                        <div class='footer-icons-box'>
                            <div class='footer-little-icons-box'>
                                <i class="fa-brands fa-instagram" data-group='social-media-icons'></i>
                            </div>
                        </div>
                        <div class='footer-icons-box'>
                            <div class='footer-little-icons-box'>
                                <i class="fa-brands fa-facebook" data-group='social-media-icons'></i>
                            </div>
                        </div>
                        <div class='footer-icons-box'>
                            <div class='footer-little-icons-box'>
                                <i class="fa-brands fa-youtube" data-group='social-media-icons'></i>
                            </div>
                        </div>
                        <div class='footer-icons-box'>
                            <div class='footer-little-icons-box'>
                                <img class="footer-mail-icon" src='İcons/11539821.png' alt='resim bulunamadı'>
                            </div>
                            <div class='footer-little-icons-right-box'>
                                <h1 class='footer-email-text'>biter4354@gmail.com</h1>
                            </div>
            
                        </div>
                </div>
            </div>
            <div class='footer-center-box'></div>
            <form class='footer-contact-box' onsubmit="return false;">
                <div class='footer-contact-box-tittle'>
                    <h1 class='footer-contact-box-tittle-text'>BİZE ULAŞIN</h1>
                </div>
                <input type='text' placeholder='İsim' class='footer-contact-box-input'>
                <input type='text'placeholder='Mail' class='footer-contact-box-input'>
                <textarea placeholder='açıklama' class='footer-contact-box-textarea'></textarea>
                <div class='footer-form-button-box'>
                    <button class='footer-form-button'>GÖNDER</button>
                </div>
            </form>    
        </footer>
    
</body>
</html>