/*
-----------------------------------
IMAGE PREVIEW
-----------------------------------
*/
function previewImage(event, previewId){

    const file = event.target.files[0];
    if(!file) return;

    const reader = new FileReader();

    reader.onload = function(){
        const img = document.getElementById(previewId);
        if(img){
            img.src = reader.result;
            img.style.display = "block";
        }
    }

    reader.readAsDataURL(file);
}


/*
-----------------------------------
LOADER
-----------------------------------
*/
document.addEventListener("DOMContentLoaded", function(){

    window.addEventListener("load", function(){
        const loader = document.getElementById("loader");
        if(loader){
            loader.style.display = "none";
        }
    });

});


/*
-----------------------------------
GLOBAL MODAL (SINGLE CLEAN VERSION)
-----------------------------------
*/
function openModal(file){

    if(!file || file === "") return;

    const modal = document.getElementById("globalModal");
    const img = document.getElementById("modalImage");

    if(!modal || !img) return;

    img.src = "../uploads/" + file;
    modal.style.display = "flex";
}

 /*
-----------------------------------
PROFILE DROPDOWN (FIXED VERSION)
-----------------------------------
*/

// toggle menu
function toggleProfileMenu(){

    const menu = document.getElementById("profileMenu");
    if(!menu) return;

    menu.classList.toggle("show");
}

// close when clicking outside
document.addEventListener("click", function(e){

    const menu = document.getElementById("profileMenu");
    const icon = document.querySelector(".fa-user-circle");

    if(!menu || !icon) return;

    const clickedInsideMenu = menu.contains(e.target);
    const clickedIcon = icon.contains(e.target);

    if(!clickedInsideMenu && !clickedIcon){
        menu.classList.remove("show");
    }
});