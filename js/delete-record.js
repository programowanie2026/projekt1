        let btns=document.querySelectorAll(".btn-del");
        // console.log(btns)
        btns.forEach(btn=>{
                //    console.log(btn)
                btn.addEventListener("click",function(){
                    // alert("kliknąłem")
                    let name=btn.dataset.name;
                    let id=btn.dataset.id;
                    let bookmark=btn.dataset.bookmark;
                    let url=btn.dataset.url;
                    let text = "czy chcesz usunąć "+bookmark+" "+name+"?";

                    if (confirm(text) == true) {
                        window.location.href=url+"?id="+id;
                    } else {
                        text = "You canceled!";
                    }
                }) 
        })