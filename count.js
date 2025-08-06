var laysodem = document.querySelector('.hien');
let so = 4;
function batdaudem(){
    const dem = setInterval(()=>{
        document.querySelector('.hien').innerHTML = "Tự động đăng nhập sau " + so;
        so=so-1;
        if (so<0){
            clearInterval(dem);
            window.location="login.php";
        }
    },1000);
}
window.onload = batdaudem;