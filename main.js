
const listItems =document.querySelectorAll(".sidebar-list li");

listItems.forEach(item =>{
    item.addEventListener("click",()=>{
        let isActive=item.classList.contains("active");

        listItems.forEach(el=>{
            el.classList.remove("active");
        })

        if(isActive) item.classList.remove("active");
        else item.classList.add("active");
    });
});

const userDetail = document.querySelector('.userdetail'); 
const option = document.querySelector('.option'); 

userDetail.addEventListener('click', (event) => {
    event.stopPropagation();
    
    
    if (option.style.display === 'block') {
        option.style.display = 'none'; 
    } else {
        option.style.display = 'block'; 
    }
});

window.addEventListener('click', (event) => {
    if (!userDetail.contains(event.target)) {
        option.style.display = 'none'; 
    }
});
