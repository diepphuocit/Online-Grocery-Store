var div = document.querySelector(".thong_bao");
let so = 3;
function bought(){
    div.classList.toggle("hien_tb");
    const dem = setInterval(()=>{
        so=so-1;
        if (so<0){
            clearInterval(dem);
            div.classList.toggle("xoa_tb");
        }
    },1000);
}
window.onload = bought();