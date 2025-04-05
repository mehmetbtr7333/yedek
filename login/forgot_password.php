<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Şifremi Unuttum</title>
    <link rel="stylesheet" href="sign.css">
    <script src="../settings/PathClasses.js"></script>
</head>
<style>
  *{
    box-sizing:border-box;
    margin:0px;
    padding:0px;
  }
  .page{
    box-sizing:border-box;
    width: 100%;
    height: calc(100vh - 60px);
  }
  .loading-screen {
    position: relative;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    
  }

.loading-animation {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
}

.circle {
  border: 4px solid #ccc;
  border-top: 4px solid #1e90ff;
  border-radius: 50%;
  width: 50px;
  height: 50px;
  animation: spin 2s linear infinite;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

p {
  color: #1e90ff;
  font-size: 18px;
  margin-top: 10px;
}


</style>
<body>
    <div class="nav">
        <div class="logo"><a href="javascript:void(0);" onclick="goToMainİndex()">BİTER|<a href="javascript:void(0);" onclick="goToMainİndex()" id="little">Muhasebe</a></a></div>
    </div>
    <div class="page">
      <div class="loading-screen">
        <div class="loading-animation">
            <div class="circle"></div>
            <p>Sayfa Geliştiriliyor...</p>
        </div>
      </div>
    </div>
</body>
</html>