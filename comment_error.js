var div = document.querySelector(".thong_bao_binh_luan");
let so = 4;
function failed(){
    div.classList.toggle("hien_tb");
    const dem = setInterval(()=>{
        so=so-1;
        if (so<0){
            clearInterval(dem);
            div.classList.toggle("xoa_tb");
        }
    },1000);
}
window.onload = failed();