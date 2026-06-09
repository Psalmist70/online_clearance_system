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

    /*
    -----------------------------------
    DRAG & DROP (SAFE GLOBAL CHECK)
    -----------------------------------
    */
    const box = document.querySelector(".upload-box");
    const input = document.getElementById("fileInput");

    if(box && input){

        box.addEventListener("click", () => input.click());

        box.addEventListener("dragover", (e) => {
            e.preventDefault();
            box.classList.add("active");
        });

        box.addEventListener("dragleave", () => {
            box.classList.remove("active");
        });

        box.addEventListener("drop", (e) => {
            e.preventDefault();
            box.classList.remove("active");

            if(e.dataTransfer.files.length > 0){
                input.files = e.dataTransfer.files;
            }
        });
    }
});


/*
-----------------------------------
GLOBAL MODAL (FIXED + SAFE)
-----------------------------------
*/
function openModal(file){

    if(!file || file.trim() === "") return;

    const safeFile = file.split("/").pop();

    let modal = document.getElementById("globalModal");

    if(!modal){

        modal = document.createElement("div");
        modal.id = "globalModal";
        modal.innerHTML = `
            <div style="
                position:fixed;
                top:0; left:0;
                width:100%; height:100%;
                background:rgba(0,0,0,0.75);
                display:flex;
                justify-content:center;
                align-items:center;
                z-index:9999;
            ">
                <div style="
                    background:#fff;
                    padding:20px;
                    border-radius:10px;
                    max-width:600px;
                    width:90%;
                    text-align:center;
                ">
                    <img id="modalImage" style="max-width:100%; border-radius:8px;">
                    <br><br>
                    <button onclick="closeModal()" style="
                        padding:10px 20px;
                        background:#241965;
                        color:#fff;
                        border:none;
                        border-radius:6px;
                        cursor:pointer;
                    ">
                        Close
                    </button>
                </div>
            </div>
        `;

        document.body.appendChild(modal);
    }

    document.getElementById("modalImage").src = "../uploads/" + safeFile;
    modal.style.display = "block";
}

function closeModal(){
    const modal = document.getElementById("globalModal");
    if(modal){
        modal.style.display = "none";
    }
}


/*
-----------------------------------
PROFILE DROPDOWN (FIXED)
-----------------------------------
*/

// OPEN / TOGGLE
function toggleProfileMenu(){
    const menu = document.getElementById("profileMenu");
    if(!menu) return;

    menu.classList.toggle("show");
}

// CLOSE ON OUTSIDE CLICK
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