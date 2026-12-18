  let icon=document.querySelector("#icon");
          let icon_preview=document.querySelector("#icon-preview");
        icon.addEventListener("keyup",function(){
            icon_preview.setAttribute("class",icon.value+" icon")
        })