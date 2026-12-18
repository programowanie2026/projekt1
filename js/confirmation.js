        let confirmation_container=document.querySelector(".confirmation-container");
        let confirmation_info_hidden=document.querySelector(".confirmation-info-hidden");

         if(confirmation_info_hidden.textContent.includes("sukces")){
       
            setTimeout(function(){
                confirmation_container.classList.add("active");
            },1500)

             setTimeout(function(){
                confirmation_container.classList.remove("active");
            },3000)
}