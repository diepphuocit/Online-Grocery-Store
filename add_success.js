var div = document.querySelector(".thong_bao_gio_hang");
let so = 2;
function successed(){
    div.classList.toggle("hien_tb");
    const dem = setInterval(()=>{
        so=so-1;
        if (so<0){
            clearInterval(dem);
            div.classList.toggle("xoa_tb");
        }
    },1000);
}
window.onload = successed();