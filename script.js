const bar= document.getElementById('bar');
const close= document.getElementById('close');
const nav= document.getElementById('navbar');

if(bar){
    bar.addEventListener('click', ()=>{
        nav.classList.add('active');
    })
}
if(close){
    close.addEventListener('click', ()=>{
        nav.classList.remove('active');
    })
}



document.addEventListener("DOMContentLoaded", function(){
    const accountIcon = document.querySelector(".account-dropdown > a");
    const dropdownMenu = document.querySelector(".account-dropdown .dropdown-menu");

    accountIcon.addEventListener("click", function(e){
        e.preventDefault();
        dropdownMenu.style.display = dropdownMenu.style.display === "block" ? "none" : "block";
    });

    document.addEventListener("click", function(e){
        if (!e.target.closest(".account-dropdown")) {
            dropdownMenu.style.display = "none";
        }
    });
});

